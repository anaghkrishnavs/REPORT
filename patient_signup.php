<!DOCTYPE html>
<html>
<head>
<title>Patient Signup</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-box">

<h2>📝 Create Account</h2>

<?php if(isset($_GET['error'])){ ?>
<div class="error">User already exists!</div>
<?php } ?>

<form method="POST" action="process.php">

<input type="hidden" name="action" value="patient_signup">

<div class="input-group">
<label>👤 Full Name</label>
<input type="text" name="name" placeholder="Enter your name" required>
</div>

<div class="input-group">
<label>📱 Phone Number</label>
<input type="text" name="phone" placeholder="Enter phone number" required>
</div>

<div class="input-group">
<label>🔒 Password</label>
<input type="password" name="password" placeholder="Create password" required>
</div>

<button type="submit">Create Account</button>

</form>

<p class="link">
Already have an account? <a href="patient_login.php">Login</a>
</p>

</div>

</body>
</html>