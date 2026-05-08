<?php
/**
 * SmartTask – Login Page
 */

require_once 'config.php';

// Already logged in → redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Collect URL messages
$error   = '';
$success = '';

if (isset($_GET['timeout'])) {
    $error = '⏰ Your session has expired. Please log in again.';
} elseif (isset($_GET['unauthorized'])) {
    $error = '🔒 Access denied. Please log in first.';
} elseif (isset($_GET['logout'])) {
    $success = '👋 You have been logged out successfully.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — SmartTask</title>
  <meta name="description" content="Sign in to SmartTask and manage your tasks efficiently.">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/login.css">
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
  <link  rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>

<!-- Page Loader -->
<div id="page-loader">
  <div class="loader-logo">
    <h1>⚡ SmartTask</h1>
    <p>Loading your workspace…</p>
    <div class="loader-bar"></div>
  </div>
</div>

<div class="login-page">
  <div class="grid-overlay"></div>

  <div class="login-card">

    <!-- Brand -->
    <div class="login-brand">
      <div class="brand-icon">⚡</div>
      <h1>Smart<span>Task</span></h1>
      <p>Task Management System</p>
    </div>

    <!-- Alerts -->
    <?php if ($error): ?>
      <div class="alert alert-danger" data-auto-dismiss="5000">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success" data-auto-dismiss="4000">
        <?= $success ?>
      </div>
    <?php endif; ?>

    <!-- Login Form -->
    <form id="login-form" method="POST" action="process_login.php" novalidate>

      <div class="form-group">
        <label class="form-label" for="username">Username</label>
        <div class="input-icon-wrap">
          <span class="icon">👤</span>
          <input
            type="text"
            id="username"
            name="username"
            class="form-control"
            placeholder="Enter your username"
            autocomplete="username"
            maxlength="100"
            value="<?= isset($_GET['u']) ? htmlspecialchars($_GET['u']) : '' ?>"
          >
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div class="input-icon-wrap">
          <span class="icon">🔑</span>
          <input
            type="password"
            id="password"
            name="password"
            class="form-control"
            placeholder="Enter your password"
            autocomplete="current-password"
            maxlength="100"
          >
          <span class="pwd-toggle" id="pwd-toggle" title="Show password">👁️</span>
        </div>
      </div>

      <button type="submit" id="login-btn" class="btn btn-green btn-lg btn-block" style="margin-top:8px;">
        🚀 Sign In to Dashboard
      </button>

    </form>

    <!-- Demo quick-fill button (credentials hidden) -->
    <div style="text-align:center;margin-top:20px;">
      <button type="button" class="btn btn-navy btn-sm" onclick="fillDemo()">
        ⚡ Quick Demo Login
      </button>
    </div>

    <!-- Footer -->
    <div class="login-footer">
      <p>SmartTask © <?= date('Y') ?> — Professional Task Management</p>
    </div>

  </div><!-- /login-card -->
</div><!-- /login-page -->

<script src="assets/js/login.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
