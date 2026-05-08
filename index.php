<?php
/**
 * SmartTask – Root Index
 * Redirects to dashboard if logged in, otherwise to login page.
 */

require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}
exit();
?>
