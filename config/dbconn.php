<?php
// Load credentials from config.php (not committed to git).
// If config.php doesn't exist yet, fall back to XAMPP defaults
// so the project still runs locally out of the box.
$config_file = __DIR__ . '/config.php';
if (file_exists($config_file)) {
    require_once $config_file;
} else {
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'beyondkind');
}

$dbconn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (mysqli_connect_errno()) {
    die("Database connection failed: " . mysqli_connect_error());
}

date_default_timezone_set("Asia/Calcutta");
