<?php
require_once '../includes/session_handler.php';
require_once '../includes/auth.php';
require_once '../includes/db_connection.php';

require_donor();

$donor_id = get_user_id();
$donor = $conn->query("SELECT * FROM donors WHERE donor_id = $donor_id")->fetch_assoc();

// Get donation count
$donation_count = $conn->query("SELECT COUNT(*) as count FROM donation_history WHERE donor_id = $donor_id")->fetch_assoc()['count'];

// Get total donated
$total_donated = $conn->query("SELECT SUM(quantity) as total FROM donation_history WHERE donor_id = $donor_id")->fetch_assoc()['total'] ?? 0;

// Get recent donations
$donations = $conn->query("
    SELECT dh.*, h.hospital_name
    FROM donation_history dh
    JOIN hospitals h ON dh.hospital_id = h.hospital_id
    WHERE dh.donor_id = $donor_id
    ORDER BY dh.donation_date DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard - Blood Bank System</title>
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
                <li class="active"><a href="donor_dashboard.php">Dashboard</a></li>
                <li><a href="donation_history.php">Donation History</a></li>
                <li><a href="../logout.php">Logout (<?php echo $donor['name']; ?>)</a></li>
            </ul>
        </div>
    </nav>

    <section class="dashboard">
        <div class="container">
            <h2>Welcome, <?php echo $donor['name']; ?>!</h2>
            <p>Blood Group: <strong><?php echo $donor['blood_group']; ?></strong></p>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo $donation_count; ?></h3>
                    <p>Total Donations</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $total_donated; ?></h3>
                    <p>Units Donated</p>
                </div>
            </div>

            <div class="dashboard-section">
                <h3>Personal Information</h3>
                <table class="info-table">
                    <tr>
                        <td><strong>Name:</strong></td>
                        <td><?php echo $donor['name']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Age:</strong></td>
                        <td><?php echo $donor['age']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Gender:</strong></td>
                        <td><?php echo $donor['gender']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Blood Group:</strong></td>
                        <td><?php echo $donor['blood_group']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Phone:</strong></td>
                        <td><?php echo $donor['phone']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Address:</strong></td>
                        <td><?php echo $donor['address']; ?>, <?php echo $donor['city']; ?></td>
                    </tr>
                </table>
            </div>

            <div class="dashboard-section">
                <h3>Recent Donations</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Hospital</th>
                            <th>Blood Type</th>
                            <th>Quantity</th>
                            <th>Date</th>
                            <th>Next Donation</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($donations) > 0): ?>
                            <?php foreach ($donations as $donation): ?>
                                <tr>
                                    <td><?php echo $donation['hospital_name']; ?></td>
                                    <td><?php echo $donation['blood_type']; ?></td>
                                    <td><?php echo $donation['quantity']; ?> units</td>
                                    <td><?php echo date('M d, Y', strtotime($donation['donation_date'])); ?></td>
                                    <td><?php echo $donation['next_donation_date'] ? date('M d, Y', strtotime($donation['next_donation_date'])) : '-'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">No donation history yet. Start donating today!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="dashboard-section">
                <h3>Quick Actions</h3>
                <ul class="action-list">
                    <li><a href="donation_history.php" class="btn-primary">View Full Donation History</a></li>
                </ul>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Blood Bank Management System. All rights reserved.</p>
    </footer>
</body>
</html>
