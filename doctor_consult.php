<?php 
include "config.php";

// only doctor
if(!isset($_SESSION['role']) || $_SESSION['role']!="doctor"){
    header("Location:index.php");
    exit;
}

$dept = $_SESSION['department'];

// fetch patients of this department
$sql = "SELECT * FROM patients WHERE department='$dept' ORDER BY op_number ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Doctor Consultation</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-box">

<h2>Doctor Consultation - <?php echo $dept; ?></h2>

<form method="POST" action="process.php">

<!-- ✅ CORRECT ACTION -->
<input type="hidden" name="action" value="add_consultation">

<label>Select Patient</label>
<select name="patient_id" required>

<option value="">Select Patient</option>

<?php while($row = $result->fetch_assoc()){ ?>
<option value="<?php echo $row['id']; ?>">
OP<?php echo $row['op_number']; ?> - <?php echo $row['name']; ?>
</option>
<?php } ?>

</select>

<label>Write Report</label>
<textarea name="report" required></textarea>

<button type="submit">Submit Report</button>

</form>

<br>
<a href="dashboard.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>