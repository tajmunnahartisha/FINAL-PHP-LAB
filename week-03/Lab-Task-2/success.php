<?php
$has_cookie = isset($_COOKIE["student_name"]) && isset($_COOKIE["student_id"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container center">

    <h2>Registration Successful!</h2>

    <?php
    if ($has_cookie) {

        $name = $_COOKIE["student_name"];
        $id = $_COOKIE["student_id"];

        echo '<div class="welcome">
                Welcome Back!<br>
                Student Name: ' . htmlspecialchars($name) . '<br>
                Student ID: ' . htmlspecialchars($id) . '
              </div>';

    } else {

        echo '<div class="info">
                No saved student information found.
              </div>';
    }
    ?>

    <br>

    <div class="btn-group">
        <a href="index.php" class="btn btn-back">Back to Form</a>
    </div>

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