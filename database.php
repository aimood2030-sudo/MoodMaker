<?php
/**
 * Database Handler
 * معالج قاعدة البيانات
 */

require_once __DIR__ . '/config.php';

class Database {
    private $connection;
    private static $instance = null;
    
    private function __construct() {
        $this->connect();
    }
    
    /**
     * الحصول على instance واحد فقط (Singleton Pattern)
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * الاتصال بقاعدة البيانات
     */
    private function connect() {
        $this->connection = mysqli_connect(
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME
        );
        
        if (!$this->connection) {
            logError("Database Connection Failed", [
                'error' => mysqli_connect_error()
            ]);
            die("Failed to connect to database");
        }
        
        // تعيين الترميز
        mysqli_set_charset($this->connection, 'utf8mb4');
    }
    
    /**
     * تنفيذ استعلام SQL بشكل آمن باستخدام Prepared Statements
     */
    public function query($sql, $params = []) {
        // استخدام mysqli_prepare للحماية من SQL Injection
        $stmt = mysqli_prepare($this->connection, $sql);
        
        if ($stmt === false) {
            logError("Query Prepare Failed", [
                'sql' => $sql,
                'error' => mysqli_error($this->connection)
            ]);
            return false;
        }
        
        // ربط المعاملات إذا كانت موجودة
        if (!empty($params)) {
            $types = '';
            $values = [];
            
            foreach ($params as $value) {
                if (is_int($value)) {
                    $types .= 'i';
                } elseif (is_float($value)) {
                    $types .= 'd';
                } elseif (is_string($value)) {
                    $types .= 's';
                } else {
                    $types .= 's';
                    $value = (string)$value;
                }
                $values[] = $value;
            }
            
            // ربط المعاملات
            $bindParams = array_merge([$stmt, $types], $values);
            if (!call_user_func_array('mysqli_stmt_bind_param', $this->refValues($bindParams))) {
                logError("Query Bind Failed", ['error' => mysqli_error($this->connection)]);
                return false;
            }
        }
        
        // تنفيذ الاستعلام
        if (!mysqli_stmt_execute($stmt)) {
            logError("Query Execute Failed", [
                'sql' => $sql,
                'error' => mysqli_error($this->connection)
            ]);
            return false;
        }
        
        return $stmt;
    }
    
    /**
     * مساعد للربط بالمراجع (References)
     */
    private function refValues($arr) {
        $refs = [];
        foreach ($arr as $key => $value) {
            $refs[$key] = &$arr[$key];
        }
        return $refs;
    }
    
    /**
     * الهروب من الأحرف الخاصة (تجنب SQL Injection)
     */
    public function escape($value) {
        if (is_null($value)) {
            return 'NULL';
        }
        
        if (is_bool($value)) {
            return $value ? 'TRUE' : 'FALSE';
        }
        
        if (is_numeric($value)) {
            return $value;
        }
        
        return "'" . mysqli_real_escape_string($this->connection, $value) . "'";
    }
    
    /**
     * جلب صف واحد بشكل آمن
     */
    public function fetchOne($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        if ($stmt === false) return null;
        
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        
        return $row;
    }
    
    /**
     * جلب جميع الصفوف بشكل آمن
     */
    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        if ($stmt === false) return [];
        
        $result = mysqli_stmt_get_result($stmt);
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        mysqli_stmt_close($stmt);
        
        return $rows;
    }
    
    /**
     * جلب عدد محدد من الصفوف
     */
    public function fetchLimit($sql, $params = [], $limit = 10, $offset = 0) {
        $sql .= ' LIMIT ? OFFSET ?';
        $params[] = (int)$limit;
        $params[] = (int)$offset;
        
        return $this->fetchAll($sql, $params);
    }
    
    /**
     * إدراج سجل بشكل آمن
     */
    public function insert($table, $data) {
        // التحقق من جدول معروف (منع SQL Injection)
        if (!$this->isValidTableName($table)) {
            logError("Invalid table name", ['table' => $table]);
            return false;
        }
        
        $columns = array_keys($data);
        $placeholders = array_fill(0, count($data), '?');
        
        $sql = "INSERT INTO $table (" . implode(',', $columns) . ") VALUES (" . implode(',', $placeholders) . ")";
        
        return $this->query($sql, array_values($data));
    }
    
    /**
     * تحديث سجل بشكل آمن
     */
    public function update($table, $data, $where) {
        // التحقق من جدول معروف
        if (!$this->isValidTableName($table)) {
            logError("Invalid table name", ['table' => $table]);
            return false;
        }
        
        $set = [];
        $params = [];
        
        foreach ($data as $key => $value) {
            $set[] = "$key = ?";
            $params[] = $value;
        }
        
        $whereClause = [];
        foreach ($where as $key => $value) {
            $whereClause[] = "$key = ?";
            $params[] = $value;
        }
        
        $sql = "UPDATE $table SET " . implode(', ', $set) . " WHERE " . implode(' AND ', $whereClause);
        
        return $this->query($sql, $params);
    }
    
    /**
     * حذف سجل بشكل آمن
     */
    public function delete($table, $where) {
        // التحقق من جدول معروف
        if (!$this->isValidTableName($table)) {
            logError("Invalid table name", ['table' => $table]);
            return false;
        }
        
        $whereClause = [];
        $params = [];
        
        foreach ($where as $key => $value) {
            $whereClause[] = "$key = ?";
            $params[] = $value;
        }
        
        $sql = "DELETE FROM $table WHERE " . implode(' AND ', $whereClause);
        
        return $this->query($sql, $params);
    }
    
    /**
     * التحقق من صحة اسم الجدول
     */
    private function isValidTableName($table) {
        // الجداول المسموحة فقط
        $allowedTables = [TABLE_MAKER, TABLE_BOTS, TABLE_USERS];
        return in_array($table, $allowedTables);
    }
        
        $sql = "UPDATE $table SET " . implode(',', $set) . " WHERE " . implode(' AND ', $whereClause);
        return $this->query($sql);
    }
    
    /**
     * حذف سجل
     */
    public function delete($table, $where) {
        $whereClause = [];
        foreach ($where as $key => $value) {
            $whereClause[] = "$key = " . $this->escape($value);
        }
        
        $sql = "DELETE FROM $table WHERE " . implode(' AND ', $whereClause);
        return $this->query($sql);
    }
    
    /**
     * الحصول على آخر معرّف تم إدراجه
     */
    public function lastInsertId() {
        return mysqli_insert_id($this->connection);
    }
    
    /**
     * عدد الصفوف المتأثرة
     */
    public function affectedRows() {
        return mysqli_affected_rows($this->connection);
    }
    
    /**
     * إغلاق الاتصال
     */
    public function close() {
        if ($this->connection) {
            mysqli_close($this->connection);
        }
    }
    
    /**
     * تنفيذ عملية بدء المعاملة (Transaction)
     */
    public function beginTransaction() {
        return $this->connection->begin_transaction();
    }
    
    /**
     * تأكيد المعاملة
     */
    public function commit() {
        return $this->connection->commit();
    }
    
    /**
     * التراجع عن المعاملة
     */
    public function rollback() {
        return $this->connection->rollback();
    }
}

// دالة مساعدة عام للوصول للـ Database
function db() {
    return Database::getInstance();
}

?>
