<?php
include "config.php";

if(!isset($_SESSION['role']) || $_SESSION['role']!="patient"){
    header("Location:patient_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Patient Registration</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-box">

<h2>📝 Patient Registration</h2>

<form method="POST" action="process.php">

<input type="hidden" name="action" value="register_patient">

<label>Name</label>
<input type="text" name="name" required>

<label>Age</label>
<input type="number" name="age" required>

<label>Phone</label>
<input type="text" name="phone" required>

<label>Gender</label>
<select name="gender" required>
<option value="">Select</option>
<option value="Male">Male</option>
<option value="Female">Female</option>
</select>

<label>Department</label>
<select name="department" required>

<?php
// 🔥 dynamically load departments from users table (doctors)
$sql = "SELECT DISTINCT department FROM users WHERE role='doctor'";
$res = $conn->query($sql);

while($row = $res->fetch_assoc()){
    echo "<option value='".$row['department']."'>".$row['department']."</option>";
}
?>

</select>

<button type="submit">Generate OP Ticket</button>

</form>

<br>
<a href="dashboard.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>