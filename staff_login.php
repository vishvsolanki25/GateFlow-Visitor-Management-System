<?php
session_start();
include("db.php");

$error="";

if(isset($_POST['login'])){
  $email = $_POST['email'];
  $password = $_POST['password'];

  $res = mysqli_query($conn,
  "SELECT * FROM staff WHERE email='$email' AND password='$password'");

  if(mysqli_num_rows($res)>0){
    $row = mysqli_fetch_assoc($res);

    $_SESSION['staff_id'] = $row['id'];
    $_SESSION['expo_id'] = $row['expo_id'];

    header("Location: staff_dashboard.php");
    exit;
  } else {
    $error="Invalid Login";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Staff Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: radial-gradient(circle at top, #1e293b, #020617);
    font-family:sans-serif;
    overflow:hidden;
}

/* glow bg */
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
.box{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    padding:35px;
    width:350px;
    border-radius:18px;
    box-shadow:0 10px 40px rgba(0,0,0,0.4);
    color:white;
    text-align:center;
}

/* inputs */
input{
    width:100%;
    padding:12px;
    margin-bottom:12px;
    border:none;
    border-radius:10px;
    background:rgba(255,255,255,0.1);
    color:white;
}

input::placeholder{
    color:#ccc;
}

input:focus{
    outline:none;
    background:rgba(255,255,255,0.2);
}

/* button */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:linear-gradient(135deg,#6366f1,#22c55e);
    color:white;
    font-weight:bold;
    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
}

/* error */
.error{
    color:#ef4444;
    margin-bottom:10px;
}
</style>

</head>

<body>

<div class="circle circle1"></div>
<div class="circle circle2"></div>

<div class="box">
<h1 style="font-size: 48px; font-weight: bold;">GateFlow</h1>
<p style="opacity: 0.8;">Secure Entry • Smart Tracking</p>
<h2>👮 Staff Login</h2>

<?php if($error!=""){ echo "<div class='error'>$error</div>"; } ?>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

</div>

</body>
</html>