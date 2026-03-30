<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure db connection is available if we need to check admin status
// but primarily this file is just to block access
function require_login() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

function redirect_if_logged_in() {
    if (isset($_SESSION['admin_id'])) {
        header('Location: index.php');
        exit;
    }
}
