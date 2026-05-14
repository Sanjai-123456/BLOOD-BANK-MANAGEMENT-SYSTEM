<?php
require_once '../includes/session_handler.php';
require_once '../includes/auth.php';
require_once '../includes/db_connection.php';

require_donor();

$donor_id = get_user_id();
$donor = $conn->query("SELECT * FROM donors WHERE donor_id = $donor_id")->fetch_assoc();

// Get all donations
$donations = $conn->query("
    SELECT dh.*, h.hospital_name, h.city
    FROM donation_history dh
    JOIN hospitals h ON dh.hospital_id = h.hospital_id
    WHERE dh.donor_id = $donor_id
    ORDER BY dh.donation_date DESC
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation History - Blood Bank System</title>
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
                <li><a href="donor_dashboard.php">Dashboard</a></li>
                <li class="active"><a href="donation_history.php">Donation History</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <section class="donor-section">
        <div class="container">
            <h2>Donation History</h2>
            <p>Donor: <strong><?php echo $donor['name']; ?></strong> | Blood Group: <strong><?php echo $donor['blood_group']; ?></strong></p>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Hospital</th>
                            <th>City</th>
                            <th>Blood Type</th>
                            <th>Quantity</th>
                            <th>Donation Date</th>
                            <th>Next Donation Date</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($donations) > 0): ?>
                            <?php foreach ($donations as $donation): ?>
                                <tr>
                                    <td><?php echo $donation['hospital_name']; ?></td>
                                    <td><?php echo $donation['city']; ?></td>
                                    <td><?php echo $donation['blood_type']; ?></td>
                                    <td><?php echo $donation['quantity']; ?> units</td>
                                    <td><?php echo date('M d, Y H:i', strtotime($donation['donation_date'])); ?></td>
                                    <td><?php echo $donation['next_donation_date'] ? date('M d, Y', strtotime($donation['next_donation_date'])) : '-'; ?></td>
                                    <td><?php echo $donation['notes'] ?? '-'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">No donation history. Start donating today!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <a href="donor_dashboard.php" class="btn-primary">Back to Dashboard</a>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Blood Bank Management System. All rights reserved.</p>
    </footer>
</body>
</html>
