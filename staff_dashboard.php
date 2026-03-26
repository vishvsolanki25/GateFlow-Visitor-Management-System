<?php
session_start();
include("db.php");

$expo_id = $_SESSION['expo_id'];

// Expo
$expo = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM expo WHERE id=$expo_id"));

// CURRENT INSIDE COUNT
$current = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM visitors 
WHERE expo_id=$expo_id AND status='Inside'"))[0];

// TOTAL VISITORS
$total = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM visitors WHERE expo_id=$expo_id"))[0];

// MAX CAPACITY
$capacity = $expo['max_capacity'];

// RECENT VISITORS
$recent = mysqli_query($conn,
"SELECT name,status,entry_time,exit_time 
FROM visitors 
WHERE expo_id=$expo_id 
ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Staff Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  background:#0f172a;
  color:white;
  font-family:sans-serif;
}

/* container */
.container-box{
  max-width:900px;
  margin:auto;
  margin-top:40px;
}

/* card */
.card-box{
  background:#1e293b;
  padding:20px;
  border-radius:15px;
  margin-bottom:20px;
  box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

/* stats */
.stat{
  text-align:center;
  padding:15px;
  border-radius:10px;
}

/* scan button */
.scan-btn{
  width:100%;
  padding:20px;
  font-size:20px;
  border:none;
  border-radius:12px;
  background:linear-gradient(135deg,#22c55e,#16a34a);
  color:white;
  transition:0.3s;
}

.scan-btn:hover{
  transform:scale(1.05);
}

/* table */
.table{
  background:white;
  color:black;
}
</style>

</head>

<body>

<div class="container-box">
  <h1 style="font-size: 48px; font-weight: bold;">GateFlow</h1>
<p style="opacity: 0.8;">Secure Entry • Smart Tracking</p>

<h2>👮 Staff Dashboard</h2>

<!-- Expo Info -->
<div class="card-box">
<h4><?php echo $expo['title']; ?></h4>
<p><b>📍 Location:</b> <?php echo $expo['location']; ?></p>
</div>

<!-- Stats -->
<div class="row mb-3">

<div class="col-md-4">
  <div class="stat bg-success">
    <h5>Inside</h5>
    <h2><?php echo $current; ?></h2>
  </div>
</div>

<div class="col-md-4">
  <div class="stat bg-dark">
    <h5>Total Visitors</h5>
    <h2><?php echo $total; ?></h2>
  </div>
</div>

<div class="col-md-4">
  <div class="stat bg-danger">
    <h5>Capacity</h5>
    <h2><?php echo $current; ?> / <?php echo $capacity; ?></h2>
  </div>
</div>

</div>

<!-- Capacity Alert -->
<?php if($current >= $capacity){ ?>
<div class="alert alert-danger text-center">
🚫 Max Capacity Reached!
</div>
<?php } ?>

<!-- Scan Button -->
<div class="card-box text-center">
<a href="scan.php">
<button class="scan-btn">📱 Scan QR</button>
</a>
</div>

<!-- Recent Visitors -->
<div class="card-box">
<h5>🕒 Recent Activity</h5>

<table class="table table-bordered text-center">
<tr>
<th>Name</th>
<th>Status</th>
<th>Entry</th>
<th>Exit</th>
</tr>

<?php while($r = mysqli_fetch_assoc($recent)){ ?>
<tr>
<td><?php echo $r['name']; ?></td>
<td><?php echo $r['status']; ?></td>
<td><?php echo $r['entry_time']; ?></td>
<td><?php echo $r['exit_time']; ?></td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>