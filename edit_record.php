<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require "db.php";

$record_id = $_GET['id'] ?? null;
if (!$record_id) header("Location: manage_records.php");

$record_res = mysqli_query($conn, "SELECT * FROM medical_records WHERE record_id='$record_id'");
$record = mysqli_fetch_assoc($record_res);

$patients = mysqli_query($conn, "SELECT patient_id, full_name FROM patients ORDER BY full_name ASC");
$doctors = mysqli_query($conn, "SELECT doctor_id, name FROM doctors ORDER BY name ASC");

if (isset($_POST['update'])) {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $diagnosis = $_POST['diagnosis'];
    $prescription = $_POST['prescription'];

    $query = "UPDATE medical_records SET 
              patient_id='$patient_id', doctor_id='$doctor_id', diagnosis='$diagnosis', prescription='$prescription'
              WHERE record_id='$record_id'";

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
    <title>Edit Medical Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Edit Medical Record</h3>
    <a href="manage_records.php" class="btn btn-secondary mb-3">← Back</a>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Patient</label>
            <select name="patient_id" class="form-control" required>
                <?php while($p = mysqli_fetch_assoc($patients)): ?>
                    <option value="<?php echo $p['patient_id']; ?>" <?php echo ($p['patient_id']==$record['patient_id'])?'selected':''; ?>>
                        <?php echo $p['full_name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Doctor</label>
            <select name="doctor_id" class="form-control" required>
                <?php while($d = mysqli_fetch_assoc($doctors)): ?>
                    <option value="<?php echo $d['doctor_id']; ?>" <?php echo ($d['doctor_id']==$record['doctor_id'])?'selected':''; ?>>
                        <?php echo $d['name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Diagnosis</label>
            <textarea name="diagnosis" class="form-control" rows="3" required><?php echo $record['diagnosis']; ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Prescription</label>
            <textarea name="prescription" class="form-control" rows="3" required><?php echo $record['prescription']; ?></textarea>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update Record</button>
    </form>
</div>
</body>
</html>
