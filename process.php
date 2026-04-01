<?php
include "config.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

// ================= LOGOUT =================
if(isset($_GET['logout'])){
    session_destroy();
    header("Location:index.php");
    exit;
}

// ================= PATIENT SIGNUP =================
if(isset($_POST['action']) && $_POST['action']=="patient_signup"){

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $check = "SELECT * FROM users WHERE phone='$phone'";
    $res = $conn->query($check);

    if($res->num_rows > 0){
        header("Location: patient_signup.php?error=exists");
        exit;
    }

    $sql = "INSERT INTO users (name, phone, password, role)
            VALUES ('$name','$phone','$password','patient')";

    if($conn->query($sql)){
        $_SESSION['name'] = $name;
        $_SESSION['phone'] = $phone;
        $_SESSION['role'] = "patient";

        header("Location:dashboard.php");
        exit;
    }else{
        die($conn->error);
    }
}

// ================= PATIENT LOGIN =================
if(isset($_POST['action']) && $_POST['action']=="patient_login"){

    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users 
            WHERE phone='$phone' AND password='$password' AND role='patient'";

    $res = $conn->query($sql);

    if($res->num_rows > 0){
        $row = $res->fetch_assoc();

        $_SESSION['name'] = $row['name'];
        $_SESSION['phone'] = $row['phone'];
        $_SESSION['role'] = "patient";

        header("Location:dashboard.php");
        exit;
    }else{
        header("Location: patient_login.php?error=invalid");
        exit;
    }
}

// ================= DOCTOR LOGIN =================
if(isset($_POST['action']) && $_POST['action']=="doctor_login"){

    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users 
            WHERE phone='$phone' AND password='$password' AND role='doctor'";

    $res = $conn->query($sql);

    if($res->num_rows > 0){
        $row = $res->fetch_assoc();

        $_SESSION['name'] = $row['name'];
        $_SESSION['phone'] = $row['phone'];
        $_SESSION['role'] = "doctor";
        $_SESSION['department'] = $row['department'];

        header("Location:dashboard.php");
        exit;
    }else{
        header("Location: doctor_login.php?error=invalid");
        exit;
    }
}

// ================= PATIENT REGISTRATION (OP) =================
if(isset($_POST['action']) && $_POST['action']=="register_patient"){

    $name = $_POST['name'];
    $age = $_POST['age'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $department = $_POST['department'];

    $check = "SELECT COUNT(*) as total FROM patients WHERE department='$department'";
    $res = $conn->query($check);
    $row = $res->fetch_assoc();

    $op_number = $row['total'] + 1;

    $sql = "INSERT INTO patients (name, age, phone, gender, department, op_number)
            VALUES ('$name','$age','$phone','$gender','$department','$op_number')";

    if($conn->query($sql)){
        echo "<script>
        alert('✅ OP Generated! Your OP Number: $op_number');
        window.location='dashboard.php';
        </script>";
    }else{
        die($conn->error);
    }
}

// ================= DOCTOR CONSULTATION =================
if(isset($_POST['action']) && $_POST['action']=="add_consultation"){

    $patient_id = $_POST['patient_id'];
    $doctor = $_SESSION['name'];
    $department = $_SESSION['department'];
    $report = $_POST['report'];

    $sql = "INSERT INTO consultations (patient_id, doctor_name, department, report)
            VALUES ('$patient_id','$doctor','$department','$report')";

    if($conn->query($sql)){
        header("Location:dashboard.php");
        exit;
    }else{
        die($conn->error);
    }
}

// ================= RESET OP =================
if(isset($_GET['action']) && $_GET['action']=="reset"){

    $dept = $_SESSION['department'];

    $conn->query("DELETE FROM patients WHERE department='$dept'");

    header("Location:dashboard.php");
    exit;
}
?>