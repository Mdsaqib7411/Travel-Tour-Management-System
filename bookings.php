<?php
session_start();
require __DIR__ . '/config/db.php'; // Use absolute path

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Fetch bookings with destination info
    $stmt = $pdo->prepare("
        SELECT b.*, d.title AS destination_name 
        FROM bookings b 
        INNER JOIN destinations d ON b.destination_id = d.id 
        WHERE b.user_id = ? 
        ORDER BY b.arrival_date DESC
    ");
    $stmt->execute([$user_id]);
    $bookings = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error fetching bookings: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .booking-table {
            margin-top: 20px;
        }
        .success-message {
            color: green;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h2>Your Bookings</h2>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success success-message">
                Booking submitted successfully!
            </div>
        <?php endif; ?>

        <?php if (!empty($bookings)): ?>
            <div class="table-responsive booking-table">
                <table class="table table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Destination</th>
                            <th>Guests</th>
                            <th>Arrival</th>
                            <th>Departure</th>
                            <th>Total Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?= htmlspecialchars($booking['destination_name']) ?></td>
                                <td><?= (int)$booking['guests'] ?></td>
                                <td><?= htmlspecialchars($booking['arrival_date']) ?></td>
                                <td><?= htmlspecialchars($booking['departure_date']) ?></td>
                                <td>$<?= number_format($booking['total_price'], 2) ?></td>
                                <td>
                                    <a href="view_booking.php?id=<?= $booking['id'] ?>" class="btn btn-sm btn-primary">View</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                         <a href="index.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to home page
                    </a>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                You have no bookings yet.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['canceled']) && $_GET['canceled'] == 1): ?>
            <div class="alert alert-success">
                Booking canceled successfully.
                <a href="index.php" class="alert-link">Book Another</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>