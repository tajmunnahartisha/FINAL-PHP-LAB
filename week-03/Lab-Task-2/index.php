<?php
session_start();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$cookie_deleted = $_SESSION['cookie_deleted'] ?? false;

unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['cookie_deleted']);

$departments = ["CSE", "EEE", "BBA", "Civil Engineering", "English", "Law"];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Registration Form</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Student Registration Form</h2>

    <?php
    if ($cookie_deleted) {
        echo '<div class="success">Cookie deleted successfully.</div>';
    } elseif (isset($_COOKIE["student_name"]) && isset($_COOKIE["student_id"])) {
        echo '<div class="welcome">
                Welcome Back!<br>
                Student Name: ' . htmlspecialchars($_COOKIE["student_name"]) . '<br>
                Student ID: ' . htmlspecialchars($_COOKIE["student_id"]) . '
              </div>';
    } else {
        echo '<div class="info">No saved student information found.</div>';
    }
    ?>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <?php foreach ($errors as $error): ?>
                <div><?php echo htmlspecialchars($error); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="process.php">

        <label for="student_name">Student Name</label>
        <input
            type="text"
            id="student_name"
            name="student_name"
            value="<?php echo htmlspecialchars($old['student_name'] ?? ''); ?>"
        ><br><br>

        <label for="student_id">Student ID</label>
        <input
            type="text"
            id="student_id"
            name="student_id"
            value="<?php echo htmlspecialchars($old['student_id'] ?? ''); ?>"
        ><br><br>

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>"
        ><br><br>

        <label for="department">Department</label>
        <select id="department" name="department">

            <option value="">Select Department</option>

            <?php
            $selectedDept = $old['department'] ?? '';

            foreach ($departments as $dept) {
                $selected = ($selectedDept === $dept) ? "selected" : "";

                echo '<option value="' . htmlspecialchars($dept) . '" ' . $selected . '>' .
                     htmlspecialchars($dept) .
                     '</option>';
            }
            ?>

        </select><br><br>

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
        ><br><br>

        <label for="confirm_password">Confirm Password</label>
        <input
            type="password"
            id="confirm_password"
            name="confirm_password"
        ><br><br>

        <div class="btn-group">
            <button type="submit" name="submit" class="btn-submit">
                Submit
            </button>
        </div>

    </form>

    <form method="POST" action="process.php">

        <div class="btn-group">
            <button type="submit" name="clear_cookie" class="btn-clear">
                Clear Cookie
            </button>
        </div>

    </form>

</div>

</body>
</html>