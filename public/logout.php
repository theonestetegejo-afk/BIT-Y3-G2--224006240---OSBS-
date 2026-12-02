<?php
// public/logout.php
require_once '../app/Helpers/security.php';

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to the HOMEPAGE instead of login
redirect('index.php');
?>