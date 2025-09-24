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

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password1 = mysqli_real_escape_string($conn, $_POST['password1']);

    $query = "SELECT * FROM register WHERE email = '$email' AND password = '$password1' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

         $_SESSION['user'] = $user['email'];  // ✅ Add this line
         $_SESSION['user_id'] = $user['id'];
         $_SESSION['user_name'] = $user['name'];
     
            echo "
            <!DOCTYPE html>
            <html>
            <head>
            </head>
            <body style='
                background-color: #d4edda;
                margin: 0;
                padding: 0;
                font-family: sans-serif;'>

            <div style='
                margin: 100px auto;
                width: 500px;
                background-color: white;
                color: #155724;
                padding: 30px 40px;
                border-radius: 8px;
                font-size: 24px;
                border: 1px solid #c3e6cb;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
                text-align: center;'>
                ✅ Login successful! Redirecting to home page...
            </div>

            <script>
                setTimeout(function() {
                    window.location.href = 'index.php';
                }, 5000);
            </script>

            </body>
            </html>";
            exit;

        } else {
            echo "
            <!DOCTYPE html>
            <html>
            <head>
            </head>
            <body style='
                background-color: #f8d7da;
                margin: 0;
                padding: 0;
                font-family: sans-serif;'>

            <div style='
                margin: 100px auto;
                width: 500px;
                background-color: white;
                color: #721c24;
                padding: 30px 40px;
                border-radius: 8px;
                font-size: 24px;
                border: 1px solid #f5c6cb;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
                text-align: center;'>
                ❌ Incorrect Credentials. Redirecting to login page...
            </div>

            <script>
                setTimeout(function() {
                    window.location.href = 'login.html';
                }, 5000);
            </script>

            </body>
            </html>";
            exit;
        }
    }
mysqli_close($conn);
?>
