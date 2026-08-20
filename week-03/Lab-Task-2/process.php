<?php
session_start();

if (isset($_POST["clear_cookie"])) {

    setcookie("student_name", "", time() - 3600, "/");
    setcookie("student_id", "", time() - 3600, "/");

    $_SESSION['cookie_deleted'] = true;

    header("Location: index.php");
    exit();
}

if (isset($_POST["submit"])) {

    $student_name = trim($_POST["student_name"] ?? "");
    $student_id = trim($_POST["student_id"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    $errors = [];

    if (empty($student_name)) {
        $errors[] = "Student Name is required.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $student_name)) {
        $errors[] = "Student Name should contain only letters and spaces.";
    }

    if (empty($student_id)) {
        $errors[] = "Student ID is required.";
    } elseif (strlen($student_id) < 4) {
        $errors[] = "Student ID must contain at least 4 characters.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($department)) {
        $errors[] = "Please select a Department.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must contain at least 6 characters.";
    }

    if (empty($confirm_password)) {
        $errors[] = "Confirm Password is required.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Password and Confirm Password do not match.";
    }

    if (!empty($errors)) {

        $_SESSION['errors'] = $errors;

        $_SESSION['old'] = [
            'student_name' => $student_name,
            'student_id' => $student_id,
            'email' => $email,
            'department' => $department
        ];

        header("Location: index.php");
        exit();
    }

    setcookie("student_name", $student_name, time() + 3600, "/");
    setcookie("student_id", $student_id, time() + 3600, "/");

    header("Location: success.php");
    exit();
}

header("Location: index.php");
exit();
?>