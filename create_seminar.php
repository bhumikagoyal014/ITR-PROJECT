<?php
include 'login-signup/config.php'; // DB connection

$alert = ""; // SweetAlert script

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $venue = $_POST['venue'];

    // Insert seminar
    $sql = "INSERT INTO seminar (title, description, date, time, venue) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if($stmt){
        $stmt->bind_param("sssss", $title, $description, $date, $time, $venue);

        if ($stmt->execute()) {
            $alert = "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Seminar Created!',
                    text: 'Your seminar has been created successfully.',
                    timer: 2000,
                    showConfirmButton: false
                });
            </script>
            ";
        } else {
            $alert = "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Something went wrong: ".$stmt->error."'
                });
            </script>
            ";
        }
        $stmt->close();
    } else {
        $alert = "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Database Error!',
                text: 'Failed to prepare SQL statement.'
            });
        </script>
        ";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Seminar</title>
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
    form { max-width:600px; margin:50px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
    form h2 { color:#2e86c1; margin-bottom:20px; text-align:center; }
    form label { display:block; margin-bottom:8px; font-weight:500; }
    form input, form textarea { width:100%; padding:10px; margin-bottom:20px; border:1px solid #ccc; border-radius:5px; font-size:1rem; }
    form button { background:#2e86c1; color:#fff; padding:12px 20px; border:none; border-radius:5px; cursor:pointer; font-size:1rem; width:100%; transition:0.3s; }
    form button:hover { background:#1b4f72; }
    .custom-footer { background: linear-gradient(135deg,#2c2c2c,#1a1a1a); color:#e0e0e0; padding:30px 0; text-align:center; margin-top:auto; box-shadow:0 -2px 10px rgba(0,0,0,0.4); }
</style>
</head>
<body>

<header class="custom-header">
    <div class="site-title">Create Seminar</div>
    <nav class="navbar-links">
        <a href="#">Dashboard</a>
        <a href="#">Logout</a>
    </nav>
</header>

<div class="content">
    <form method="POST" action="">
        <h2>Create Seminar</h2>

        <label for="title">Seminar Title</label>
        <input type="text" id="title" name="title" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" required></textarea>

        <label for="date">Date</label>
        <input type="date" id="date" name="date" required>

        <label for="time">Time</label>
        <input type="time" id="time" name="time">

        <label for="venue">Venue</label>
        <input type="text" id="venue" name="venue">

        <button type="submit">Create Seminar</button>
    </form>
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
