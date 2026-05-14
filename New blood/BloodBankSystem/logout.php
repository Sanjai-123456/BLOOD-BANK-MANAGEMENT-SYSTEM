<?php
require_once 'includes/session_handler.php';

// Destroy session
session_destroy();

// Redirect to home page
header("Location: /New%20blood/BloodBankSystem/index.php");
exit();
?>
