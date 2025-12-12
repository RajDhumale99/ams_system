<?php
// session_start();
// Uncomment this lock later when you have an admin account

// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
//     header("Location: login.php");
//     exit();
// }
require 'session_guard.php'; // Starts session and checks login
checkRole('Admin'); // Kick out if not Admin
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload HR Master Sheet | AMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="glass-container">
        <h2>Upload HR Master Sheet</h2>
        <p>Upload the standard HR Excel sheet.<br>
        <small>Supported formats: .xlsx, .xls, .csv</small></p>
        
        <form action="process_upload.php" method="POST" enctype="multipart/form-data">
            <label for="file">Select Excel File</label>
            <!-- Updated accept attribute to allow Excel files -->
            <input type="file" name="hr_file" id="file" 
                   accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required>
            
            <button type="submit" name="upload">Process & Invite Users</button>
        </form>
        
        <div style="margin-top: 20px;">
            <a href="login.php">← Back to Login</a>
        </div>
    </div>
</body>
</html>