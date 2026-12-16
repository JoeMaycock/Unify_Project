<?php
session_start();

$conn = new mysqli("localhost", "charlie.burton", "54H4PDBC", "charlieburton_Unify");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$user_email = isset($_SESSION['email']) ? $_SESSION['email'] : 'sampada.pandey@yorksj.ac.uk';

$errorMessage = '';
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomType = htmlspecialchars($_POST['roomType']);
    $checkIn = $_POST['checkIn'];
    $checkOut = $_POST['checkOut'];

    if (empty($roomType) || empty($checkIn) || empty($checkOut)) {
        $errorMessage = "Please fill in all fields.";
    } elseif (strtotime($checkOut) <= strtotime($checkIn)) {
        $errorMessage = "Check-out date must be after the check-in date.";
    } else {
        $stmt = $conn->prepare("INSERT INTO room_bookings (user_email, room_type, check_in, check_out) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $user_email, $roomType, $checkIn, $checkOut);
        if ($stmt->execute()) {
            $successMessage = "Room successfully booked!";
        } else {
            $errorMessage = "Error saving booking: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Room | Student Hub</title>
    <link rel="stylesheet" href="booking.css">
</head>
<body>
    <div class="container">
        <h2>Book Accommodation</h2>
        <p>Reserve a room online before your visit.</p>
        
        <?php if ($errorMessage): ?>
            <div style="color: #b71c1c; background-color: #ffebee; padding: 10px; border-radius: 4px; font-weight: bold; margin-bottom: 15px;">
                <?= $errorMessage ?>
            </div>
        <?php endif; ?>
        <?php if ($successMessage): ?>
            <div style="color: #1b5e20; background-color: #e8f5e9; padding: 10px; border-radius: 4px; font-weight: bold; margin-bottom: 15px;">
                <?= $successMessage ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="booking.php">
                <label for="roomType"><b>Room Type</b></label>
                <select id="roomType" name="roomType" required>
                    <option value="">-- Select a Room --</option>
                    <option value="Single">Single Room (£50/night)</option>
                    <option value="Double">Double Room (£80/night)</option>
                    <option value="Accessible">Accessible Room (£50/night)</option>
                </select>

                <label for="checkIn"><b>Check-in Date</b></label>
                <input type="date" id="checkIn" name="checkIn" required>

                <label for="checkOut"><b>Check-out Date</b></label>
                <input type="date" id="checkOut" name="checkOut" required>

                <button type="submit" class="btn">Confirm Booking</button>
            </form>
        </div>
    </div>

    <script src="booking.js"></script>
</body>
</html>
