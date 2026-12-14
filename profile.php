<?php
session_start();

// ✅ Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ✅ Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("❌ डेटाबेस कनेक्शन अयशस्वी: " . $conn->connect_error);
}

// ✅ Fetch user info from database
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT user_id, name, email, created_at FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
} else {
    die("❌ वापरकर्ता माहिती आढळली नाही!");
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>प्रोफाइल | संकल्प आरोग्य केंद्र</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f9fc;
            font-family: 'Poppins', sans-serif;
        }
        .profile-container {
            max-width: 600px;
            margin: 100px auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 25px;
        }
        .profile-info {
            font-size: 1rem;
        }
        .profile-info strong {
            color: #333;
        }
        .btn-logout {
            background-color: #dc3545;
            color: #fff;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-logout:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<?php include('navbar.php'); ?>

<div class="container">
    <div class="profile-container">
        <h2>माझी प्रोफाइल</h2>
        <div class="profile-info mb-3">
            <p><strong>वापरकर्ता आयडी:</strong> <?= htmlspecialchars($user['user_id']) ?></p>
            <p><strong>नाव:</strong> <?= htmlspecialchars($user['name']) ?></p>
            <p><strong>ईमेल:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <p><strong>नोंदणीची तारीख:</strong> <?= htmlspecialchars($user['created_at']) ?></p>
        </div>
        <div class="text-center">
            <a href="logout.php" class="btn btn-logout w-50">लॉगआउट</a>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <small>© <?= date("Y") ?> संकल्प आरोग्य केंद्र. सर्व हक्क राखीव.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
