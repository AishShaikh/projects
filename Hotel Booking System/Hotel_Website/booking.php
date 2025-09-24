<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hotel Booking | SkyNest Lodge</title>

  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="style.css">

  <style>
    body {
      background-color: #fff4e6;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background-image: url('bookimg1.jpg'); 
    }

       .booking-container {
      background: #fff;
      padding: 25px;
      max-width: 1000px;
      margin: 120px auto;
      border-radius: 10px;
      box-shadow: 0 0 12px rgba(255, 153, 51, 0.3);
    }

    h1 {
      text-align: center;
      color: maroon;
      font-size: 30px;
      margin-bottom: 30px;
    }

    label {
      font-weight: bold;
      font-size: 22px;
    }

    input, select, textarea {
      width: 100%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 6px;
      resize: vertical;
    }

   input[name="phone"] {
  margin-bottom: 30px; /* or any value you prefer */
  margin-left: 26px;
}

 input[name="name"] {
  margin-bottom: 20px; /* or any value you prefer */
}



    .room-entry {
    /*  background-color: #fff8f1; */
      border: 2px dashed #ffd4a3; 
      margin-bottom: 35px;
      padding: 25px;
      border-radius: 10px;
    }

    .room-entry h2 {
      margin-top: 0;
      margin-bottom: 20px;
      color: #ff6600;
    }

    .room-fields {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 25px 40px;
    }

    .field label {
      display: block;
      margin-bottom: 6px;
    }

    .actions {
      text-align: center;
      margin-top: 30px;
    }

    button {
      background-color: #ff8000;
      color: white;
      border: none;
      padding: 15px 40px;
      margin: 18px 10px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 25px;
    }

    button:hover {
      background-color: #e67300;
    }

    textarea {
      margin-top: 10px;
    }

.radio-group {
      display: flex;
      gap: 20px;
      margin-top: 10px;
     size: 20px;
    }

    .radio-group label {
      font-weight: normal;
      color: #444;
    }



  </style>
</head>
<body>

<!-- Header Section -->
<header>
  <a href="#" class="logo"><span style="font-family:cursive;">SkyNest</span> Lodge</a>
  <nav class="navbar">
    <a href="index.php#home">Home</a>
    <a href="index.php#packages">rooms</a>
    <a href="index.php#services">Services</a>
    <a href="index.php#gallery">Gallery</a>
    <a href="index.php#review">Review</a>
    <a href="http://localhost/Hotel_Website/contact.html">Contact</a>

    <?php if ($isLoggedIn): ?>
      <a href="logout.php">Logout</a>
        <a href="http://localhost/Hotel_Website/mybooking.php">MyBookings</a>
    <?php else: ?>
      <a href="http://localhost/Hotel_Website/login.html">Login</a>
    <?php endif; ?>
  </nav>
</header>

<!-- Booking Form -->

<div class="booking-container">
  <h1>Hotel Room Booking</h1>
  <form method="POST" action="book1.php" id="bookingForm" onsubmit="return validateForm();">

    <!-- User Details -->
    <div style="display: flex; gap: 20px;">
  <div style="flex: 1;">
    <label>First Name:</label>
    <input type="text" name="fname" required>
  </div>
  <div style="flex: 1;">
    <label>Last Name:</label>
    <input type="text" name="lname" required>
  </div>
</div>

  <div style="display: flex; gap: 20px; margin-top: 20px;">



    <div style="flex: 1;">
    <label>Phone No:</label>
    <input type="tel" name="phone"  style="width: 400px; " pattern="\d{10}" maxlength="10" required>
  </div>
</div>

    <!-- Room Booking Entries -->
    <div id="roomContainer">
      <div class="room-entry">
        <h2>Room 1</h2>
        <div class="room-fields">
          <div class="field">
            <label>Room Type:</label>
            <select name="room_type[]">
              <option value="Single">Single Room</option>
              <option value="Double">Double Room</option>
              <option value="Delux">Delux Room</option>
              <option value="Family Room">Family Room</option>
              <option value="Suite">Suite Room</option>
              <option value="Presidential Suite">Presidential Suite Room</option>
            </select>
          </div>

          <div class="field">
            <label>No. of Guests:</label>
            <input type="number" name="guests[]" min="1" required>
          </div>

          <div class="field">
            <label>Check-in Date:</label>
            <input type="date" name="checkin[]" required>
          </div>

          <div class="field">
            <label>Check-out Date:</label>
            <input type="date" name="checkout[]" required>
          </div>
   
      

   <!-- Special Request -->
   <div class="field">
    <label>Special Requests:</label>
    <textarea name="special_request" rows="4" placeholder="Any special instructions or          requirements..."></textarea>
   </div>


  

       </div>
      </div>
    </div>      



    
    <!-- Buttons -->
    <div class="actions">
      <button type="button" onclick="addRoom()">+ Add Another Room</button>

      <?php if ($isLoggedIn): ?>
        <button type="submit">Book Now</button>
      <?php else: ?>
        <button type="button" onclick="alert('Please log in to book a room.')">Book Now</button>
      <?php endif; ?>
    </div>

  </form>

</div>

<!-- JavaScript -->
<script>
function addRoom() {
  const container = document.getElementById('roomContainer');
  const currentCount = container.children.length;
  if (currentCount >= 10) {
    alert("You can book a maximum of 10 rooms at a time.");
    return;
  }

  const newRoom = container.children[0].cloneNode(true);
  newRoom.querySelector('h2').textContent = 'Room ' + (currentCount + 1);

  // Clear inputs
  newRoom.querySelectorAll('input').forEach(input => input.value = '');
  newRoom.querySelector('select').selectedIndex = 0;

  container.appendChild(newRoom);
}

function validateForm() {
  const roomEntries = document.querySelectorAll('.room-entry');
  for (let i = 0; i < roomEntries.length; i++) {
    const checkin = roomEntries[i].querySelector('input[name="checkin[]"]').value;
    const checkout = roomEntries[i].querySelector('input[name="checkout[]"]').value;
    if (checkin >= checkout) {
      alert(`In Room ${i + 1}, Check-out date must be after Check-in date.`);
      return false;
    }
  }
  return validateBooking(); // ✅ also call your guest validation
}

function validateBooking() {
  const roomEntries = document.querySelectorAll('.room-entry');
  const maxGuests = {
    single: 1,
    double: 2,
    delux: 3,
    "family room": 5,
    suite: 4,
    "presidential suite ": 6
  };

  for (let i = 0; i < roomEntries.length; i++) {
    const roomType = roomEntries[i].querySelector('select[name="room_type[]"]').value.toLowerCase();
    const guests = parseInt(roomEntries[i].querySelector('input[name="guests[]"]').value);

    if (roomType in maxGuests && guests > maxGuests[roomType]) {
      alert(`❌ Room ${i + 1}: "${roomType.charAt(0).toUpperCase() + roomType.slice(1)}" allows only up to ${maxGuests[roomType]} guest(s).`);
      return false;
    }
  }

  return true;
}
</script>

</body>
</html>
