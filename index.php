<?php
if (session_status() === PHP_SESSION_NONE)
session_start();
	 {
   
}
if (empty($_SESSION['csrf_token']))
 {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_SESSION['user_id'])) {
    include 'auth.php';
    exit();
}

require_once 'config/db.php';

// Fetch destinations for the dropdown
$stmt = $pdo->query("SELECT id, title, price, discount FROM destinations");
$destinations = $stmt->fetchAll(PDO::FETCH_ASSOC);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book'])) {
    $user_id = $_SESSION['user_id'];
    $destination_id = intval($_POST['destination_id']);
    $guests = intval($_POST['guests']);
    $arrival = $_POST['arrival'];
    $departure = $_POST['departure'];

    // Validate date input
    if (strtotime($arrival) >= strtotime($departure)) {
        $error = "Departure date must be after arrival date.";
    } else {
        // Get destination price and discount
        $stmt = $pdo->prepare("SELECT price, discount FROM destinations WHERE id = ?");
        $stmt->execute([$destination_id]);
        $destination = $stmt->fetch();

        if ($destination) {
            $days = (strtotime($departure) - strtotime($arrival)) / (60 * 60 * 24);
            $total_price = $destination['price'] * $guests * $days * (1 - ($destination['discount'] / 100));

            try {
                $stmt = $pdo->prepare("INSERT INTO bookings (user_id, destination_id, guests, arrival_date, departure_date, total_price) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $destination_id, $guests, $arrival, $departure, $total_price]);

                header("Location: bookings.php?success=1");
                exit();
            } catch (PDOException $e) {
                $error = "Booking failed: " . $e->getMessage();
            }
        } else {
            $error = "Invalid destination selected.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tours & Travel Web Application</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="css/main.css">
</head>
<body>
    <!-- Header Section Starts -->
    <header>
        <nav class="navbar">
            <a href="#home" class="logo">travel<span>.</span></a>
            <button class="menu-toggle" aria-label="Toggle navigation menu" aria-expanded="false">
                <img src="images/icons8-open.png" alt="Menu" class="menu-icon">
                <img src="images/icons8-close.png" alt="Close Menu" class="close-icon">
            </button>
            <ul class="nav-links" id="nav-links">
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#feature">Feature</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#gallery">Gallery</a></li>
                <li><a href="#review">Review</a></li>
                <li><a href="#contact">Contact</a></li>
                <!-- <li><a href="#newsletter">Newsletter</a></li> -->
                <li><a href="logout.php">Logout</a></li>
                <li><a href="my_booking.php">My Booking </a></li>
            </ul>
            <div class="menu-overlay" id="menu-overlay"></div>
        </nav>
    </header>
    <!-- Header Section Ends -->
<!-- Spinner Overlay -->
<div id="spinner-overlay" style="display:none; position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);z-index:9999;justify-content:center;align-items:center;">
  <div class="spinner"></div>
</div>

<style>
.spinner {
  width: 60px;
  height: 60px;
  border: 6px solid #f3f3f3;
  border-top: 6px solid #3498db;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}
</style>
<script>
document.getElementById("booking-form").addEventListener("submit", function (e) {
  e.preventDefault();
  document.getElementById("spinner-overlay").style.display = "flex";

  const formData = new FormData(this);

  // Adjust URL if needed
  fetch("submit_booking.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    setTimeout(() => {
      document.getElementById("spinner-overlay").style.display = "none";
      window.location.href = "my_booking.php"; // redirect after fake payment
    }, 2000); // simulate delay
  });
});
</script>

    <!-- Home Section Starts -->
    <section class="home" id="home">
        <div class="video">
            <video src="images/video1.mp4" loop muted autoplay></video>
        </div>

        <div class="content">
            <h1>Explore New Places, <br>Adventure Awaits.</h1>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet reprehenderit a quidem repudiandae culpa laudantium, voluptatem eos sunt dolorem officia.</p>
        </div>

        <div class="form-container">
            <form action="index.php" method="POST">
                <h3>Search Your Destination</h3>
                <?php if ($error): ?>
                    <p class="error"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>
                <span>Destination</span>
                <select name="destination_id" required>
                    <option value="">Select a destination</option>
                    <?php foreach ($destinations as $dest): ?>
                        <option value="<?php echo $dest['id']; ?>">
                            <?php echo htmlspecialchars($dest['title']) . ' ($' . number_format($dest['price'], 2) . ', ' . $dest['discount'] . '% off)'; ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <span>Guest Members</span>
                <input type="number" name="guests" placeholder="Number of people" min="1" required>

                <span>Arrivals</span>
                <input type="date" name="arrival" required>

                <span>Leaving</span>
                <input type="date" name="departure" required>

                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">


                <input type="submit" name="book" value="Book Now">
            </form>
        </div>
    </section>
    <!-- Home Section Ends -->

    <!-- Feature Section Starts -->
    <section class="feature" id="feature">
        <h1 class="heading"><span>f</span>eatured <span>l</span>ocations</h1>
        <div class="card-container">
            <div class="card">
                <span class="discount">-35%</span>
                <img src="images/featued-img-1.jpg" alt="Hawaii">
                <div class="content">
                    <h3 class="title">Hawaii</h3>
                    <p class="location">USA</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="destination-price">$700</p>
                    <p class="destination-description">
                        Hawaii offers stunning beaches, volcanic landscapes, and rich Polynesian culture, making it a perfect tropical getaway.
                    </p>
                    <button class="btn details-btn">Details</button>
                </div>
            </div>

            <div class="card">
                <span class="discount">-25%</span>
                <img src="images/featued-img-2.jpg" alt="Egypt">
                <div class="content">
                    <h3 class="title">Egypt</h3>
                    <p class="location">North Africa</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="destination-price">$700</p>
                    <p class="destination-description">
                        Explore the ancient wonders of Egypt, from the Pyramids of Giza to the temples of Luxor, steeped in history and mystery.
                    </p>
                    <button class="btn details-btn">Details</button>
                </div>
            </div>

            <div class="card">
                <span class="discount">-45%</span>
                <img src="images/featued-img-3.jpg" alt="India">
                <div class="content">
                    <h3 class="title">India</h3>
                    <p class="location">South Asia</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="destination-price">$700</p>
                    <p class="destination-description">
                        India is a land of vibrant culture, majestic palaces, and spiritual landmarks like the Taj Mahal, offering a diverse travel experience.
                    </p>
                    <button class="btn details-btn">Details</button>
                </div>
            </div>

            <div class="card">
                <span class="discount">-15%</span>
                <img src="images/featued-img-4.jpg" alt="Abu Dhabi">
                <div class="content">
                    <h3 class="title">Abu Dhabi</h3>
                    <p class="location">United Arab Emirates</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="destination-price">$700</p>
                    <p class="destination-description">
                        Abu Dhabi, the capital of the United Arab Emirates, is a dazzling blend of modernity, luxury, and rich Arabian heritage.
                    </p>
                    <button class="btn details-btn">Details</button>
                </div>
            </div>

            <div class="card">
                <img src="https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=600" alt="Bora Bora">
                <div class="content">
 
                    <h3 class="title">Bora Bora</h3>
                    <p class="location">New Zealand</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="destination-price">$700</p>
                    <p class="destination-description">
                        The epitome of romance, Bora Bora is one of the best travel destinations in the World. This place is known for its luxurious stays and adventurous activities.
                    </p>
                    <button class="btn details-btn">Details</button>
                </div>
            </div>

            <div class="card">
                <img src="https://images.unsplash.com/photo-1526392060635-9d6019884377?w=600" alt="Machu Picchu">
                <div class="content">
                    
                    <h3 class="title">Machu Picchu</h3>
                    <p class="location">Peru</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="destination-price">$600</p>
                    <p class="destination-description">
                        Huayna Picchu is a mountain in Peru, rising over Machu Picchu, the so-called Lost City of Incas. This place is popular among tourists as the sunrise from the Sun Gate is simply spectacular.
                    </p>
                    <button class="btn details-btn">Details</button>
                </div>
            </div>
        </div>
    </section>
    <!-- Feature Section Ends -->

    <!-- About Section Starts -->
    <section class="about" id="about">
        <h1 class="heading"><span>a</span>bout <span>u</span>s</h1>
        <div class="row">
            <div class="image">
                <img src="images/about-img.png" alt="About Us">
            </div>
            <div class="content">
                <h3>Why Choose Us?</h3>
                <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quaerat sapiente repellat modi, quidem quibusdam laudantium error expedita rem cum maxime voluptatem, laborum illum minima saepe voluptate eum ducimus ullam debitis.</p>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta, autem.</p>
                <!-- <a href="#"><button class="btn btn-secondary">Read More</button></a> -->
                <a href="#"><button class="btn">Get Started</button></a>
            </div>
        </div>
    </section>
    <!-- About Section Ends -->

    <!-- Gallery Section Starts -->
    <section class="gallery" id="gallery">
        <h1 class="heading"><span>g</span>allery</h1>
        <div class="box-container">
            <div class="box">
                <img src="images/gallery-img-1.jpg" alt="Gallery Image 1">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="#" class="fas fa-share"></a>
                    <a href="#" class="fas fa-search"></a>
                </div>
            </div>
            <div class="box">
                <img src="images/gallery-img-2.jpg" alt="Gallery Image 2">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="#" class="fas fa-share"></a>
                    <a href="#" class="fas fa-search"></a>
                </div>
            </div>
            <div class="box">
                <img src="images/gallery-img-3.jpg" alt="Gallery Image 3">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="#" class="fas fa-share"></a>
                    <a href="#" class="fas fa-search"></a>
                </div>
            </div>
            <div class="box">
                <img src="images/gallery-img-4.jpg" alt="Gallery Image 4">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="#" class="fas fa-share"></a>
                    <a href="#" class="fas fa-search"></a>
                </div>
            </div>
            <div class="box">
                <img src="images/gallery-img-5.jpg" alt="Gallery Image 5">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="#" class="fas fa-share"></a>
                    <a href="#" class="fas fa-search"></a>
                </div>
            </div>
            <div class="box">
                <img src="images/gallery-img-6.jpg" alt="Gallery Image 6">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="#" class="fas fa-share"></a>
                    <a href="#" class="fas fa-search"></a>
                </div>
            </div>
        </div>
    </section>
    <!-- Gallery Section Ends -->

    <!-- Review Section Starts -->
    <section class="review" id="review">
        <h1 class="heading"><span>r</span>eview</h1>
        <div class="box-container">
            <div class="box">
                <div class="image">
                    <img src="images/pic-2.png" alt="Tusar">
                </div>
                <div class="content">
                    <h3>Tusar</h3>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Explicabo repellendus at quasi possimus ipsum excepturi delectus modi voluptatibus necessitatibus tenetur!</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="image">
                    <img src="images/pic-3.png" alt="Abhishek">
                </div>
                <div class="content">
                    <h3>Abhishek</h3>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Explicabo repellendus at quasi possimus ipsum excepturi delectus modi voluptatibus necessitatibus tenetur!</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <i class="far fa-star"></i>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="image">
                    <img src="images/pic-4.png" alt="Vinood">
                </div>
                <div class="content">
                    <h3>Vinood</h3>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Explicabo repellendus at quasi possimus ipsum excepturi delectus modi voluptatibus necessitatibus tenetur!</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Review Section Ends -->

    <!-- Contact Section Starts -->
    <section class="contact" id="contact">
        <h1 class="heading"><span>c</span>ontact <span>u</span>s</h1>
        <div class="row">
            <div class="contact-info">
                <div class="box">
                    <h3><i class="fas fa-home"></i> Address</h3>
                    <p>MP,<br>Bhopal,<br>462030.</p>
                </div>
                <div class="box">
                    <h3><i class="fas fa-envelope"></i> E-mail</h3>
                    <p>mdsaqibhussain123@gmail.com</p>
                </div>
                <div class="box">
                    <h3><i class="fas fa-phone"></i> Phone</h3>
                    <p>+91 7295 886 601</p>

    <div class="icons">
        <a href="https://www.instagram.com/saqib_4_uu/" class="fab fa-instagram"></a>
        <a href="https://github.com/Mdsaqib7411" class="fab fa-github"></a>
        <a href="https://www.linkedin.com/in/md-saqib-hussain-7411L7295/" class="fab fa-linkedin"></a>
    </div>
                </div>
            </div>
            <div class="contact-form-container">
                <!-- Contact Form -->
                 <?php $csrf_token = generateCsrfToken(); ?>
<form id="contactForm">
    <h3>Get in Touch</h3>
    <div class="input-box">
        <input type="text" name="name" placeholder="Full name" required>
        <input type="email" name="email" placeholder="E-mail" required>
    </div>
    <textarea name="message" cols="30" rows="10" placeholder="Message" required></textarea>
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
    <input type="submit" value="Send Message">
</form>

<!-- SweetAlert2 Script -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- AJAX Submission Script -->
<script>
document.getElementById("contactForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    fetch("submit_contact.php", {  // Use your PHP handler file here
        method: "POST",
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        Swal.fire({
            icon: data.status === 'success' ? 'success' : 'error',
            title: data.status === 'success' ? 'Message Sent!' : 'Error',
            text: data.message,
            timer: 3000,
            showConfirmButton: false
        });
        if (data.status === 'success') {
            form.reset();
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Something went wrong! Please try again.',
            timer: 3000,
            showConfirmButton: false
        });
        console.error('Fetch error:', error);
    });
});
</script>



            </div>
        </div>
    </section>
    <!-- Contact Section Ends -->

    <!-- Newsletter Section Starts -->
<!-- <section class="newsletter" id="newsletter">
    <div class="container">
        <h1>Sign Up for 25% Discount</h1>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Corporis animi numquam ab rerum fuga obcaecati mollitia maiores dolorum aliquam nulla.</p>
        <form action="">
            <input type="email" placeholder="Enter your email">
            <input type="submit" value="Sign Up">
        </form>
    </div>
</section> -->
<!-- Newsletter Section Ends -->

<!-- Footer Section Starts -->

<!-- Footer Section Ends -->

    <!-- JavaScript for Menu Toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const menuToggle = document.querySelector('.menu-toggle');
            const navLinks = document.querySelector('.nav-links');
            const menuOverlay = document.querySelector('.menu-overlay');

            menuToggle.addEventListener('click', () => {
                const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
                menuToggle.setAttribute('aria-expanded', !isExpanded);
                menuToggle.classList.toggle('active');
                navLinks.classList.toggle('active');
                menuOverlay.classList.toggle('active');
            });

            menuOverlay.addEventListener('click', () => {
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.classList.remove('active');
                navLinks.classList.remove('active');
                menuOverlay.classList.remove('active');
            });
        });
    </script>
</body>
</html>