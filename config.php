<?php
/**
 * SmartTask - Database Configuration
 * Connects to XAMPP MySQL via localhost
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'smarttask_db');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:40px;background:#1a1a2e;color:#ff4757;text-align:center;">
        <h2>⚠️ Database Connection Failed</h2>
        <p>' . $conn->connect_error . '</p>
        <p style="color:#aaa;">Make sure XAMPP MySQL is running and the database <strong>smarttask_db</strong> exists.</p>
        <p style="color:#aaa;">Import the SQL file from <strong>database/smarttask.sql</strong> via phpMyAdmin first.</p>
    </div>');
}

// Set charset
$conn->set_charset("utf8mb4");

// Session start (only if not already started)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Session timeout: 30 minutes
define('SESSION_TIMEOUT', 1800);

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit();
}
$_SESSION['last_activity'] = time();

/**
 * Check if user is logged in, redirect to login if not.
 */
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php?unauthorized=1");
        exit();
    }
}

/**
 * Sanitize input data
 */
function sanitize($conn, $data) {
    return $conn->real_escape_string(htmlspecialchars(strip_tags(trim($data))));
}
?>
