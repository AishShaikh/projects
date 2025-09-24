<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "hotel_db";

// Connect to database
$conn = mysqli_connect($host, $user, $password, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "❌ You must be logged in to book.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id']; // ✅ Get user_id from session

    // User details
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $phone = $_POST['phone'];
    $special_request = $_POST['special_request'];

    // Room data arrays
    $room_types = $_POST['room_type'];
    $guests_list = $_POST['guests'];
    $checkins = $_POST['checkin'];
    $checkouts = $_POST['checkout'];

    $allSuccess = true;

    for ($i = 0; $i < count($room_types); $i++) {
        $room_type = $room_types[$i];
        $guests = $guests_list[$i];
        $checkin = $checkins[$i];
        $checkout = $checkouts[$i];

        $insert = "INSERT INTO booking (user_id, fname, lname, phone, room_type, guests, checkin, checkout, special_request)
                   VALUES ($user_id, '$fname', '$lname', '$phone', '$room_type', '$guests', '$checkin', '$checkout', '$special_request')";

        if (!mysqli_query($conn, $insert)) {
            $allSuccess = false;
            break;
        }
    }

    if ($allSuccess) {
        echo "
        <!DOCTYPE html>
        <html>
        <head><title>Booking Successful</title></head>
        <body style='background-color:#d4edda; font-family:sans-serif; margin:0; padding:0;'>
        <div style='margin:100px auto; width:500px; background:white; color:#155724; padding:30px; border-        radius:8px; font-size:28px; border:1px solid #c3e6cb; text-align:center;'>
        ✅ Booking Successful!<br><br>We hope you enjoy your stay. 😊 <br>
    You’ll have the chance to share your experience with us at the time of checkout.<br><br>You will be redirected shortly...
        </div>
        </body>
        </html>
        ";
        header("refresh:10; url=index.php");
        exit;
    } else {
        echo "❌ Error while booking: " . mysqli_error($conn);
    }
} else {
    header("Location: index.html");
    exit;
}

mysqli_close($conn);
?>
