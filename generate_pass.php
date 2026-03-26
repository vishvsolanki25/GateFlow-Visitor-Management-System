<?php
ob_start(); // MUST
require_once(__DIR__ . '/tcpdf/tcpdf.php'); // tera current path ke hisaab se

include("db.php");

$id = $_GET['id'];

// DATA
$data = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT v.*, e.title, ex.company_name
FROM visitors v
JOIN expo e ON v.expo_id = e.id
JOIN exhibitor ex ON e.exhibitor_id = ex.id
WHERE v.id = $id
"));

// PDF
$pdf = new TCPDF();
$pdf->AddPage();

// CONTENT
$html = "
<h2 style='text-align:center;'>Visitor Pass</h2>
<hr>

<p><b>Name:</b> {$data['name']}</p>
<p><b>Expo:</b> {$data['title']}</p>
<p><b>Company:</b> {$data['company_name']}</p>
<p><b>Date:</b> ".date("d M Y")."</p>
";

// WRITE
$pdf->writeHTML($html);

// OUTPUT
$pdf->Output('pass.pdf', 'I');

ob_end_clean();
exit;