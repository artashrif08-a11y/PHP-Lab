<?php

session_start();

unset($_SESSION["student_name"]);
unset($_SESSION["student_id"]);
unset($_SESSION["email"]);
unset($_SESSION["department"]);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Session Removed</title>

    <link rel="stylesheet" href="Style.css">

</head>

<body>

<div class="container">

    <h1>Session Removed</h1>

    <p>The Session data has been removed successfully.</p>

    <a href="dashboard.php">
        <button>Go to Dashboard</button>
    </a>

</div>

</body>

</html>