<?php
/**
 * Disable legacy entry points when they are requested through a web server.
 * CLI use remains possible for backup/migration purposes.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
