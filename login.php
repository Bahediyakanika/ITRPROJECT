<?php
$conn = mysqli_connect("localhost", "root", "", "scholarshipportal");

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    if (password_verify($password, $row['password'])) {
        echo '<!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <title>Submitted</title>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            </head>
            <body>
                <script>
                    Swal.fire({
                        icon: "success",
                        text: "Login successful!"
                    }).then(() => {
                        window.location.href = "index.php";
                    });
                </script>
            </body>
            </html>';
    } else {
        echo '<!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <title>Submitted</title>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            </head>
            <body>
                <script>
                    Swal.fire({
                        icon: "error",
                        title: "Wrong Password",
                        text: "Please try again."
                    }).then(() => {
                        window.location.href = "login.php";
                    });
                </script>
            </body>
            </html>';
    }

} else {
    // ❌ Email not found
    echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Submitted</title>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: "error",
                    title: "Email not found",
                    text: "Please register first."
                }).then(() => {
                    window.location.href = "signup.html";
                });
            </script>
        </body>
        </html>';
}

mysqli_close($conn);
?>