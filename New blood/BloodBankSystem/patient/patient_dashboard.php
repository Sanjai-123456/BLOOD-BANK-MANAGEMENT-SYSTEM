<?php
require_once '../includes/session_handler.php';
require_once '../includes/auth.php';
require_once '../includes/db_connection.php';

require_patient();

$patient_id = get_user_id();
$patient = $conn->query("SELECT * FROM patients WHERE patient_id = $patient_id")->fetch_assoc();

// Get request count
$request_count = $conn->query("SELECT COUNT(*) as count FROM blood_requests WHERE patient_id = $patient_id")->fetch_assoc()['count'];

// Get pending requests
$pending_count = $conn->query("SELECT COUNT(*) as count FROM blood_requests WHERE patient_id = $patient_id AND status = 'Pending'")->fetch_assoc()['count'];

// Get recent requests
$requests = $conn->query("
    SELECT br.*, h.hospital_name, h.city
    FROM blood_requests br
    LEFT JOIN hospitals h ON br.hospital_id = h.hospital_id
    WHERE br.patient_id = $patient_id
    ORDER BY br.request_date DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Get available blood count
$available_blood = $conn->query("
    SELECT COUNT(DISTINCT blood_type) as count
    FROM blood_inventory
    WHERE blood_type = '{$patient['blood_required']}' AND quantity > 0
")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - Blood Bank System</title>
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
                <li class="active"><a href="patient_dashboard.php">Dashboard</a></li>
                <li><a href="search_blood.php">Search Blood</a></li>
                <li><a href="request_blood.php">Request Blood</a></li>
                <li><a href="../logout.php">Logout (<?php echo $patient['name']; ?>)</a></li>
            </ul>
        </div>
    </nav>

    <section class="dashboard">
        <div class="container">
            <h2>Welcome, <?php echo $patient['name']; ?>!</h2>
            <p>Blood Required: <strong><?php echo $patient['blood_required']; ?></strong></p>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo $request_count; ?></h3>
                    <p>Total Requests</p>
                </div>
                <div class="stat-card alert-card">
                    <h3><?php echo $pending_count; ?></h3>
                    <p>Pending Requests</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $available_blood; ?></h3>
                    <p>Hospitals with Blood</p>
                </div>
            </div>

            <div class="dashboard-section">
                <h3>Personal Information</h3>
                <table class="info-table">
                    <tr>
                        <td><strong>Name:</strong></td>
                        <td><?php echo $patient['name']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Age:</strong></td>
                        <td><?php echo $patient['age']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Gender:</strong></td>
                        <td><?php echo $patient['gender']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Blood Required:</strong></td>
                        <td><?php echo $patient['blood_required']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Phone:</strong></td>
                        <td><?php echo $patient['phone']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Address:</strong></td>
                        <td><?php echo $patient['address']; ?>, <?php echo $patient['city']; ?></td>
                    </tr>
                </table>
            </div>

            <div class="dashboard-section">
                <h3>Recent Requests</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Blood Type</th>
                            <th>Quantity</th>
                            <th>Hospital</th>
                            <th>Status</th>
                            <th>Request Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($requests) > 0): ?>
                            <?php foreach ($requests as $req): ?>
                                <tr>
                                    <td><?php echo $req['blood_type']; ?></td>
                                    <td><?php echo $req['quantity']; ?> units</td>
                                    <td><?php echo $req['hospital_name'] ?? 'Not Assigned'; ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $req['status'] === 'Pending' ? 'warning' : ($req['status'] === 'Completed' ? 'success' : ($req['status'] === 'Rejected' ? 'danger' : 'info')); ?>">
                                            <?php echo $req['status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($req['request_date'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">No blood requests yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="dashboard-section">
                <h3>Quick Actions</h3>
                <ul class="action-list">
                    <li><a href="search_blood.php" class="btn-primary">Search Blood Availability</a></li>
                    <li><a href="request_blood.php" class="btn-secondary">Request Blood</a></li>
                </ul>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Blood Bank Management System. All rights reserved.</p>
    </footer>
</body>
</html>
