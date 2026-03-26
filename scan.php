<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Scan QR</title>

<script src="https://unpkg.com/html5-qrcode"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background: radial-gradient(circle at top, #020617, #0f172a);
  font-family:sans-serif;
  color:white;
  overflow:hidden;
}

/* glow background */
.glow{
  position:absolute;
  width:300px;
  height:300px;
  background:linear-gradient(45deg,#22c55e,#6366f1);
  filter:blur(120px);
  opacity:0.5;
  border-radius:50%;
}

.glow1{ top:-100px; left:-100px; }
.glow2{ bottom:-100px; right:-100px; }

/* main box */
.box{
  position:relative;
  background:rgba(255,255,255,0.08);
  backdrop-filter:blur(20px);
  padding:25px;
  border-radius:15px;
  width:350px;
  text-align:center;
  box-shadow:0 10px 40px rgba(0,0,0,0.5);
}

/* scanner */
#reader{
  margin-top:15px;
  border-radius:12px;
  overflow:hidden;
}

/* status */
.status{
  margin-top:12px;
  font-size:14px;
  color:#22c55e;
}

/* animation flash */
.flash-success{
  animation:flashGreen 0.5s;
}
.flash-error{
  animation:flashRed 0.5s;
}

@keyframes flashGreen{
  0%{ background:#22c55e; }
  100%{ background:transparent; }
}

@keyframes flashRed{
  0%{ background:#ef4444; }
  100%{ background:transparent; }
}

/* button */
.btn-back{
  margin-top:12px;
}
</style>

</head>

<body>

<div class="glow glow1"></div>
<div class="glow glow2"></div>

<div class="box" id="mainBox">

<h3>📱 Scan QR</h3>
<p class="text-muted">Place QR inside frame</p>

<div id="reader"></div>

<div id="status" class="status">🔄 Starting camera...</div>

<a href="staff_dashboard.php" class="btn btn-light btn-sm btn-back">← Back</a>

</div>

<script>
function onScanSuccess(decodedText) {

    // success UI
    document.getElementById("status").innerHTML = "✅ QR Detected!";
    document.getElementById("mainBox").classList.add("flash-success");

    // sound
    let audio = new Audio("https://www.soundjay.com/buttons/sounds/button-3.mp3");
    audio.play();

    // redirect
    setTimeout(()=>{
        window.location.href = "process_scan.php?data=" + decodedText;
    }, 600);
}

function onScanError(error) {
    // optional error feedback
}

new Html5QrcodeScanner("reader", {
    fps: 10,
    qrbox: { width: 250, height: 250 }
}).render(onScanSuccess, onScanError);
</script>

</body>
</html>