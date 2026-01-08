<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user bookings
$stmt = $pdo->prepare("
    SELECT b.*, d.title
    FROM bookings b
    JOIN destinations d ON b.destination_id = d.id
    WHERE b.user_id = ?
    ORDER BY b.arrival_date DESC
");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <style>
        .booking-entry {
            border: 1px solid #ccc;
            padding: 15px;
            margin: 10px 0;
            border-radius: 6px;
            background-color: #f9f9f9;
        }

        .cancel-btn {
            background-color: #ff4d4d;
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            margin-top: 5px;
            border-radius: 5px;
        }

        .cancel-btn:hover {
            background-color: #e60000;
        }

        .message {
            padding: 10px;
            background-color: #d4edda;
            color: #155724;
            margin-bottom: 10px;
            border-left: 4px solid #28a745;
        }
    </style>
</head>
<body>

    <h2>My Bookings</h2>

    <?php if (isset($_GET['canceled'])): ?>
        <div class="message">Booking canceled successfully.</div>
    <?php elseif (isset($_GET['success'])): ?>
        <div class="message">Booking submitted successfully.</div>
    <?php endif; ?>

    <?php if (empty($bookings)): ?>
        <p>No bookings found.</p>
    <?php else: ?>
        <?php foreach ($bookings as $booking): ?>
            <div class="booking-entry">
                <p><strong>Destination:</strong> <?= htmlspecialchars($booking['title']) ?></p>
                <p><strong>Guests:</strong> <?= $booking['guests'] ?></p>
                <p><strong>Arrival:</strong> <?= $booking['arrival_date'] ?></p>
                <p><strong>Departure:</strong> <?= $booking['departure_date'] ?></p>
                <p><strong>Total Price:</strong> $<?= $booking['total_price'] ?></p>

                <!-- Cancel button -->
                <form action="cancel_booking.php" method="GET" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                    <input type="hidden" name="id" value="<?= $booking['id'] ?>">
                    <button type="submit" class="cancel-btn">Cancel Booking</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
                        <a href="index.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Book Another
                         </a>
                         <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
