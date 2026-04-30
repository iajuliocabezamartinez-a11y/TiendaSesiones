<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Online</title>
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
                <br>
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
                <br>
                <button type="submit">Iniciar Sesión</button>
            </form>
        <?php
        }
        ?>
    </main>

</body>
</html>