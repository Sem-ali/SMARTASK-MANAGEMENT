<?php
/**
 * SmartTask – Update Task Status
 * Supports both AJAX (POST with ajax=1) and regular form POST
 */

require_once 'config.php';
requireLogin();

$user_id = (int)$_SESSION['user_id'];

$is_ajax = isset($_POST['ajax']) && $_POST['ajax'] == '1';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    } else {
        header("Location: dashboard.php");
    }
    exit();
}

$id     = (int)($_POST['id'] ?? 0);
$status = trim($_POST['status'] ?? '');

$valid_statuses = ['Pending', 'In Progress', 'Completed'];

if ($id <= 0 || !in_array($status, $valid_statuses)) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
    } else {
        $_SESSION['flash']      = '❌ Invalid status update request.';
        $_SESSION['flash_type'] = 'danger';
        header("Location: dashboard.php");
    }
    exit();
}

// Verify ownership
$check = $conn->query("SELECT id FROM tasks WHERE id = $id AND user_id = $user_id LIMIT 1");
if (!$check || $check->num_rows === 0) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Task not found']);
    } else {
        $_SESSION['flash']      = '❌ Task not found or access denied.';
        $_SESSION['flash_type'] = 'danger';
        header("Location: dashboard.php");
    }
    exit();
}

$s = $conn->real_escape_string($status);
$ok = $conn->query("UPDATE tasks SET status = '$s' WHERE id = $id AND user_id = $user_id");

if ($is_ajax) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => (bool)$ok,
        'message' => $ok ? 'Status updated' : $conn->error,
        'status'  => $status
    ]);
} else {
    if ($ok) {
        $_SESSION['flash']      = '✅ Task status updated to "' . htmlspecialchars($status) . '".';
        $_SESSION['flash_type'] = 'success';
    } else {
        $_SESSION['flash']      = '❌ Failed to update status: ' . $conn->error;
        $_SESSION['flash_type'] = 'danger';
    }
    header("Location: dashboard.php");
}
exit();
?>
