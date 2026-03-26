<?php 
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="exhibitor"){
    header("Location: exhibitor_login.php");
    exit;
}

$conn=mysqli_connect("localhost","root","","vems");
$exhibitor_id=$_SESSION['user_id'];

// CREATE EXPO
if(isset($_POST['create_expo'])){
    $title=$_POST['title'];
    $location=$_POST['location'];
    $capacity=$_POST['max_capacity'];

    mysqli_query($conn,"
        INSERT INTO expo (exhibitor_id,title,location,max_capacity,status)
        VALUES ('$exhibitor_id','$title','$location','$capacity','pending')
    ");
}

// FETCH EXPOS
$expo_result=mysqli_query($conn,"
    SELECT * FROM expo WHERE exhibitor_id='$exhibitor_id'
");

// STATS
$total_expo = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM expo WHERE exhibitor_id='$exhibitor_id'"))[0];

$total_staff = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM staff WHERE exhibitor_id='$exhibitor_id'"))[0];

$total_visitors = mysqli_fetch_row(mysqli_query($conn,
"SELECT COUNT(*) FROM visitors v 
JOIN expo e ON v.expo_id=e.id 
WHERE e.exhibitor_id='$exhibitor_id'"))[0];

// RECENT VISITORS
$recent = mysqli_query($conn,"
SELECT v.name,v.status,v.entry_time 
FROM visitors v
JOIN expo e ON v.expo_id=e.id
WHERE e.exhibitor_id='$exhibitor_id'
ORDER BY v.id DESC LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Exhibitor Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{ display:flex; font-family:sans-serif; }

/* Sidebar */
.sidebar{
  width:240px;
  height:100vh;
  background:#0f172a;
  color:white;
  padding:20px;
}
.sidebar a{
  display:block;
  color:#cbd5f5;
  padding:10px;
  border-radius:8px;
  margin-bottom:8px;
  text-decoration:none;
}
.sidebar a:hover{ background:#1e293b; color:white; }

/* Main */
.main{
  flex:1;
  padding:25px;
  background:#f1f5f9;
}

/* Cards */
.card-box{
  padding:20px;
  border-radius:12px;
  color:white;
  text-align:center;
}
.c1{ background:linear-gradient(135deg,#6366f1,#3b82f6); }
.c2{ background:linear-gradient(135deg,#22c55e,#16a34a); }
.c3{ background:linear-gradient(135deg,#111827,#374151); }

/* Sections */
.section{
  background:white;
  padding:20px;
  border-radius:12px;
  margin-top:20px;
  box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
</style>

</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
<h1 style="font-size: 48px; font-weight: bold;">GateFlow</h1>
<p style="opacity: 0.8;">Secure Entry • Smart Tracking</p>
  <a href="#">📊 Dashboard</a>
  <a href="logout.php">🚪 Logout</a>
</div>

<!-- Main -->
<div class="main">

<h2>Welcome, <?php echo $_SESSION['username']; ?> 👋</h2>

<!-- STATS -->
<div class="row mb-3">
  <div class="col-md-4">
    <div class="card-box c1">
      <h5>Expos</h5>
      <h2><?php echo $total_expo; ?></h2>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card-box c2">
      <h5>Staff</h5>
      <h2><?php echo $total_staff; ?></h2>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card-box c3">
      <h5>Visitors</h5>
      <h2><?php echo $total_visitors; ?></h2>
    </div>
  </div>
</div>

<!-- CREATE EXPO -->
<div class="section">
<h4>➕ Create Expo</h4>

<form method="POST">
<input type="text" name="title" class="form-control mb-2" placeholder="Expo Title" required>
<input type="text" name="location" class="form-control mb-2" placeholder="Location" required>
<input type="number" name="max_capacity" class="form-control mb-3" placeholder="Max Capacity" required>

<button name="create_expo" class="btn btn-primary w-100">Create Expo</button>
</form>
</div>

<!-- SEARCH -->
<div class="section">
<input type="text" id="search" class="form-control mb-3" placeholder="🔍 Search Expo...">

<table class="table table-bordered text-center">
<tr class="table-dark">
<th>ID</th>
<th>Title</th>
<th>Status</th>
<th>Manage</th>
</tr>

<?php while($expo=mysqli_fetch_assoc($expo_result)){ ?>
<tr>
<td><?php echo $expo['id']; ?></td>
<td><?php echo $expo['title']; ?></td>

<td>
<?php if($expo['status']=="approved"){ ?>
<span class="badge bg-success">Approved</span>
<?php } elseif($expo['status']=="pending"){ ?>
<span class="badge bg-warning">Pending</span>
<?php } else { ?>
<span class="badge bg-danger">Rejected</span>
<?php } ?>
</td>

<td>
<a href="exhibitor_expo_manage.php?id=<?php echo $expo['id']; ?>" 
class="btn btn-sm btn-primary">Manage</a>
</td>
</tr>
<?php } ?>
</table>
</div>

<!-- RECENT VISITORS -->
<div class="section">
<h5>🕒 Recent Visitors</h5>

<table class="table table-bordered">
<tr>
<th>Name</th>
<th>Status</th>
<th>Entry</th>
</tr>

<?php while($r=mysqli_fetch_assoc($recent)){ ?>
<tr>
<td><?php echo $r['name']; ?></td>
<td><?php echo $r['status']; ?></td>
<td><?php echo $r['entry_time']; ?></td>
</tr>
<?php } ?>
</table>
</div>

<!-- CHART -->
<div class="section">
<h5>📈 Analytics</h5>
<canvas id="chart"></canvas>
</div>

</div>

<!-- JS -->
<script>
document.getElementById("search").addEventListener("keyup", function() {
  let val = this.value.toLowerCase();
  document.querySelectorAll("table tr").forEach((row,i)=>{
    if(i===0) return;
    row.style.display = row.innerText.toLowerCase().includes(val) ? "" : "none";
  });
});

new Chart(document.getElementById("chart"), {
  type:'bar',
  data:{
    labels:['Visitors'],
    datasets:[{
      data:[<?php echo $total_visitors ?>]
    }]
  }
});
</script>

</body>
</html>