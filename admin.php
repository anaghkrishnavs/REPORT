<?php
include "config.php";

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location:index.php");
    exit;
}

// ADD DOCTOR
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $department = $_POST['department'];

    $conn->query("INSERT INTO users (name, phone, password, role, department)
    VALUES ('$name','$phone','$password','doctor','$department')");
    
    header("Location: admin.php");
    exit;
}

// UPDATE DOCTOR
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    $conn->query("UPDATE users 
    SET name='$name', phone='$phone', department='$department'
    WHERE id='$id'");

    header("Location: admin.php");
    exit;
}

// DELETE DOCTOR
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id='$id'");
    header("Location: admin.php");
    exit;
}

// EDIT MODE
$edit = false;
$data = [];

if(isset($_GET['edit'])){
    $edit = true;
    $id = $_GET['edit'];

    $res_edit = $conn->query("SELECT * FROM users WHERE id='$id'");
    if($res_edit->num_rows > 0){
        $data = $res_edit->fetch_assoc();
    }
}

// FETCH DOCTORS
$res = $conn->query("SELECT * FROM users WHERE role='doctor'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f8;
}

.container{
    width:350px;
    margin:40px auto;
    padding:20px;
    background:white;
    border-radius:10px;
    text-align:center;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

input,button{
    width:100%;
    padding:10px;
    margin:6px 0;
}

button{
    background:#2ecc71;
    color:white;
    border:none;
    border-radius:6px;
}

.cancel{
    display:block;
    margin-top:10px;
    padding:10px;
    background:#7f8c8d;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

table{
    width:90%;
    margin:20px auto;
    border-collapse:collapse;
}

td,th{
    border:1px solid #ccc;
    padding:8px;
    text-align:center;
}

.action{
    padding:5px 10px;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.edit{ background:#3498db; }
.delete{ background:#e74c3c; }
</style>

</head>

<body>

<div class="container">

<h2><?php echo $edit ? "Edit Doctor" : "Add Doctor"; ?></h2>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $edit ? $data['id'] : ''; ?>">

<input type="text" name="name" placeholder="Doctor Name"
value="<?php echo $edit ? $data['name'] : ''; ?>" required>

<input type="text" name="phone" placeholder="Phone Number"
value="<?php echo $edit ? $data['phone'] : ''; ?>" required>

<?php if(!$edit){ ?>
<input type="password" name="password" placeholder="Password" required>
<?php } ?>

<input type="text" name="department" placeholder="Department"
value="<?php echo $edit ? $data['department'] : ''; ?>" required>

<button name="<?php echo $edit ? 'update' : 'add'; ?>">
<?php echo $edit ? 'Update Doctor' : 'Add Doctor'; ?>
</button>

</form>

<!-- CANCEL EDIT BUTTON -->
<?php if($edit){ ?>
<a class="cancel" href="admin.php">⬅ Cancel Edit</a>
<?php } ?>

<br>
<a href="dashboard.php">⬅ Back to Dashboard</a>

</div>

<h3 style="text-align:center;">Doctors List</h3>

<table>
<tr>
<th>Name</th>
<th>Phone</th>
<th>Department</th>
<th>Action</th>
</tr>

<?php while($row = $res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['department']; ?></td>

<td>
<a class="action edit" href="admin.php?edit=<?php echo $row['id']; ?>">Edit</a>
<a class="action delete" href="admin.php?delete=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>