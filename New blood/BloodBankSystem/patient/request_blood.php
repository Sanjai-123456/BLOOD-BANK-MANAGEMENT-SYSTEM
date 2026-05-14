<?php
require_once '../includes/session_handler.php';
require_once '../includes/auth.php';
require_once '../includes/db_connection.php';

require_patient();

$patient_id = get_user_id();
$patient = $conn->query("SELECT * FROM patients WHERE patient_id = $patient_id")->fetch_assoc();

$error = '';
$success = '';
$hospital_id = $_GET['hospital_id'] ?? '';
$blood_type = $_GET['blood_type'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $blood_type = trim($_POST['blood_type'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');
    $hospital_id = trim($_POST['hospital_id'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if (empty($blood_type) || empty($quantity)) {
        $error = "Blood type and quantity are required!";
    } elseif (!is_numeric($quantity) || $quantity <= 0) {
        $error = "Quantity must be a positive number!";
    } else {
        $blood_type = $conn->real_escape_string($blood_type);
        $quantity = intval($quantity);
        $notes = $conn->real_escape_string($notes);
        $hospital_id = $hospital_id ? intval($hospital_id) : null;

        if ($hospital_id) {
            $query = "INSERT INTO blood_requests (patient_id, blood_type, quantity, hospital_id, notes) 
                      VALUES ($patient_id, '$blood_type', $quantity, $hospital_id, '$notes')";
        } else {
            $query = "INSERT INTO blood_requests (patient_id, blood_type, quantity, notes) 
                      VALUES ($patient_id, '$blood_type', $quantity, '$notes')";
        }

        if ($conn->query($query)) {
            $success = "Blood request submitted successfully!";
        } else {
            $error = "Failed to submit request. Please try again.";
        }
    }
}

// Get all hospitals
$hospitals = $conn->query("SELECT hospital_id, hospital_name, city FROM hospitals WHERE is_active = 1 ORDER BY hospital_name")->fetch_all(MYSQLI_ASSOC);

// Get user's requests
$user_requests = $conn->query("
    SELECT * FROM blood_requests 
    WHERE patient_id = $patient_id 
    ORDER BY request_date DESC
")->fetch_all(MYSQLI_ASSOC);

$blood_types = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Blood - Blood Bank System</title>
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
                <li><a href="patient_dashboard.php">Dashboard</a></li>
                <li><a href="search_blood.php">Search Blood</a></li>
                <li class="active"><a href="request_blood.php">Request Blood</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <section class="patient-section">
        <div class="container">
            <h2>Request Blood</h2>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="form-section">
                <h3>Submit Blood Request</h3>
                <form method="POST" class="form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="blood_type">Blood Type:</label>
                            <select name="blood_type" id="blood_type" required>
                                <option value="">-- Select Blood Type --</option>
                                <?php foreach ($blood_types as $type): ?>
                                    <option value="<?php echo $type; ?>" <?php echo $blood_type === $type ? 'selected' : ''; ?>>
                                        <?php echo $type; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="quantity">Quantity (Units):</label>
                            <input type="number" name="quantity" id="quantity" min="1" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="hospital_id">Hospital (Optional):</label>
                            <select name="hospital_id" id="hospital_id">
                                <option value="">-- Let System Assign --</option>
                                <?php foreach ($hospitals as $hosp): ?>
                                    <option value="<?php echo $hosp['hospital_id']; ?>" <?php echo $hospital_id == $hosp['hospital_id'] ? 'selected' : ''; ?>>
                                        <?php echo $hosp['hospital_name']; ?> (<?php echo $hosp['city']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group full-width">
                            <label for="notes">Notes/Medical Reason:</label>
                            <textarea name="notes" id="notes" rows="3"></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">Submit Request</button>
                </form>
            </div>

            <h3>Your Blood Requests</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Blood Type</th>
                            <th>Quantity</th>
                            <th>Status</th>
                            <th>Request Date</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($user_requests) > 0): ?>
                            <?php foreach ($user_requests as $req): ?>
                                <tr>
                                    <td><?php echo $req['blood_type']; ?></td>
                                    <td><?php echo $req['quantity']; ?> units</td>
                                    <td>
                                        <span class="badge badge-<?php echo $req['status'] === 'Pending' ? 'warning' : ($req['status'] === 'Completed' ? 'success' : ($req['status'] === 'Rejected' ? 'danger' : 'info')); ?>">
                                            <?php echo $req['status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($req['request_date'])); ?></td>
                                    <td><?php echo $req['notes'] ?? '-'; ?></td>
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

            <a href="patient_dashboard.php" class="btn-primary">Back to Dashboard</a>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Blood Bank Management System. All rights reserved.</p>
    </footer>
</body>
</html>
