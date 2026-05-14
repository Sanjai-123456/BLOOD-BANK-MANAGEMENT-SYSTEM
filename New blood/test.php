<?php
echo "<h1>Server Status Test</h1>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";

if (extension_loaded('mod_rewrite')) {
    echo "<p><strong>mod_rewrite:</strong> ✓ Enabled</p>";
} else {
    echo "<p><strong>mod_rewrite:</strong> ✗ Check Apache config</p>";
}

if (function_exists('mysqli_connect')) {
    echo "<p><strong>MySQLi:</strong> ✓ Available</p>";
} else {
    echo "<p><strong>MySQLi:</strong> ✗ Not available</p>";
}

// Test database connection
require_once 'BloodBankSystem/includes/db_connection.php';
if ($conn->connect_error) {
    echo "<p><strong>Database Connection:</strong> ✗ Error - " . $conn->connect_error . "</p>";
} else {
    echo "<p><strong>Database Connection:</strong> ✓ Connected to 'new blood' database</p>";
}

echo "<hr>";
echo "<p><a href='/New%20blood/BloodBankSystem/index.php'>Go to Blood Bank System</a></p>";
?>
