<?php
include "config.php";

if(isset($_POST['login'])){

    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users 
    WHERE phone='$phone' AND password='$password' AND role='staff'");

    if($res->num_rows > 0){

        $row = $res->fetch_assoc();

        $_SESSION['name'] = $row['name'];
        $_SESSION['phone'] = $row['phone'];
        $_SESSION['role'] = $row['role'];

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Invalid Staff Login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Staff Login</title>
<link rel="stylesheet" href="style.css">
<style>
.box{
    width:300px;
    margin:auto;
    margin-top:100px;
    text-align:center;
}
input,button{
    width:100%;
    padding:10px;
    margin:5px;
}
button{
    background:#27ae60;
    color:white;
    border:none;
}
</style>
</head>

<body>

<div class="box">

<h2>Staff Login</h2>

<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
<input type="text" name="phone" placeholder="Phone Number" required>
<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>
</form>

<br>
<a href="index.php">⬅ Back to Menu</a>

</div>

</body>
</html>