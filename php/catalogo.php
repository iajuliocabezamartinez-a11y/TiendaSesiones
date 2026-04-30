<?php
session_start();

if(!isset($_SESSION["usuario"])){
    // El usuario no ha iniciado sesión, redirigir al formulario de inicio de sesión
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $producto_Nombre = $_POST['producto_Nombre'];
    $producto_Precio = $_POST['producto_Precio'];
    $producto_Descripcion = $_POST['producto_Descripcion'];

    $_SESSION['carrito'][] = [
        'nombre' => $producto_Nombre,
        'precio' => $producto_Precio,
        'descripcion' => $producto_Descripcion
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo</title>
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
        <h2>Catálogo de Productos</h2>
        <p>Aquí puedes mostrar tu catálogo de productos.</p>
        <section>
            <h3>Producto 1</h3>
            <p>Descripción del producto 1.</p>
            <p>Precio: $10.00</p>
            <form action="#" method="post">
                <input type="hidden" name="producto_Nombre" value="Producto 1">
                <input type="hidden" name="producto_Precio" value="10.00">
                <input type="hidden" name="producto_Descripcion" value="Descripción del producto 1.">
                <input type="submit" value="Añadir al Carrito">
            </form>
        </section>
        <section>
            <h3>Producto 2</h3>
            <p>Descripción del producto 2.</p>
            <p>Precio: $20.00</p>
            <form action="#" method="post">
                <input type="hidden" name="producto_Nombre" value="Producto 2">
                <input type="hidden" name="producto_Precio" value="20.00">
                <input type="hidden" name="producto_Descripcion" value="Descripción del producto 2.">
                <input type="submit" value="Añadir al Carrito">
            </form>
        </section>
        <section>
            <h3>Producto 3</h3>
            <p>Descripción del producto 3.</p>
            <p>Precio: $30.00</p>
            <form action="#" method="post">
                <input type="hidden" name="producto_Nombre" value="Producto 3">
                <input type="hidden" name="producto_Precio" value="30.00">
                <input type="hidden" name="producto_Descripcion" value="Descripción del producto 3.">
                <input type="submit" value="Añadir al Carrito">
            </form>
        </section>
        <section>
            <h3>Producto 4</h3>
            <p>Descripción del producto 4.</p>
            <p>Precio: $40.00</p>
            <form action="#" method="post">
                <input type="hidden" name="producto_Nombre" value="Producto 4">
                <input type="hidden" name="producto_Precio" value="40.00">
                <input type="hidden" name="producto_Descripcion" value="Descripción del producto 4.">
                <input type="submit" value="Añadir al Carrito">
            </form>
        </section>
        <section>
            <h3>Producto 5</h3>
            <p>Descripción del producto 5.</p>
            <p>Precio: $50.00</p>
            <form action="#" method="post">
                <input type="hidden" name="producto_Nombre" value="Producto 5">
                <input type="hidden" name="producto_Precio" value="50.00">
                <input type="hidden" name="producto_Descripcion" value="Descripción del producto 5.">
                <input type="submit" value="Añadir al Carrito">
            </form>
        </section>
    </main>

</body>
</html>