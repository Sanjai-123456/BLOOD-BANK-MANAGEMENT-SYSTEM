<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Bank System Setup Guide</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h1 { color: #e74c3c; }
        h2 { color: #2c3e50; margin-top: 30px; }
        .step {
            background: #ecf0f1;
            padding: 15px;
            margin: 15px 0;
            border-left: 4px solid #3498db;
            border-radius: 5px;
        }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        code {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
        }
        .credentials-box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        a {
            color: #3498db;
            text-decoration: none;
            margin-right: 15px;
        }
        a:hover { text-decoration: underline; }
        .button {
            display: inline-block;
            background: #e74c3c;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            margin: 5px;
        }
        .button:hover { background: #c0392b; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🩸 Blood Bank Management System - Setup & Testing Guide</h1>

        <h2>✅ Step 1: Start XAMPP Services</h2>
        <div class="step">
            1. Open: <code>C:\xampp\xampp-control.exe</code><br>
            2. Start <span class="success">Apache</span> (Port 80)<br>
            3. Start <span class="success">MySQL</span> (Port 3306)<br>
            4. Wait for both to show GREEN status
        </div>

        <h2>✅ Step 2: Create Database & Import Schema</h2>
        <div class="step">
            1. Go to: <code>http://localhost/phpmyadmin</code><br>
            2. Click <strong>New</strong> or <strong>Create New Database</strong><br>
            3. Database Name: <code style="color:red;">new blood</code> (exactly with space)<br>
            4. Click <strong>Create</strong><br>
            5. Click on <strong>"new blood"</strong> database<br>
            6. Click <strong>Import</strong> tab<br>
            7. Select file: <code>BloodBankSystem/database/bloodbank.sql</code><br>
            8. Click <strong>Go</strong> to import
        </div>

        <h2>✅ Step 3: Verify Installation</h2>
        <div class="step">
            <p>Run diagnostic test to verify everything is working:</p>
            <p><a href="diagnostic.php" class="button">Run Diagnostic Test</a></p>
            <p style="color: green;">This will check:</p>
            <ul>
                <li>Database connection</li>
                <li>All required tables</li>
                <li>Admin user exists</li>
                <li>File structure</li>
            </ul>
        </div>

        <h2>✅ Step 4: Test Admin Login</h2>
        <div class="step">
            <p><a href="BloodBankSystem/login.php" class="button">Go to Login Page</a></p>
            
            <div class="credentials-box">
                <strong>📝 Admin Credentials:</strong><br>
                Role: <code>Admin</code><br>
                Username: <code>admin</code><br>
                Password: <code>admin123</code>
            </div>

            <p><strong>Expected Result:</strong> Redirects to Admin Dashboard</p>
        </div>

        <h2>✅ Step 5: Admin - Add Hospital</h2>
        <div class="step">
            <p>After admin login, click <strong>"Add Hospital"</strong></p>
            
            <div class="credentials-box">
                <strong>Example Hospital Details:</strong><br>
                Hospital Name: <code>City Medical Hospital</code><br>
                City: <code>New York</code><br>
                Address: <code>123 Main Street</code><br>
                Contact: <code>9876543210</code><br>
                Email: <code>hospital@cityhospital.com</code><br>
                Username: <code>cityhospital</code><br>
                Password: <code>hosp@123</code>
            </div>

            <p><strong>Expected Result:</strong> Hospital added successfully</p>
        </div>

        <h2>✅ Step 6: Test Hospital Login</h2>
        <div class="step">
            <p><a href="BloodBankSystem/login.php" class="button">Go to Login Page</a></p>
            
            <div class="credentials-box">
                <strong>Hospital Credentials (from Step 5):</strong><br>
                Role: <code>Hospital</code><br>
                Username: <code>cityhospital</code><br>
                Password: <code>hosp@123</code>
            </div>

            <p><strong>Expected Result:</strong> Redirects to Hospital Dashboard</p>
        </div>

        <h2>✅ Step 7: Hospital - Add Blood Inventory</h2>
        <div class="step">
            <p>As Hospital, click <strong>"Manage Blood Inventory"</strong></p>
            
            <div class="credentials-box">
                <strong>Example Blood Inventory:</strong><br>
                Blood Type: <code>O+</code><br>
                Quantity: <code>50</code> units<br>
                Expiry Date: <code>2025-12-25</code>
            </div>

            <p><strong>Expected Result:</strong> Blood inventory added successfully</p>
        </div>

        <h2>✅ Step 8: Test Donor Registration</h2>
        <div class="step">
            <p><a href="BloodBankSystem/register_donor.php" class="button">Go to Donor Registration</a></p>
            
            <div class="credentials-box">
                <strong>Example Donor Details:</strong><br>
                Name: <code>John Doe</code><br>
                Age: <code>25</code><br>
                Gender: <code>Male</code><br>
                Blood Group: <code>O+</code><br>
                Phone: <code>9123456789</code><br>
                Address: <code>456 Oak Lane</code><br>
                City: <code>New York</code><br>
                Username: <code>johndoe</code><br>
                Password: <code>donor@123</code>
            </div>

            <p><strong>Expected Result:</strong> Registration successful message</p>
        </div>

        <h2>✅ Step 9: Test Donor Login</h2>
        <div class="step">
            <p><a href="BloodBankSystem/login.php" class="button">Go to Login Page</a></p>
            
            <div class="credentials-box">
                <strong>Donor Credentials (from Step 8):</strong><br>
                Role: <code>Donor</code><br>
                Username: <code>johndoe</code><br>
                Password: <code>donor@123</code>
            </div>

            <p><strong>Expected Result:</strong> Redirects to Donor Dashboard</p>
        </div>

        <h2>✅ Step 10: Test Patient Registration</h2>
        <div class="step">
            <p><a href="BloodBankSystem/register_patient.php" class="button">Go to Patient Registration</a></p>
            
            <div class="credentials-box">
                <strong>Example Patient Details:</strong><br>
                Name: <code>Jane Smith</code><br>
                Age: <code>30</code><br>
                Gender: <code>Female</code><br>
                Blood Type Required: <code>O+</code><br>
                Phone: <code>8987654321</code><br>
                Address: <code>789 Pine Street</code><br>
                City: <code>New York</code><br>
                Username: <code>janesmith</code><br>
                Password: <code>patient@123</code>
            </div>

            <p><strong>Expected Result:</strong> Registration successful message</p>
        </div>

        <h2>✅ Step 11: Test Patient Login & Blood Search</h2>
        <div class="step">
            <p><a href="BloodBankSystem/login.php" class="button">Go to Login Page</a></p>
            
            <div class="credentials-box">
                <strong>Patient Credentials (from Step 10):</strong><br>
                Role: <code>Patient</code><br>
                Username: <code>janesmith</code><br>
                Password: <code>patient@123</code>
            </div>

            <p><strong>In Patient Dashboard:</strong></p>
            <ul>
                <li>Click <strong>"Search Blood"</strong></li>
                <li>Select Blood Type: <code>O+</code></li>
                <li>Should see the hospital from Step 5</li>
            </ul>
        </div>

        <h2>✅ Step 12: Test Blood Request</h2>
        <div class="step">
            <p>As Patient, click <strong>"Request Blood"</strong></p>
            
            <div class="credentials-box">
                <strong>Request Details:</strong><br>
                Blood Type: <code>O+</code><br>
                Quantity: <code>5</code> units<br>
                Hospital: <code>City Medical Hospital</code><br>
                Notes: <code>Emergency transfusion needed</code>
            </div>

            <p><strong>Expected Result:</strong> Request submitted with status "Pending"</p>
        </div>

        <h2>✅ Step 13: Hospital Process Request</h2>
        <div class="step">
            <p><a href="BloodBankSystem/login.php" class="button">Go to Login Page</a></p>
            
            <p>Login as hospital (from Step 6):<br>
            Username: <code>cityhospital</code><br>
            Password: <code>hosp@123</code></p>

            <p><strong>In Hospital Dashboard:</strong></p>
            <ul>
                <li>Click <strong>"View Requests"</strong></li>
                <li>Find the patient request</li>
                <li>Click <strong>"Approve"</strong> to approve request</li>
                <li>Click <strong>"Mark Complete"</strong> to complete it</li>
            </ul>
        </div>

        <h2>🧪 Troubleshooting</h2>
        <div class="step">
            <p><span class="error">Issue: Database connection failed</span></p>
            <ul>
                <li>Ensure MySQL is running (green status in XAMPP)</li>
                <li>Verify database name is exactly: <code>new blood</code> (with space)</li>
                <li>Check BloodBankSystem/includes/db_connection.php settings</li>
            </ul>

            <p><span class="error">Issue: Tables not found</span></p>
            <ul>
                <li>Import BloodBankSystem/database/bloodbank.sql to "new blood" database</li>
                <li>Use phpMyAdmin Import tab</li>
            </ul>

            <p><span class="error">Issue: Admin login fails</span></p>
            <ul>
                <li>Check admin table has data: <code>SELECT * FROM admin;</code> in phpMyAdmin</li>
                <li>Default admin is created by SQL import</li>
            </ul>

            <p><span class="error">Issue: Redirect loops</span></p>
            <ul>
                <li>Clear browser cookies/cache</li>
                <li>Check session_handler.php is properly included</li>
            </ul>
        </div>

        <h2>🔗 Quick Links</h2>
        <div class="step">
            <a href="BloodBankSystem/index.php" class="button">🏠 Home Page</a>
            <a href="BloodBankSystem/login.php" class="button">🔐 Login</a>
            <a href="BloodBankSystem/register_donor.php" class="button">🩸 Register Donor</a>
            <a href="BloodBankSystem/register_patient.php" class="button">🤕 Register Patient</a>
            <a href="diagnostic.php" class="button">🔧 Diagnostic Test</a>
            <a href="http://localhost/phpmyadmin" class="button">📊 phpMyAdmin</a>
        </div>

        <hr style="margin: 50px 0;">
        <p style="text-align: center; color: #666;">
            Blood Bank Management System v1.0 | Created November 2025<br>
            <strong>Status:</strong> <span class="success">✅ Ready to Run</span>
        </p>
    </div>
</body>
</html>
