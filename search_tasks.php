<?php
/**
 * SmartTask – AJAX Live Search Endpoint
 * Returns JSON array of matching tasks for the logged-in user
 */

require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

$user_id = (int)$_SESSION['user_id'];
$q       = trim($_GET['q'] ?? '');

if (strlen($q) < 1) {
    echo json_encode([]);
    exit();
}

// Limit to 10 results; search title and description
$q_safe = '%' . $conn->real_escape_string($q) . '%';

$sql = "SELECT id, title, description, priority, status, deadline
        FROM tasks
        WHERE user_id = $user_id
          AND (title LIKE '$q_safe' OR description LIKE '$q_safe')
        ORDER BY
            FIELD(priority,'High','Medium','Low'),
            deadline IS NULL,
            deadline ASC
        LIMIT 10";

$result = $conn->query($sql);

$tasks = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Format deadline for display
        $row['deadline'] = $row['deadline']
            ? date('M j, Y', strtotime($row['deadline']))
            : null;
        $tasks[] = $row;
    }
}

echo json_encode($tasks);
exit();
?>
