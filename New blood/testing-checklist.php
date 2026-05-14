<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Bank System - Complete Testing Checklist</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            padding: 40px;
        }
        h1 {
            color: #e74c3c;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 16px;
        }
        .section {
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-left: 4px solid #3498db;
            border-radius: 5px;
        }
        .section h2 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 20px;
        }
        .checklist {
            list-style: none;
        }
        .checklist li {
            padding: 12px;
            margin: 8px 0;
            background: white;
            border-radius: 5px;
            border-left: 3px solid #27ae60;
            cursor: pointer;
            transition: all 0.3s;
        }
        .checklist li:hover {
            background: #ecf0f1;
            transform: translateX(5px);
        }
        .checklist input[type="checkbox"] {
            margin-right: 10px;
            cursor: pointer;
        }
        .status-box {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            margin: 0 5px;
            font-size: 14px;
        }
        .status-ready {
            background: #d5f4e6;
            color: #186a3b;
        }
        .status-pending {
            background: #fdebd0;
            color: #7d6608;
        }
        .code-block {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            overflow-x: auto;
            margin: 10px 0;
        }
        .link-box {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .link-btn {
            display: block;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            transition: all 0.3s;
        }
        .link-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .emoji { font-size: 1.2em; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #3498db;
            color: white;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        .note {
            background: #e8f4f8;
            padding: 12px;
            border-left: 3px solid #3498db;
            margin: 10px 0;
            border-radius: 3px;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><span class="emoji">🩸</span> Blood Bank Management System</h1>
        <p class="subtitle">Complete Testing & Flow Verification Checklist</p>

        <!-- Pre-Setup -->
        <div class="section">
            <h2>📋 Pre-Setup Verification</h2>
            <ul class="checklist">
                <li><input type="checkbox"> XAMPP is installed and running</li>
                <li><input type="checkbox"> Apache server (port 80) is running</li>
                <li><input type="checkbox"> MySQL server (port 3306) is running</li>
                <li><input type="checkbox"> PHP version is 7.4+ (check phpinfo)</li>
                <li><input type="checkbox"> MySQLi extension is enabled</li>
                <li><input type="checkbox"> Project folder is at: <code>C:\xampp\htdocs\New blood\BloodBankSystem\</code></li>
            </ul>
        </div>

        <!-- Database Setup -->
        <div class="section">
            <h2>🗄️ Database Setup</h2>
            <ol style="margin-left: 20px;">
                <li>Go to: <code>http://localhost/phpmyadmin</code></li>
                <li>Create new database: <code>new blood</code> (with space)</li>
                <li>Select database and go to <strong>Import</strong> tab</li>
                <li>Upload file: <code>BloodBankSystem/database/bloodbank.sql</code></li>
                <li>Click <strong>Go</strong> to execute import</li>
            </ol>
            <ul class="checklist" style="margin-top: 15px;">
                <li><input type="checkbox"> Database "new blood" created</li>
                <li><input type="checkbox"> SQL file imported successfully</li>
                <li><input type="checkbox"> All tables created (check in phpMyAdmin)</li>
                <li><input type="checkbox"> Default admin user exists</li>
            </ul>
        </div>

        <!-- Initial Setup -->
        <div class="section">
            <h2>⚙️ System Verification</h2>
            <div class="link-box">
                <a href="diagnostic.php" class="link-btn"><span class="emoji">🔧</span> Run Diagnostic</a>
                <a href="BloodBankSystem/index.php" class="link-btn"><span class="emoji">🏠</span> Home Page</a>
                <a href="BloodBankSystem/login.php" class="link-btn"><span class="emoji">🔐</span> Login Page</a>
            </div>
            <div class="note">
                Run the diagnostic tool first to verify all components are working correctly.
            </div>
        </div>

        <!-- Admin Flow -->
        <div class="section">
            <h2><span class="emoji">👨‍💼</span> Admin Module Testing</h2>
            
            <h3 style="margin-top: 15px; color: #2c3e50;">Admin Login</h3>
            <table>
                <tr>
                    <th>Field</th>
                    <th>Value</th>
                </tr>
                <tr>
                    <td>Role</td>
                    <td><code>Admin</code></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td><code>admin</code></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td><code>admin123</code></td>
                </tr>
            </table>

            <ul class="checklist">
                <li><input type="checkbox"> Can login with admin credentials</li>
                <li><input type="checkbox"> Redirects to admin/dashboard.php</li>
                <li><input type="checkbox"> Dashboard shows statistics (0 hospitals, 0 donors, etc.)</li>
                <li><input type="checkbox"> Can click "Add Hospital" button</li>
                <li><input type="checkbox"> Can view "Manage Hospitals" page</li>
                <li><input type="checkbox"> Can view "System Records" page</li>
            </ul>
        </div>

        <!-- Hospital Setup -->
        <div class="section">
            <h2><span class="emoji">🏥</span> Hospital Module Testing</h2>
            
            <h3 style="margin-top: 15px; color: #2c3e50;">Step 1: Add Hospital (as Admin)</h3>
            <table>
                <tr>
                    <th>Field</th>
                    <th>Test Value</th>
                </tr>
                <tr>
                    <td>Hospital Name</td>
                    <td><code>City Medical Hospital</code></td>
                </tr>
                <tr>
                    <td>City</td>
                    <td><code>New York</code></td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td><code>123 Main Street</code></td>
                </tr>
                <tr>
                    <td>Contact</td>
                    <td><code>9876543210</code></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><code>hospital@example.com</code></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td><code>cityhospital</code></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td><code>hosp@123</code></td>
                </tr>
            </table>

            <ul class="checklist" style="margin-top: 15px;">
                <li><input type="checkbox"> Hospital form submits successfully</li>
                <li><input type="checkbox"> Success message appears</li>
                <li><input type="checkbox"> Hospital appears in "Manage Hospitals"</li>
                <li><input type="checkbox"> Hospital can be edited</li>
                <li><input type="checkbox"> Hospital can be deactivated</li>
            </ul>

            <h3 style="margin-top: 20px; color: #2c3e50;">Step 2: Hospital Login</h3>
            <table>
                <tr>
                    <th>Field</th>
                    <th>Value</th>
                </tr>
                <tr>
                    <td>Role</td>
                    <td><code>Hospital</code></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td><code>cityhospital</code></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td><code>hosp@123</code></td>
                </tr>
            </table>

            <ul class="checklist" style="margin-top: 15px;">
                <li><input type="checkbox"> Can login with hospital credentials</li>
                <li><input type="checkbox"> Redirects to hospital/dashboard.php</li>
                <li><input type="checkbox"> Hospital name displayed in navbar</li>
                <li><input type="checkbox"> Can access "Manage Inventory"</li>
                <li><input type="checkbox"> Can access "View Requests"</li>
            </ul>

            <h3 style="margin-top: 20px; color: #2c3e50;">Step 3: Add Blood Inventory</h3>
            <table>
                <tr>
                    <th>Field</th>
                    <th>Test Value</th>
                </tr>
                <tr>
                    <td>Blood Type</td>
                    <td><code>O+</code></td>
                </tr>
                <tr>
                    <td>Quantity</td>
                    <td><code>50</code></td>
                </tr>
                <tr>
                    <td>Expiry Date</td>
                    <td><code>2025-12-25</code></td>
                </tr>
            </table>

            <ul class="checklist" style="margin-top: 15px;">
                <li><input type="checkbox"> Can add blood inventory</li>
                <li><input type="checkbox"> Success message displays</li>
                <li><input type="checkbox"> Blood appears in inventory table</li>
                <li><input type="checkbox"> Can edit blood inventory</li>
                <li><input type="checkbox"> Can delete blood inventory</li>
            </ul>
        </div>

        <!-- Donor Flow -->
        <div class="section">
            <h2><span class="emoji">👨‍⚕️</span> Donor Module Testing</h2>

            <h3 style="margin-top: 15px; color: #2c3e50;">Step 1: Donor Registration</h3>
            <table>
                <tr>
                    <th>Field</th>
                    <th>Test Value</th>
                </tr>
                <tr>
                    <td>Name</td>
                    <td><code>John Doe</code></td>
                </tr>
                <tr>
                    <td>Age</td>
                    <td><code>25</code></td>
                </tr>
                <tr>
                    <td>Gender</td>
                    <td><code>Male</code></td>
                </tr>
                <tr>
                    <td>Blood Group</td>
                    <td><code>O+</code></td>
                </tr>
                <tr>
                    <td>Phone</td>
                    <td><code>9123456789</code></td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td><code>456 Oak Lane</code></td>
                </tr>
                <tr>
                    <td>City</td>
                    <td><code>New York</code></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td><code>johndoe</code></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td><code>donor@123</code></td>
                </tr>
            </table>

            <ul class="checklist" style="margin-top: 15px;">
                <li><input type="checkbox"> Registration form validates correctly</li>
                <li><input type="checkbox"> Duplicate username rejected</li>
                <li><input type="checkbox"> Password confirmation matches</li>
                <li><input type="checkbox"> Success message displays</li>
                <li><input type="checkbox"> User can proceed to login</li>
            </ul>

            <h3 style="margin-top: 20px; color: #2c3e50;">Step 2: Donor Login</h3>
            <table>
                <tr>
                    <th>Field</th>
                    <th>Value</th>
                </tr>
                <tr>
                    <td>Role</td>
                    <td><code>Donor</code></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td><code>johndoe</code></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td><code>donor@123</code></td>
                </tr>
            </table>

            <ul class="checklist" style="margin-top: 15px;">
                <li><input type="checkbox"> Can login with donor credentials</li>
                <li><input type="checkbox"> Redirects to donor/donor_dashboard.php</li>
                <li><input type="checkbox"> Donor name displayed</li>
                <li><input type="checkbox"> Blood group displayed</li>
                <li><input type="checkbox"> Can access "Donation History"</li>
                <li><input type="checkbox"> Can logout successfully</li>
            </ul>
        </div>

        <!-- Patient Flow -->
        <div class="section">
            <h2><span class="emoji">🤕</span> Patient Module Testing</h2>

            <h3 style="margin-top: 15px; color: #2c3e50;">Step 1: Patient Registration</h3>
            <table>
                <tr>
                    <th>Field</th>
                    <th>Test Value</th>
                </tr>
                <tr>
                    <td>Name</td>
                    <td><code>Jane Smith</code></td>
                </tr>
                <tr>
                    <td>Age</td>
                    <td><code>30</code></td>
                </tr>
                <tr>
                    <td>Gender</td>
                    <td><code>Female</code></td>
                </tr>
                <tr>
                    <td>Blood Type Required</td>
                    <td><code>O+</code></td>
                </tr>
                <tr>
                    <td>Phone</td>
                    <td><code>8987654321</code></td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td><code>789 Pine Street</code></td>
                </tr>
                <tr>
                    <td>City</td>
                    <td><code>New York</code></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td><code>janesmith</code></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td><code>patient@123</code></td>
                </tr>
            </table>

            <ul class="checklist" style="margin-top: 15px;">
                <li><input type="checkbox"> Registration form validates</li>
                <li><input type="checkbox"> Success message displays</li>
                <li><input type="checkbox"> User can proceed to login</li>
            </ul>

            <h3 style="margin-top: 20px; color: #2c3e50;">Step 2: Patient Login</h3>
            <table>
                <tr>
                    <th>Field</th>
                    <th>Value</th>
                </tr>
                <tr>
                    <td>Role</td>
                    <td><code>Patient</code></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td><code>janesmith</code></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td><code>patient@123</code></td>
                </tr>
            </table>

            <ul class="checklist" style="margin-top: 15px;">
                <li><input type="checkbox"> Can login successfully</li>
                <li><input type="checkbox"> Redirects to patient/patient_dashboard.php</li>
                <li><input type="checkbox"> Shows statistics (requests, pending, available hospitals)</li>
                <li><input type="checkbox"> Can access "Search Blood"</li>
                <li><input type="checkbox"> Can access "Request Blood"</li>
            </ul>

            <h3 style="margin-top: 20px; color: #2c3e50;">Step 3: Search Blood</h3>
            <ul class="checklist">
                <li><input type="checkbox"> Can select blood type O+</li>
                <li><input type="checkbox"> City Medical Hospital appears in results</li>
                <li><input type="checkbox"> Shows 50 available units</li>
                <li><input type="checkbox"> Can click "Request Blood" from search results</li>
            </ul>

            <h3 style="margin-top: 20px; color: #2c3e50;">Step 4: Request Blood</h3>
            <table>
                <tr>
                    <th>Field</th>
                    <th>Test Value</th>
                </tr>
                <tr>
                    <td>Blood Type</td>
                    <td><code>O+</code></td>
                </tr>
                <tr>
                    <td>Quantity</td>
                    <td><code>5</code></td>
                </tr>
                <tr>
                    <td>Hospital</td>
                    <td><code>City Medical Hospital</code></td>
                </tr>
                <tr>
                    <td>Notes</td>
                    <td><code>Emergency transfusion needed</code></td>
                </tr>
            </table>

            <ul class="checklist" style="margin-top: 15px;">
                <li><input type="checkbox"> Request form submits</li>
                <li><input type="checkbox"> Success message displays</li>
                <li><input type="checkbox"> Request appears in patient's request history</li>
                <li><input type="checkbox"> Status shows as "Pending"</li>
            </ul>
        </div>

        <!-- Hospital Request Processing -->
        <div class="section">
            <h2><span class="emoji">📋</span> Hospital Request Processing</h2>

            <h3 style="margin-top: 15px; color: #2c3e50;">Hospital Views Request</h3>
            <ul class="checklist">
                <li><input type="checkbox"> Login as hospital (cityhospital/hosp@123)</li>
                <li><input type="checkbox"> Click "View Requests"</li>
                <li><input type="checkbox"> Jane Smith's request appears</li>
                <li><input type="checkbox"> Shows: patient name, blood type O+, quantity 5</li>
                <li><input type="checkbox"> Shows status as "Pending"</li>
                <li><input type="checkbox"> See "Approve" and "Reject" buttons</li>
            </ul>

            <h3 style="margin-top: 20px; color: #2c3e50;">Hospital Approves Request</h3>
            <ul class="checklist">
                <li><input type="checkbox"> Click "Approve" button</li>
                <li><input type="checkbox"> Success message displays</li>
                <li><input type="checkbox"> Request status changes to "Approved"</li>
                <li><input type="checkbox"> See "Mark Complete" button appears</li>
            </ul>

            <h3 style="margin-top: 20px; color: #2c3e50;">Hospital Completes Request</h3>
            <ul class="checklist">
                <li><input type="checkbox"> Click "Mark Complete" button</li>
                <li><input type="checkbox"> Success message displays</li>
                <li><input type="checkbox"> Request status changes to "Completed"</li>
                <li><input type="checkbox"> Completion date is recorded</li>
            </ul>
        </div>

        <!-- Patient Tracks Status -->
        <div class="section">
            <h2><span class="emoji">📊</span> Patient Tracks Request Status</h2>
            
            <ul class="checklist">
                <li><input type="checkbox"> Login as patient (janesmith/patient@123)</li>
                <li><input type="checkbox"> Go to patient dashboard</li>
                <li><input type="checkbox"> In "Recent Requests" section, see the request</li>
                <li><input type="checkbox"> Status shows "Completed" (badge color green)</li>
                <li><input type="checkbox"> Hospital name shows as "City Medical Hospital"</li>
                <li><input type="checkbox"> Blood type shows O+ and quantity 5</li>
            </ul>
        </div>

        <!-- Admin System Records -->
        <div class="section">
            <h2><span class="emoji">📈</span> Admin Views System Records</h2>
            
            <ul class="checklist">
                <li><input type="checkbox"> Login as admin</li>
                <li><input type="checkbox"> Go to Admin Dashboard</li>
                <li><input type="checkbox"> Statistics update: 1 Hospital, 1 Donor, 1 Patient</li>
                <li><input type="checkbox"> Blood Inventory shows: O+ = 50 units</li>
                <li><input type="checkbox"> Click "View System Records"</li>
                <li><input type="checkbox"> Can see all Donors tab</li>
                <li><input type="checkbox"> Can see all Patients tab</li>
                <li><input type="checkbox"> Can see all Blood Requests tab</li>
                <li><input type="checkbox"> Request shows status "Completed"</li>
            </ul>
        </div>

        <!-- Logout & Session -->
        <div class="section">
            <h2><span class="emoji">🔐</span> Logout & Session Management</h2>
            
            <ul class="checklist">
                <li><input type="checkbox"> Can logout from any dashboard</li>
                <li><input type="checkbox"> Redirects to home page</li>
                <li><input type="checkbox"> Cannot access protected pages after logout</li>
                <li><input type="checkbox"> Session is destroyed properly</li>
                <li><input type="checkbox"> Can login again with same credentials</li>
            </ul>
        </div>

        <!-- Error Handling -->
        <div class="section">
            <h2><span class="emoji">⚠️</span> Error Handling & Validation</h2>
            
            <ul class="checklist">
                <li><input type="checkbox"> Invalid username/password shows error message</li>
                <li><input type="checkbox"> Empty fields show validation message</li>
                <li><input type="checkbox"> Duplicate username prevented in registration</li>
                <li><input type="checkbox"> Password mismatch detected in registration</li>
                <li><input type="checkbox"> Database connection errors handled gracefully</li>
                <li><input type="checkbox"> SQL injection attempts prevented (escaping)</li>
                <li><input type="checkbox"> Session timeout redirects to login</li>
            </ul>
        </div>

        <!-- Final Status -->
        <div class="section" style="background: linear-gradient(135deg, #d5f4e6 0%, #ecf0f1 100%); border-left-color: #27ae60;">
            <h2 style="color: #186a3b;"><span class="emoji">✅</span> Project Status</h2>
            
            <table>
                <tr>
                    <th>Component</th>
                    <th>Status</th>
                    <th>Files</th>
                </tr>
                <tr>
                    <td>Admin Module</td>
                    <td><span class="status-box status-ready">✅ Ready</span></td>
                    <td>4 pages</td>
                </tr>
                <tr>
                    <td>Hospital Module</td>
                    <td><span class="status-box status-ready">✅ Ready</span></td>
                    <td>3 pages</td>
                </tr>
                <tr>
                    <td>Donor Module</td>
                    <td><span class="status-box status-ready">✅ Ready</span></td>
                    <td>2 pages</td>
                </tr>
                <tr>
                    <td>Patient Module</td>
                    <td><span class="status-box status-ready">✅ Ready</span></td>
                    <td>3 pages</td>
                </tr>
                <tr>
                    <td>Database Schema</td>
                    <td><span class="status-box status-ready">✅ Ready</span></td>
                    <td>8 tables</td>
                </tr>
                <tr>
                    <td>Authentication</td>
                    <td><span class="status-box status-ready">✅ Ready</span></td>
                    <td>Secure</td>
                </tr>
                <tr>
                    <td>Styling</td>
                    <td><span class="status-box status-ready">✅ Ready</span></td>
                    <td>Responsive</td>
                </tr>
            </table>

            <p style="margin-top: 20px; color: #186a3b; font-weight: bold;">
                🎉 All components are functional and ready for testing!
            </p>
        </div>

        <div class="footer">
            <p>Blood Bank Management System v1.0</p>
            <p>Testing Checklist | November 25, 2025</p>
            <p>Status: <span class="success">✅ READY TO RUN</span></p>
        </div>
    </div>
</body>
</html>
