<?php
// Configure these variables in the local PHP server environment.
define('DB_HOST', getenv('GLOBETREK_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('GLOBETREK_DB_PORT') ?: '3306');
define('DB_NAME', getenv('GLOBETREK_DB_NAME') ?: 'globetrek_db');
define('DB_USER', getenv('GLOBETREK_DB_USER') ?: 'root');
define('DB_PASS', getenv('GLOBETREK_DB_PASSWORD') ?: '');

define('SITE_NAME', 'GlobeTrek Adventures');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', '../uploads/');
?>
