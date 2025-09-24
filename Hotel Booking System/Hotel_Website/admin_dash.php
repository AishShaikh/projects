<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.html");
    exit;
}


// Optional: You can add admin login session check here

$host = "localhost";
$user = "root";
$password = "";
$db = "hotel_db";

$conn = mysqli_connect($host, $user, $password, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch all bookings
$booking_query = "SELECT b.*, r.email FROM booking b JOIN register r ON b.user_id = r.id ORDER BY b.booking_id ASC";
$booking_result = mysqli_query($conn, $booking_query);

// Fetch all users
$user_query = "SELECT * FROM register ORDER BY id ASC";
$user_result = mysqli_query($conn, $user_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f9f9f9;
            padding: 30px;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background: #333;
            color: white;
        }
        .section {
            margin-bottom: 50px;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 4px;
        }
        .btn-delete:hover {
            background: #c82333;
        }
        .back-btn {
            background: #007bff;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            float: right;
            margin-right: 5px;
        }
    </style>
</head>
<body>

<h1>📊 Admin Dashboard</h1>

<a class="back-btn" href="admin_logout.php"> Log Out</a>
<a class="back-btn" href="index.php">⬅ Back to Website</a>


<div class="section">
    <h2>📅 All Bookings</h2>
    <?php if (mysqli_num_rows($booking_result) > 0): ?>
        <table>
            <tr>
                <th>Booking ID</th>
                <th>User Email</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Room Type</th>
                <th>Guests</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Request</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($booking_result)): ?>
            <tr>
                <td><?= $row['booking_id'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['fname'] . ' ' . $row['lname'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['room_type'] ?></td>
                <td><?= $row['guests'] ?></td>
                <td><?= $row['checkin'] ?></td>
                <td><?= $row['checkout'] ?></td>
                <td><?= $row['special_request'] ?></td>
                <td>
                    <a href="?delete=<?= $row['booking_id'] ?>" class="btn-delete" onclick="return confirm('Delete this booking?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No bookings found.</p>
    <?php endif; ?>
</div>

<div class="section">
    <h2>👤 Registered Users</h2>
    <?php if (mysqli_num_rows($user_result) > 0): ?>
        <table>
            <tr>
                <th>User ID</th>
                <th>Name</th>
                <th>Email</th>
            </tr>
            <?php while ($user = mysqli_fetch_assoc($user_result)): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= $user['name'] ?></td>
                <td><?= $user['email'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No registered users.</p>
    <?php endif; ?>
</div>

</body>
</html>

<?php
// Handle delete request (if any)
if (isset($_GET['delete'])) {
    $booking_id = intval($_GET['delete']);
    $del = "DELETE FROM booking WHERE booking_id = $booking_id";
    mysqli_query($conn, $del);
    echo "<script>window.location.href='admin_dash.php';</script>";
}

mysqli_close($conn);
?>
