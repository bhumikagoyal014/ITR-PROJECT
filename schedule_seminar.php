<?php
include 'login-signup/config.php';

$alert = "";

// Fetch all seminars ordered by date
$sql = "SELECT * FROM seminar ORDER BY date ASC, time ASC";

$result = $conn->query($sql);

if(!$result){
    $alert = "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Database Error!',
            text: 'Failed to fetch seminars: ".$conn->error."'
        });
    </script>
    ";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Scheduled Seminars</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: 'Poppins', sans-serif; background-color:#f7f7f7; color:#333; min-height:100vh; display:flex; flex-direction:column; }
    .content { flex:1; padding:40px; }
    .custom-header { background: linear-gradient(90deg, #2e86c1, #2874a6); padding: 12px 0; display:flex; justify-content: space-between; align-items: center; padding: 0 30px;}
    .site-title { font-size: 1.6rem; font-weight: bold; color: #fff; }
    .navbar-links a { text-decoration:none; color:#fff; font-weight:500; margin-left:20px; transition:0.3s; }
    .navbar-links a:hover { color:#a2d5f2; border-bottom:2px solid #fff; padding-bottom:3px; }
    table { width:100%; border-collapse:collapse; margin-top:30px; }
    th, td { padding:12px; text-align:left; border-bottom:1px solid #ccc; }
    th { background-color:#2e86c1; color:#fff; }
    tr:hover { background-color:#f1f1f1; }
    .custom-footer { background: linear-gradient(135deg,#2c2c2c,#1a1a1a); color:#e0e0e0; padding:30px 0; text-align:center; margin-top:auto; box-shadow:0 -2px 10px rgba(0,0,0,0.4); }
</style>
</head>
<body>

<header class="custom-header">
    <div class="site-title">Scheduled Seminars</div>
    <nav class="navbar-links">
        <a href="create_seminar.php">Create Seminar</a>
        <a href="teacher_dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="content">
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Venue</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td><?php echo htmlspecialchars($row['date']); ?></td>
                        <td><?php echo htmlspecialchars($row['time']); ?></td>
                        <td><?php echo htmlspecialchars($row['venue']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No seminars scheduled yet.</p>
    <?php endif; ?>
</div>

<footer class="custom-footer">
    <h5>Connect with us</h5>
</footer>

<?php
if (!empty($alert)) {
    echo $alert;
}
?>

</body>
</html>
