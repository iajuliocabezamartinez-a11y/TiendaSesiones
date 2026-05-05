<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === "admin" && $password === "admin123") {
        $_SESSION['usuario'] = $username;
        header("Location: ../index.php");
        exit();
    } else {
       header("Location: ../index.php?error=1");
       exit();
    }
}

?>