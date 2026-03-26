<?php
include("db.php");

if(!isset($_GET['expo_id']) || !is_numeric($_GET['expo_id'])){
    echo "Invalid Expo";
    exit;
}

$expo_id = intval($_GET['expo_id']);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Visitor Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background: radial-gradient(circle at top, #020617, #0f172a);
  font-family:sans-serif;
}

/* glow */
.glow{
  position:absolute;
  width:300px;
  height:300px;
  background:linear-gradient(45deg,#6366f1,#22c55e);
  filter:blur(120px);
  border-radius:50%;
  opacity:0.5;
}

.g1{ top:-100px; left:-100px; }
.g2{ bottom:-100px; right:-100px; }

/* card */
.form-box{
  position:relative;
  background:rgba(255,255,255,0.08);
  backdrop-filter:blur(20px);
  padding:25px;
  border-radius:15px;
  width:400px;
  color:white;
  box-shadow:0 10px 40px rgba(0,0,0,0.5);
}

/* inputs */
input, select{
  background:rgba(255,255,255,0.1) !important;
  border:none !important;
  color:white !important;
}

input::placeholder{
  color:#ccc;
}

/* button */
.btn-custom{
  background:linear-gradient(135deg,#6366f1,#22c55e);
  border:none;
  font-weight:bold;
}

.btn-custom:hover{
  transform:scale(1.03);
}

/* label */
label{
  font-size:14px;
  margin-bottom:5px;
}
/* REMOVE THIS */
input, select{
  background:rgba(255,255,255,0.1) !important;
  color:white !important;
}

/* ADD THIS */
input{
  background:rgba(255,255,255,0.1) !important;
  color:white !important;
}

select{
  background:#1e293b !important;
  color:white !important;
}
</style>

</head>

<body>

<div class="glow g1"></div>
<div class="glow g2"></div>

<div class="form-box">
  <h1 style="font-size: 48px; font-weight: bold;">GateFlow</h1>
<p style="opacity: 0.8;">Secure Entry • Smart Tracking</p>


<h3 class="text-center mb-3">🎟 Visitor Registration</h3>

<form method="POST" action="insert_visitor.php">

<input type="hidden" name="expo_id" value="<?php echo $expo_id; ?>">

<div class="mb-2">
<label>Name</label>
<input type="text" name="name" class="form-control" placeholder="Enter your name" required>
</div>

<div class="mb-2">
<label>Mobile</label>
<input type="text" name="mobile" pattern="[0-9]{10}" class="form-control" placeholder="10 digit number" required>
</div>

<div class="mb-2">
<label>Gender</label><br>
<input type="radio" name="gender" value="male" required> Male
<input type="radio" name="gender" value="female"> Female
<input type="radio" name="gender" value="other"> Other
</div>

<div class="mb-2">
<label>DOB</label>
<input type="date" name="dob" class="form-control" required>
</div>

<!-- STATE -->
<div class="mb-2">
<label>State</label>
<select id="state" class="form-control" onchange="updateCities()" required>
<option value="">Select State</option>
<option value="Gujarat">Gujarat</option>
<option value="Punjab">Punjab</option>
<option value="Maharashtra">Maharashtra</option>
<option value="Delhi">Delhi</option>
<option value="Karnataka">Karnataka</option>
<option value="Tamil Nadu">Tamil Nadu</option>
<option value="Rajasthan">Rajasthan</option>
</select>
</div>

<!-- CITY -->
<div class="mb-3">
<label>City</label>
<select name="city" id="city" class="form-control" required>
<option value="">Select City</option>
</select>
</div>

<button class="btn btn-custom w-100">🚀 Register</button>

</form>

</div>

<script>
function updateCities(){
    var state = document.getElementById("state").value;
    var city = document.getElementById("city");

    city.innerHTML = "<option value=''>Select City</option>";

    var data = {
        "Gujarat": ["Ahmedabad","Surat","Vadodara","Rajkot"],
        "Punjab": ["Ludhiana","Amritsar","Jalandhar"],
        "Maharashtra": ["Mumbai","Pune","Nagpur"],
        "Delhi": ["New Delhi","Dwarka"],
        "Karnataka": ["Bangalore","Mysore"],
        "Tamil Nadu": ["Chennai","Coimbatore"],
        "Rajasthan": ["Jaipur","Udaipur"]
    };

    if(state in data){
        data[state].forEach(function(c){
            var option = document.createElement("option");
            option.value = c;
            option.text = c;
            city.appendChild(option);
        });
    }
}
</script>

</body>
</html>