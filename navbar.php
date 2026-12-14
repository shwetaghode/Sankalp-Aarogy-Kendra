<?php
session_start();
$current_page = basename($_SERVER['PHP_SELF']);  // For active menu detection
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm fixed-top">
  <div class="container">

    <!-- Brand -->
    <a class="navbar-brand fw-bold" href="index.php">संकल्प आरोग्य केंद्र</a>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">

        <!-- IF USER IS LOGGED IN -->
        <?php if(isset($_SESSION['user_id'])): ?>

          <li class="nav-item">
            <a class="nav-link <?php echo ($current_page=='index.php')?'active':''; ?>" href="index.php">मुख्य पान</a>
          </li>

          <li class="nav-item">
            <a class="nav-link <?php echo ($current_page=='patient_registration.php')?'active':''; ?>" href="patient_registration.php">रुग्ण नोंदणी</a>
          </li>

          <li class="nav-item">
            <a class="nav-link <?php echo ($current_page=='doctor.php')?'active':''; ?>" href="doctor.php">डॉक्टर भेट</a>
          </li>

          <li class="nav-item">
            <a class="nav-link <?php echo ($current_page=='contact.php')?'active':''; ?>" href="contact.php">संपर्क</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="profile.php" title="प्रोफाइल">
              <i class="bi bi-person-circle fs-4"></i>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link text-danger" href="logout.php">लॉगआउट</a>
          </li>

        <!-- IF NO USER IS LOGGED IN -->
        <?php else: ?>

          <li class="nav-item">
            <a class="nav-link <?php echo ($current_page=='login.php')?'active':''; ?>" href="login.php">लॉगिन</a>
          </li>

          <li class="nav-item">
            <a class="nav-link <?php echo ($current_page=='admin_login.php')?'active':''; ?>" href="admin_login.php">अॅडमिन लॉगिन</a>
          </li>

        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
