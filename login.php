<?php
session_start();
$conn = mysqli_connect("localhost","root","","vems");

if(!$conn){
    die("Connection Failed");
}

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // ADMIN
    $admin = mysqli_query($conn,"SELECT * FROM super_admin WHERE email='$email' AND password='$password'");
    if(mysqli_num_rows($admin)>0){
        $row = mysqli_fetch_assoc($admin);
        $_SESSION['role']="super_admin";
        $_SESSION['admin_id']=$row['id'];
        $_SESSION['name']=$row['name'];
        header("Location: admin_dashboard.php");
        exit;
    }

    // EXHIBITOR
    $exhibitor = mysqli_query($conn,"SELECT * FROM exhibitor WHERE email='$email' AND password='$password'");
    if(mysqli_num_rows($exhibitor)>0){
        $row = mysqli_fetch_assoc($exhibitor);
        $_SESSION['role']="exhibitor";
        $_SESSION['exhibitor_id']=$row['id'];
        $_SESSION['company_name']=$row['company_name'];
        header("Location: exhibitor_dashboard.php");
        exit;
    }

    // STAFF
    $staff = mysqli_query($conn,"SELECT * FROM staff WHERE email='$email' AND password='$password'");
    if(mysqli_num_rows($staff)>0){
        $row = mysqli_fetch_assoc($staff);
        $_SESSION['role']="staff";
        $_SESSION['staff_id']=$row['id'];
        $_SESSION['exhibitor_id']=$row['exhibitor_id'];
        $_SESSION['name']=$row['name'];
        header("Location: staff_dashboard.php");
        exit;
    }

    $error = "Invalid Email or Password";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>VEMS Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: radial-gradient(circle at top, #1e293b, #020617);
    overflow:hidden;
}

/* glowing background circles */
.circle{
    position:absolute;
    width:300px;
    height:300px;
    background:linear-gradient(45deg,#6366f1,#22c55e);
    border-radius:50%;
    filter:blur(120px);
    opacity:0.5;
}

.circle1{ top:-100px; left:-100px; }
.circle2{ bottom:-100px; right:-100px; }

/* card */
.login-card{
    position:relative;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(20px);
    border-radius:20px;
    padding:40px;
    width:350px;
    color:white;
    box-shadow:0 10px 40px rgba(0,0,0,0.5);
}

/* title */
.login-card h2{
    text-align:center;
    margin-bottom:20px;
    font-weight:600;
}

/* inputs */
.input-group{
    margin-bottom:15px;
}

.input-group input{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:rgba(255,255,255,0.1);
    color:white;
}

.input-group input::placeholder{
    color:#ccc;
}

.input-group input:focus{
    outline:none;
    background:rgba(255,255,255,0.2);
}

/* button */
.btn-login{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:linear-gradient(135deg,#6366f1,#22c55e);
    color:white;
    font-weight:600;
    transition:0.3s;
}

.btn-login:hover{
    transform:scale(1.05);
}

/* error */
.error{
    color:#ff6b6b;
    text-align:center;
    margin-bottom:10px;
}

/* footer */
.footer{
    text-align:center;
    margin-top:15px;
    font-size:12px;
    color:#aaa;
}
</style>
</head>

<body>

<div class="circle circle1"></div>
<div class="circle circle2"></div>

<div class="login-card">
<h1 style="font-size: 48px; font-weight: bold;">GateFlow</h1>
<p style="opacity: 0.8;">Secure Entry • Smart Tracking</p>
<h2> Login</h2>

<?php if($error!="") echo "<div class='error'>$error</div>"; ?>

<form method="POST">

<div class="input-group">
<input type="email" name="email" placeholder="Email" required>
</div>

<div class="input-group">
<input type="password" name="password" placeholder="Password" required>
</div>

<button class="btn-login">Login</button>

</form>

<div class="footer">
Visitor Entry Management System
</div>

</div>

</body>
</html>