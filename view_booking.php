<?php
require __DIR__ . '/config/db.php';

if (!isset($_GET['id'])) {
    header('Location: user_dashboard.php?error=Booking ID is required');
    exit;
}

$bookingId = intval($_GET['id']);
$userId = $_SESSION['user_id'] ?? null; // Assuming you have user session

try {
    $stmt = $pdo->prepare("
        SELECT b.*, 
               d.title AS destination_name,
               d.location AS destination_location,
               d.description AS destination_description,
               d.image_path AS destination_image
        FROM bookings b
        LEFT JOIN destinations d ON b.destination_id = d.id
        WHERE b.id = :id AND b.user_id = :user_id
    ");
    $stmt->execute([':id' => $bookingId, ':user_id' => $userId]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {
        header('Location: user_dashboard.php?error=Booking not found');
        exit;
    }

    // Calculate duration
    $arrival = new DateTime($booking['arrival_date']);
    $departure = new DateTime($booking['departure_date']);
    $duration = $arrival->diff($departure);
    
} catch (PDOException $e) {
    die("Error fetching booking: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Booking #<?= $booking['id'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .booking-header {
            background-color: #0d6efd;
            color: white;
        }
        .img-container {
            height: 250px;
            overflow: hidden;
            border-radius: 8px;
        }
        .img-container img {
            object-fit: cover;
            width: 100%;
            height: 100%;
        }
        .badge-pending {
            background-color: #ffc107;
            color: #212529;
        }
        .badge-confirmed {
            background-color: #198754;
        }
        .badge-cancelled {
            background-color: #dc3545;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0">
                        <i class="bi bi-journal-text"></i> My Booking Details
                    </h2>
                    <a href="bookings.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to booking status
                    </a>
                </div>

                <?php if (isset($_GET['message'])): ?>
                    <div class="alert alert-success alert-dismissible fade show mb-4">
                        <?= htmlspecialchars($_GET['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="card shadow-sm mb-4">
                    <div class="card-header booking-header">
                        <h4 class="mb-0">Booking #<?= $booking['id'] ?></h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="img-container mb-3">
                                    <?php if ($booking['destination_image']): ?>
                                        <img src="<?= htmlspecialchars($booking['destination_image']) ?>" 
                                             alt="<?= htmlspecialchars($booking['destination_name']) ?>">
                                    <?php else: ?>
                                        <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                                            <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <h5><?= htmlspecialchars($booking['destination_name']) ?></h5>
                                <p class="text-muted">
                                    <i class="bi bi-geo-alt"></i> 
                                    <?= htmlspecialchars($booking['destination_location']) ?>
                                </p>
                                <p><?= htmlspecialchars($booking['destination_description']) ?></p>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <h5 class="border-bottom pb-2">Trip Details</h5>
                                    <dl class="row">
                                        <dt class="col-sm-4">Status</dt>
                                        <dd class="col-sm-8">
                                            <span class="badge rounded-pill 
                                                <?= $booking['status'] === 'confirmed' ? 'badge-confirmed' : 
                                                   ($booking['status'] === 'cancelled' ? 'badge-cancelled' : 'badge-pending') ?>">
                                                <?= ucfirst($booking['status']) ?>
                                            </span>
                                        </dd>
                                        
                                        <dt class="col-sm-4">Dates</dt>
                                        <dd class="col-sm-8">
                                            <?= date('M j, Y', strtotime($booking['arrival_date'])) ?> - 
                                            <?= date('M j, Y', strtotime($booking['departure_date'])) ?>
                                            <div class="text-muted small">
                                                (<?= $duration->format('%a nights') ?>)
                                            </div>
                                        </dd>
                                        
                                        <dt class="col-sm-4">Guests</dt>
                                        <dd class="col-sm-8"><?= $booking['guests'] ?></dd>
                                        
                                        <dt class="col-sm-4">Booked On</dt>
                                        <dd class="col-sm-8">
                                            <?= date('M j, Y', strtotime($booking['created_at'])) ?>
                                        </dd>
                                    </dl>
                                </div>
                                
                                <div class="mb-4">
                                    <h5 class="border-bottom pb-2">Payment Summary</h5>
                                    <dl class="row">
                                        <dt class="col-sm-4">Total Price</dt>
                                        <dd class="col-sm-8">$<?= number_format($booking['total_price'], 2) ?></dd>
                                        
                                        <dt class="col-sm-4">Price per night</dt>
                                        <dd class="col-sm-8">
                                            $<?= number_format($booking['total_price'] / max(1, $duration->days * $booking['guests']), 2) ?>
                                        </dd>
                                    </dl>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="contact.php" class="btn btn-outline-primary">
                                        <i class="bi bi-question-circle"></i> Need Help?
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>