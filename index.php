<?php
session_start();

// Smart Redirect
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'Admin') {
        header("Location: dashboard_admin.php");
    } else {
        header("Location: dashboard_user.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to AMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        /* (Same CSS as before - abbreviated for clarity) */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); min-height: 100vh; color: white; overflow-x: hidden; position: relative; }
        .gradient-bg { position: absolute; width: 100%; height: 100%; top: 0; left: 0; background: linear-gradient(120deg, #0A2A88, #2563eb, #06b6d4); background-size: 300% 300%; animation: gradientMove 12s ease infinite; z-index: -2; opacity: 0.8; }
        @keyframes gradientMove { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        .overlay { position: absolute; inset: 0; background: url('https://www.transparenttextures.com/patterns/cubes.png'); opacity: 0.1; z-index: -1; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 25px 8%; position: relative; z-index: 10; }
        .logo { font-size: 1.8rem; font-weight: 800; letter-spacing: -1px; background: linear-gradient(to right, #fff, #cfe2ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-section { display: flex; align-items: center; justify-content: space-between; padding: 40px 8%; min-height: 85vh; }
        .text-content { flex: 1; max-width: 600px; animation: fadeInUp 1s ease-out; }
        h1 { font-size: 4rem; line-height: 1.1; font-weight: 800; margin-bottom: 25px; text-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        h1 span { color: #4ade80; }
        p { font-size: 1.2rem; color: #cbd5e1; margin-bottom: 40px; line-height: 1.6; max-width: 90%; }
        .cta-group { display: flex; gap: 20px; }
        .btn { padding: 16px 35px; border-radius: 12px; font-size: 1.1rem; font-weight: 600; text-decoration: none; transition: all 0.3s ease; display: inline-block; }
        .btn-primary { background: white; color: #0f172a; box-shadow: 0 10px 25px rgba(255, 255, 255, 0.2); }
        .btn-primary:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(255, 255, 255, 0.4); }
        .btn-outline { border: 2px solid rgba(255,255,255,0.3); color: white; backdrop-filter: blur(5px); }
        .btn-outline:hover { background: rgba(255,255,255,0.1); border-color: white; }
        .image-content { flex: 1; display: flex; justify-content: flex-end; position: relative; }
        .hero-img { width: 100%; max-width: 650px; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.4)); animation: float 6s ease-in-out infinite; }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-20px); } 100% { transform: translateY(0px); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @media (max-width: 968px) { .hero-section { flex-direction: column-reverse; text-align: center; justify-content: center; padding-top: 20px; } .text-content { margin-top: 40px; max-width: 100%; } h1 { font-size: 2.8rem; } p { margin: 0 auto 30px auto; font-size: 1rem; } .cta-group { justify-content: center; } .hero-img { max-width: 80%; } }
    </style>
</head>
<body>

    <div class="gradient-bg"></div>
    <div class="overlay"></div>

    <nav class="navbar">
        <div class="logo">AMS System</div>
        <!-- <a href="login.php" class="btn btn-outline" style="padding: 10px 25px; font-size: 0.9rem;">Admin Login</a> -->
    </nav>

    <section class="hero-section">
        <div class="text-content">
            <h1>Onboarding <br> Made <span>Seamless.</span></h1>
            <p>The automated Account Management System that guides new joiners from day one.</p>
            
            <div class="cta-group">
                <!-- CHANGED TO LOGIN.PHP -->
                <a href="login.php" class="btn btn-primary">Get Started</a>
                <a href="#" class="btn btn-outline">Learn More</a>
            </div>
        </div>

        <div class="image-content">
            <img src="https://cdni.iconscout.com/illustration/premium/thumb/business-management-4519496-3760463.png" alt="AMS Illustration" class="hero-img">
        </div>
    </section>

</body>
</html>