<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();

    
}

require "db.php";

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $available_days = $_POST['available_days'];
    $room_no = $_POST['room_no'];

    $query = "INSERT INTO doctors (name, specialization, phone, email, available_days, room_no)
              VALUES ('$name', '$specialization', '$phone', '$email', '$available_days', '$room_no')";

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
    <title>Add Doctor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Add New Doctor</h3>
    <a href="manage_doctors.php" class="btn btn-secondary mb-3">← Back</a>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Specialization</label>
            <input type="text" name="specialization" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Available Days</label>
            <input type="text" name="available_days" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Room No</label>
            <input type="text" name="room_no" class="form-control">
        </div>

        <button type="submit" name="add" class="btn btn-primary">Add Doctor</button>
    </form>
</div>
</body>
</html>
