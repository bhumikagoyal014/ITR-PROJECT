<?php
session_start();
include 'login-signup/config.php';

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php"); // redirect to login/signup page
    exit();
}

include('include/header.php');
?>

<style>
    /* Dashboard container styling */
    .dashboard-container {
        max-width: 1000px;
        margin: auto;
        padding: 20px;
    }

    /* Dashboard title styling */
    .dashboard-title {
        text-align: center;
        margin-bottom: 30px;
        font-size: 28px;
        font-weight: bold;
    }

    /* Dashboard cards styling */
    .dashboard-card {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e74c3c; /* main red color */
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        padding: 40px;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        color: white;
        font-size: 20px;
        font-weight: 500;
        text-align: center;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.25);
        background: #c0392b; /* darker red on hover */
    }

    /* Row styling */
    .row {
        margin-bottom: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    /* Column styling for responsiveness */
    .col-md-6, .col-sm-12, .col-lg-6 {
        flex: 1 1 calc(50% - 20px);
    }

    @media (max-width: 768px) {
        .col-md-6, .col-lg-6 {
            flex: 1 1 100%;
        }
    }
</style>

<div class="dashboard-container">
    <h2 class="dashboard-title">Welcome, <?php echo htmlspecialchars($_SESSION['student_name']); ?>!</h2>

    <div class="row">
        <div class="col-md-6 col-sm-12 col-lg-6 mb-3">
            <a href="upload_project.php" class="dashboard-card">Upload Project</a>
        </div>
        <div class="col-md-6 col-sm-12 col-lg-6 mb-3">
            <a href="viewseminar.php" class="dashboard-card">View Seminar</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-sm-12 col-lg-6 mb-3">
            <a href="library.php" class="dashboard-card">Library</a>
        </div>
        <div class="col-md-6 col-sm-12 col-lg-6 mb-3">
            <a href="updates.php" class="dashboard-card">Check Updates</a>
        </div>
    </div>
</div>

<?php include('include/footer.php'); ?>
