<?php
include("db.php");

// UTF FIX
header('Content-Type: text/html; charset=UTF-8');

// GET QR DATA
$qr = $_GET['data'];

list($visitor_id, $expo_id) = explode("|", $qr);

// GET VISITOR
$result = mysqli_query($conn, "SELECT * FROM visitors WHERE id=$visitor_id");
$row = mysqli_fetch_assoc($result);

if(!$row){
    die("Invalid QR");
}

// LOGIC
if($row['status'] == "Not Entered"){

    mysqli_query($conn, "UPDATE visitors 
    SET status='Inside', entry_time=NOW() 
    WHERE id=$visitor_id");

    $msg = "✅ ENTRY RECORDED";
    $color = "green";

}
elseif($row['status'] == "Inside"){

    mysqli_query($conn, "UPDATE visitors 
    SET status='Exited', exit_time=NOW() 
    WHERE id=$visitor_id");

    $msg = "🚪 EXIT RECORDED";
    $color = "red";

}
else{

    $msg = "⚠️ ALREADY EXITED";
    $color = "gray";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Scan Result</title>

<style>
body{
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:#f5f5f5;
  font-family:sans-serif;
}

.box{
  background:white;
  padding:30px;
  border-radius:12px;
  box-shadow:0 10px 25px rgba(0,0,0,0.2);
  text-align:center;
}
</style>
</head>

<body>

<div class="box">

<h2 style="color:<?php echo $color; ?>">
<?php echo $msg; ?>
</h2>

<br>

<a href="scan.php" style="
padding:10px 20px;
background:#007bff;
color:white;
border-radius:5px;
text-decoration:none;">
Scan Again
</a>

</div>

</body>
</html>