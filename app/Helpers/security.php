<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function escape($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function redirect($url) {
    header("Location: $url");
    exit();
}

// --- NEW: CSRF Protection ---
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    if (empty($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        die("Invalid CSRF token. Security violation.");
    }
}
?>