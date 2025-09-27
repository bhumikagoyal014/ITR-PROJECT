<?php
session_start();
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $teacher_id = mysqli_real_escape_string($conn, $_POST['teacher_id']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if teacher_id already exists
    $check = $conn->prepare("SELECT * FROM teachers WHERE teacher_id = ?");
    $check->bind_param("s", $teacher_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['signup_alert'] = [
            'type' => 'error',
            'title' => 'Oops...',
            'text' => 'Teacher ID already exists!'
        ];
        header("Location: ../login.php"); // redirect to signup page
        exit();
    }

    // Insert new teacher
    $stmt = $conn->prepare("INSERT INTO teachers (name, teacher_id, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $teacher_id, $hashed_password);

    if ($stmt->execute()) {
        $_SESSION['signup_alert'] = [
            'type' => 'success',
            'title' => 'Registered!',
            'text' => 'Your account has been created successfully.',
            'redirect' => 'teacher_login.php'
        ];
        header("Location: ../login.php"); // redirect to main page
        exit();
    } else {
        $_SESSION['signup_alert'] = [
            'type' => 'error',
            'title' => 'Error!',
            'text' => 'Registration failed. Please try again.'
        ];
        header("Location: ../index.php");
        exit();
    }
}
?>
