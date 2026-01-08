<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    try {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);
        
        // Send email notification (optional)
        $to = "your@email.com";
        $subject = "New Contact Form Submission";
        $body = "Name: $name\nEmail: $email\nMessage:\n$message";
        mail($to, $subject, $body);
        
        header("Location: contact.php?success=1");
        exit();
    } catch (PDOException $e) {
        $error = "Message sending failed: " . $e->getMessage();
    }
}
?>