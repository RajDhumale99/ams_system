<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['token'];
    $pass = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // 1. Double check passwords match
    if ($pass !== $confirm) {
        echo "<script>alert('Passwords do not match'); history.back();</script>";
        exit();
    }

    // 2. Hash
    $hash = password_hash($pass, PASSWORD_DEFAULT);

    try {
        // 3. Update DB: Set Hash, Active, and NULL token (so link can't be reused)
        $sql = "UPDATE users SET password_hash = ?, status = 'Active', activation_token = NULL WHERE activation_token = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$hash, $token]);

        if ($stmt->rowCount() > 0) {
            // Success! Send to login with a flag
            header("Location: login.php?activated=1");
            exit();
        } else {
            // Token might have been invalid or race condition
            echo "Error: Could not activate account. It might already be active.";
            echo "<br><a href='login.php'>Go to Login</a>";
        }
    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
}
?>