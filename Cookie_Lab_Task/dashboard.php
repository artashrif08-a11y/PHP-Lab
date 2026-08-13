<?php

session_start();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Student Dashboard</title>

    <link rel="stylesheet" href="Style.css">

</head>

<body>

<div class="container">

    <h1>Student Dashboard</h1>

    <hr>

    <h2>Session Information</h2>

    <?php

    if (isset($_SESSION["student_name"])) {

        echo "<p>Session exists.</p>";

        echo "<p><b>Student Name:</b> ";
        echo $_SESSION["student_name"];
        echo "</p>";

        echo "<p><b>Student ID:</b> ";
        echo $_SESSION["student_id"];
        echo "</p>";

        echo "<p><b>Email:</b> ";
        echo $_SESSION["email"];
        echo "</p>";

        echo "<p><b>Department:</b> ";
        echo $_SESSION["department"];
        echo "</p>";

    } else {

        echo "<p>No Session data available.</p>";

    }

    ?>

    <hr>

    <h2>Cookie Information</h2>

    <?php

    if (isset($_COOKIE["student_name"])) {

        echo "<p>Cookie exists.</p>";

        echo "<p><b>Cookie Name:</b> student_name</p>";

        echo "<p><b>Cookie Value:</b> ";
        echo $_COOKIE["student_name"];
        echo "</p>";

    } else {

        echo "<p>No Cookie available.</p>";

    }

    ?>

    <hr>

    <h2>Options</h2>

    <a href="logout.php">
        <button>Remove Session</button>
    </a>

    <a href="remove_cookie.php">
        <button>Remove Cookie</button>
    </a>

    <br><br>

    <a href="index.php">
        <button>Back to Registration</button>
    </a>

</div>

</body>

</html>