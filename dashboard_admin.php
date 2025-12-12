<?php
require 'session_guard.php';
checkRole('Admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="glass-container" style="max-width: 600px;">
        <h2>Admin Dashboard</h2>
        <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong></p>
        
        <div class="alert alert-success">System Status: Operational</div>
        
        <div style="display: grid; gap: 15px;">
            <a href="admin_upload.php"><button>Upload New Users (Excel)</button></a>
            <!-- <button class="btn-secondary" style="opacity: 0.5;">Manage Roles (Coming Soon)</button> -->
        </div>

        <br><br>
        <a href="logout.php" style="color: #ff9999;">Logout</a>
    </div>
</body>
</html>