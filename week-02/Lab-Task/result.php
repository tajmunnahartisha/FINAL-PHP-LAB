<?php

$applicant_id = $_GET["applicant_id"] ?? "";
$name = $_GET["name"] ?? "";
$email = $_GET["email"] ?? "";
$phone = $_GET["phone"] ?? "";
$gender = $_GET["gender"] ?? "";
$job_position = $_GET["job_position"] ?? "";
$qualification = $_GET["qualification"] ?? "";
$address = $_GET["address"] ?? "";
$cv = $_GET["cv"] ?? "";

// $_REQUEST requirement
$request_name = $_REQUEST["name"] ?? "";
$request_cv = $_REQUEST["cv"] ?? "";

?>

<!DOCTYPE html>
<html>
<head>
    <title>Application Result</title>
</head>
<body>

<h3>=================================</h3>

<h2>APPLICATION SUCCESSFUL</h2>

<h3>=================================</h3>

<p>Applicant ID: <?php echo $applicant_id; ?></p>

<p>Name: <?php echo $request_name; ?></p>

<p>Email: <?php echo $email; ?></p>

<p>Phone: <?php echo $phone; ?></p>

<p>Gender: <?php echo $gender; ?></p>

<p>Job Position: <?php echo $job_position; ?></p>

<p>Qualification: <?php echo $qualification; ?></p>

<p>Address: <?php echo $address; ?></p>

<br>

<p>Uploaded CV: <?php echo $request_cv; ?></p>

<br>

<p>Application submitted successfully.</p>

</body>
</html>