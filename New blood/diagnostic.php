<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Blood Bank System - Diagnostic Test</h1>";
echo "<hr>";

// Test 1: Database Connection
echo "<h3>1. Database Connection Test</h3>";
require_once 'BloodBankSystem/includes/db_connection.php';

if ($conn->connect_error) {
    echo "<p style='color:red;'>❌ Connection Failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color:green;'>✅ Connected to: " . $conn->get_server_info() . "</p>";
    echo "<p style='color:green;'>✅ Database: " . DB_NAME . "</p>";
    
    // Test 2: Check Tables
    echo "<h3>2. Database Tables Check</h3>";
    $tables = ['admin', 'hospitals', 'donors', 'patients', 'blood_inventory', 'blood_requests'];
    
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result->num_rows > 0) {
            echo "<p style='color:green;'>✅ Table '$table' exists</p>";
        } else {
            echo "<p style='color:red;'>❌ Table '$table' missing - Import database!</p>";
        }
    }
    
    // Test 3: Check Admin User
    echo "<h3>3. Admin User Check</h3>";
    $admin_result = $conn->query("SELECT * FROM admin LIMIT 1");
    if ($admin_result && $admin_result->num_rows > 0) {
        $admin = $admin_result->fetch_assoc();
        echo "<p style='color:green;'>✅ Admin found: " . $admin['username'] . "</p>";
    } else {
        echo "<p style='color:orange;'>⚠️ No admin user - Create one or import database</p>";
    }
    
    // Test 4: File Structure
    echo "<h3>4. File Structure Check</h3>";
    $files = [
        'BloodBankSystem/index.php',
        'BloodBankSystem/login.php',
        'BloodBankSystem/logout.php',
        'BloodBankSystem/register_donor.php',
        'BloodBankSystem/register_patient.php',
        'BloodBankSystem/includes/db_connection.php',
        'BloodBankSystem/includes/auth.php',
        'BloodBankSystem/includes/session_handler.php',
        'BloodBankSystem/admin/dashboard.php',
        'BloodBankSystem/hospital/dashboard.php',
        'BloodBankSystem/donor/donor_dashboard.php',
        'BloodBankSystem/patient/patient_dashboard.php',
        'BloodBankSystem/assets/css/style.css'
    ];
    
    foreach ($files as $file) {
        if (file_exists($file)) {
            echo "<p style='color:green;'>✅ $file</p>";
        } else {
            echo "<p style='color:red;'>❌ $file - Missing!</p>";
        }
    }
}

echo "<hr>";
echo "<h2>Quick Links</h2>";
echo "<ul>";
echo "<li><a href='BloodBankSystem/index.php'>🏠 Home Page</a></li>";
echo "<li><a href='BloodBankSystem/login.php'>🔐 Login Page</a></li>";
echo "<li><a href='BloodBankSystem/register_donor.php'>🩸 Register Donor</a></li>";
echo "<li><a href='BloodBankSystem/register_patient.php'>🤕 Register Patient</a></li>";
echo "</ul>";

$conn->close();
?>
