<!DOCTYPE html>
<html lang="mr">
<head>
  <meta charset="UTF-8">
  <title>संकल्प आरोग्य केंद्र - लॉगिन</title>
  <link rel="stylesheet" href="login1.css?v=2">
</head>
<body>
  <header class="navbar">
    <div class="logo">🩺 संकल्प आरोग्य केंद्र</div>
    <nav>
      <a href="index.php">मुख्य पेज</a>
      <a href="registration.php">रुग्ण नोंदणी</a>
      <a href="doctor.php">डॉक्टर भेट</a>
      <a href="login.php" class="active">लॉगिन</a>
    </nav>
  </header>

  <div class="login-container">
    <h2>लॉगिन करा</h2>
    <form method="POST" action="">
      <div class="input-group">
        <label>वापरकर्ता नाव:</label>
        <input type="text" name="username" required>
      </div>
      <div class="input-group">
        <label>पासवर्ड:</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit">लॉगिन</button>
    </form>

    <?php
      if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $user = $_POST['username'];
        $pass = $_POST['password'];
        if($user == "admin" && $pass == "1234"){
          echo "<p class='success'>लॉगिन यशस्वी 🎉</p>";
        } else {
          echo "<p class='error'>चुकीचे नाव किंवा पासवर्ड ❌</p>";
        }
      }
    ?>
  </div>

  <footer>
    <p>© 2025 संकल्प प्राथमिक आरोग्य केंद्र</p>
  </footer>
</body>
</html>