<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $applicant_id = $_POST["applicant_id"] ?? "";
    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $phone = $_POST["phone"] ?? "";
    $password = $_POST["password"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $job_position = $_POST["job_position"] ?? "";
    $qualification = $_POST["qualification"] ?? "";
    $address = $_POST["address"] ?? "";

    $errors = array();

    

    if (empty($applicant_id)) {
        $errors[] = "Applicant ID is required.";
    }

    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email.";
    }

    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    } 
    elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
        $errors[] = "Phone number must contain 11 digits.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    } 
    elseif (strlen($password) < 6) {
        $errors[] = "Password must contain at least 6 characters.";
    }

    if (empty($gender)) {
        $errors[] = "Please select your gender.";
    }

    if (empty($job_position)) {
        $errors[] = "Please select a job position.";
    }

    if (empty($qualification)) {
        $errors[] = "Qualification is required.";
    }

    if (empty($address)) {
        $errors[] = "Address is required.";
    }


    if (!isset($_FILES["cv"]) || $_FILES["cv"]["error"] != 0) {
        $errors[] = "Please upload your CV.";
    }
    if (!empty($errors)) {

        echo "<p>Application Failed!</p>";

        foreach ($errors as $error) {
            echo $error . "<br>";
        }

        exit();
    }


    

    $file_name = $_FILES["cv"]["name"];
    $file_tmp = $_FILES["cv"]["tmp_name"];
    $file_size = $_FILES["cv"]["size"];

    $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    $allowed = array("pdf", "doc", "docx");

    if (!in_array($extension, $allowed)) {
        die("Only PDF, DOC, DOCX allowed.");
    }

    if ($file_size > 2 * 1024 * 1024) {
        die("Maximum file size is 2 MB.");
    }

    if (!is_dir("uploads")) {
        mkdir("uploads");
    }

    move_uploaded_file(
        $file_tmp,
        "uploads/" . $file_name
    );



    header(
        "Location: result.php?" .
        "applicant_id=" . urlencode($applicant_id) .
        "&name=" . urlencode($name) .
        "&email=" . urlencode($email) .
        "&phone=" . urlencode($phone) .
        "&gender=" . urlencode($gender) .
        "&job_position=" . urlencode($job_position) .
        "&qualification=" . urlencode($qualification) .
        "&address=" . urlencode($address) .
        "&cv=" . urlencode($file_name)
    );

    exit();
}

?>