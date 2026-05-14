<?php
require_once 'includes/session_handler.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Bank Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h1>🩸 Blood Bank System</h1>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <?php if (is_logged_in()): ?>
                    <li><a href="<?php echo $_SESSION['role']; ?>/dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register_donor.php">Register as Donor</a></li>
                    <li><a href="register_patient.php">Register as Patient</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <h2>Welcome to Blood Bank Management System</h2>
            <p>Connecting donors with patients in need of blood transfusions</p>
            
            <?php if (is_logged_in()): ?>
                <div class="user-greeting">
                    <p>Welcome back, <strong><?php echo $_SESSION['username']; ?></strong>!</p>
                    <a href="<?php echo $_SESSION['role']; ?>/dashboard.php" class="btn-primary">Go to Dashboard</a>
                </div>
            <?php else: ?>
                <div class="hero-buttons">
                    <a href="login.php" class="btn-primary">Login</a>
                    <a href="register_donor.php" class="btn-secondary">Register as Donor</a>
                    <a href="register_patient.php" class="btn-secondary">Register as Patient</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <h3>Our Features</h3>
            <div class="feature-grid">
                <div class="feature-card">
                    <h4>For Admins</h4>
                    <p>Manage hospitals, monitor blood stock, and view system records</p>
                </div>
                <div class="feature-card">
                    <h4>For Hospitals</h4>
                    <p>Manage blood inventory and respond to blood requests</p>
                </div>
                <div class="feature-card">
                    <h4>For Donors</h4>
                    <p>Register, donate blood, and track donation history</p>
                </div>
                <div class="feature-card">
                    <h4>For Patients</h4>
                    <p>Search blood availability and request blood types</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Blood Bank Management System. All rights reserved.</p>
    </footer>
</body>
</html>
