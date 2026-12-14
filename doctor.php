<?php
// ✅ Step 1: Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("❌ डेटाबेस कनेक्शन अयशस्वी: " . $conn->connect_error);
}

// ✅ Step 2: Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_name = $_POST['patient_name'];
    $disease = $_POST['disease'];
    $doctor = $_POST['doctor'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];

    // ✅ Ensure appointments table exists
    $conn->query("
        CREATE TABLE IF NOT EXISTS appointments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            patient_name VARCHAR(100),
            disease_type VARCHAR(50),
            doctor_name VARCHAR(100),
            appointment_date DATE,
            appointment_time TIME,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $sql = "INSERT INTO appointments (patient_name, disease_type, doctor_name, appointment_date, appointment_time)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sssss", $patient_name, $disease, $doctor, $appointment_date, $appointment_time);
        if ($stmt->execute()) {
            $success_message = "🎉 डॉक्टर भेट यशस्वीरित्या बुक झाली!";
        } else {
            $error_message = "❌ बुकिंग करताना त्रुटी: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error_message = "❌ क्वेरी तयार करताना त्रुटी: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>संकल्प आरोग्य केंद्र - डॉक्टर भेट</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#f7f9fc;">

<?php include('navbar.php'); ?>

<!-- ✅ Booking Form -->
<div class="container mt-5">
    <div class="card shadow p-4" style="max-width:600px; margin:auto;">
        <h2 class="text-center text-primary mb-4">डॉक्टर भेट बुकिंग फॉर्म</h2>

        <!-- ✅ Success / Error Messages -->
        <?php if(isset($success_message)): ?>
            <div class="alert alert-success text-center"><?= $success_message ?></div>
        <?php elseif(isset($error_message)): ?>
            <div class="alert alert-danger text-center"><?= $error_message ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">रुग्णाचे नाव</label>
                <input type="text" name="patient_name" class="form-control" placeholder="आपले नाव टाका" required>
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

            <div class="mb-3">
                <label class="form-label">डॉक्टर निवडा</label>
                <select name="doctor" class="form-select" required>
                    <option value="">डॉक्टर निवडा</option>
                    <option value="डॉ. पाटील">डॉ. पाटील</option>
                    <option value="डॉ. जोशी">डॉ. जोशी</option>
                    <option value="डॉ. देशमुख">डॉ. देशमुख</option>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">भेटीची तारीख</label>
                    <input type="date" name="appointment_date" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">वेळ</label>
                    <input type="time" name="appointment_time" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">भेट बुक करा</button>
        </form>
    </div>
</div>

<footer class="text-center text-white mt-5 py-3 bg-primary">
    <small>© <?= date("Y") ?> संकल्प आरोग्य केंद्र. सर्व हक्क राखीव.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
