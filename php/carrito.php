<?php
session_start();
if(!isset($_SESSION["usuario"])){
    // El usuario no ha iniciado sesión, redirigir al formulario de inicio de sesión
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
</head>
<body>
    <header>
        <img src="images/logo.png" alt="Logo de la Tienda Online" width="150">
        <nav>
            <a href="index.php">Inicio</a>
            <a href="php/catalogo.php">Catalogo</a>
            <?php if (isset($_SESSION['usuario'])){ ?>
                <li><a href="php/cerrarsesion.php">Cerrar Sesión</a></li>
            <?php } ?>
        </nav>
    </header>
    <main>
        <h2>Carrito de Compras</h2>
        <p>Aquí puedes ver los productos que has agregado al carrito.</p>
        <?php
        if (isset($_SESSION['carrito'])) {
            foreach ($_SESSION['carrito'] as $producto) {
                echo "<p><strong>{$producto['nombre']}</strong> - {$producto['descripcion']} - $" . number_format($producto['precio'], 2) . "</p>";
            }
        } else {
            echo "<p>El carrito está vacío.</p>";
        }
        ?>
    </main>
</body>
</html>