<?php
/**
 * SmartTask – Logout
 */

require_once 'config.php';

// Destroy session
session_unset();
session_destroy();

header("Location: login.php?logout=1");
exit();
?>
