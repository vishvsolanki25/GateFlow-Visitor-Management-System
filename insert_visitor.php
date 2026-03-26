=<?php
include("db.php");

// FORM DATA
$name = $_POST['name'];
$mobile = $_POST['mobile'];
$gender = $_POST['gender'];
$dob = $_POST['dob'];
$city = $_POST['city'];
$expo_id = $_POST['expo_id'];

// STATUS (same logic)
$status = "Not Entered";

// INSERT
mysqli_query($conn, 
"INSERT INTO visitors(name,mobile,gender,dob,city,expo_id,status,entry_time,exit_time)
VALUES('$name','$mobile','$gender','$dob','$city',$expo_id,'$status',NULL,NULL)");

// LAST ID
$visitor_id = mysqli_insert_id($conn);

// GET EXPO + COMPANY (same)
$expo = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT e.title, ex.company_name 
 FROM expo e 
 JOIN exhibitor ex ON e.exhibitor_id = ex.id 
 WHERE e.id=$expo_id"
));

// QR DATA
$qr_data = $visitor_id."|".$expo_id;
$file = "qr_codes/visitor_".$visitor_id.".png";

// QR GENERATE
include("phpqrcode/qrlib.php");
QRcode::png($qr_data, $file);

// SAVE QR PATH
mysqli_query($conn,
"UPDATE visitors SET qr_code='$file' WHERE id=$visitor_id");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Success</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  height:100vh;
  background: linear-gradient(135deg, #4facfe, #43e97b);
  display:flex;
  justify-content:center;
  align-items:center;
}

.card-box{
  background:white;
  padding:30px;
  border-radius:15px;
  width:350px;
  text-align:center;
  box-shadow:0 10px 25px rgba(0,0,0,0.2);
}
.qr{
  margin:15px 0;
}
.btn-custom{
  width:100%;
  margin-top:10px;
}
</style>
</head>

<body>

<div class="card-box">

<h4 class="text-success">Visitor Registered Successfully 🎉</h4>
<p class="text-muted">Scan this QR code at entry gate</p>

<div class="qr">
  <img src="<?php echo $file; ?>" width="180">
</div>

<p><b>📅 Date:</b> <?php echo date("d M Y"); ?></p>
<p><b>📍 Expo:</b> <?php echo $expo['title']; ?></p>
<p><b>🏢 Company:</b> <?php echo $expo['company_name']; ?></p>

<small class="text-muted">Visitor ID: <?php echo $visitor_id; ?></small>



<!-- PDF PASS -->
<a href="generate_pass.php?id=<?php echo $visitor_id; ?>" 
class="btn btn-dark btn-custom">
Download Pass (PDF)
</a>

<a href="select_expo.php" class="btn btn-primary btn-custom">
Register Another
</a>

</div>

</body>
</html>