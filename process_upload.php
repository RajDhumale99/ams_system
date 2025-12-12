<?php
// 1. SECURITY: Block unauthorized access
require 'session_guard.php';
checkRole('Admin');

require 'config.php';
require 'vendor/autoload.php'; // Required for Excel Library

use PhpOffice\PhpSpreadsheet\IOFactory;

// --- Helper: Generate Unique Username ---
function generateUniqueUsername($pdo, $fname, $lname) {
    // Sanitize inputs (remove non-letters)
    $fnameClean = preg_replace("/[^a-zA-Z]/", "", $fname);
    $lnameClean = preg_replace("/[^a-zA-Z]/", "", $lname);
    
    // Base format: jdoe (First Initial + Lastname)
    $base = strtolower(substr($fnameClean, 0, 1) . $lnameClean);
    $domain = "@baskethunt.in";
    
    $candidate = $base . $domain;
    $count = 0;
    
    // Check for duplicates
    while (true) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE org_username = ?");
        $stmt->execute([$candidate]);
        if ($stmt->fetchColumn() == 0) return $candidate; // Unique!
        
        // If taken, try jdoe01, jdoe02...
        $count++;
        $candidate = $base . str_pad($count, 2, '0', STR_PAD_LEFT) . $domain;
    }
}

// --- Main Logic ---
// ERROR FIX 1: Changed 'csv_file' to 'hr_file' to match your HTML form
if (isset($_POST['upload']) && isset($_FILES['hr_file'])) {
    
    $inputFileName = $_FILES['hr_file']['tmp_name'];

    try {
        // ERROR FIX 2: Use IOFactory to load Excel OR CSV automatically
        $spreadsheet = IOFactory::load($inputFileName);
        $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        // Visuals
        echo '<link rel="stylesheet" href="style.css">';
        echo '<body style="display:block; padding: 40px; background: #f4f7f6;">';
        echo '<div class="glass-container" style="max-width:800px; margin: 0 auto; color: white; background: #1e293b;">';
        echo '<h2>Processing Results</h2>';

        $rowCount = 0;
        foreach ($sheetData as $row) {
            $rowCount++;
            if ($rowCount == 1) continue; // Skip Header Row

            // Ensure Columns A (Firstname) and C (Email) exist
            if (empty($row['A']) || empty($row['C'])) continue;

            $firstname = trim($row['A']);
            $lastname  = trim($row['B']);
            $email     = trim($row['C']);
            $role      = trim($row['D']);

            // Generate Username & Token
            $username = generateUniqueUsername($pdo, $firstname, $lastname);
            $token = bin2hex(random_bytes(32));

            try {
                // Insert into Database
                $sql = "INSERT INTO users (firstname, lastname, personal_email, org_username, role, activation_token) 
                        VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$firstname, $lastname, $email, $username, $role, $token]);
                
                $link = "http://localhost/ams_system/set_password.php?token=" . $token;

                // Success Message
                echo "<div style='background:rgba(255,255,255,0.1); padding:15px; margin-bottom:10px; border-radius:8px; border-left:4px solid #4ade80;'>";
                echo "<strong style='color:#4ade80'>✔ Created:</strong> $firstname $lastname<br>";
                echo "Username: <strong>$username</strong><br>";
                echo "Link: <a href='$link' target='_blank' style='color:#60a5fa'>$link</a>";
                echo "</div>";

            } catch (PDOException $e) {
                // Error Message (e.g., Duplicate)
                echo "<div style='background:rgba(255,0,0,0.1); padding:15px; margin-bottom:10px; border-radius:8px; border-left:4px solid #f87171;'>";
                echo "<strong style='color:#f87171'>✘ Skipped:</strong> $firstname $lastname<br>";
                echo "Reason: User likely already exists.";
                echo "</div>";
            }
        }
        
        echo '<br><a href="admin_upload.php"><button>Upload Another Batch</button></a>';
        echo '</div></body>';

    } catch (Exception $e) {
        die("Error loading file: " . $e->getMessage());
    }

} else {
    // If accessed without submitting the form
    header("Location: admin_upload.php");
    exit();
}
?>