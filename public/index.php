<?php
require_once '../app/Helpers/security.php';

// Load the homepage directly. 
// This ensures that index.php ALWAYS shows the homepage, regardless of login status.
require_once '../app/Views/home.php';
?>