# Blood Bank Management System

A comprehensive PHP-based web application for managing blood donation, inventory, and patient requests across multiple hospitals.

## Features

### 👨‍💼 Admin Module
- Login with admin credentials
- Add new hospitals with login credentials
- Manage hospital accounts (activate/deactivate/delete)
- View all registered hospitals, donors, and patients
- Monitor blood stock availability across all hospitals
- View blood requests and donation history

### 🏥 Hospital Module
- Login with hospital credentials (created by admin)
- View hospital dashboard with statistics
- Manage blood inventory (add, update, delete)
- Record blood type, quantity, and expiry dates
- View and process patient blood requests
- Approve, reject, or mark requests as completed
- View donor list and donation history

### 👨‍⚕️ Donor Module
- Self-registration with validation
- Login to personal dashboard
- View personal donation history
- Track total units donated
- View next donation dates
- Manage personal profile information

### 🤕 Patient Module
- Self-registration with validation
- Login to personal dashboard
- Search blood availability across hospitals
- View hospitals with required blood type
- Request specific blood types and quantities
- Track request status (Pending, Approved, Rejected, Completed)
- View request history

### 🩸 Blood Inventory Management
Tracks:
- Blood type (A+, A-, B+, B-, AB+, AB-, O+, O-)
- Quantity (available units)
- Expiry dates
- Hospital source
- Last update timestamp

## Project Structure

```
BloodBankSystem/
├── index.php                    # Home page
├── login.php                    # Common login (role selection)
├── register_donor.php           # Donor registration
├── register_patient.php         # Patient registration
├── logout.php                   # Logout handler
│
├── admin/
│   ├── dashboard.php            # Admin dashboard
│   ├── add_hospital.php         # Add new hospital
│   ├── manage_hospitals.php     # Manage hospitals
│   └── view_system_records.php  # View donors, patients, requests
│
├── hospital/
│   ├── dashboard.php            # Hospital dashboard
│   ├── manage_inventory.php     # Blood inventory management
│   └── view_requests.php        # View blood requests
│
├── donor/
│   ├── donor_dashboard.php      # Donor dashboard
│   └── donation_history.php     # View donation history
│
├── patient/
│   ├── patient_dashboard.php    # Patient dashboard
│   ├── search_blood.php         # Search blood availability
│   └── request_blood.php        # Request blood
│
├── assets/
│   ├── css/
│   │   └── style.css            # Main stylesheet
│   ├── js/                      # JavaScript files (future)
│   └── images/                  # Images (future)
│
├── includes/
│   ├── db_connection.php        # Database connection
│   ├── session_handler.php      # Session management
│   └── auth.php                 # Authentication functions
│
└── database/
    └── bloodbank.sql            # Database schema
```

## Installation & Setup

### Prerequisites
- XAMPP or similar PHP/MySQL server
- PHP 7.4+
- MySQL 5.7+

### Steps

1. **Extract Files**
   - Extract the BloodBankSystem folder to `c:\xampp\htdocs\`

2. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `bloodbank`
   - Import the `database/bloodbank.sql` file

3. **Configure Database**
   - Edit `includes/db_connection.php` if needed
   - Default: localhost, root user, no password

4. **Access Application**
   - Navigate to: http://localhost/New%20blood/BloodBankSystem/
   - Or: http://localhost/BloodBankSystem/ (if renamed)

## Default Login Credentials

### Admin
- **Username:** admin
- **Password:** admin123

### Hospital (Create via Admin)
- Create hospitals from Admin Dashboard
- Each hospital gets unique login credentials

### Donor/Patient
- Self-register on the website

## Database Tables

1. **admin** - Admin users
2. **hospitals** - Hospital information and credentials
3. **donors** - Donor information and blood groups
4. **patients** - Patient information and blood requirements
5. **blood_inventory** - Blood stock tracking
6. **blood_requests** - Patient blood requests
7. **donation_history** - Donor donation records
8. **blood_supply** - Hospital to patient blood supply records

## Key Features

### Security
- Password hashing (SHA256)
- Session management with timeout
- Role-based access control
- SQL injection prevention via escaping

### User Management
- Role-based authentication (Admin, Hospital, Donor, Patient)
- Session timeout (30 minutes)
- Secure password handling

### Blood Inventory
- Real-time availability tracking
- Expiry date monitoring
- Hospital-wise stock management
- Quantity adjustments

### Request Processing
- Patient blood requests
- Hospital approval workflow
- Status tracking
- Completion logging

## User Workflows

### Admin Workflow
1. Login with admin credentials
2. View dashboard (statistics)
3. Add new hospitals
4. Manage hospital accounts
5. View system records

### Hospital Workflow
1. Login with hospital credentials
2. View dashboard
3. Manage blood inventory
4. Process patient requests
5. View request history

### Donor Workflow
1. Register on website
2. Login to dashboard
3. View personal information
4. View donation history

### Patient Workflow
1. Register on website
2. Login to dashboard
3. Search blood availability
4. Request blood from hospitals
5. Track request status

## Technical Details

### Password Security
- All passwords are hashed using SHA256
- Default admin password: admin123 (hashed)

### Session Management
- Sessions expire after 30 minutes of inactivity
- Automatic logout on expiration
- Redirect to login page

### Database Constraints
- Foreign key relationships maintained
- Indexes for better performance
- Proper data types for all fields

## Future Enhancements

- Email notifications
- SMS alerts
- Blood compatibility checker
- Advanced reporting
- Mobile app
- API development
- Payment gateway integration
- Geographic blood routing

## Support & Troubleshooting

### Database Connection Error
- Ensure MySQL is running
- Check db_connection.php credentials
- Verify bloodbank database exists

### Login Issues
- Clear browser cookies/cache
- Check username/password
- Verify user role and status

### Blood Not Found
- Add blood inventory from hospital dashboard
- Check expiry dates
- Verify hospital is active

## Notes

- All blood types follow international standards
- Quantity unit is in "units" (typically 450ml bags)
- Expiry dates must be in YYYY-MM-DD format
- Only active hospitals appear in searches

## License

This project is for educational purposes.

---

**Last Updated:** November 21, 2025
