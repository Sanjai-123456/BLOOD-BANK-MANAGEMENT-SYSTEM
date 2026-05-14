<?php
require_once '../includes/session_handler.php';
require_once '../includes/auth.php';
require_once '../includes/db_connection.php';

require_admin();

$user_id = get_user_id();
$username = $_SESSION['username'];

// Get statistics
$hospitals_count = $conn->query("SELECT COUNT(*) as count FROM hospitals")->fetch_assoc()['count'];
$donors_count = $conn->query("SELECT COUNT(*) as count FROM donors")->fetch_assoc()['count'];
$patients_count = $conn->query("SELECT COUNT(*) as count FROM patients")->fetch_assoc()['count'];
$pending_requests = $conn->query("SELECT COUNT(*) as count FROM blood_requests WHERE status = 'Pending'")->fetch_assoc()['count'];

// Get blood inventory summary
$blood_inventory = $conn->query("
    SELECT blood_type, SUM(quantity) as total_units, COUNT(DISTINCT hospital_id) as hospitals
    FROM blood_inventory
    GROUP BY blood_type
    ORDER BY blood_type
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Blood Bank System</title>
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
                <li class="active"><a href="dashboard.php">Dashboard</a></li>
                <li><a href="add_hospital.php">Add Hospital</a></li>
                <li><a href="manage_hospitals.php">Manage Hospitals</a></li>
                <li><a href="../logout.php">Logout (<?php echo $username; ?>)</a></li>
            </ul>
        </div>
    </nav>

    <section class="dashboard">
        <div class="container">
            <h2>Admin Dashboard</h2>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo $hospitals_count; ?></h3>
                    <p>Hospitals</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $donors_count; ?></h3>
                    <p>Donors</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $patients_count; ?></h3>
                    <p>Patients</p>
                </div>
                <div class="stat-card alert-card">
                    <h3><?php echo $pending_requests; ?></h3>
                    <p>Pending Requests</p>
                </div>
            </div>

            <div class="dashboard-section">
                <h3>Blood Inventory Summary</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Blood Type</th>
                            <th>Total Units</th>
                            <th>Hospitals</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($blood_inventory as $inv): ?>
                            <tr>
                                <td><?php echo $inv['blood_type']; ?></td>
                                <td><?php echo $inv['total_units']; ?></td>
                                <td><?php echo $inv['hospitals']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="dashboard-section">
                <h3>Quick Actions</h3>
                <ul class="action-list">
                    <li><a href="add_hospital.php" class="btn-primary">Add New Hospital</a></li>
                    <li><a href="manage_hospitals.php" class="btn-secondary">Manage Hospitals</a></li>
                    <li><a href="view_system_records.php" class="btn-secondary">View System Records</a></li>
                </ul>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Blood Bank Management System. All rights reserved.</p>
    </footer>
</body>
</html>
