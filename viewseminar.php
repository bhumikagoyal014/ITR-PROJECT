<?php 
session_start();
include 'login-signup/config.php';

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php"); // redirect if not logged in
    exit();
}

include('include/header.php'); 
?>

<div class="container-sm border rounded mt-5 p-4 text-center">
    <h4 class="display-4 mb-4">View Seminar</h4>
    
    <div class="mb-5 p-5 border rounded" style="background-color:#e74c3c; color:white;">
        <h2>Coming Soon!</h2>
        <p>The "View Seminar" feature is under development. Stay tuned for updates!</p>
    </div>
    
    <a href="student_dashboard.php" class="btn btn-light w-25">Back to Dashboard</a>
</div>

<?php include('include/footer.php'); ?>
