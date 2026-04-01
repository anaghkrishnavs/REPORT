<!DOCTYPE html>
<html>
<head>
<title>Hospital Management System</title>

<style>
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #74ebd5, #ACB6E5);
}

/* Container */
.container{
    width: 350px;
    margin: 80px auto;
    background: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Title */
h1{
    margin-bottom: 20px;
    color:#2c3e50;
}

/* Buttons */
.btn{
    display:block;
    margin:10px 0;
    padding:12px;
    text-decoration:none;
    color:white;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s;
}

/* Different colors */
.patient{ background:#3498db; }
.signup{ background:#1abc9c; }
.doctor{ background:#9b59b6; }
.staff{ background:#f39c12; }
.admin{ background:#e74c3c; }

.btn:hover{
    transform: scale(1.05);
    opacity:0.9;
}
</style>

</head>

<body>

<div class="container">

<h1>🏥 Hospital System</h1>

<a class="btn patient" href="patient_login.php">Patient Login</a>
<a class="btn signup" href="patient_signup.php">Patient Sign Up</a>

<a class="btn doctor" href="doctor_login.php">Doctor Login</a>

<a class="btn staff" href="staff_login.php">Staff Login</a>

<a class="btn admin" href="admin_login.php">Admin Login</a>
</div>

</body>
</html>