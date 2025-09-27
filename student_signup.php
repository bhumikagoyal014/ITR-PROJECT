<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $college_id = $_POST['college_id'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO students (name, college_id, email, password)
            VALUES ('$name', '$college_id', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        // Success alert with redirect
        echo "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <title>Signup Success</title>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Account Created!',
                text: 'Student account created successfully!',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '../login.php';
                }
            });
        </script>
        </body>
        </html>
        ";
    } else {
        // Error alert
        echo "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <title>Signup Error</title>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Something went wrong: {$conn->error}',
                confirmButtonText: 'OK'
            }).then((result) => {
    if (result.isConfirmed) {
        window.location.href = 'login.php'; // Redirects to login
    }
});
        </script>
        </body>
        </html>
        ";
    }
}
?>
