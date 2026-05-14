<?php
require_once '../includes/session_handler.php';
require_once '../includes/auth.php';
require_once '../includes/db_connection.php';

require_hospital();

$hospital_id = get_user_id();
$error = '';
$success = '';
$action = $_GET['action'] ?? '';
$inventory_id = $_GET['id'] ?? '';

// Handle add/update inventory
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $blood_type = trim($_POST['blood_type'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');
    $expiry_date = trim($_POST['expiry_date'] ?? '');

    if (empty($blood_type) || empty($quantity) || empty($expiry_date)) {
        $error = "All fields are required!";
    } elseif (!is_numeric($quantity) || $quantity < 0) {
        $error = "Quantity must be a positive number!";
    } else {
        $blood_type = $conn->real_escape_string($blood_type);
        $quantity = intval($quantity);

        if ($action === 'edit' && $inventory_id) {
            $inventory_id = intval($inventory_id);
            if ($conn->query("UPDATE blood_inventory SET blood_type = '$blood_type', quantity = $quantity, expiry_date = '$expiry_date' WHERE inventory_id = $inventory_id AND hospital_id = $hospital_id")) {
                $success = "Inventory updated successfully!";
            } else {
                $error = "Failed to update inventory.";
            }
        } else {
            // Check if blood type already exists
            $existing = $conn->query("SELECT inventory_id FROM blood_inventory WHERE hospital_id = $hospital_id AND blood_type = '$blood_type'")->fetch_assoc();
            if ($existing) {
                $error = "This blood type already exists. Use edit to update.";
            } else {
                if ($conn->query("INSERT INTO blood_inventory (hospital_id, blood_type, quantity, expiry_date) VALUES ($hospital_id, '$blood_type', $quantity, '$expiry_date')")) {
                    $success = "Blood inventory added successfully!";
                } else {
                    $error = "Failed to add inventory.";
                }
            }
        }
    }
}

// Handle delete
if ($action === 'delete' && $inventory_id) {
    $inventory_id = intval($inventory_id);
    if ($conn->query("DELETE FROM blood_inventory WHERE inventory_id = $inventory_id AND hospital_id = $hospital_id")) {
        $success = "Inventory deleted successfully!";
    }
}

// Get inventory item for editing
$edit_item = null;
if ($action === 'edit' && $inventory_id) {
    $inventory_id = intval($inventory_id);
    $edit_item = $conn->query("SELECT * FROM blood_inventory WHERE inventory_id = $inventory_id AND hospital_id = $hospital_id")->fetch_assoc();
}

// Get all inventory
$inventory = $conn->query("SELECT * FROM blood_inventory WHERE hospital_id = $hospital_id ORDER BY blood_type")->fetch_all(MYSQLI_ASSOC);

$blood_types = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inventory - Blood Bank System</title>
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
                <li class="active"><a href="manage_inventory.php">Manage Inventory</a></li>
                <li><a href="view_requests.php">View Requests</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <section class="hospital-section">
        <div class="container">
            <h2><?php echo $action === 'edit' ? 'Update Blood Inventory' : 'Add Blood Inventory'; ?></h2>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="form-section">
                <form method="POST" class="form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="blood_type">Blood Type:</label>
                            <select name="blood_type" id="blood_type" required>
                                <option value="">-- Select Blood Type --</option>
                                <?php foreach ($blood_types as $type): ?>
                                    <option value="<?php echo $type; ?>" <?php echo $edit_item && $edit_item['blood_type'] === $type ? 'selected' : ''; ?>>
                                        <?php echo $type; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="quantity">Quantity (Units):</label>
                            <input type="number" name="quantity" id="quantity" min="0" value="<?php echo $edit_item ? $edit_item['quantity'] : ''; ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="expiry_date">Expiry Date:</label>
                            <input type="date" name="expiry_date" id="expiry_date" value="<?php echo $edit_item ? $edit_item['expiry_date'] : ''; ?>" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">
                        <?php echo $action === 'edit' ? 'Update Inventory' : 'Add Inventory'; ?>
                    </button>
                    <?php if ($action === 'edit'): ?>
                        <a href="manage_inventory.php" class="btn-secondary">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>

            <h3>Current Inventory</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Blood Type</th>
                            <th>Quantity</th>
                            <th>Expiry Date</th>
                            <th>Last Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($inventory) > 0): ?>
                            <?php foreach ($inventory as $item): ?>
                                <tr>
                                    <td><?php echo $item['blood_type']; ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><?php echo $item['expiry_date']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($item['last_updated'])); ?></td>
                                    <td>
                                        <a href="?action=edit&id=<?php echo $item['inventory_id']; ?>" class="btn-small btn-secondary">Edit</a>
                                        <a href="?action=delete&id=<?php echo $item['inventory_id']; ?>" class="btn-small btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">No inventory records.</td>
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
