<?php
/**
 * SmartTask – Edit Task
 */

require_once 'config.php';
requireLogin();

$user_id = (int)$_SESSION['user_id'];

// ---- Load task ----
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: dashboard.php");
    exit();
}

$res = $conn->query("SELECT * FROM tasks WHERE id = $id AND user_id = $user_id LIMIT 1");
if (!$res || $res->num_rows === 0) {
    $_SESSION['flash']      = '❌ Task not found or access denied.';
    $_SESSION['flash_type'] = 'danger';
    header("Location: dashboard.php");
    exit();
}

$task   = $res->fetch_assoc();
$errors = [];

// ---- Handle POST ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']       ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority    = trim($_POST['priority']    ?? 'Medium');
    $status      = trim($_POST['status']      ?? 'Pending');
    $deadline    = trim($_POST['deadline']    ?? '');

    // Overwrite for re-display on error
    $task['title']       = $title;
    $task['description'] = $description;
    $task['priority']    = $priority;
    $task['status']      = $status;
    $task['deadline']    = $deadline;

    // Validate
    if (empty($title))        $errors[] = 'Task title is required.';
    if (strlen($title) > 255) $errors[] = 'Title must be 255 characters or fewer.';

    $valid_priorities = ['Low', 'Medium', 'High'];
    $valid_statuses   = ['Pending', 'In Progress', 'Completed'];

    if (!in_array($priority, $valid_priorities)) $errors[] = 'Invalid priority.';
    if (!in_array($status,   $valid_statuses))   $errors[] = 'Invalid status.';
    if ($deadline && !strtotime($deadline))       $errors[] = 'Invalid deadline date.';

    // Update
    if (empty($errors)) {
        $t  = $conn->real_escape_string($title);
        $d  = $conn->real_escape_string($description);
        $p  = $conn->real_escape_string($priority);
        $s  = $conn->real_escape_string($status);
        $dl = $deadline ? "'" . $conn->real_escape_string($deadline) . "'" : 'NULL';

        $sql = "UPDATE tasks
                SET title='$t', description='$d', priority='$p', status='$s', deadline=$dl
                WHERE id=$id AND user_id=$user_id";

        if ($conn->query($sql)) {
            $_SESSION['flash']      = '✅ Task "' . htmlspecialchars($title) . '" updated successfully!';
            $_SESSION['flash_type'] = 'success';
            header("Location: dashboard.php");
            exit();
        } else {
            $errors[] = 'Database error: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Task — SmartTask</title>
  <meta name="description" content="Edit and update your task details.">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/task-form.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
</head>
<body>

<!-- Page Loader -->
<div id="page-loader">
  <div class="loader-logo">
    <h1>⚡ SmartTask</h1>
    <p>Loading task…</p>
    <div class="loader-bar"></div>
  </div>
</div>

<div class="task-form-page">
  <div class="task-form-wrap">

    <!-- Header -->
    <div class="task-form-header">
      <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
      <h1>
        <span class="icon">✏️</span>
        Edit Task
      </h1>
    </div>

    <!-- Error Messages -->
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger" data-auto-dismiss="6000">
        <?php foreach ($errors as $e): ?>
          <div>⚠️ <?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Task meta info -->
    <div style="background:rgba(255,255,255,0.04);border:1px solid var(--glass-border);border-radius:var(--radius-sm);padding:12px 16px;margin-bottom:24px;font-size:13px;color:var(--gray-400);display:flex;gap:20px;flex-wrap:wrap;">
      <span>🆔 Task ID: <strong style="color:var(--white)">#<?= $task['id'] ?></strong></span>
      <span>📅 Created: <strong style="color:var(--white)"><?= date('M j, Y', strtotime($task['created_at'])) ?></strong></span>
    </div>

    <!-- Form Card -->
    <div class="task-form-card">
      <form method="POST" id="task-edit-form" novalidate>

        <div class="task-form-body">

          <!-- Title -->
          <div class="form-group">
            <label class="form-label" for="task-title">Task Title <span style="color:var(--red-400)">*</span></label>
            <input
              type="text"
              id="task-title"
              name="title"
              class="form-control"
              placeholder="e.g. Design homepage wireframes"
              maxlength="255"
              value="<?= htmlspecialchars($task['title']) ?>"
              required
            >
            <div class="char-counter"><span id="title-count"><?= strlen($task['title']) ?></span>/255</div>
          </div>

          <!-- Description -->
          <div class="form-group">
            <label class="form-label" for="task-desc">Description</label>
            <textarea
              id="task-desc"
              name="description"
              class="form-control"
              placeholder="Describe what needs to be done…"
              maxlength="2000"
              rows="4"
            ><?= htmlspecialchars($task['description'] ?? '') ?></textarea>
            <div class="char-counter"><span id="desc-count"><?= strlen($task['description'] ?? '') ?></span>/2000</div>
          </div>

          <!-- Priority -->
          <div class="form-group">
            <label class="form-label">Priority</label>
            <div class="priority-selector">

              <div class="priority-option">
                <input type="radio" name="priority" id="prio-low" value="Low"
                  <?= $task['priority'] === 'Low' ? 'checked' : '' ?>>
                <label class="priority-label" for="prio-low">
                  <span class="prio-icon">🟢</span>
                  Low
                </label>
              </div>

              <div class="priority-option">
                <input type="radio" name="priority" id="prio-medium" value="Medium"
                  <?= $task['priority'] === 'Medium' ? 'checked' : '' ?>>
                <label class="priority-label" for="prio-medium">
                  <span class="prio-icon">🟡</span>
                  Medium
                </label>
              </div>

              <div class="priority-option">
                <input type="radio" name="priority" id="prio-high" value="High"
                  <?= $task['priority'] === 'High' ? 'checked' : '' ?>>
                <label class="priority-label" for="prio-high">
                  <span class="prio-icon">🔴</span>
                  High
                </label>
              </div>

            </div>
          </div>

          <!-- Status + Deadline row -->
          <div class="form-row">

            <!-- Status -->
            <div class="form-group">
              <label class="form-label">Status</label>
              <div class="status-selector">

                <div class="status-option">
                  <input type="radio" name="status" id="status-pending" value="Pending"
                    <?= $task['status'] === 'Pending' ? 'checked' : '' ?>>
                  <label class="status-label" for="status-pending">
                    <span class="status-icon">⏳</span>
                    Pending
                  </label>
                </div>

                <div class="status-option">
                  <input type="radio" name="status" id="status-progress" value="In Progress"
                    <?= $task['status'] === 'In Progress' ? 'checked' : '' ?>>
                  <label class="status-label" for="status-progress">
                    <span class="status-icon">🔄</span>
                    In Progress
                  </label>
                </div>

                <div class="status-option">
                  <input type="radio" name="status" id="status-done" value="Completed"
                    <?= $task['status'] === 'Completed' ? 'checked' : '' ?>>
                  <label class="status-label" for="status-done">
                    <span class="status-icon">✅</span>
                    Done
                  </label>
                </div>

              </div>
            </div>

            <!-- Deadline -->
            <div class="form-group">
              <label class="form-label" for="task-deadline">Deadline</label>
              <input
                type="date"
                id="task-deadline"
                name="deadline"
                class="form-control"
                value="<?= htmlspecialchars($task['deadline'] ?? '') ?>"
              >
            </div>

          </div><!-- /form-row -->

        </div><!-- /task-form-body -->

        <div class="task-form-footer">
          <button
            type="button"
            class="btn btn-red btn-sm"
            onclick="confirmDelete(<?= $task['id'] ?>, <?= htmlspecialchars(json_encode($task['title']), ENT_QUOTES) ?>)"
            style="margin-right:auto;"
          >
            🗑️ Delete Task
          </button>
          <a href="dashboard.php" class="btn btn-ghost">✖ Cancel</a>
          <button type="submit" class="btn btn-green" id="submit-btn">
            💾 Save Changes
          </button>
        </div>

      </form>
    </div><!-- /task-form-card -->

  </div>
</div>

<script src="assets/js/app.js"></script>
<script>
  document.getElementById('task-edit-form')?.addEventListener('submit', function() {
    const btn = document.getElementById('submit-btn');
    if (btn) { btn.innerHTML = '<span class="spinner"></span> Saving…'; btn.disabled = true; }
  });
</script>
</body>
</html>
