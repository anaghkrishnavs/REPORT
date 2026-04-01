<!DOCTYPE html>
<html>
<head>
<title>Patient Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-box">

<h2>🏥 Patient Login</h2>

<?php if(isset($_GET['error'])){ ?>
<div class="error">Invalid phone or password!</div>
<?php } ?>

<form method="POST" action="process.php">

<input type="hidden" name="action" value="patient_login">

<div class="input-group">
<label>📱 Phone Number</label>
<input type="text" name="phone" placeholder="Enter phone number" required>
</div>

<div class="input-group">
<label>🔒 Password</label>
<input type="password" name="password" placeholder="Enter password" required>
</div>

<button type="submit">Login</button>

</form>

<p class="link">
Don’t have an account? <a href="patient_signup.php">Create Account</a>
</p>

</div>

</body>
</html>