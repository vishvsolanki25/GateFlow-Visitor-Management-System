<?php
$conn = mysqli_connect("localhost","root","","vems");

$message = "";

if(isset($_POST['register'])){

    $company_name = $_POST['company_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $check = mysqli_query($conn,"SELECT * FROM exhibitor WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        $message = "<span class='error'>Email already registered!</span>";
    } else {

        mysqli_query($conn,"
            INSERT INTO exhibitor (company_name,email,password)
            VALUES ('$company_name','$email','$password')
        ");

        $message = "<span class='success'>Registration Successful! Login now.</span>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Company Registration</title>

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
    width:360px;
    border-radius:18px;
    box-shadow:0 10px 40px rgba(0,0,0,0.4);
    color:white;
}

/* title */
.box h2{
    text-align:center;
    margin-bottom:20px;
}

/* input */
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

/* messages */
.success{
    color:#22c55e;
    display:block;
    text-align:center;
    margin-bottom:10px;
}

.error{
    color:#ef4444;
    display:block;
    text-align:center;
    margin-bottom:10px;
}

/* link */
a{
    color:#60a5fa;
    text-decoration:none;
    display:block;
    text-align:center;
    margin-top:10px;
}
a:hover{
    text-decoration:underline;
}
</style>

</head>

<body>
   
<div class="circle circle1"></div>
<div class="circle circle2"></div>

<div class="box">
    <h1 style="font-size: 48px; font-weight: bold;">GateFlow</h1>
<p style="opacity: 0.8;">Secure Entry • Smart Tracking</p>

<h2>🏢 Company Register</h2>

<?php if($message!="") echo $message; ?>

<form method="POST">
<input type="text" name="company_name" placeholder="Company Name" required>
<input type="email" name="email" placeholder="Email Address" required>
<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="register">Register</button>
</form>

<a href="exhibitor_login.php">Already have account? Login</a>

</div>

</body>
</html>