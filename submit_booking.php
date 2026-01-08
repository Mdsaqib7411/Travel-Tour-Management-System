<?php
session_start();
require 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Invalid CSRF token. Please try again.");
    }

    try {
        // Clean and validate inputs
        $destination_name = trim($_POST['destination'] ?? '');
        $guests = (int) ($_POST['guests'] ?? 1);
        $arrival = $_POST['arrival'] ?? '';
        $departure = $_POST['departure'] ?? '';

        if (!$destination_name || !$arrival || !$departure || $guests < 1) {
            die("Please fill all fields correctly.");
        }

        $user_id = $_SESSION['user_id'] ?? null;
        if (!$user_id) {
            header("Location: login.php");
            exit;
        }

        // Get destination ID
        $stmt = $pdo->prepare("SELECT id FROM destinations WHERE title = ?");
        $stmt->execute([$destination_name]);
        $destination = $stmt->fetch();
        if (!$destination) {
            die("Destination not found.");
        }

        $destination_id = $destination['id'];

        // Calculate total price
        $arrival_ts = strtotime($arrival);
        $departure_ts = strtotime($departure);
        $days = ($departure_ts - $arrival_ts) / (60 * 60 * 24);
        if ($days < 1) {
            die("Departure date must be after arrival date.");
        }

        $price_per_day = 100;
        $total_price = $price_per_day * $days * $guests;

        // Insert booking
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, destination_id, guests, arrival_date, departure_date, total_price)
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $destination_id, $guests, $arrival, $departure, $total_price]);

        header("Location: bookings.php?success=1");
        exit;
    } catch (Exception $e) {
        http_response_code(500);
        echo "Booking failed: " . htmlspecialchars($e->getMessage());
    }
} else {
    http_response_code(405);
    echo "Method not allowed.";
}
?>
