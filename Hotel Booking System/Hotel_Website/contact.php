<?php

$host = "localhost";
$user = "root";
$password = "";
$db = "hotel_db";

// Connect to database
$conn = mysqli_connect($host, $user, $password, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message']; // Correct field name from form

    // Escape values to prevent SQL injection
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);
    $phone = mysqli_real_escape_string($conn, $phone);
    $subject = mysqli_real_escape_string($conn, $subject);
    $message = mysqli_real_escape_string($conn, $message);

    $query = "INSERT INTO contact (name, email, phone, subject, message) 
              VALUES ('$name', '$email', '$phone', '$subject', '$message')";

    if (mysqli_query($conn, $query)) {
        echo "<!DOCTYPE html>
        <html>
        <head>
        <title>Message Sent</title>
        </head>
        <body style='background-color: #d4edda; font-family: sans-serif;'>
        <div style='margin: 100px auto; width: 500px; background-color: white; color: #155724; padding: 30px; border-radius: 8px; border: 1px solid #c3e6cb; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: center; font-size: 24px;'>
        ✅ Your Message Has Been Sent Successfully!
        <br><br>
        You will be redirected shortly...
        </div>
        </body>
        </html>";

        header("refresh:5; url=index.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
    exit;
}

mysqli_close($conn);
?>
