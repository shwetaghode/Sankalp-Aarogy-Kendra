<?php
session_start();

// ✅ Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("❌ डेटाबेस कनेक्शन अयशस्वी: " . $conn->connect_error);
}

// ✅ Handle login form submission
$error_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_email = $_POST['email'];
    $user_password = $_POST['password'];

    // Fetch user by email
    $stmt = $conn->prepare("SELECT user_id, name, email, password FROM users WHERE email = ?");
    if (!$stmt) {
        die("❌ SQL prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($user_password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: index.php");
            exit();
        } else {
            $error_message = "❌ चुकीचा पासवर्ड!";
        }
    } else {
        $error_message = "❌ वापरकर्ता आढळला नाही!";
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
    <title>लॉगिन | संकल्प आरोग्य केंद्र</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f9fc;
            font-family: 'Poppins', sans-serif;
        }
        .form-container {
            max-width: 400px;
            margin: 100px auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .form-container h2 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 25px;
        }
        .form-label {
            font-weight: 500;
            color: #333;
        }
        .btn-custom {
            background-color: #0d6efd;
            color: #fff;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            background-color: #0b5ed7;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .alert { font-size: 0.9rem; }
        a { color: #0d6efd; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<?php include('navbar.php'); ?>

<div class="container">
    <div class="form-container">
        <h2>लॉगिन</h2>

        <?php if(!empty($error_message)): ?>
            <div class="alert alert-danger text-center"><?= $error_message ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">ईमेल</label>
                <input type="email" name="email" class="form-control" placeholder="आपला ईमेल टाका" required>
            </div>

            <div class="mb-3">
                <label class="form-label">पासवर्ड</label>
                <input type="password" name="password" class="form-control" placeholder="पासवर्ड टाका" required>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-custom w-100">लॉगिन करा</button>
            </div>

            <p class="mt-3 text-center">नवीन वापरकर्ता? <a href="registration.php">नोंदणी करा</a></p>
        </form>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <small>© <?= date("Y") ?> संकल्प आरोग्य केंद्र. सर्व हक्क राखीव.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
