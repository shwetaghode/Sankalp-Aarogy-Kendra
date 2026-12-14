<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require "db.php";

$record_id = $_GET['id'] ?? null;
if ($record_id) {
    $query = "DELETE FROM medical_records WHERE record_id='$record_id'";
    if (!mysqli_query($conn, $query)) {
        die("Error deleting record: " . mysqli_error($conn));
    }
}

header("Location: manage_records.php");
exit();
