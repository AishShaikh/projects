<?php
if (!isset($_GET['user_id'])) {
    echo "<p style='text-align:center;'>No booking selected.</p>";
    exit;
}

$booking_id = intval($_GET['user_id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Give Feedback</title>
    <style>
        body {
            font-family: Arial;
            padding: 40px;
            background: #f0f2f5;
        }
        form {
            background: white;
            padding: 30px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            font-weight: bold;
        }
        textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 20px;
        }
        button {
            padding: 10px 20px;
            background: #f08c00;
            color: white;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h2 style="text-align:center; color:#f08c00;">We'd Love Your Feedback</h2>

<form action="submit_review.php" method="POST">
    <input type="hidden" name="booking_id" value="<?= $booking_id ?>">

    <label for="rating">Rating:</label>
    <select name="rating" required>
        <option value="">-- Select Rating --</option>
        <option value="5">⭐⭐⭐⭐⭐ - Excellent</option>
        <option value="4">⭐⭐⭐⭐ - Good</option>
        <option value="3">⭐⭐⭐ - Average</option>
        <option value="2">⭐⭐ - Poor</option>
        <option value="1">⭐ - Bad</option>
    </select>

    <label for="comment">Your Comments:</label>
    <textarea name="comment" rows="5" required placeholder="What did you like or dislike?"></textarea>

    <button type="submit">Submit Feedback</button>
</form>

</body>
</html>
