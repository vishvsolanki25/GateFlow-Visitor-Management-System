<?php
include("db.php");

// FETCH ONLY APPROVED EXPOS
$result = mysqli_query($conn,"SELECT * FROM expo WHERE status='approved'");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Select Expo</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  height:100vh;
  background: radial-gradient(circle at top, #020617, #0f172a);
  font-family:sans-serif;
  color:white;
}

/* header */
.header{
  text-align:center;
  margin-top:30px;
}

/* search */
.search-box{
  max-width:400px;
  margin:auto;
  margin-top:20px;
}

/* grid */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:20px;
  padding:30px;
}

/* card */
.card-box{
  background:rgba(255,255,255,0.08);
  backdrop-filter:blur(15px);
  padding:20px;
  border-radius:15px;
  text-align:center;
  transition:0.3s;
  box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

.card-box:hover{
  transform:translateY(-5px);
}

/* button */
.btn-select{
  margin-top:10px;
  background:linear-gradient(135deg,#6366f1,#22c55e);
  border:none;
  width:100%;
}

/* no data */
.no-data{
  text-align:center;
  margin-top:50px;
  color:#aaa;
}
</style>

</head>

<body>
  <h1 style="font-size: 48px; font-weight: bold;">GateFlow</h1>
<p style="opacity: 0.8;">Secure Entry • Smart Tracking</p>

<div class="header">
  <h2>🎯 Select Expo</h2>
  <p class="text-muted">Choose event to continue</p>
</div>

<!-- SEARCH -->
<div class="search-box">
<input type="text" id="search" class="form-control" placeholder="🔍 Search Expo...">
</div>

<!-- EXPO GRID -->
<div class="grid" id="expoGrid">

<?php if(mysqli_num_rows($result)>0){ ?>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<div class="card-box">

<h4><?php echo $row['title']; ?></h4>

<p class="text-muted">📍 <?php echo $row['location']; ?></p>

<a href="visitor_register.php?expo_id=<?php echo $row['id']; ?>" 
class="btn btn-select btn-sm">
Enter Expo
</a>

</div>
<?php } ?>

<?php } else { ?>

<div class="no-data">
❌ No Expo Available
</div>

<?php } ?>

</div>

<script>
// SEARCH FILTER
document.getElementById("search").addEventListener("keyup", function(){
  let val = this.value.toLowerCase();
  let cards = document.querySelectorAll(".card-box");

  cards.forEach(card=>{
    card.style.display = card.innerText.toLowerCase().includes(val) ? "" : "none";
  });
});
</script>

</body>
</html>