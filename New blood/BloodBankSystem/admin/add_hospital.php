<?php
require_once '../includes/session_handler.php';
require_once '../includes/auth.php';
require_once '../includes/db_connection.php';

require_admin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hospital_name = trim($_POST['hospital_name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    $city = trim($_POST['city'] ?? '');

    if (empty($hospital_name) || empty($address) || empty($contact) || empty($username) || 
        empty($password) || empty($confirm_password) || empty($city)) {
        $error = "All fields are required!";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    } elseif (username_exists($username, 'hospitals')) {
        $error = "Username already exists!";
    } else {
        $hospital_name = $conn->real_escape_string($hospital_name);
        $address = $conn->real_escape_string($address);
        $contact = $conn->real_escape_string($contact);
        $username = $conn->real_escape_string($username);
        $email = $conn->real_escape_string($email);
        $city = $conn->real_escape_string($city);
        $hashed_password = hash_password($password);

        $query = "INSERT INTO hospitals (hospital_name, address, contact, username, email, password, city) 
                  VALUES ('$hospital_name', '$address', '$contact', '$username', '$email', '$hashed_password', '$city')";

        if ($conn->query($query)) {
            $success = "Hospital added successfully!";
        } else {
            $error = "Failed to add hospital. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Hospital - Blood Bank System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h1>🩸 Blood Bank System</h1>
            </div>
            <ul class="nav-links">
                <li><a href="../index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li class="active"><a href="add_hospital.php">Add Hospital</a></li>
                <li><a href="manage_hospitals.php">Manage Hospitals</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <section class="admin-section">
        <div class="container">
            <div class="admin-form-container">
                <h2>Add New Hospital</h2>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" class="form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="hospital_name">Hospital Name:</label>
                            <input type="text" name="hospital_name" id="hospital_name" required>
                        </div>
                        <div class="form-group">
                            <label for="city">City:</label>
                            <input type="text" name="city" id="city" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="address">Address:</label>
                            <input type="text" name="address" id="address" required>
                        </div>
                        <div class="form-group">
                            <label for="contact">Contact Number:</label>
                            <input type="tel" name="contact" id="contact" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" name="email" id="email">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="username">Username (Login):</label>
                            <input type="text" name="username" id="username" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <input type="password" name="password" id="password" required>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirm Password:</label>
                            <input type="password" name="confirm_password" id="confirm_password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">Add Hospital</button>
                    <a href="dashboard.php" class="btn-secondary">Back to Dashboard</a>
                </form>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Blood Bank Management System. All rights reserved.</p>
    </footer>
</body>
</html>
