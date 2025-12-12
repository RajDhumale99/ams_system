<?php
session_start();

// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to login page (clean URL)
    header("Location: login.php");
    exit();
}

// 2. Prevent Session Fixation Attacks
if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}

// Helper function to check role access
function checkRole($required_role) {
    if ($_SESSION['role'] !== $required_role) {
        // If user tries to access Admin page but is just a User
        header("Location: login.php"); 
        exit();
    }
}
?>