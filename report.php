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
<title>Reports</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Consultation Reports</h2>

<a href="dashboard.php">⬅ Back</a>

<hr>

<?php

// ================= QUERY BASE =================
$sql = "SELECT c.*, p.name, p.department, p.op_number 
        FROM consultations c
        JOIN patients p ON c.patient_id = p.id";

// ================= FILTERS =================
if(isset($_GET['my'])){
    $phone = $_SESSION['phone'];
    $sql .= " WHERE p.phone='$phone'";
}
else if(isset($_GET['dept'])){
    $dept = $_GET['dept'];
    $sql .= " WHERE p.department='$dept'";
}

// ================= EXECUTE =================
$result = $conn->query($sql);

// ================= DISPLAY =================
if($result && $result->num_rows > 0){

    while($row = $result->fetch_assoc()){
        echo "<div class='card'>";
        echo "<b>Patient:</b> ".$row['name']."<br>";
        echo "<b>Department:</b> ".$row['department']."<br>";
        echo "<b>OP Number:</b> ".$row['op_number']."<br>";
        echo "<b>Doctor:</b> ".$row['doctor_name']."<br>";
        echo "<b>Report:</b> ".$row['report']."<br>";
        echo "<hr>";
        echo "</div>";
    }

}else{
    echo "No Reports Found";
}
?>

</div>

</body>
</html>