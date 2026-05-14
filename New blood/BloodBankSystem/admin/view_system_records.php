<?php
require_once '../includes/session_handler.php';
require_once '../includes/auth.php';
require_once '../includes/db_connection.php';

require_admin();

$tab = $_GET['tab'] ?? 'donors';

// Get data based on tab
if ($tab === 'donors') {
    $records = $conn->query("SELECT * FROM donors ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
    $title = "All Donors";
} elseif ($tab === 'patients') {
    $records = $conn->query("SELECT * FROM patients ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
    $title = "All Patients";
} elseif ($tab === 'requests') {
    $records = $conn->query("
        SELECT br.*, p.name as patient_name, h.hospital_name
        FROM blood_requests br
        LEFT JOIN patients p ON br.patient_id = p.patient_id
        LEFT JOIN hospitals h ON br.hospital_id = h.hospital_id
        ORDER BY br.request_date DESC
    ")->fetch_all(MYSQLI_ASSOC);
    $title = "Blood Requests";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Records - Blood Bank System</title>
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
                <li><a href="manage_hospitals.php">Manage Hospitals</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <section class="admin-section">
        <div class="container">
            <h2><?php echo $title; ?></h2>

            <div class="tabs">
                <a href="?tab=donors" class="tab-link <?php echo $tab === 'donors' ? 'active' : ''; ?>">Donors</a>
                <a href="?tab=patients" class="tab-link <?php echo $tab === 'patients' ? 'active' : ''; ?>">Patients</a>
                <a href="?tab=requests" class="tab-link <?php echo $tab === 'requests' ? 'active' : ''; ?>">Blood Requests</a>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <?php if ($tab === 'donors'): ?>
                                <th>Name</th>
                                <th>Blood Group</th>
                                <th>Age</th>
                                <th>Gender</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>Status</th>
                                <th>Registered</th>
                            <?php elseif ($tab === 'patients'): ?>
                                <th>Name</th>
                                <th>Blood Required</th>
                                <th>Age</th>
                                <th>Gender</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>Status</th>
                                <th>Registered</th>
                            <?php else: ?>
                                <th>Patient</th>
                                <th>Blood Type</th>
                                <th>Quantity</th>
                                <th>Hospital</th>
                                <th>Status</th>
                                <th>Request Date</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($records) > 0): ?>
                            <?php foreach ($records as $record): ?>
                                <tr>
                                    <?php if ($tab === 'donors' || $tab === 'patients'): ?>
                                        <td><?php echo $record['name']; ?></td>
                                        <td><?php echo $record[$tab === 'donors' ? 'blood_group' : 'blood_required']; ?></td>
                                        <td><?php echo $record['age']; ?></td>
                                        <td><?php echo $record['gender']; ?></td>
                                        <td><?php echo $record['phone']; ?></td>
                                        <td><?php echo $record['city']; ?></td>
                                        <td><span class="badge badge-success"><?php echo $record['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
                                        <td><?php echo date('M d, Y', strtotime($record['created_at'])); ?></td>
                                    <?php else: ?>
                                        <td><?php echo $record['patient_name']; ?></td>
                                        <td><?php echo $record['blood_type']; ?></td>
                                        <td><?php echo $record['quantity']; ?></td>
                                        <td><?php echo $record['hospital_name'] ?? 'N/A'; ?></td>
                                        <td><span class="badge badge-<?php echo $record['status'] === 'Pending' ? 'warning' : ($record['status'] === 'Completed' ? 'success' : 'danger'); ?>"><?php echo $record['status']; ?></span></td>
                                        <td><?php echo date('M d, Y', strtotime($record['request_date'])); ?></td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8">No records found.</td>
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
