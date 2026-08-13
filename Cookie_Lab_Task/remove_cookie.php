<?php

setcookie(
    "student_name",
    "",
    time() - 3600,
    "/"
);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Cookie Removed</title>

    <link rel="stylesheet" href="Style.css">

</head>

<body>

<div class="container">

    <h1>Cookie Removed</h1>

    <p>The Cookie has been removed successfully.</p>

    <a href="dashboard.php">
        <button>Go to Dashboard</button>
    </a>

</div>

</body>

</html>