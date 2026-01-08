<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];

    try {
        $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email) VALUES (?)");
        $stmt->execute([$email]);
        
        // Send welcome email (optional)
        $subject = "Thanks for subscribing!";
        $body = "Thank you for subscribing to our newsletter. You'll receive 25% discount on your first booking!";
        mail($email, $subject, $body);
        
        header("Location: index.php?subscribed=1");
        exit();
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate entry
            header("Location: index.php?already_subscribed=1");
        } else {
            $error = "Subscription failed: " . $e->getMessage();
        }
    }
}
?>