<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>

<html>
<head>
    <title>Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { 
            background: #f4f6f9;
            
        }
        .dashboard-container {
            margin-top: 60px;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.2s;
            cursor: pointer;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card a {
            text-decoration: none;
            color: white;
        }
        .card i {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .welcome {
            margin-top: 20px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

<div class="container dashboard-container">

    <h3 class="welcome text-center">Welcome, <?php echo $_SESSION['admin_name']; ?> 👋</h3>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card bg-primary text-white text-center p-4">
                <a href="manage_patients.php">
                    <i class="bi bi-person-badge"></i>
                    <h5>Manage Patients</h5>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white text-center p-4">
                <a href="manage_doctors.php">
                    <i class="bi bi-person-hearts"></i>
                    <h5>Manage Doctors</h5>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning text-white text-center p-4">
                <a href="manage_appoinments.php">
                    <i class="bi bi-calendar-check"></i>
                    <h5>Appointments</h5>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-info text-white text-center p-4">
                <a href="manage_records.php">
                    <i class="bi bi-folder2-open"></i>
                    <h5>Medical Records</h5>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-danger text-white text-center p-4">
                <a href="logout.php">
                    <i class="bi bi-box-arrow-right"></i>
                    <h5>Logout</h5>
                </a>
            </div>
        </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
