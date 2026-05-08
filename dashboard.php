<?php
/**
 * SmartTask – Dashboard
 * Main task management view with stats
 */

require_once 'config.php';
requireLogin();

$user_id  = (int)$_SESSION['user_id'];
$username = htmlspecialchars($_SESSION['username']);

// ---- Status filter ----
$allowed_filters = ['', 'Pending', 'In Progress', 'Completed'];
$filter = trim($_GET['filter'] ?? '');
if (!in_array($filter, $allowed_filters)) $filter = '';

// ---- Fetch stats ----
$stmt_stats = $conn->query("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'Pending')     AS pending,
        SUM(status = 'In Progress') AS in_progress,
        SUM(status = 'Completed')   AS completed
    FROM tasks
    WHERE user_id = $user_id
");
$stats = $stmt_stats->fetch_assoc();

$total       = (int)($stats['total']       ?? 0);
$pending     = (int)($stats['pending']     ?? 0);
$in_progress = (int)($stats['in_progress'] ?? 0);
$completed   = (int)($stats['completed']   ?? 0);

// ---- Fetch tasks ----
$where = "WHERE user_id = $user_id";
if ($filter !== '') {
    $fs = $conn->real_escape_string($filter);
    $where .= " AND status = '$fs'";
}

$tasks_result = $conn->query("
    SELECT * FROM tasks $where
    ORDER BY
        FIELD(priority,'High','Medium','Low'),
        deadline IS NULL,
        deadline ASC,
        created_at DESC
");

// ---- Flash message from session ----
$flash = '';
$flash_type = 'success';
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    $flash_type = $_SESSION['flash_type'] ?? 'success';
    unset($_SESSION['flash'], $_SESSION['flash_type']);
}

// ---- Welcome message ----
$show_welcome = isset($_GET['welcome']);

// Deadline helpers
function deadlineClass($deadline) {
    if (!$deadline) return '';
    $diff = (strtotime($deadline) - time()) / 86400;
    if ($diff < 0) return 'deadline-overdue';
    if ($diff < 3) return 'deadline-soon';
    return '';
}

function deadlineText($deadline) {
    if (!$deadline) return '—';
    $dt  = new DateTime($deadline);
    $now = new DateTime();
    $diff = $now->diff($dt);
    if ($dt < $now)      return '⚠️ Overdue (' . date('M j', strtotime($deadline)) . ')';
    if ($diff->days == 0) return '🔴 Due today';
    if ($diff->days == 1) return '🟠 Due tomorrow';
    return '📅 ' . date('M j, Y', strtotime($deadline));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — SmartTask</title>
  <meta name="description" content="Manage all your tasks from the SmartTask dashboard.">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/dashboard.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
  <link  rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>

<!-- Page Loader -->
<div id="page-loader">
  <div class="loader-logo">
    <h1>⚡ SmartTask</h1>
    <p>Loading dashboard…</p>
    <div class="loader-bar"></div>
  </div>
</div>

<div class="dashboard-layout">

  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
      <div class="brand-wrap">
        <div class="brand-icon">⚡</div>
        <div class="brand-text">
          <h2>Smart<span>Task</span></h2>
          <p>Task Manager</p>
        </div>
      </div>
    </div>

    <nav class="sidebar-nav">

      <div class="nav-section-label">Main</div>

      <a href="dashboard.php" id="nav-all"
         class="nav-item <?= $filter === '' ? 'active' : '' ?>">
        <span class="nav-icon">🏠</span>
        <span>Dashboard</span>
        <span class="nav-badge"><?= $total ?></span>
      </a>

      <div class="nav-section-label">Tasks</div>

      <a href="dashboard.php?filter=Pending" id="nav-pending"
         class="nav-item <?= $filter === 'Pending' ? 'active' : '' ?>">
        <span class="nav-icon">⏳</span>
        <span>Pending</span>
        <span class="nav-badge"><?= $pending ?></span>
      </a>

      <a href="dashboard.php?filter=In+Progress" id="nav-progress"
         class="nav-item <?= $filter === 'In Progress' ? 'active' : '' ?>">
        <span class="nav-icon">🔄</span>
        <span>In Progress</span>
        <span class="nav-badge"><?= $in_progress ?></span>
      </a>

      <a href="dashboard.php?filter=Completed" id="nav-completed"
         class="nav-item <?= $filter === 'Completed' ? 'active' : '' ?>">
        <span class="nav-icon">✅</span>
        <span>Completed</span>
        <span class="nav-badge"><?= $completed ?></span>
      </a>

      <div class="nav-section-label">Actions</div>

      <a href="add_task.php" class="nav-item">
        <span class="nav-icon">➕</span>
        <span>Add New Task</span>
      </a>

    </nav>

    <!-- Sidebar user -->
    <div class="sidebar-user">
      <div class="user-avatar">👤</div>
      <div class="user-info">
        <div class="user-name"><?= $username ?></div>
        <div class="user-role">● Online</div>
      </div>
      <a href="logout.php" class="logout-btn" title="Logout">🚪 <span class="logout-label">Log Out</span></a>
    </div>

  </aside>
  <div class="sidebar-overlay" id="sidebar-overlay"></div>

  <!-- ===== MAIN CONTENT ===== -->
  <main class="main-content">

    <!-- Topbar -->
    <header class="topbar">
      <button class="hamburger" id="hamburger-btn" aria-label="Open menu">☰</button>

      <div class="topbar-title">
        <h1>
          <?php
            if ($filter === '') echo 'All Tasks';
            elseif ($filter === 'Pending') echo '⏳ Pending Tasks';
            elseif ($filter === 'In Progress') echo '🔄 In Progress';
            else echo '✅ Completed Tasks';
          ?>
        </h1>
        <p>Welcome back, <strong><?= $username ?></strong> — <?= date('l, F j, Y') ?></p>
      </div>

      <!-- AJAX Search -->
      <div class="topbar-search">
        <span class="search-icon">🔍</span>
        <input
          type="text"
          id="task-search"
          placeholder="Search tasks…"
          autocomplete="off"
          aria-label="Search tasks"
        >
        <div id="search-results"></div>
      </div>

      <a href="add_task.php" class="btn btn-green hide-mobile">
        ➕ New Task
      </a>
    </header>

    <div class="page-body">

      <!-- Welcome Banner -->
      <?php if ($show_welcome): ?>
      <div class="alert alert-success" data-auto-dismiss="5000">
        🎉 Welcome back, <strong><?= $username ?></strong>! Ready to conquer your tasks today?
      </div>
      <?php endif; ?>

      <!-- Flash Message -->
      <?php if ($flash): ?>
      <div class="alert alert-<?= $flash_type === 'success' ? 'success' : 'danger' ?>" data-auto-dismiss="4000">
        <?= htmlspecialchars($flash) ?>
      </div>
      <?php endif; ?>

      <!-- ===== STATS GRID ===== -->
      <div class="stats-grid">
        <div class="stat-card total">
          <div class="stat-card-inner">
            <div class="stat-info">
              <div class="stat-label">Total Tasks</div>
              <div class="stat-value" data-target="<?= $total ?>"><?= $total ?></div>
            </div>
            <div class="stat-icon">📋</div>
          </div>
          <div class="stat-footer">
            📊 All your tasks combined
          </div>
        </div>

        <div class="stat-card pending">
          <div class="stat-card-inner">
            <div class="stat-info">
              <div class="stat-label">Pending</div>
              <div class="stat-value" data-target="<?= $pending ?>"><?= $pending ?></div>
            </div>
            <div class="stat-icon">⏳</div>
          </div>
          <div class="stat-footer">
            ⚡ Awaiting your attention
          </div>
        </div>

        <div class="stat-card progress">
          <div class="stat-card-inner">
            <div class="stat-info">
              <div class="stat-label">In Progress</div>
              <div class="stat-value" data-target="<?= $in_progress ?>"><?= $in_progress ?></div>
            </div>
            <div class="stat-icon">🔄</div>
          </div>
          <div class="stat-footer">
            🚀 Currently being worked on
          </div>
        </div>

        <div class="stat-card done">
          <div class="stat-card-inner">
            <div class="stat-info">
              <div class="stat-label">Completed</div>
              <div class="stat-value" data-target="<?= $completed ?>"><?= $completed ?></div>
            </div>
            <div class="stat-icon">✅</div>
          </div>
          <div class="stat-footer">
            🎯 Tasks finished successfully
          </div>
        </div>
      </div><!-- /stats-grid -->

      <!-- ===== TASK LIST ===== -->
      <div class="section-header">
        <div class="section-title">
          Task List
          <span id="task-count">(<?= $tasks_result->num_rows ?> tasks)</span>
        </div>
        <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
          <!-- Filter pills -->
          <div class="filter-pills">
            <a href="dashboard.php"
               class="filter-pill <?= $filter === '' ? 'active' : '' ?>">All</a>
            <a href="dashboard.php?filter=Pending"
               class="filter-pill <?= $filter === 'Pending' ? 'active' : '' ?>">Pending</a>
            <a href="dashboard.php?filter=In+Progress"
               class="filter-pill <?= $filter === 'In Progress' ? 'active' : '' ?>">In Progress</a>
            <a href="dashboard.php?filter=Completed"
               class="filter-pill <?= $filter === 'Completed' ? 'active' : '' ?>">Completed</a>
          </div>
          <a href="add_task.php" class="btn btn-green btn-sm">➕ Add Task</a>
        </div>
      </div>

      <?php if ($tasks_result->num_rows === 0): ?>
        <div class="task-table-wrap">
          <div class="empty-state">
            <div class="empty-icon">📭</div>
            <h3>No tasks found</h3>
            <p>
              <?= $filter ? "No <strong>$filter</strong> tasks yet." : "You haven't added any tasks yet." ?>
            </p>
            <a href="add_task.php" class="btn btn-green" style="margin-top:20px;">
              ➕ Create your first task
            </a>
          </div>
        </div>
      <?php else: ?>
      <div class="task-table-wrap">
        <table class="task-table" id="task-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Task</th>
              <th>Priority</th>
              <th>Status</th>
              <th>Deadline</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php $i = 1; while ($task = $tasks_result->fetch_assoc()): ?>
            <tr>
              <td style="color:var(--gray-400);font-size:13px;"><?= $i++ ?></td>

              <td class="task-title-cell">
                <div class="task-name"><?= htmlspecialchars($task['title']) ?></div>
                <?php if ($task['description']): ?>
                  <div class="task-desc"><?= htmlspecialchars($task['description']) ?></div>
                <?php endif; ?>
              </td>

              <td>
                <?php
                  $prio_map = ['Low' => 'low', 'Medium' => 'medium', 'High' => 'high'];
                  $pc = $prio_map[$task['priority']] ?? 'medium';
                  $prio_icons = ['Low' => '🟢', 'Medium' => '🟡', 'High' => '🔴'];
                ?>
                <span class="badge badge-<?= $pc ?>">
                  <?= $prio_icons[$task['priority']] ?? '' ?> <?= $task['priority'] ?>
                </span>
              </td>

              <td>
                <?php
                  $status_map = ['Pending' => 'pending', 'In Progress' => 'progress', 'Completed' => 'completed'];
                  $sc = $status_map[$task['status']] ?? 'pending';
                ?>
                <select
                  onchange="quickStatus(<?= $task['id'] ?>, this.value)"
                  class="badge badge-<?= $sc ?>"
                  style="border:none;cursor:pointer;font-family:inherit;background:transparent;"
                  title="Change status"
                >
                  <option value="Pending"     <?= $task['status'] === 'Pending'     ? 'selected' : '' ?>>⏳ Pending</option>
                  <option value="In Progress" <?= $task['status'] === 'In Progress' ? 'selected' : '' ?>>🔄 In Progress</option>
                  <option value="Completed"   <?= $task['status'] === 'Completed'   ? 'selected' : '' ?>>✅ Completed</option>
                </select>
              </td>

              <td class="<?= deadlineClass($task['deadline']) ?>">
                <?= deadlineText($task['deadline']) ?>
              </td>

              <td>
                <div class="task-actions">
                  <a href="edit_task.php?id=<?= $task['id'] ?>"
                     class="btn btn-blue btn-sm" title="Edit task">✏️ Edit</a>
                  <button
                    onclick="confirmDelete(<?= $task['id'] ?>, <?= htmlspecialchars(json_encode($task['title']), ENT_QUOTES) ?>)"
                    class="btn btn-red btn-sm" title="Delete task">🗑️</button>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div><!-- /task-table-wrap -->
      <?php endif; ?>

    </div><!-- /page-body -->
  </main>

</div><!-- /dashboard-layout -->

<script src="assets/js/app.js"></script>

<?php if ($show_welcome): ?>
<script>
  // Welcome toast via SweetAlert
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof Swal !== 'undefined') {
      Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        background: 'rgba(46,204,113,0.15)',
        color: '#2ecc71',
      }).fire({
        icon: 'success',
        title: 'Logged in successfully!'
      });
    }
  });
</script>
<?php endif; ?>

</body>
</html>
