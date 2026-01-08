<?php
session_start();
require 'config/db.php';

$user_id = $_SESSION['user_id'] ?? null;
$id = $_GET['id'] ?? null;

if (!$user_id || !$id) {
    die("Invalid access.");
}

$stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);

header("Location: bookings.php?canceled=1");
exit;
?>
