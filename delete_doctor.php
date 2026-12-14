<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require "db.php";

$doctor_id = $_GET['id'] ?? null;

if ($doctor_id) {
    $query = "DELETE FROM doctors WHERE doctor_id='$doctor_id'";
    if (!mysqli_query($conn, $query)) {
        die("Error deleting doctor: " . mysqli_error($conn));
    }
}

header("Location: manage_doctors.php");
exit();
