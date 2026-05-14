<?php
require_once '../includes/session_handler.php';
require_once '../includes/auth.php';
require_once '../includes/db_connection.php';

require_hospital();

$hospital_id = get_user_id();
$action = $_GET['action'] ?? '';
$request_id = $_GET['id'] ?? '';
$error = '';
$success = '';

// Handle request status update
if ($action === 'approve' && $request_id) {
    $request_id = intval($request_id);
    if ($conn->query("UPDATE blood_requests SET status = 'Approved' WHERE request_id = $request_id AND hospital_id = $hospital_id")) {
        $success = "Request approved!";
    } else {
        $error = "Failed to approve request.";
    }
}

if ($action === 'reject' && $request_id) {
    $request_id = intval($request_id);
    if ($conn->query("UPDATE blood_requests SET status = 'Rejected' WHERE request_id = $request_id AND hospital_id = $hospital_id")) {
        $success = "Request rejected.";
    }
}

if ($action === 'complete' && $request_id) {
    $request_id = intval($request_id);
    if ($conn->query("UPDATE blood_requests SET status = 'Completed', completion_date = NOW() WHERE request_id = $request_id AND hospital_id = $hospital_id")) {
        $success = "Request marked as completed!";
    }
}

// Get requests for this hospital
$requests = $conn->query("
    SELECT br.*, p.name as patient_name, p.phone as patient_phone
    FROM blood_requests br
    JOIN patients p ON br.patient_id = p.patient_id
    WHERE br.hospital_id = $hospital_id
    ORDER BY br.request_date DESC
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Requests - Blood Bank System</title>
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
                <li><a href="manage_inventory.php">Manage Inventory</a></li>
                <li class="active"><a href="view_requests.php">View Requests</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <section class="hospital-section">
        <div class="container">
            <h2>Blood Requests</h2>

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
                            <th>Patient</th>
                            <th>Contact</th>
                            <th>Blood Type</th>
                            <th>Quantity</th>
                            <th>Status</th>
                            <th>Request Date</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($requests) > 0): ?>
                            <?php foreach ($requests as $req): ?>
                                <tr>
                                    <td><?php echo $req['patient_name']; ?></td>
                                    <td><?php echo $req['patient_phone']; ?></td>
                                    <td><?php echo $req['blood_type']; ?></td>
                                    <td><?php echo $req['quantity']; ?> units</td>
                                    <td>
                                        <span class="badge badge-<?php echo $req['status'] === 'Pending' ? 'warning' : ($req['status'] === 'Completed' ? 'success' : ($req['status'] === 'Rejected' ? 'danger' : 'info')); ?>">
                                            <?php echo $req['status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($req['request_date'])); ?></td>
                                    <td><?php echo $req['notes'] ?? '-'; ?></td>
                                    <td>
                                        <?php if ($req['status'] === 'Pending'): ?>
                                            <a href="?action=approve&id=<?php echo $req['request_id']; ?>" class="btn-small btn-success">Approve</a>
                                            <a href="?action=reject&id=<?php echo $req['request_id']; ?>" class="btn-small btn-danger">Reject</a>
                                        <?php elseif ($req['status'] === 'Approved'): ?>
                                            <a href="?action=complete&id=<?php echo $req['request_id']; ?>" class="btn-small btn-success">Mark Complete</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8">No blood requests.</td>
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
