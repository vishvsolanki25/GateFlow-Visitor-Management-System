<?php
include("db.php");

// Accept
if(isset($_GET['accept'])){
  $id = $_GET['accept'];
  mysqli_query($conn,"UPDATE expo SET status='approved' WHERE id=$id");
}

// Reject
if(isset($_GET['reject'])){
  $id = $_GET['reject'];
  mysqli_query($conn,"UPDATE expo SET status='rejected' WHERE id=$id");
}

$result = mysqli_query($conn,"SELECT * FROM expo");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Manage Expos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  background:#f1f5f9;
  font-family:sans-serif;
}

/* header */
.header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px;
}

/* card */
.table-box{
  background:white;
  padding:20px;
  border-radius:12px;
  box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

/* status badge */
.badge-approved{
  background:#22c55e;
}
.badge-pending{
  background:#f59e0b;
}
.badge-rejected{
  background:#ef4444;
}

/* hover effect */
table tr:hover{
  background:#f8fafc;
}
</style>

</head>

<body class="p-4">

<div class="header">
  <h2>🏢 Manage Expos</h2>
  <a href="admin_dashboard.php" class="btn btn-dark">← Back</a>
</div>

<div class="table-box">

<table class="table align-middle text-center">

<tr class="table-dark">
<th>ID</th>
<th>Title</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>

<td><b><?php echo $row['title']; ?></b></td>

<td>
<?php if($row['status']=="approved"){ ?>
  <span class="badge badge-approved">Approved</span>
<?php } elseif($row['status']=="pending"){ ?>
  <span class="badge badge-pending">Pending</span>
<?php } else { ?>
  <span class="badge badge-rejected">Rejected</span>
<?php } ?>
</td>

<td>
  <a href="?accept=<?php echo $row['id']; ?>" 
     class="btn btn-success btn-sm"
     onclick="return confirm('Approve this expo?')">
     ✔ Accept
  </a>

  <a href="?reject=<?php echo $row['id']; ?>" 
     class="btn btn-danger btn-sm"
     onclick="return confirm('Reject this expo?')">
     ✖ Reject
  </a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>