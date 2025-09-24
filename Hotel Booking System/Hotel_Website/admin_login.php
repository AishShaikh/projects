<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "hotel_db";

$conn = mysqli_connect($host, $user, $password, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $plain_password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE email = '$email' AND password = '$plain_password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $email;
        header("Location: admin_dash.php");
        exit;
    } else {
        header("Location: admin_login.html?error=1");
        exit;
    }
}
?>
