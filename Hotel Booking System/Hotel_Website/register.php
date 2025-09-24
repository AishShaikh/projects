<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "hotel_db";

// Connect to database
$conn = mysqli_connect($host, $user, $password, $db);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; // No hashing as you requested

    // Check if email already exists
    $check = "SELECT id FROM register WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "Email already registered. Please use another one.<br>";
        echo "<a href='index.html'>Go back to registration</a>";
        exit;
    }

    // Insert new user
    $insert = "INSERT INTO register (name, email, password) VALUES ('$name', '$email', '$password')";

    if (mysqli_query($conn, $insert)) {
        echo 
	 "<!DOCTYPE html>
	<html>
	<head>
  	<title>Registration Successful</title>
	</head>
	<body style='
    	background-color: #d4edda; /* green background */
    	margin: 0;
    	padding: 0;
    	font-family: sans-serif;'>

	<div style='
    margin: 100px auto;
    width: 500px;
    background-color: white;
    color: #155724;
    padding: 8px 30px 40px 30px;
    border-radius: 8px;
    font-family: sans-serif;
    font-size: 30px;
    border: 1px solid #c3e6cb;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
   text-align: center;      
'>
  ✅ Registration successful! Redirecting to login page...;
</div>";

    header("refresh:5; url=index.php"); // Redirect after 3 seconds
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
