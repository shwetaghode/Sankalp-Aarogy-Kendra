<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require "db.php";

$appointment_id = $_GET['id'] ?? null;
if (!$appointment_id) header("Location: manage_appointments.php");

$appointment_res = mysqli_query($conn, "SELECT * FROM appointments WHERE appointment_id='$appointment_id'");
$appointment = mysqli_fetch_assoc($appointment_res);

$patients = mysqli_query($conn, "SELECT patient_id, full_name, disease_type FROM patients ORDER BY full_name ASC");
$doctors = mysqli_query($conn, "SELECT doctor_id, name FROM doctors ORDER BY name ASC");

if (isset($_POST['update'])) {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status = $_POST['status'];

    $patient = mysqli_fetch_assoc(mysqli_query($conn, "SELECT full_name, disease_type FROM patients WHERE patient_id='$patient_id'"));
    $doctor = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM doctors WHERE doctor_id='$doctor_id'"));

    $query = "UPDATE appointments SET
              patient_id='$patient_id', doctor_id='$doctor_id', appointment_date='$appointment_date', appointment_time='$appointment_time',
              status='$status', patient_name='{$patient['full_name']}', disease_type='{$patient['disease_type']}', doctor_name='{$doctor['name']}'
              WHERE appointment_id='$appointment_id'";

    if (mysqli_query($conn, $query)) {
        header("Location: manage_appointments.php");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Edit Appointment</h3>
    <a href="manage_appointments.php" class="btn btn-secondary mb-3">← Back</a>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Patient</label>
            <select name="patient_id" class="form-control" required>
                <?php while($p = mysqli_fetch_assoc($patients)): ?>
                    <option value="<?php echo $p['patient_id']; ?>" <?php echo ($p['patient_id']==$appointment['patient_id'])?'selected':''; ?>>
                        <?php echo $p['full_name']; ?> (<?php echo $p['disease_type']; ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Doctor</label>
            <select name="doctor_id" class="form-control" required>
                <?php while($d = mysqli_fetch_assoc($doctors)): ?>
                    <option value="<?php echo $d['doctor_id']; ?>" <?php echo ($d['doctor_id']==$appointment['doctor_id'])?'selected':''; ?>>
                        <?php echo $d['name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="appointment_date" class="form-control" value="<?php echo $appointment['appointment_date']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Time</label>
            <input type="time" name="appointment_time" class="form-control" value="<?php echo $appointment['appointment_time']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="Scheduled" <?php echo ($appointment['status']=='Scheduled')?'selected':''; ?>>Scheduled</option>
                <option value="Completed" <?php echo ($appointment['status']=='Completed')?'selected':''; ?>>Completed</option>
                <option value="Cancelled" <?php echo ($appointment['status']=='Cancelled')?'selected':''; ?>>Cancelled</option>
            </select>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update Appointment</button>
    </form>
</div>
</body>
</html>
