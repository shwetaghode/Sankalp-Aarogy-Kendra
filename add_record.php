<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require "db.php";

$patients = mysqli_query($conn, "SELECT patient_id, full_name FROM patients ORDER BY full_name ASC");
$doctors = mysqli_query($conn, "SELECT doctor_id, name FROM doctors ORDER BY name ASC");

if (isset($_POST['add'])) {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $diagnosis = $_POST['diagnosis'];
    $prescription = $_POST['prescription'];

    $query = "INSERT INTO medical_records (patient_id, doctor_id, diagnosis, prescription)
              VALUES ('$patient_id','$doctor_id','$diagnosis','$prescription')";

    if (mysqli_query($conn, $query)) {
        header("Location: manage_records.php");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Medical Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Add Medical Record</h3>
    <a href="manage_records.php" class="btn btn-secondary mb-3">← Back</a>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Patient</label>
            <select name="patient_id" class="form-control" required>
                <option value="">Select Patient</option>
                <?php while($p = mysqli_fetch_assoc($patients)): ?>
                    <option value="<?php echo $p['patient_id']; ?>"><?php echo $p['full_name']; ?></option>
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
            <label class="form-label">Diagnosis</label>
            <textarea name="diagnosis" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Prescription</label>
            <textarea name="prescription" class="form-control" rows="3" required></textarea>
        </div>

        <button type="submit" name="add" class="btn btn-primary">Add Record</button>
    </form>
</div>
</body>
</html>
