<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require "db.php";

$result = mysqli_query($conn, "SELECT r.*, p.full_name AS patient_name, d.name AS doctor_name 
                               FROM medical_records r
                               LEFT JOIN patients p ON r.patient_id=p.patient_id
                               LEFT JOIN doctors d ON r.doctor_id=d.doctor_id
                               ORDER BY r.record_date DESC");
if (!$result) die("Query failed: " . mysqli_error($conn));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Medical Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Medical Records</h3>
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>
    <a href="add_record.php" class="btn btn-success mb-3">+ Add New Record</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Diagnosis</th>
                <th>Prescription</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['record_id']; ?></td>
                <td><?php echo $row['patient_name']; ?></td>
                <td><?php echo $row['doctor_name']; ?></td>
                <td><?php echo $row['diagnosis']; ?></td>
                <td><?php echo $row['prescription']; ?></td>
                <td><?php echo $row['record_date']; ?></td>
                <td>
                    <a href="edit_record.php?id=<?php echo $row['record_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="delete_record.php?id=<?php echo $row['record_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
