<?php
session_start();
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $teacher_id = mysqli_real_escape_string($conn, $_POST['teacher_id']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM teachers WHERE teacher_id = ?");
    $stmt->bind_param("s", $teacher_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['teacher_id'] = $row['teacher_id'];
            $_SESSION['name'] = $row['name'];
            header("Location: ../teacherdashboard.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid password.";
            header("Location: ../teacherdashboard.php");
            exit();
        }
    } else {
        $_SESSION['login_error'] = "Teacher ID not found.";
        header("Location: ../teacherdashboard.php");
        exit();
    }
}
?>
