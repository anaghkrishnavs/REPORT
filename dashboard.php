<?php 
include "config.php"; 

if(!isset($_SESSION['role'])){
    header("Location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">

<style>
body{
    font-family: Arial;
    background:#f4f6f8;
}

.container{
    width: 350px;
    margin: 60px auto;
    padding: 20px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    text-align: center;
}

h2{
    margin-bottom: 20px;
}

a{
    display: block;
    margin: 10px 0;
    padding: 12px;
    background: #3498db;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
}

a:hover{
    background: #2980b9;
}

.top-btn{
    background:#7f8c8d;
}

.top-btn:hover{
    background:#636e72;
}
</style>

</head>

<body>

<div class="container">

<h2>Welcome <?php echo htmlspecialchars($_SESSION['name']); ?></h2>

<a class="top-btn" href="index.php">⬅ Back to Menu</a>
<a class="top-btn" href="process.php?logout=1">Logout</a>

<hr>

<!-- PATIENT -->
<?php if($_SESSION['role']=="patient"){ ?>

<a href="patient_register.php">Register Patient</a>
<a href="report.php?my=1">My Consultation Report</a>

<?php } ?>

<!-- DOCTOR -->
<?php if($_SESSION['role']=="doctor"){ ?>

<a href="doctor_consult.php">Consultation</a>
<a href="report.php?dept=<?php echo $_SESSION['department']; ?>">View Report</a>
<a href="process.php?action=reset">Reset OP Number</a>

<?php } ?>

<!-- STAFF -->
<?php if($_SESSION['role']=="staff"){ ?>

<a href="report.php">View All Reports</a>

<?php } ?>

<!-- ADMIN -->
<?php if($_SESSION['role']=="admin"){ ?>

<a href="report.php">View Report</a>
<a href="admin.php">Manage Doctors</a>

<?php } ?>

</div>

</body>
</html>