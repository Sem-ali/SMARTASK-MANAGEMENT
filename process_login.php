<?php
/**
 * SmartTask – Process Login
 * Validates credentials and starts session
 */

require_once 'config.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// ---- Validation ----
if (empty($username) || empty($password)) {
    header("Location: login.php?error=empty");
    exit();
}

// Sanitize
$username_safe = $conn->real_escape_string($username);

// Hash the password with SHA2-256 (same as stored)
$password_hash = hash('sha256', $password);

// Query
$sql = "SELECT id, username FROM users
        WHERE username = '$username_safe' AND password = '$password_hash'
        LIMIT 1";

$result = $conn->query($sql);

if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Regenerate session ID to prevent fixation
    session_regenerate_id(true);

    $_SESSION['user_id']   = $user['id'];
    $_SESSION['username']  = $user['username'];
    $_SESSION['last_activity'] = time();

    header("Location: dashboard.php?welcome=1");
    exit();
} else {
    // Failed login
    header("Location: login.php?error=invalid&u=" . urlencode($username));
    exit();
}
?>
