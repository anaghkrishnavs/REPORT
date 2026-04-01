<!DOCTYPE html>
<html>
<head>
<title>Doctor Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-box">

<h2>🩺 Doctor Login</h2>

<?php if(isset($_GET['error'])){ ?>
<div class="error">Invalid phone or password!</div>
<?php } ?>

<form method="POST" action="process.php">

<input type="hidden" name="action" value="doctor_login">

<label>Phone</label>
<input type="text" name="phone" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit">Login</button>

</form>

<br>
<a href="index.php">⬅ Back</a>

</div>

</body>
</html>