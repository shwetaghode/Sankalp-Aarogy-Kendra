<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require "db.php";

// Corrected query using your table structure
$patients = mysqli_query($conn, "SELECT * FROM patients ORDER BY patient_id DESC");

if (!$patients) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Patients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Manage Patients</h3>
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>
    <a href="add_patient.php" class="btn btn-success mb-3">+ Add New Patient</a>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Mobile</th>
                <th>Disease Type</th>
                <th>Registration Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($patients)): ?>
            <tr>
                <td><?php echo $row['patient_id']; ?></td>
                <td><?php echo $row['full_name']; ?></td>
                <td><?php echo $row['age']; ?></td>
                <td><?php echo $row['gender']; ?></td>
                <td><?php echo $row['mobile']; ?></td>
                <td><?php echo $row['disease_type']; ?></td>
                <td><?php echo $row['registration_date']; ?></td>
                <td>
                    <a href="edit_patient.php?id=<?php echo $row['patient_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="delete_patient.php?id=<?php echo $row['patient_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
