<?php include "config.php"; ?>
<link rel="stylesheet" href="style.css">

<div class="form-box">
<h2>Admin Login</h2>

<form method="POST">
<input name="phone" placeholder="Phone" required>
<input type="password" name="password" required>
<button name="login">Login</button>
</form>

<a href="index.php">⬅ Back</a>
</div>

<?php
if(isset($_POST['login'])){
    $q=$conn->query("SELECT * FROM users WHERE phone='{$_POST['phone']}' AND role='admin'");
    if($q->num_rows){
        $u=$q->fetch_assoc();
        if($u['password']==$_POST['password']){
            $_SESSION=$u;
            header("Location: dashboard.php");
        }
    }
}
?>