<?php
session_start();

// ✅ Step 1: Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital_db"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("❌ डेटाबेस कनेक्शन अयशस्वी: " . $conn->connect_error);
}

// ✅ Step 2: Handle registration form submission
$success_message = $error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error_message = "❌ पासवर्ड जुळले नाहीत!";
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Ensure users table exists
        $conn->query("
            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100),
                email VARCHAR(100) UNIQUE,
                password VARCHAR(255),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // Insert user
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed_password);

        if ($stmt->execute()) {
            $success_message = "🎉 नोंदणी यशस्वी! आता तुम्ही लॉगिन करू शकता.";
        } else {
            $error_message = "❌ त्रुटी: " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="mr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>संकल्प आरोग्य केंद्र - नोंदणी</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: url('https://images.unsplash.com/photo-1588776814546-84a6c6d6dce9?auto=format&fit=crop&w=1920&q=80') 
                  no-repeat center center fixed;
      background-size: cover;
      font-family: 'Poppins', sans-serif;
      color: #fff;
    }

    .navbar {
      background: rgba(0, 0, 0, 0.7);
      backdrop-filter: blur(8px);
    }

    .navbar-brand {
      color: #00ffc6 !important;
      font-weight: 600;
      font-size: 1.3rem;
    }

    .nav-link {
      color: white !important;
      transition: 0.3s;
    }

    .nav-link:hover, .nav-link.active {
      color: #00ffc6 !important;
      text-shadow: 0 0 10px #00ffc6;
    }

    .form-container {
      background: rgba(0, 0, 0, 0.75);
      border-radius: 20px;
      box-shadow: 0 0 25px rgba(0,255,200,0.4);
      padding: 40px;
      max-width: 450px;
      margin: 100px auto;
      animation: fadeIn 1s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.9); }
      to { opacity: 1; transform: scale(1); }
    }

    .form-label {
      color: #00ffc6;
      font-weight: 500;
    }

    .btn-custom {
      background-color: #00ffc6;
      color: #000;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-custom:hover {
      background-color: #00cc9e;
      box-shadow: 0 0 15px #00ffc6;
      color: #000;
    }

    h2 {
      color: #00ffc6;
      text-align: center;
      text-shadow: 0 0 15px #00ffc6;
      margin-bottom: 25px;
    }
  </style>
</head>
<body>

  <?php include('navbar.php'); ?>

  <div class="container">
    <div class="form-container">
      <h2>नोंदणी</h2>

      <?php if(!empty($success_message)): ?>
          <div class="alert alert-success text-center"><?= $success_message ?></div>
      <?php elseif(!empty($error_message)): ?>
          <div class="alert alert-danger text-center"><?= $error_message ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="mb-3">
          <label class="form-label">पूर्ण नाव</label>
          <input type="text" name="name" class="form-control" placeholder="आपले नाव टाका" required>
        </div>

        <div class="mb-3">
          <label class="form-label">ईमेल</label>
          <input type="email" name="email" class="form-control" placeholder="आपला ईमेल टाका" required>
        </div>

        <div class="mb-3">
          <label class="form-label">पासवर्ड</label>
          <input type="password" name="password" class="form-control" placeholder="पासवर्ड टाका" required>
        </div>

        <div class="mb-3">
          <label class="form-label">पासवर्ड पुन्हा टाका</label>
          <input type="password" name="confirm_password" class="form-control" placeholder="पासवर्ड पुन्हा टाका" required>
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-custom w-100">नोंदणी करा</button>
        </div>

        <p class="mt-3 text-center">आधीपासून सदस्य? <a href="login.php" style="color:#00ffc6;">लॉगिन करा</a></p>
      </form>
    </div>
  </div>

  <footer class="text-center text-white mt-5 py-3" style="background: rgba(0,0,0,0.7);">
      © <?= date("Y") ?> संकल्प आरोग्य केंद्र. सर्व हक्क राखीव.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
