<?php
// api/auth/logout.php
session_start();
session_destroy();

// Redirect to login page
header('Location: /inventory-management/index.php');
exit();
?>