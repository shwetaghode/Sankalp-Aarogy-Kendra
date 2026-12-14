<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("डेटाबेस कनेक्शन अयशस्वी: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $disease = $_POST['disease'];

    $stmt = $conn->prepare("INSERT INTO patients (full_name, age, gender, mobile, address, disease_type) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sissss", $fullname, $age, $gender, $mobile, $address, $disease);

    if ($stmt->execute()) {
        $patient_id = $stmt->insert_id;
        header("Location: profile.php?id=$patient_id");
        exit();
    } else {
        $error_message = "त्रुटी: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>रुग्ण नोंदणी | संकल्प आरोग्य केंद्र</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#f7f9fc;">

<?php include('navbar.php'); ?>

<div class="container mt-5">
    <div class="card shadow p-4" style="max-width:600px; margin:auto;">
        <h2 class="text-center text-primary mb-4">रुग्ण नोंदणी फॉर्म</h2>

        <?php if(isset($error_message)): ?>
            <div class="alert alert-danger text-center"><?= $error_message ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">पूर्ण नाव</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">वय</label>
                <input type="number" name="age" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">लिंग</label>
                <select name="gender" class="form-select" required>
                    <option value="">लिंग निवडा</option>
                    <option value="male">पुरुष</option>
                    <option value="female">महिला</option>
                    <option value="other">इतर</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">मोबाईल नंबर</label>
                <input type="text" name="mobile" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">पत्ता</label>
                <textarea name="address" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">रोग प्रकार</label>
                <select name="disease" class="form-select" required>
                    <option value="">रोग निवडा</option>
                    <option value="bp">बी.पी.</option>
                    <option value="sugar">शुगर</option>
                    <option value="both">दोन्ही</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">नोंदणी करा</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
