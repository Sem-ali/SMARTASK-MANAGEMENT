<?php
/**
 * SmartTask – Database Setup Helper
 * Run this file ONCE via browser: http://localhost/SMARTASK-MANAGEMENT/setup.php
 * Then DELETE or rename this file for security.
 */

// Direct DB connection (no require config.php to avoid session issues)
$host = 'localhost';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die('<p style="color:red;font-family:sans-serif;padding:20px;">❌ Cannot connect to MySQL: ' . $conn->connect_error . '</p>');
}

$sql_file = __DIR__ . '/database/smarttask.sql';
if (!file_exists($sql_file)) {
    die('<p style="color:red;font-family:sans-serif;padding:20px;">❌ SQL file not found: database/smarttask.sql</p>');
}

$sql_content = file_get_contents($sql_file);

// Execute multi-query
$conn->multi_query($sql_content);

// Drain all results
$errors = [];
do {
    if ($result = $conn->store_result()) {
        $result->free();
    }
    if ($conn->error) {
        $errors[] = $conn->error;
    }
} while ($conn->next_result());

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Setup — SmartTask</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #0a0e1a;
      color: #fff;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .card {
      background: #141d35;
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 16px;
      padding: 40px;
      max-width: 540px;
      width: 100%;
      text-align: center;
    }
    .icon { font-size: 52px; margin-bottom: 16px; }
    h1    { font-size: 24px; margin-bottom: 12px; }
    p     { color: #8892b0; font-size: 14px; line-height: 1.7; }
    .btn  {
      display: inline-block;
      margin-top: 24px;
      padding: 13px 32px;
      background: linear-gradient(135deg, #2ecc71, #27ae60);
      color: #fff;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 700;
      font-size: 15px;
      box-shadow: 0 6px 20px rgba(46,204,113,0.3);
    }
    .errors { text-align: left; margin-top: 16px; }
    .err-item {
      background: rgba(231,76,60,0.1);
      border: 1px solid rgba(231,76,60,0.3);
      border-radius: 6px;
      padding: 8px 12px;
      font-size: 12px;
      color: #e74c3c;
      margin-bottom: 6px;
    }
    .notice {
      margin-top: 20px;
      padding: 12px;
      background: rgba(243,156,18,0.1);
      border: 1px solid rgba(243,156,18,0.3);
      border-radius: 8px;
      font-size: 13px;
      color: #f39c12;
    }
    .creds {
      margin-top: 20px;
      padding: 16px;
      background: rgba(46,204,113,0.08);
      border: 1px solid rgba(46,204,113,0.25);
      border-radius: 8px;
      font-size: 14px;
      color: #cdd6f4;
    }
    .creds strong { color: #2ecc71; }
  </style>
</head>
<body>
<div class="card">

  <?php if (empty($errors)): ?>
    <div class="icon">🎉</div>
    <h1>Database Installed!</h1>
    <p>The <strong>smarttask_db</strong> database has been created and seeded with sample data.</p>

    <div class="creds">
      <p>🧑‍💼 Login Username: <strong>admin</strong></p>
      <p style="margin-top:8px;">🔑 Login Password: <strong>123456</strong></p>
    </div>

    <div class="notice">
      ⚠️ <strong>Security:</strong> Please delete or rename <code>setup.php</code> after setup is complete.
    </div>

    <a href="login.php" class="btn">🚀 Go to Login</a>

  <?php else: ?>
    <div class="icon">⚠️</div>
    <h1>Setup Warnings</h1>
    <p>The database was processed but some statements produced warnings (these may be harmless if the database already exists):</p>

    <div class="errors">
      <?php foreach ($errors as $err): ?>
        <div class="err-item"><?= htmlspecialchars($err) ?></div>
      <?php endforeach; ?>
    </div>

    <div class="creds">
      <p>🧑‍💼 Username: <strong>admin</strong></p>
      <p style="margin-top:8px;">🔑 Password: <strong>123456</strong></p>
    </div>

    <a href="login.php" class="btn">🚀 Try Logging In</a>
  <?php endif; ?>

</div>
</body>
</html>
