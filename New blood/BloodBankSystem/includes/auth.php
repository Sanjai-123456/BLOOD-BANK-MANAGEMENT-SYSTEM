<?php
// Authentication File
require_once 'db_connection.php';

// Function to hash password
function hash_password($password) {
    return hash('sha256', $password);
}

// Admin Login
function admin_login($username, $password) {
    global $conn;
    
    $username = $conn->real_escape_string($username);
    $hashed_password = hash_password($password);
    
    $query = "SELECT admin_id, username FROM admin WHERE username = '$username' AND password = '$hashed_password'";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['admin_id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = 'admin';
        return true;
    }
    return false;
}

// Hospital Login
function hospital_login($username, $password) {
    global $conn;
    
    $username = $conn->real_escape_string($username);
    $hashed_password = hash_password($password);
    
    $query = "SELECT hospital_id, username, hospital_name FROM hospitals WHERE username = '$username' AND password = '$hashed_password' AND is_active = 1";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['hospital_id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['hospital_name'] = $row['hospital_name'];
        $_SESSION['role'] = 'hospital';
        return true;
    }
    return false;
}

// Donor Login
function donor_login($username, $password) {
    global $conn;
    
    $username = $conn->real_escape_string($username);
    $hashed_password = hash_password($password);
    
    $query = "SELECT donor_id, username, name FROM donors WHERE username = '$username' AND password = '$hashed_password' AND is_active = 1";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['donor_id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = 'donor';
        return true;
    }
    return false;
}

// Patient Login
function patient_login($username, $password) {
    global $conn;
    
    $username = $conn->real_escape_string($username);
    $hashed_password = hash_password($password);
    
    $query = "SELECT patient_id, username, name FROM patients WHERE username = '$username' AND password = '$hashed_password' AND is_active = 1";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['patient_id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = 'patient';
        return true;
    }
    return false;
}

// Check if username exists
function username_exists($username, $table) {
    global $conn;
    $username = $conn->real_escape_string($username);
    $query = "SELECT * FROM $table WHERE username = '$username'";
    $result = $conn->query($query);
    return $result && $result->num_rows > 0;
}

// Redirect if not logged in
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../../login.php");
        exit();
    }
}

// Redirect if not admin
function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'admin') {
        header("Location: ../../index.php");
        exit();
    }
}

// Redirect if not hospital
function require_hospital() {
    require_login();
    if ($_SESSION['role'] !== 'hospital') {
        header("Location: ../../index.php");
        exit();
    }
}

// Redirect if not donor
function require_donor() {
    require_login();
    if ($_SESSION['role'] !== 'donor') {
        header("Location: ../../index.php");
        exit();
    }
}

// Redirect if not patient
function require_patient() {
    require_login();
    if ($_SESSION['role'] !== 'patient') {
        header("Location: ../../index.php");
        exit();
    }
}
?>
