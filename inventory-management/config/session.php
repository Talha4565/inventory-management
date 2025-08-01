<?php
// config/session.php

session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /inventory-management/index.php');
        exit();
    }
}

function hasRole($role) {
    return isset($_SESSION['roles']) && in_array($role, $_SESSION['roles']);
}

function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        // Instead of dying, redirect to a forbidden page or dashboard
        // header('HTTP/1.0 403 Forbidden');
        // die('Access denied');
         header('Location: /inventory-management/pages/dashboard.php'); // Or a specific forbidden page
         exit();
    }
}

// Helper function to get user ID
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Helper function to get username
function getUsername() {
    return $_SESSION['username'] ?? null;
}

?>
\end{code}