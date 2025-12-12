<?php
require 'config.php';

$token = $_GET['token'] ?? '';
$valid = false;
$username = '';
$already_active = false;

if ($token) {
    // 1. Check if token is valid and Pending
    $stmt = $pdo->prepare("SELECT org_username, status FROM users WHERE activation_token = ?");
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    
    if ($user) {
        if ($user['status'] === 'Pending') {
            $valid = true;
            $username = $user['org_username'];
        } elseif ($user['status'] === 'Active') {
            // User already activated this account!
            $already_active = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set Password | AMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="glass-container">
        <?php if ($valid): ?>
            <!-- SCENARIO 1: Valid New User -->
            <h2>Activate Account</h2>
            <p>Welcome! Your username is <br><strong style="color: #00c3ff; font-size: 1.2rem;"><?php echo htmlspecialchars($username); ?></strong></p>
            
            <form action="save_password.php" method="POST">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                
                <label>Create Password</label>
                <input type="password" name="password" placeholder="New Password" required>
                
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Repeat Password" required>
                
                <button type="submit">Activate & Login</button>
            </form>

        <?php elseif ($already_active): ?>
            <!-- SCENARIO 2: Link clicked again after activation -->
            <h2 style="color: #4ade80;">Already Active!</h2>
            <p>This account has already been set up.</p>
            <p>You can simply login now.</p>
            <a href="login.php"><button>Go to Login</button></a>

        <?php else: ?>
            <!-- SCENARIO 3: Invalid/Garbage Token -->
            <h2 style="color: #ff4d4d;">Invalid Link</h2>
            <p>This activation link is invalid or has expired.</p>
            <a href="login.php"><button class="btn-secondary">Go to Login</button></a>
        <?php endif; ?>
    </div>
</body>
</html>