<?php
session_start();

// Destruir la sesión
setcookie(session_name(), '', 0); // Eliminar la cookie de sesión
$_SESSION = array(); // Vaciar la sesión
session_destroy();
// Redirigir al formulario de inicio de sesión
header("Location: ../index.php");
exit();
?>