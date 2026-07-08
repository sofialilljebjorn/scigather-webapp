<?php
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Regenerate session ID
session_start();
session_regenerate_id();

// Redirect to the homepage
header("Location: homepage.php");
exit();
?>