# Blood Bank Management System - Quick Reference

## 🚀 QUICK START (5 MINUTES)

### 1. Start Services
```
Run: C:\xampp\xampp-control.exe
Start: Apache ✅
Start: MySQL ✅
```

### 2. Create Database
```
Go to: http://localhost/phpmyadmin
Create DB: "new blood"
Import: BloodBankSystem/database/bloodbank.sql
```

### 3. Access Application
```
http://localhost/New%20blood/BloodBankSystem/
```

---

## 👥 DEFAULT CREDENTIALS

### Admin
```
Role: Admin
Username: admin
Password: admin123
```

### Hospital (Create via Admin)
```
Example:
Username: cityhospital
Password: hosp@123
```

### Donor (Self-Register)
```
Access: register_donor.php
Create your own credentials
```

### Patient (Self-Register)
```
Access: register_patient.php
Create your own credentials
```

---

## 📋 COMPLETE FLOW

1. **Admin** → Login → Add Hospital → Set Hospital Credentials
2. **Hospital** → Login (using admin-created credentials) → Add Blood Inventory
3. **Donor** → Register → Login → View Donation History
4. **Patient** → Register → Login → Search Blood → Request Blood
5. **Hospital** → View Requests → Approve/Reject/Complete
6. **Patient** → Track Request Status

---

## 🔗 IMPORTANT LINKS

| Page | URL |
|------|-----|
| Home | `http://localhost/New%20blood/BloodBankSystem/` |
| Login | `http://localhost/New%20blood/BloodBankSystem/login.php` |
| Donor Register | `http://localhost/New%20blood/BloodBankSystem/register_donor.php` |
| Patient Register | `http://localhost/New%20blood/BloodBankSystem/register_patient.php` |
| Setup Guide | `http://localhost/New%20blood/setup-guide.php` |
| Diagnostic Test | `http://localhost/New%20blood/diagnostic.php` |
| PhpMyAdmin | `http://localhost/phpmyadmin` |

---

## ✅ WHAT'S INCLUDED

### Modules
- ✅ Admin Dashboard (manage hospitals, view records)
- ✅ Hospital Dashboard (manage inventory, process requests)
- ✅ Donor Dashboard (donation history)
- ✅ Patient Dashboard (blood search, requests)

### Features
- ✅ Role-based access control
- ✅ Blood inventory management
- ✅ Patient blood requests
- ✅ Request approval workflow
- ✅ Session management
- ✅ Password hashing (SHA256)
- ✅ Responsive CSS styling
- ✅ Complete database schema

### Database Tables
- admin (1 default user)
- hospitals
- donors
- patients
- blood_inventory
- blood_requests
- donation_history
- blood_supply

---

## 🧪 TEST SCENARIO (10-15 MINUTES)

### Scenario: Patient needs O+ blood

**Step 1: Admin adds hospital**
- Login as admin
- Add hospital "City Hospital" with username/password

**Step 2: Hospital adds blood**
- Login as hospital
- Add 50 units of O+ blood

**Step 3: Patient requests blood**
- Register as patient (needs O+ blood)
- Search for O+ blood
- Find "City Hospital"
- Request 5 units of O+

**Step 4: Hospital approves**
- Login as hospital
- View pending request
- Approve request
- Mark as completed

**Step 5: Patient tracks status**
- Login as patient
- Check request status = "Completed" ✅

---

## ⚠️ TROUBLESHOOTING

### Database Connection Error
```
✗ "Connection failed"
→ Check: MySQL is running
→ Check: Database name is "new blood" (with space)
→ Check: db_connection.php has correct credentials
```

### Admin Login Fails
```
✗ "Invalid admin credentials"
→ Ensure database is imported with bloodbank.sql
→ Check admin table has data in phpMyAdmin
```

### Tables Not Found
```
✗ "Table doesn't exist"
→ Import BloodBankSystem/database/bloodbank.sql
→ Use phpMyAdmin to import
```

### Session/Login Loop
```
✗ Keeps redirecting to login
→ Clear browser cookies
→ Check session_handler.php is included
→ Restart Apache
```

---

## 🎯 NEXT STEPS AFTER SETUP

1. Create admin account ✅
2. Add 2-3 test hospitals ✅
3. Add blood inventory to hospitals ✅
4. Register test donor ✅
5. Register test patient ✅
6. Test blood request flow ✅
7. Test approval workflow ✅

---

## 📞 KEY FILES

```
BloodBankSystem/
├── includes/
│   ├── db_connection.php (database config)
│   ├── auth.php (login functions)
│   └── session_handler.php (session management)
├── admin/
│   ├── dashboard.php
│   ├── add_hospital.php
│   └── manage_hospitals.php
├── hospital/
│   ├── dashboard.php
│   ├── manage_inventory.php
│   └── view_requests.php
├── donor/
│   ├── donor_dashboard.php
│   └── donation_history.php
├── patient/
│   ├── patient_dashboard.php
│   ├── search_blood.php
│   └── request_blood.php
└── database/
    └── bloodbank.sql (import this!)
```

---

**Status:** ✅ Ready to Run
**Version:** 1.0
**Last Updated:** November 25, 2025
