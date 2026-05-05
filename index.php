<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Online</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <header>
        <img src="images/logo.png" alt="Logo de la Tienda Online" width="150">
        <nav>
            <a href="index.php">Inicio</a>
            <a href="php/catalogo.php">Catalogo</a>
            <?php if (isset($_SESSION['usuario'])){ ?>
                <a href="php/carrito.php">Carrito</a>
                <a href="php/cerrarsesion.php" class="logout-btn">Cerrar Sesión</a>
            <?php } ?>
        </nav>
    </header>

    <main>
        <?php
        if(isset($_SESSION["usuario"])){
        ?>
            <h2>Bienvenido, <?php echo $_SESSION["usuario"]; ?>!</h2>
            <p>Explora nuestro catálogo de productos.</p>
        <?php
        } else {
        ?>
            <h2>Inicia Sesión</h2>
            <form action="php/iniciosesion.php" method="POST">
                <label for="username">Usuario:</label>
                <input type="text" id="username" name="username" required>
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
                <button type="submit">Iniciar Sesión</button>
            </form>
        <?php
            if(isset($_GET["error"])){
                echo "<p style='color: red;'>Usuario o contraseña incorrectos.</p>";
            }
        }
        ?>
    </main>

</body>
</html>