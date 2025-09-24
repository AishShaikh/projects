<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$host = "localhost";
$user = "root";
$password = "";
$db = "hotel_db";

$conn = mysqli_connect($host, $user, $password, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$user_id = $_SESSION['user_id'];

// Handle Delete
if (isset($_GET['delete'])) {
    $booking_id = intval($_GET['delete']);
    
    // Only allow deletion of user's own booking
    $del_query = "DELETE FROM booking WHERE booking_id = $booking_id AND user_id = $user_id";
    if (mysqli_query($conn, $del_query)) {
        header("Location: mybooking.php?deleted=true");
        exit;
    }
}





// Fetch bookings
$query = "SELECT * FROM booking WHERE user_id = $user_id ORDER BY  booking_id ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>

    <title>My Bookings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5 ;
            padding: 40px;
           
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 16px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background: #f08c00;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        a.delete-btn {
            padding: 6px 12px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a.delete-btn:hover {
            background: #c82333;
        }
    
  .buttons {
            text-align: center;
            margin-top: 30px;
        }
        .buttons a {
            text-decoration: none;
            background: #28a745;
            color: white;
            padding: 10px 20px;
            margin: 0 10px;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }
        .buttons a.book-again {
            background: #007bff;
        }
        .buttons a:hover {
            opacity: 0.85;
        }


#closeMessage:checked ~ #messageBox {
    display: none;
}




    </style>
</head>



<body>

<h1>My Bookings</h1>

<?php if (isset($_GET['deleted']) && $_GET['deleted'] == 'true'): ?>
    <input type="checkbox" id="closeMessage" style="display:none;">
    <div style="position: relative; text-align:center; margin: 20px auto; width: 80%; background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; border: 1px solid #c3e6cb;" id="messageBox">
        <label for="closeMessage" style="position: absolute; top: 8px; right: 12px; font-weight: bold; color: #155724; cursor: pointer;">❌</label>
        ✅ Booking deleted successfully!
    </div>
<?php endif; ?>


<?php if (mysqli_num_rows($result) > 0): ?>
    <table>
        <tr>
            <th>Booking ID</th>
           <th>First Name</th>
            <th>Last Name</th>
            <th>Room Type</th>
            <th>Guests</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Special Request</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['booking_id'] ?></td>
            <td><?= $row['fname'] ?></td>
            <td><?= $row['lname'] ?></td>
            <td><?= $row['room_type'] ?></td>
            <td><?= $row['guests'] ?></td>
            <td><?= $row['checkin'] ?></td>
            <td><?= $row['checkout'] ?></td>
            <td><?= $row['special_request'] ?></td>
            <td>
                <a class="delete-btn" href="http://localhost/Hotel_Website/mybooking.php?delete=<?= $row['booking_id']        ?>" onclick="return confirm('Are you sure you want to delete this booking?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p style="text-align:center;">You have no bookings yet.</p>
<?php endif; ?>


<!-- Buttons -->
<div class="buttons">
    <a href="index.php">⬅ Back to Home</a>
    <a href="booking.php" class="book-again">📅 Book Again</a>
    
</div>



</body>
</html>

<?php
mysqli_close($conn);
?>
