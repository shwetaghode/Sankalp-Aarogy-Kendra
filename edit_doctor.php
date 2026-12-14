<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require "db.php";

$doctor_id = $_GET['id'] ?? null;
if (!$doctor_id) {
    header("Location: manage_doctors.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM doctors WHERE doctor_id='$doctor_id'");
if (!$result) die("Query failed: " . mysqli_error($conn));

$doctor = mysqli_fetch_assoc($result);
if (!$doctor) die("Doctor not found!");

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $available_days = $_POST['available_days'];
    $room_no = $_POST['room_no'];

    $query = "UPDATE doctors SET 
              name='$name', specialization='$specialization', phone='$phone', 
              email='$email', available_days='$available_days', room_no='$room_no' 
              WHERE doctor_id='$doctor_id'";

    if (mysqli_query($conn, $query)) {
        header("Location: manage_doctors.php");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Doctor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Edit Doctor</h3>
    <a href="manage_doctors.php" class="btn btn-secondary mb-3">← Back</a>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo $doctor['name']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Specialization</label>
            <input type="text" name="specialization" class="form-control" value="<?php echo $doctor['specialization']; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="<?php echo $doctor['phone']; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo $doctor['email']; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Available Days</label>
            <input type="text" name="available_days" class="form-control" value="<?php echo $doctor['available_days']; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Room No</label>
            <input type="text" name="room_no" class="form-control" value="<?php echo $doctor['room_no']; ?>">
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update Doctor</button>
    </form>
</div>
</body>
</html>
