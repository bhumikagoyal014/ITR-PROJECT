<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['college_id'])){
    header("Location: student_login.php");
    exit();
}

$student_name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Paste your provided CSS here */
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Poppins', sans-serif; background-color:#f7f7f7; color:#333; min-height:100vh; display:flex; flex-direction:column; }
        .content { flex:1; }
        .custom-header { background: linear-gradient(90deg, #a93226, #922b21); padding: 12px 0; box-shadow: 0 2px 6px rgba(0,0,0,0.3); display:flex; justify-content: space-between; align-items: center; padding: 0 30px;}
        .site-title { font-size: 1.6rem; font-weight: bold; color: #fff; }
        .navbar-links a { text-decoration:none; color:#fff; font-weight:500; margin-left:20px; transition:0.3s; }
        .navbar-links a:hover { color:#ffcccb; border-bottom:2px solid #fff; padding-bottom:3px; }
        .dashboard-container { display:flex; gap:30px; padding:40px; flex-wrap:wrap; justify-content:center; }
        .card { background:#fff; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.05); width:250px; text-align:center; transition:0.3s; }
        .card:hover { transform: translateY(-5px); box-shadow:0 8px 20px rgba(0,0,0,0.1); }
        .card h3 { color:#a93226; margin-bottom:15px; }
        .card p { font-size:0.95rem; line-height:1.4; }
        .custom-footer { background: linear-gradient(135deg,#2c2c2c,#1a1a1a); color:#e0e0e0; padding:30px 0; text-align:center; margin-top:auto; box-shadow:0 -2px 10px rgba(0,0,0,0.4); }
        .custom-footer h5 { margin-bottom:15px; font-weight:bold; color:#fff; }
        .social-icons { display:flex; justify-content:center; gap:20px; margin-top:15px; }
        .social-icons a { text-decoration:none; font-size:1.5rem; transition:transform 0.3s ease; }
        .social-icons a:hover { transform:scale(1.2); filter: brightness(1.2); }
        .social-icons a:nth-child(1) { color:#3b5998; }
        .social-icons a:nth-child(2) { color:#1da1f2; }
        .social-icons a:nth-child(3) { color:#ff0000; }
        .social-icons a:nth-child(4) { color:#e1306c; }
        .social-icons a:nth-child(5) { color:#0077b5; }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="custom-header">
        <div class="site-title">Welcome, <?php echo htmlspecialchars($student_name); ?>!</div>
        <nav class="navbar-links">
            <a href="#">Home</a>
            <a href="#">Courses</a>
            <a href="#">Profile</a>
            <a href="#">Settings</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <!-- Main content -->
    <div class="content">
        <div class="dashboard-container">
            <div class="card">
                <h3>My Courses</h3>
                <p>View all the courses you are enrolled in and track your progress.</p>
            </div>
            <div class="card">
                <h3>Assignments</h3>
                <p>Check your pending assignments and submit them before deadlines.</p>
            </div>
            <div class="card">
                <h3>Grades</h3>
                <p>View your performance and detailed grades for each course.</p>
            </div>
            <div class="card">
                <h3>Notifications</h3>
                <p>Stay updated with latest announcements, deadlines, and events.</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="custom-footer">
        <h5>Connect with us</h5>
        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin"></i></a>
        </div>
    </footer>

    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
