<?php
require_once 'includes/session_handler.php';
require_once 'includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $role = $_POST['role'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($role) || empty($username) || empty($password)) {
        $error = "All fields are required!";
    } else {
        switch ($role) {
            case 'admin':
                if (admin_login($username, $password)) {
                    header("Location: admin/dashboard.php");
                    exit();
                } else {
                    $error = "Invalid admin credentials!";
                }
                break;
            case 'hospital':
                if (hospital_login($username, $password)) {
                    header("Location: hospital/dashboard.php");
                    exit();
                } else {
                    $error = "Invalid hospital credentials!";
                }
                break;
            case 'donor':
                if (donor_login($username, $password)) {
                    header("Location: donor/donor_dashboard.php");
                    exit();
                } else {
                    $error = "Invalid donor credentials!";
                }
                break;
            case 'patient':
                if (patient_login($username, $password)) {
                    header("Location: patient/patient_dashboard.php");
                    exit();
                } else {
                    $error = "Invalid patient credentials!";
                }
                break;
            default:
                $error = "Invalid role selected!";
        }
    }
}

if (isset($_GET['timeout'])) {
    $error = "Your session has expired. Please login again.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Blood Bank System</title>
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
                <li><a href="register_donor.php">Register as Donor</a></li>
                <li><a href="register_patient.php">Register as Patient</a></li>
            </ul>
        </div>
    </nav>

    <section class="login-section">
        <div class="container">
            <div class="login-form-container">
                <h2>Login</h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" class="form">
                    <div class="form-group">
                        <label for="role">Select Role:</label>
                        <select name="role" id="role" required>
                            <option value="">-- Select Role --</option>
                            <option value="admin">Admin</option>
                            <option value="hospital">Hospital</option>
                            <option value="donor">Donor</option>
                            <option value="patient">Patient</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" name="username" id="username" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" name="password" id="password" required>
                    </div>

                    <button type="submit" class="btn-primary">Login</button>
                </form>

                <p class="registration-link">
                    Don't have an account? 
                    <a href="register_donor.php">Register as Donor</a> or 
                    <a href="register_patient.php">Register as Patient</a>
                </p>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Blood Bank Management System. All rights reserved.</p>
    </footer>
</body>
</html>
