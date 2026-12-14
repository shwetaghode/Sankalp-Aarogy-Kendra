<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require "db.php";

// Fetch patients and doctors for dropdowns
$patients = mysqli_query($conn, "SELECT patient_id, full_name, disease_type FROM patients ORDER BY full_name ASC");
$doctors = mysqli_query($conn, "SELECT doctor_id, name FROM doctors ORDER BY name ASC");

if (isset($_POST['add'])) {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status = $_POST['status'];

    // Fetch names for convenience
    $patient = mysqli_fetch_assoc(mysqli_query($conn, "SELECT full_name, disease_type FROM patients WHERE patient_id='$patient_id'"));
    $doctor = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM doctors WHERE doctor_id='$doctor_id'"));

    $query = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status, patient_name, disease_type, doctor_name)
              VALUES ('$patient_id', '$doctor_id', '$appointment_date', '$appointment_time', '$status', '{$patient['full_name']}', '{$patient['disease_type']}', '{$doctor['name']}')";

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
    <title>Schedule Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Schedule New Appointment</h3>
    <a href="manage_appointments.php" class="btn btn-secondary mb-3">← Back</a>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Patient</label>
            <select name="patient_id" class="form-control" required>
                <option value="">Select Patient</option>
                <?php while($p = mysqli_fetch_assoc($patients)): ?>
                    <option value="<?php echo $p['patient_id']; ?>"><?php echo $p['full_name']; ?> (<?php echo $p['disease_type']; ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Doctor</label>
            <select name="doctor_id" class="form-control" required>
                <option value="">Select Doctor</option>
                <?php while($d = mysqli_fetch_assoc($doctors)): ?>
                    <option value="<?php echo $d['doctor_id']; ?>"><?php echo $d['name']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="appointment_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Time</label>
            <input type="time" name="appointment_time" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="Scheduled">Scheduled</option>
                <option value="Completed">Completed</option>
                <option value="Cancelled">Cancelled</option>
            </select>
        </div>

        <button type="submit" name="add" class="btn btn-primary">Schedule Appointment</button>
    </form>
</div>
</body>
</html>
