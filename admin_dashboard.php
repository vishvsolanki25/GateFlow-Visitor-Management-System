<?php
include("db.php");

// Counts (same logic)
$companies = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM exhibitor"))['total'];
$expos = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM expo"))['total'];
$visitors = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM visitors"))['total'];
$approved = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM expo WHERE status='approved'"))['total'];
$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM expo WHERE status='pending'"))['total'];

// Chart data
$data = mysqli_query($conn,"
SELECT DATE(entry_time) as d, COUNT(*) as total 
FROM visitors 
GROUP BY d
");

$dates = [];
$counts = [];

while($row = mysqli_fetch_assoc($data)){
  $dates[] = $row['d'];
  $counts[] = $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
  margin:0;
  font-family:sans-serif;
  display:flex;
}

/* Sidebar */
.sidebar{
  width:240px;
  height:100vh;
  background:#0f172a;
  color:white;
  padding:20px;
}

.sidebar h3{
  margin-bottom:20px;
}

.sidebar a{
  display:block;
  color:#cbd5f5;
  padding:10px;
  border-radius:8px;
  margin-bottom:8px;
  text-decoration:none;
  transition:0.3s;
}

.sidebar a:hover{
  background:#1e293b;
  color:white;
}

/* Main */
.main{
  flex:1;
  padding:25px;
  background:#f1f5f9;
}

/* Top bar */
.topbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px;
}

/* Cards */
.card-box{
  padding:20px;
  border-radius:15px;
  color:white;
  text-align:center;
  box-shadow:0 10px 20px rgba(0,0,0,0.1);
  transition:0.3s;
}

.card-box:hover{
  transform:translateY(-5px);
}

.card1{ background:linear-gradient(135deg,#6366f1,#3b82f6); }
.card2{ background:linear-gradient(135deg,#22c55e,#16a34a); }
.card3{ background:linear-gradient(135deg,#f59e0b,#f97316); }
.card4{ background:linear-gradient(135deg,#ef4444,#dc2626); }

/* Table */
.table-box{
  background:white;
  padding:20px;
  border-radius:12px;
  margin-top:25px;
}

/* Chart */
.chart-box{
  background:white;
  padding:20px;
  border-radius:12px;
  margin-top:25px;
}
</style>

</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
  <h1 style="font-size: 48px; font-weight: bold;">GateFlow</h1>
<p style="opacity: 0.8;">Secure Entry • Smart Tracking</p>
  <a href="#">📊 Dashboard</a>
  <a href="view_expo.php">🏢 Manage Expos</a>
  <a href="#">👥 Visitors</a>
  <a href="logout.php">🚪 Logout</a>
</div>

<!-- Main -->
<div class="main">

<div class="topbar">
  <h2>Admin Dashboard</h2>
  <span>Welcome Admin 👋</span>
</div>

<!-- Notification -->
<div class="alert alert-warning">
  🔔 Pending Expo Requests: <b><?php echo $pending; ?></b>
</div>

<!-- Cards -->
<div class="row g-3">
  <div class="col-md-3">
    <div class="card-box card1">
      <h2><?php echo $companies; ?></h2>
      Exhibitors
    </div>
  </div>

  <div class="col-md-3">
    <div class="card-box card2">
      <h2><?php echo $expos; ?></h2>
      Expos
    </div>
  </div>

  <div class="col-md-3">
    <div class="card-box card3">
      <h2><?php echo $approved; ?></h2>
      Approved
    </div>
  </div>

  <div class="col-md-3">
    <div class="card-box card4">
      <h2><?php echo $visitors; ?></h2>
      Visitors
    </div>
  </div>
</div>

<!-- Chart -->
<div class="chart-box">
  <h5>📈 Visitor Trends</h5>
  <canvas id="chart"></canvas>
</div>

<!-- Recent Visitors -->
<div class="table-box">
  <h5>🕒 Recent Visitors</h5>

  <table class="table table-bordered">
    <tr>
      <th>Name</th>
      <th>Status</th>
      <th>Entry</th>
      <th>Exit</th>
    </tr>

<?php
$recent = mysqli_query($conn,"SELECT * FROM visitors ORDER BY id DESC LIMIT 5");
while($r = mysqli_fetch_assoc($recent)){
?>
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

<!-- Chart JS -->
<script>
new Chart(document.getElementById("chart"), {
  type: "line",
  data: {
    labels: <?php echo json_encode($dates); ?>,
    datasets: [{
      label: "Visitors",
      data: <?php echo json_encode($counts); ?>,
      fill:true,
      tension:0.4
    }]
  }
});
</script>

</body>
</html>