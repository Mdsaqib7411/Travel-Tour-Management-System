<?php
// Database connection
$host = 'localhost';
$user = 'root';
$password = ''; // Update if your MySQL has a password
$dbname = 'travel_db';

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Capture POST data (sanitize it!)
$title = $_POST['title'];
$description = $_POST['description'];
$location = $_POST['location'];
$price = (float) $_POST['price'];
$discount = (int) $_POST['discount'];
$image_path = $_POST['image_path'];
$rating = (float) $_POST['rating'];

$sql = "INSERT INTO destinations (title, description, location, price, discount, image_path, rating) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssddsd", $title, $description, $location, $price, $discount, $image_path, $rating);

if ($stmt->execute()) {
    echo "Destination added successfully.";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
