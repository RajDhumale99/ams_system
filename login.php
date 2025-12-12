<?php session_start(); ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | AMS</title>
    <link rel="stylesheet" href="style.css">
    <style>
        html, body { height: 100%; margin: 0; padding: 0; overflow-x: hidden; }
        body { background: linear-gradient(135deg, #0A2A88, #1E78FF, #2D1E80); display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body>
    <div class="glass-container">
        <h2>Securely</h2>
        <p>Access AMS — guiding new joiners step-by-step.</p>

        <?php if(isset($_GET['activated'])): ?>
            <div class="alert alert-success">Account activated! Please login.</div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <!-- Form Action: Explicit .php -->
        <form action="auth.php" method="POST">
            <input type="text" name="username" placeholder="Org Username" required>
            <input type="password" name="password" placeholder="Password" required>
            
            <button type="submit">Login</button>
        </form>
        
        <!-- <a href="admin_upload.php" style="opacity: 0.6; font-size: 0.8rem;">Admin Access</a> -->
        <br>
        <a href="index.php" style="opacity: 0.6; font-size: 0.8rem; margin-top: 10px; display:inline-block;">Back to Home</a>
    </div>
</body>
</html>