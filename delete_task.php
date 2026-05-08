<?php
/**
 * SmartTask – Delete Task
 */

require_once 'config.php';
requireLogin();

$user_id = (int)$_SESSION['user_id'];
$id      = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: dashboard.php");
    exit();
}

// Verify ownership
$res = $conn->query("SELECT title FROM tasks WHERE id = $id AND user_id = $user_id LIMIT 1");

if (!$res || $res->num_rows === 0) {
    $_SESSION['flash']      = '❌ Task not found or access denied.';
    $_SESSION['flash_type'] = 'danger';
    header("Location: dashboard.php");
    exit();
}

$task_title = $res->fetch_assoc()['title'];

// Delete
if ($conn->query("DELETE FROM tasks WHERE id = $id AND user_id = $user_id")) {
    $_SESSION['flash']      = '🗑️ Task "' . htmlspecialchars($task_title) . '" deleted successfully.';
    $_SESSION['flash_type'] = 'success';
} else {
    $_SESSION['flash']      = '❌ Failed to delete task: ' . $conn->error;
    $_SESSION['flash_type'] = 'danger';
}

header("Location: dashboard.php");
exit();
?>
