<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

require_once '../vendor/autoload.php';

use Dompdf\Dompdf;

$student_id = $_SESSION['user_id'];

// fetch student data
$student = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM students WHERE id='$student_id'"));

// generate unique code
$code = "OAU-".rand(100000,999999);

// save certificate record
mysqli_query($conn,
"INSERT INTO certificates (student_id, certificate_code)
VALUES ('$student_id','$code')");

$html = "
<h1>Obafemi Awolowo University</h1>
<h2>Final Clearance Certificate</h2>

<p>Name: {$student['full_name']}</p>
<p>Matric Number: {$student['matric_number']}</p>
<p>Department: {$student['department']}</p>
<p>Faculty: {$student['faculty']}</p>

<h3>Status: CLEARED</h3>
<p>Certificate Code: $code</p>
";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$dompdf->stream("clearance_certificate.pdf", ["Attachment" => true]);

include("../includes/layout_end.php");
?>