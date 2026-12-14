<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require "db.php";

$appointment_id = $_GET['id'] ?? null;

if ($appointment_id) {
    $query = "DELETE FROM appointments WHERE appointment_id='$appointment_id'";
    if (!mysqli_query($conn, $query)) {
        die("Error deleting appointment: " . mysqli_error($conn));
    }
}

header("Location: manage_appoinments.php");
exit();
