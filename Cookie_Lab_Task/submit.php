<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $student_id = $_POST["student_id"];
    $email = $_POST["email"];
    $department = $_POST["department"];

    // Store Student Name and Student ID in Session
    $_SESSION["student_name"] = $name;
    $_SESSION["student_id"] = $student_id;

    // Store Cookie for 1 hour
    setcookie(
        "student_name",
        $name,
        time() + 3600,
        "/"
    );

    // Store other information in Session
    $_SESSION["email"] = $email;
    $_SESSION["department"] = $department;

    // Go to dashboard
    header("Location: dashboard.php");
    exit();

}

?>