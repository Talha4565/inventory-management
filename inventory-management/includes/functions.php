<?php
// includes/functions.php

// This file will hold common utility functions.
// For now, it's a placeholder. Functions can be added as needed.

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function formatDate($dateString) {
     if (!$dateString || $dateString === '0000-00-00') {
        return 'N/A';
    }
    $date = new DateTime($dateString);
    return $date->format('M j, Y');
}

function formatDateTime($dateTimeString) {
     if (!$dateTimeString || $dateTimeString === '0000-00-00 00:00:00') {
        return 'N/A';
    }
    $datetime = new DateTime($dateTimeString);
    return $datetime->format('M j, Y g:i A');
}

// Function to check if the logged-in user has a specific role
function userHasRole($requiredRole) {
    return isset($_SESSION['roles']) && in_array($requiredRole, $_SESSION['roles']);
}


?>
\end{code}