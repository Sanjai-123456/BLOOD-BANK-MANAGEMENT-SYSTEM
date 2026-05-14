<?php
require_once '../includes/session_handler.php';
require_once '../includes/auth.php';
require_once '../includes/db_connection.php';

require_hospital();

$hospital_id = get_user_id();

// Get hospital info
$hospital = $conn->query("SELECT * FROM hospitals WHERE hospital_id = $hospital_id")->fetch_assoc();

// Get statistics
$blood_types_count = $conn->query("SELECT COUNT(DISTINCT blood_type) as count FROM blood_inventory WHERE hospital_id = $hospital_id")->fetch_assoc()['count'];
$total_units = $conn->query("SELECT SUM(quantity) as total FROM blood_inventory WHERE hospital_id = $hospital_id")->fetch_assoc()['total'] ?? 0;
$pending_requests = $conn->query("SELECT COUNT(*) as count FROM blood_requests WHERE hospital_id = $hospital_id AND status = 'Pending'")->fetch_assoc()['count'];

// Get recent inventory
$inventory = $conn->query("
    SELECT * FROM blood_inventory 
    WHERE hospital_id = $hospital_id 
    ORDER BY last_updated DESC 
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Dashboard - Blood Bank System</title>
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
                <li><a href="manage_inventory.php">Manage Inventory</a></li>
                <li><a href="view_requests.php">View Requests</a></li>
                <li><a href="../logout.php">Logout (<?php echo $hospital['hospital_name']; ?>)</a></li>
            </ul>
        </div>
    </nav>

    <section class="dashboard">
        <div class="container">
            <h2><?php echo $hospital['hospital_name']; ?> Dashboard</h2>
            <p>Address: <?php echo $hospital['address']; ?> | City: <?php echo $hospital['city']; ?> | Contact: <?php echo $hospital['contact']; ?></p>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo $blood_types_count; ?></h3>
                    <p>Blood Types</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $total_units; ?></h3>
                    <p>Total Units</p>
                </div>
                <div class="stat-card alert-card">
                    <h3><?php echo $pending_requests; ?></h3>
                    <p>Pending Requests</p>
                </div>
            </div>

            <div class="dashboard-section">
                <h3>Blood Inventory</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Blood Type</th>
                            <th>Quantity</th>
                            <th>Expiry Date</th>
                            <th>Last Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($inventory) > 0): ?>
                            <?php foreach ($inventory as $item): ?>
                                <tr>
                                    <td><?php echo $item['blood_type']; ?></td>
                                    <td><?php echo $item['quantity']; ?> units</td>
                                    <td><?php echo $item['expiry_date']; ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($item['last_updated'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4">No blood inventory records.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="dashboard-section">
                <h3>Quick Actions</h3>
                <ul class="action-list">
                    <li><a href="manage_inventory.php" class="btn-primary">Manage Blood Inventory</a></li>
                    <li><a href="view_requests.php" class="btn-secondary">View Blood Requests</a></li>
                </ul>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Blood Bank Management System. All rights reserved.</p>
    </footer>
</body>
</html>
