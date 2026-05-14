<?php
// Simple redirect to BloodBankSystem
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$redirect_url = $protocol . '://' . $host . '/New%20blood/BloodBankSystem/index.php';
header("Location: " . $redirect_url, true, 301);
exit;
?>
