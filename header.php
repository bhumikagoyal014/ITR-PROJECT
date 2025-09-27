<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seminar Course</title>

    <!-- Latest compiled and minified CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel='stylesheet' type='text/css' href='assets/css/main.css'>
</head>

<body>
    <header class="custom-header">
    <div class="container d-flex justify-content-between align-items-center">
        <!-- Website Title -->
        <h1 class="site-title">Seminar Management System</h1>

        <!-- Navbar -->
        <nav class="navbar-links">
            <a href="index.php">Home</a>
            <a href="aboutUs.php">About</a>
            <a href="schedule.php">Schedule</a>
            <a href="faqs.php">FAQs</a>
            <a href="administration.php">Administration</a>
        </nav>

        <!-- Login/Logout -->
        <div class="auth-btn">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="logout.php" class="btn-login">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Login</a>
            <?php endif; ?>
        </div>
    </div>
</header>
