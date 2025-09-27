<?php
session_start();
include('../login-signup/config.php'); // adjust if your config path is different

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $college_id = trim($_POST['college_id']);
    $password = trim($_POST['password']);

    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM students WHERE college_id = ?");
    $stmt->bind_param("s", $college_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $student = $result->fetch_assoc();

        if (password_verify($password, $student['password'])) {
            // Store session data
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['student_name'] = $student['name'];

            // Success alert + redirect to dashboard
            echo "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <title>Login Success</title>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            </head>
            <body>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Login Successful!',
                    text: 'Welcome, {$student['name']}!',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = '../student_dashboard.php';
                });
            </script>
            </body>
            </html>
            ";
        } else {
            // Wrong password
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Login Failed',
                    text: 'Incorrect College ID or Password'
                }).then(() => {
                    window.location.href = '../index.php';
                });
            </script>";
        }
    } else {
        // College ID not found
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: 'Incorrect College ID or Password'
            }).then(() => {
                window.location.href = '../index.php';
            });
        </script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../index.php");
    exit();
}
?>
