<?php
/**
 * SmartTask – Add Task
 */

require_once 'config.php';
requireLogin();

$user_id = (int)$_SESSION['user_id'];

$errors = [];
$old    = ['title' => '', 'description' => '', 'priority' => 'Medium', 'status' => 'Pending', 'deadline' => ''];

// ---- Handle POST ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']       ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority    = trim($_POST['priority']    ?? 'Medium');
    $status      = trim($_POST['status']      ?? 'Pending');
    $deadline    = trim($_POST['deadline']    ?? '');

    $old = compact('title', 'description', 'priority', 'status', 'deadline');

    // Validate
    if (empty($title))   $errors[] = 'Task title is required.';
    if (strlen($title) > 255) $errors[] = 'Title must be 255 characters or fewer.';

    $valid_priorities = ['Low', 'Medium', 'High'];
    $valid_statuses   = ['Pending', 'In Progress', 'Completed'];

    if (!in_array($priority, $valid_priorities)) $errors[] = 'Invalid priority selected.';
    if (!in_array($status,   $valid_statuses))   $errors[] = 'Invalid status selected.';

    if ($deadline && !strtotime($deadline)) $errors[] = 'Invalid deadline date.';

    // Insert
    if (empty($errors)) {
        $t  = $conn->real_escape_string($title);
        $d  = $conn->real_escape_string($description);
        $p  = $conn->real_escape_string($priority);
        $s  = $conn->real_escape_string($status);
        $dl = $deadline ? "'" . $conn->real_escape_string($deadline) . "'" : 'NULL';

        $sql = "INSERT INTO tasks (user_id, title, description, priority, status, deadline)
                VALUES ($user_id, '$t', '$d', '$p', '$s', $dl)";

        if ($conn->query($sql)) {
            $_SESSION['flash']      = '✅ Task "' . htmlspecialchars($title) . '" created successfully!';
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
  <title>Add Task — SmartTask</title>
  <meta name="description" content="Create a new task in SmartTask.">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/task-form.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
</head>
<body>

<!-- Page Loader -->
<div id="page-loader">
  <div class="loader-logo">
    <h1>⚡ SmartTask</h1>
    <p>Loading…</p>
    <div class="loader-bar"></div>
  </div>
</div>

<div class="task-form-page">
  <div class="task-form-wrap">

    <!-- Header -->
    <div class="task-form-header">
      <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
      <h1>
        <span class="icon">➕</span>
        Add New Task
      </h1>
    </div>

    <!-- Error Messages -->
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger" data-auto-dismiss="6000">
        <div>
          <?php foreach ($errors as $e): ?>
            <div>⚠️ <?= htmlspecialchars($e) ?></div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Form Card -->
    <div class="task-form-card">
      <form method="POST" id="task-add-form" novalidate>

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
              value="<?= htmlspecialchars($old['title']) ?>"
              required
            >
            <div class="char-counter"><span id="title-count"><?= strlen($old['title']) ?></span>/255</div>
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
            ><?= htmlspecialchars($old['description']) ?></textarea>
            <div class="char-counter"><span id="desc-count"><?= strlen($old['description']) ?></span>/2000</div>
          </div>

          <!-- Priority -->
          <div class="form-group">
            <label class="form-label">Priority</label>
            <div class="priority-selector">

              <div class="priority-option">
                <input type="radio" name="priority" id="prio-low" value="Low"
                  <?= $old['priority'] === 'Low' ? 'checked' : '' ?>>
                <label class="priority-label" for="prio-low">
                  <span class="prio-icon">🟢</span>
                  Low
                </label>
              </div>

              <div class="priority-option">
                <input type="radio" name="priority" id="prio-medium" value="Medium"
                  <?= $old['priority'] === 'Medium' ? 'checked' : '' ?>>
                <label class="priority-label" for="prio-medium">
                  <span class="prio-icon">🟡</span>
                  Medium
                </label>
              </div>

              <div class="priority-option">
                <input type="radio" name="priority" id="prio-high" value="High"
                  <?= $old['priority'] === 'High' ? 'checked' : '' ?>>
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
                    <?= $old['status'] === 'Pending' ? 'checked' : '' ?>>
                  <label class="status-label" for="status-pending">
                    <span class="status-icon">⏳</span>
                    Pending
                  </label>
                </div>

                <div class="status-option">
                  <input type="radio" name="status" id="status-progress" value="In Progress"
                    <?= $old['status'] === 'In Progress' ? 'checked' : '' ?>>
                  <label class="status-label" for="status-progress">
                    <span class="status-icon">🔄</span>
                    In Progress
                  </label>
                </div>

                <div class="status-option">
                  <input type="radio" name="status" id="status-done" value="Completed"
                    <?= $old['status'] === 'Completed' ? 'checked' : '' ?>>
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
                value="<?= htmlspecialchars($old['deadline']) ?>"
              >
            </div>

          </div><!-- /form-row -->

        </div><!-- /task-form-body -->

        <div class="task-form-footer">
          <a href="dashboard.php" class="btn btn-ghost">✖ Cancel</a>
          <button type="submit" class="btn btn-green" id="submit-btn">
            ✅ Create Task
          </button>
        </div>

      </form>
    </div><!-- /task-form-card -->

  </div><!-- /task-form-wrap -->
</div><!-- /task-form-page -->

<script src="assets/js/app.js"></script>
<script>
  // Submit loading state
  document.getElementById('task-add-form')?.addEventListener('submit', function() {
    const btn = document.getElementById('submit-btn');
    if (btn) {
      btn.innerHTML = '<span class="spinner"></span> Saving…';
      btn.disabled = true;
    }
  });
</script>
</body>
</html>
