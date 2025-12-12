<?php
require 'session_guard.php';
// No specific role check needed, just being logged in is enough (or checkRole('User'))
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="glass-container">
        <h2>My Dashboard</h2>
        <p>Hello, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>!</p>
        
        <div class="alert alert-success">You are successfully logged in.</div>
        <p>This is your starting point for the Account Management System.</p>
        
        <a href="logout.php"><button style="background: linear-gradient(90deg, #ff416c, #ff4b2b);">Logout</button></a>
    </div>
</body>
</html>