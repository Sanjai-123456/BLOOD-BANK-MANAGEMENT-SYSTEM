<?php
require_once '../includes/session_handler.php';
require_once '../includes/auth.php';
require_once '../includes/db_connection.php';

require_admin();

$action = $_GET['action'] ?? '';
$hospital_id = $_GET['id'] ?? '';
$error = '';
$success = '';

// Handle delete
if ($action === 'delete' && $hospital_id) {
    $hospital_id = intval($hospital_id);
    if ($conn->query("DELETE FROM hospitals WHERE hospital_id = $hospital_id")) {
        $success = "Hospital deleted successfully!";
    } else {
        $error = "Failed to delete hospital.";
    }
}

// Handle status update
if ($action === 'toggle' && $hospital_id) {
    $hospital_id = intval($hospital_id);
    $hospital = $conn->query("SELECT is_active FROM hospitals WHERE hospital_id = $hospital_id")->fetch_assoc();
    $new_status = $hospital['is_active'] ? 0 : 1;
    if ($conn->query("UPDATE hospitals SET is_active = $new_status WHERE hospital_id = $hospital_id")) {
        $success = "Hospital status updated successfully!";
    }
}

// Get all hospitals
$hospitals = $conn->query("SELECT * FROM hospitals ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Hospitals - Blood Bank System</title>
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
                <li><a href="add_hospital.php">Add Hospital</a></li>
                <li class="active"><a href="manage_hospitals.php">Manage Hospitals</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <section class="admin-section">
        <div class="container">
            <h2>Manage Hospitals</h2>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Hospital Name</th>
                            <th>City</th>
                            <th>Contact</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($hospitals) > 0): ?>
                            <?php foreach ($hospitals as $hospital): ?>
                                <tr>
                                    <td><?php echo $hospital['hospital_name']; ?></td>
                                    <td><?php echo $hospital['city']; ?></td>
                                    <td><?php echo $hospital['contact']; ?></td>
                                    <td><?php echo $hospital['username']; ?></td>
                                    <td><?php echo $hospital['email']; ?></td>
                                    <td>
                                        <span class="badge <?php echo $hospital['is_active'] ? 'badge-success' : 'badge-danger'; ?>">
                                            <?php echo $hospital['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($hospital['created_at'])); ?></td>
                                    <td>
                                        <a href="?action=toggle&id=<?php echo $hospital['hospital_id']; ?>" class="btn-small btn-secondary">
                                            <?php echo $hospital['is_active'] ? 'Deactivate' : 'Activate'; ?>
                                        </a>
                                        <a href="?action=delete&id=<?php echo $hospital['hospital_id']; ?>" class="btn-small btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8">No hospitals found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <a href="dashboard.php" class="btn-primary">Back to Dashboard</a>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Blood Bank Management System. All rights reserved.</p>
    </footer>
</body>
</html>
