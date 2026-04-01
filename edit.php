<?php include "config.php";

$id=$_GET['id'];
$d=$conn->query("SELECT * FROM users WHERE id='$id'")->fetch_assoc();
?>

<form method="POST">
<input name="name" value="<?php echo $d['name']; ?>">
<input name="department" value="<?php echo $d['department']; ?>">
<button name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
$conn->query("UPDATE users SET name='{$_POST['name']}', department='{$_POST['department']}' WHERE id='$id'");
header("Location:admin.php");
}
?>