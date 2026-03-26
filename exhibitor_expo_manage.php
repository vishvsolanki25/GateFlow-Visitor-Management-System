<?php
include("db.php");

if(!isset($_GET['id'])){
  echo "Invalid Expo";
  exit;
}

$expo_id = $_GET['id'];

// FETCH EXPO + COMPANY
$expo = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT e.*, ex.company_name 
 FROM expo e 
 JOIN exhibitor ex ON e.exhibitor_id = ex.id 
 WHERE e.id = $expo_id"
));

// ADD STAFF
if(isset($_POST['add'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];

  $getEx = mysqli_fetch_assoc(mysqli_query($conn,
  "SELECT exhibitor_id FROM expo WHERE id=$expo_id"));

  $exhibitor_id = $getEx['exhibitor_id'];

  $query = "INSERT INTO staff(name,email,password,expo_id,exhibitor_id)
            VALUES('$name','$email','$password',$expo_id,$exhibitor_id)";

  if(mysqli_query($conn,$query)){
    header("Location: exhibitor_expo_manage.php?id=".$expo_id);
    exit;
  } else {
    echo "Error: ".mysqli_error($conn);
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Manage Expo</title>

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
  padding:25px;
  border-radius:15px;
  box-shadow:0 10px 30px rgba(0,0,0,0.3);
  margin-bottom:20px;
}

/* input */
input{
  background:#334155 !important;
  color:white !important;
  border:none !important;
}

input::placeholder{
  color:#ccc;
}

/* button */
.btn-custom{
  background:linear-gradient(135deg,#6366f1,#22c55e);
  border:none;
}

.btn-custom:hover{
  transform:scale(1.03);
}

/* table */
.table{
  background:white;
  color:black;
  border-radius:10px;
  overflow:hidden;
}

/* header */
.header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px;
}
</style>

</head>

<body>

<div class="container-box">

<!-- Header -->
<div class="header">
  <h2>🎯 Manage Expo</h2>
  <a href="exhibitor_dashboard.php" class="btn btn-light btn-sm">← Back</a>
</div>

<!-- Expo Details -->
<div class="card-box">
  <h4><?php echo $expo['title']; ?></h4>
  <p><b>🏢 Company:</b> <?php echo $expo['company_name']; ?></p>
  <p><b>📍 Location:</b> <?php echo $expo['location']; ?></p>
</div>

<!-- Add Staff -->
<div class="card-box">
  <h5>➕ Add Staff</h5>

  <form method="POST">
    <input type="text" name="name" placeholder="Staff Name" class="form-control mb-2" required>
    <input type="email" name="email" placeholder="Email" class="form-control mb-2" required>
    <input type="password" name="password" placeholder="Password" class="form-control mb-3" required>

    <button name="add" class="btn btn-custom w-100">Add Staff</button>
  </form>
</div>

<!-- Staff List -->
<div class="card-box">
  <h5>👥 Staff List</h5>

  <table class="table table-bordered text-center">
    <tr class="table-dark">
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
    </tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM staff WHERE expo_id=$expo_id");

if(mysqli_num_rows($res) > 0){
  while($s = mysqli_fetch_assoc($res)){
?>
<tr>
  <td><?php echo $s['id']; ?></td>
  <td><?php echo $s['name']; ?></td>
  <td><?php echo $s['email']; ?></td>
</tr>
<?php
  }
} else {
  echo "<tr><td colspan='3'>No staff added yet</td></tr>";
}
?>

  </table>

</div>

</div>

</body>
</html>