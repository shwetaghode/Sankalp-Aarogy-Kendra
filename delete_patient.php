<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require "db.php";

$patient_id = $_GET['id'] ?? null;

if ($patient_id) {
    // Corrected column name
    $query = "DELETE FROM patients WHERE patient_id='$patient_id'";
    if (!mysqli_query($conn, $query)) {
        die("Error deleting patient: " . mysqli_error($conn));
    }
}

header("Location: manage_patients.php");
exit();
