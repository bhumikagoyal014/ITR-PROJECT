<?php
session_start();

// Check if teacher is logged in
if(!isset($_SESSION['teacher_id'])){
    header("Location: teacher_login.php");
    exit();
}

$teacher_name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Projects - Coming Soon</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: 'Poppins', sans-serif; background-color:#f7f7f7; color:#333; min-height:100vh; display:flex; flex-direction:column; }
    .content { flex:1; display:flex; justify-content:center; align-items:center; }
    .custom-header { background: linear-gradient(90deg, #2e86c1, #2874a6); padding: 12px 0; display:flex; justify-content: space-between; align-items: center; padding: 0 30px;}
    .site-title { font-size: 1.6rem; font-weight: bold; color: #fff; }
    .navbar-links a { text-decoration:none; color:#fff; font-weight:500; margin-left:20px; transition:0.3s; }
    .navbar-links a:hover { color:#a2d5f2; border-bottom:2px solid #fff; padding-bottom:3px; }
    .coming-soon-card { background:#fff; padding:50px; border-radius:15px; box-shadow:0 0 20px rgba(0,0,0,0.1); text-align:center; max-width:500px; }
    .coming-soon-card h2 { color:#2e86c1; margin-bottom:20px; font-size:2rem; }
    .coming-soon-card p { font-size:1.1rem; color:#555; }
    .custom-footer { background: linear-gradient(135deg,#2c2c2c,#1a1a1a); color:#e0e0e0; padding:30px 0; text-align:center; margin-top:auto; box-shadow:0 -2px 10px rgba(0,0,0,0.4); }
</style>
</head>
<body>

<header class="custom-header">
    <div class="site-title">View Projects</div>
    <nav class="navbar-links">
        <a href="teacher_dashboard.php">Dashboard</a>
        <a href="create_seminar.php">Create Seminar</a>
        <a href="schedule_seminar.php">Schedule Seminar</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="content">
    <div class="coming-soon-card">
        <h2>Coming Soon!</h2>
        <p>The "View Projects" feature is under development. Stay tuned for updates!</p>
    </div>
</div>

<footer class="custom-footer">
    <h5>Connect with us</h5>
</footer>

</body>
</html>
