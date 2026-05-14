<?php
require_once '../includes/session_handler.php';
require_once '../includes/auth.php';
require_once '../includes/db_connection.php';

require_patient();

$patient_id = get_user_id();
$patient = $conn->query("SELECT * FROM patients WHERE patient_id = $patient_id")->fetch_assoc();

$search_blood = $_GET['search_blood'] ?? '';
$results = [];

if (!empty($search_blood)) {
    $search_blood = $conn->real_escape_string($search_blood);
    $results = $conn->query("
        SELECT DISTINCT h.hospital_id, h.hospital_name, h.address, h.city, h.contact,
               SUM(bi.quantity) as available_units
        FROM blood_inventory bi
        JOIN hospitals h ON bi.hospital_id = h.hospital_id
        WHERE bi.blood_type = '$search_blood' AND bi.quantity > 0
        GROUP BY h.hospital_id
        ORDER BY available_units DESC
    ")->fetch_all(MYSQLI_ASSOC);
}

$blood_types = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Blood - Blood Bank System</title>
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
                <li class="active"><a href="search_blood.php">Search Blood</a></li>
                <li><a href="request_blood.php">Request Blood</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <section class="patient-section">
        <div class="container">
            <h2>Search Blood Availability</h2>
            <p>Find hospitals with available blood in your area</p>

            <div class="search-section">
                <form method="GET" class="form search-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="search_blood">Select Blood Type:</label>
                            <select name="search_blood" id="search_blood" required onchange="this.form.submit()">
                                <option value="">-- Select Blood Type --</option>
                                <?php foreach ($blood_types as $type): ?>
                                    <option value="<?php echo $type; ?>" <?php echo $search_blood === $type ? 'selected' : ''; ?>>
                                        <?php echo $type; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <?php if (!empty($search_blood)): ?>
                <h3>Hospitals with <?php echo $search_blood; ?> Blood</h3>
                
                <?php if (count($results) > 0): ?>
                    <div class="results-grid">
                        <?php foreach ($results as $hospital): ?>
                            <div class="hospital-card">
                                <h4><?php echo $hospital['hospital_name']; ?></h4>
                                <p><strong>City:</strong> <?php echo $hospital['city']; ?></p>
                                <p><strong>Address:</strong> <?php echo $hospital['address']; ?></p>
                                <p><strong>Contact:</strong> <?php echo $hospital['contact']; ?></p>
                                <p><strong>Available Units:</strong> <span class="highlight"><?php echo $hospital['available_units']; ?></span></p>
                                <a href="request_blood.php?hospital_id=<?php echo $hospital['hospital_id']; ?>&blood_type=<?php echo $search_blood; ?>" class="btn-primary">Request Blood</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        No hospitals found with <?php echo $search_blood; ?> blood available. 
                        <a href="request_blood.php">Place a request anyway</a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <a href="patient_dashboard.php" class="btn-primary">Back to Dashboard</a>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Blood Bank Management System. All rights reserved.</p>
    </footer>
</body>
</html>
