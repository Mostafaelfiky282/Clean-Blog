<?php
// Start session
session_start();

// Destroy session
session_destroy();

// Redirect to login page or home page
header("location:index.php?page=home");
exit();
?>