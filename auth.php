<?php
// Start session only if not already active
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Generate CSRF token if it doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login & Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <!-- Login Section -->
            <section class="card p-4 mb-4" id="login-section">
                <h3 class="text-center mb-3">Login</h3>
                <form action="login.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="mb-3 position-relative">
                        <input type="password" name="password" id="login-password" class="form-control" placeholder="Password" required>
                        <span class="position-absolute top-50 end-0 translate-middle-y me-3" onclick="togglePassword('login-password')" style="cursor:pointer;">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                </form>
                <div class="text-center mt-3">
                    <a href="javascript:void(0);" onclick="toggleAuth('register')">Don't have an account? Register</a>
                </div>
            </section>

            <!-- Register Section -->
            <section class="card p-4" id="register-section" style="display:none;">
                <h3 class="text-center mb-3">Register</h3>
                <form action="register.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="mb-3 position-relative">
                        <input type="password" name="password" id="register-password" class="form-control" placeholder="Password" required>
                        <span class="position-absolute top-50 end-0 translate-middle-y me-3" onclick="togglePassword('register-password')" style="cursor:pointer;">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <button type="submit" name="register" class="btn btn-success w-100">Register</button>
                </form>
                <div class="text-center mt-3">
                    <a href="javascript:void(0);" onclick="toggleAuth('login')">Already have an account? Login</a>
                </div>
            </section>

        </div>
    </div>
</div>

<script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    function toggleAuth(section) {
        document.getElementById('login-section').style.display = section === 'login' ? 'block' : 'none';
        document.getElementById('register-section').style.display = section === 'register' ? 'block' : 'none';
    }
</script>

</body>
</html>
