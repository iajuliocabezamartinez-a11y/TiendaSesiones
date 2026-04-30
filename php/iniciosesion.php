<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Aquí deberías validar las credenciales contra tu base de datos
    // Por ejemplo, podrías usar PDO para consultar la base de datos
    // y verificar si el usuario existe y la contraseña es correcta.

    // Supongamos que la validación es exitosa:
    if ($username === "admin" && $password === "admin123") { // Esto es solo un ejemplo, no uses credenciales hardcodeadas
        $_SESSION['username'] = $username; // Guardar el nombre de usuario en la sesión
        header("Location: ../index.php"); // Redirigir al dashboard o página principal
        exit();
    } else {
       header("Location: ../index.php?error=1"); // Redirigir de nuevo al formulario de inicio de sesión con un error
       exit();
    }
}

?>