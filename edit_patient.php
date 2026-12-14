<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require "db.php";

$patient_id = $_GET['id'] ?? null;
if (!$patient_id) {
    header("Location: manage_patients.php");
    exit();
}

// Corrected query using patient_id
$result = mysqli_query($conn, "SELECT * FROM patients WHERE patient_id='$patient_id'");

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$patient = mysqli_fetch_assoc($result);

if (!$patient) {
    die("Patient not found!");
}

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $mobile = $_POST['mobile'];
    $disease_type = $_POST['disease_type'];
    $address = $_POST['address'];

    $query = "UPDATE patients 
              SET full_name='$name', age='$age', gender='$gender', mobile='$mobile', disease_type='$disease_type', address='$address' 
              WHERE patient_id='$patient_id'";

    if (mysqli_query($conn, $query)) {
        header("Location: manage_patients.php");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Edit Patient</h3>
    <a href="manage_patients.php" class="btn btn-secondary mb-3">← Back</a>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo $patient['full_name']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control" value="<?php echo $patient['age']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-control" required>
                <option value="Male" <?php if($patient['gender']=='Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if($patient['gender']=='Female') echo 'selected'; ?>>Female</option>
                <option value="Other" <?php if($patient['gender']=='Other') echo 'selected'; ?>>Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Mobile</label>
            <input type="text" name="mobile" class="form-control" value="<?php echo $patient['mobile']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Disease Type</label>
            <input type="text" name="disease_type" class="form-control" value="<?php echo $patient['disease_type']; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control"><?php echo $patient['address']; ?></textarea>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update Patient</button>
    </form>
</div>
</body>
</html>
