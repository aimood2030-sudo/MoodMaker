<?php
/**
 * Small mysqli wrapper with prepared statements and an allow-listed schema.
 */

require_once __DIR__ . '/config.php';

class Database {
    private $connection = null;
    private static $instance = null;

    private function __construct() {
        // Connect lazily so non-database commands still work during a DB outage.
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /** Return the mysqli connection, creating it on first use. */
    private function connection() {
        if ($this->connection !== null) {
            return $this->connection;
        }

        if (!function_exists('mysqli_init')) {
            throw new RuntimeException('The mysqli PHP extension is required.');
        }

        // Handle errors explicitly instead of allowing mysqli exceptions to
        // expose connection details to the HTTP client.
        if (function_exists('mysqli_report')) {
            mysqli_report(MYSQLI_REPORT_OFF);
        }

        $connection = @mysqli_init();
        if ($connection === false) {
            throw new RuntimeException('Unable to initialize the database connection.');
        }

        try {
            $connected = @mysqli_real_connect(
                $connection,
                DB_HOST,
                DB_USER,
                DB_PASS,
                DB_NAME,
                DB_PORT
            );

            if (!$connected) {
                logError('Database Connection Failed', [
                    'error' => mysqli_connect_error(),
                ]);
                throw new RuntimeException('Database connection failed.');
            }

            if (!mysqli_set_charset($connection, 'utf8mb4')) {
                logError('Database Charset Failed', [
                    'error' => mysqli_error($connection),
                ]);
                throw new RuntimeException('Unable to configure the database connection.');
            }
        } catch (Throwable $e) {
            if ($e instanceof RuntimeException) {
                throw $e;
            }
            logError('Database Connection Exception', [
                'error' => $e->getMessage(),
            ]);
            throw new RuntimeException('Database connection failed.');
        }

        $this->connection = $connection;
        return $this->connection;
    }

    /** Execute a prepared statement. Values are never interpolated into SQL. */
    public function query($sql, $params = []) {
        if (!is_string($sql) || trim($sql) === '') {
            return false;
        }
        if (!is_array($params)) {
            $params = [];
        }

        $connection = $this->connection();
        $stmt = @mysqli_prepare($connection, $sql);
        if ($stmt === false) {
            logError('Query Prepare Failed', [
                'error' => mysqli_error($connection),
            ]);
            return false;
        }

        if (!empty($params)) {
            $types = '';
            $values = [];
            foreach (array_values($params) as $value) {
                if (is_int($value) || is_bool($value)) {
                    $types .= 'i';
                    $value = (int) $value;
                } elseif (is_float($value)) {
                    $types .= 'd';
                } elseif ($value === null) {
                    $types .= 's';
                } elseif (!is_scalar($value)) {
                    logError('Invalid Query Parameter');
                    mysqli_stmt_close($stmt);
                    return false;
                } else {
                    $types .= 's';
                    $value = (string) $value;
                }
                $values[] = $value;
            }

            $bindParams = array_merge([$stmt, $types], $values);
            $references = $this->refValues($bindParams);
            if (!@call_user_func_array('mysqli_stmt_bind_param', $references)) {
                logError('Query Bind Failed', [
                    'error' => mysqli_stmt_error($stmt),
                ]);
                mysqli_stmt_close($stmt);
                return false;
            }
        }

        if (!@mysqli_stmt_execute($stmt)) {
            logError('Query Execute Failed', [
                'error' => mysqli_stmt_error($stmt),
            ]);
            mysqli_stmt_close($stmt);
            return false;
        }

        return $stmt;
    }

    /** Create references required by mysqli_stmt_bind_param(). */
    private function refValues($values) {
        $references = [];
        foreach ($values as $key => $value) {
            $references[$key] = &$values[$key];
        }
        return $references;
    }

    /** Escape a value for legacy callers; new code should use query params. */
    public function escape($value) {
        if ($value === null) {
            return 'NULL';
        }
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }
        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }
        return "'" . mysqli_real_escape_string($this->connection(), (string) $value) . "'";
    }

    public function fetchOne($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        if ($stmt === false) {
            return null;
        }

        if (!function_exists('mysqli_stmt_get_result')) {
            mysqli_stmt_close($stmt);
            logError('Database Result API Unavailable');
            return null;
        }
        $result = mysqli_stmt_get_result($stmt);
        if ($result === false) {
            mysqli_stmt_close($stmt);
            return null;
        }

        $row = mysqli_fetch_assoc($result);
        mysqli_free_result($result);
        mysqli_stmt_close($stmt);
        return $row === null ? null : $row;
    }

    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        if ($stmt === false) {
            return [];
        }

        if (!function_exists('mysqli_stmt_get_result')) {
            mysqli_stmt_close($stmt);
            logError('Database Result API Unavailable');
            return [];
        }
        $result = mysqli_stmt_get_result($stmt);
        if ($result === false) {
            mysqli_stmt_close($stmt);
            return [];
        }

        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        mysqli_free_result($result);
        mysqli_stmt_close($stmt);
        return $rows;
    }

    public function fetchLimit($sql, $params = [], $limit = 10, $offset = 0) {
        $limit = max(0, (int) $limit);
        $offset = max(0, (int) $offset);
        $sql .= ' LIMIT ? OFFSET ?';
        $params[] = $limit;
        $params[] = $offset;
        return $this->fetchAll($sql, $params);
    }

    public function insert($table, $data) {
        if (!$this->isValidTableName($table) || !is_array($data) || empty($data)) {
            logError('Invalid Insert', ['table' => $table]);
            return false;
        }

        $columns = array_keys($data);
        $quotedColumns = [];
        foreach ($columns as $column) {
            if (!$this->isValidColumnName($column)) {
                logError('Invalid Column Name');
                return false;
            }
            $quotedColumns[] = $this->quoteIdentifier($column);
        }

        $placeholders = array_fill(0, count($columns), '?');
        $sql = 'INSERT INTO ' . $this->quoteIdentifier($table)
            . ' (' . implode(',', $quotedColumns) . ') VALUES ('
            . implode(',', $placeholders) . ')';

        return $this->query($sql, array_values($data));
    }

    public function update($table, $data, $where) {
        if (!$this->isValidTableName($table) || !is_array($data) || empty($data)
            || !is_array($where) || empty($where)) {
            logError('Invalid Update');
            return false;
        }

        $set = [];
        $params = [];
        foreach ($data as $column => $value) {
            if (!$this->isValidColumnName($column)) {
                logError('Invalid Column Name');
                return false;
            }
            $set[] = $this->quoteIdentifier($column) . ' = ?';
            $params[] = $value;
        }

        list($whereClause, $whereParams) = $this->buildWhere($where);
        if ($whereClause === false) {
            return false;
        }
        $params = array_merge($params, $whereParams);
        $sql = 'UPDATE ' . $this->quoteIdentifier($table) . ' SET '
            . implode(', ', $set) . ' WHERE ' . implode(' AND ', $whereClause);

        return $this->query($sql, $params);
    }

    public function delete($table, $where) {
        if (!$this->isValidTableName($table) || !is_array($where) || empty($where)) {
            logError('Invalid Delete');
            return false;
        }

        list($whereClause, $params) = $this->buildWhere($where);
        if ($whereClause === false) {
            return false;
        }
        $sql = 'DELETE FROM ' . $this->quoteIdentifier($table)
            . ' WHERE ' . implode(' AND ', $whereClause);
        return $this->query($sql, $params);
    }

    /** Build a parameterized WHERE clause, including correct NULL handling. */
    private function buildWhere($where) {
        $clauses = [];
        $params = [];
        foreach ($where as $column => $value) {
            if (!$this->isValidColumnName($column)) {
                logError('Invalid Column Name');
                return [false, []];
            }
            if ($value === null) {
                $clauses[] = $this->quoteIdentifier($column) . ' IS NULL';
            } else {
                $clauses[] = $this->quoteIdentifier($column) . ' = ?';
                $params[] = $value;
            }
        }
        return [$clauses, $params];
    }

    private function isValidTableName($table) {
        $allowedTables = [
            TABLE_MAKER,
            TABLE_BOTS,
            TABLE_USERS,
            TABLE_MESSAGES_LOG,
            // Names used by the old schema, retained for backwards compatibility.
            'bot',
            'Users',
        ];
        return is_string($table) && in_array($table, $allowedTables, true);
    }

    private function isValidColumnName($column) {
        return is_string($column) && preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $column) === 1;
    }

    private function quoteIdentifier($identifier) {
        return '`' . $identifier . '`';
    }

    public function lastInsertId() {
        return mysqli_insert_id($this->connection());
    }

    public function affectedRows() {
        return mysqli_affected_rows($this->connection());
    }

    public function close() {
        if ($this->connection !== null) {
            mysqli_close($this->connection);
            $this->connection = null;
        }
    }

    public function beginTransaction() {
        return $this->connection()->begin_transaction();
    }

    public function commit() {
        return $this->connection()->commit();
    }

    public function rollback() {
        return $this->connection()->rollback();
    }
}

/** Helper for the singleton connection. */
function db() {
    return Database::getInstance();
}
