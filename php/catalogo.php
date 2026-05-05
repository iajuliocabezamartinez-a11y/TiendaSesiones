<?php
session_start();

$imagen1= "../IMG/images.jfif";
$imagen2= "../IMG/Grid guide.webp";
$imagen3= "../IMG/xion-01.jpg";
$imagen4= "../IMG/images.jfif";
$imagen5= "../IMG/css-flexbox-poster.png";

// if(!isset($_SESSION["usuario"])){
//     // El usuario no ha iniciado sesión, redirigir al formulario de inicio de sesión
//     header("Location: ../index.php");
//     exit();
// }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $producto_Nombre = $_POST['producto_Nombre'];
    $producto_Precio = $_POST['producto_Precio'];
    $producto_Descripcion = $_POST['producto_Descripcion'];
    $ruta_imagen=$_POST["ruta_imagen"];

    $encontrado = false;
    if (isset($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as &$producto) {
            if ($producto['nombre'] === $producto_Nombre) {
                $producto['cantidad'] = isset($producto['cantidad']) ? $producto['cantidad'] + 1 : 2;
                $encontrado = true;
                break;
            }
        }
    }
    
    if (!$encontrado) {
        $_SESSION['carrito'][] = [
            'nombre' => $producto_Nombre,
            'precio' => $producto_Precio,
            'descripcion' => $producto_Descripcion,
            'cantidad' => 1,
            'ruta_imagen' => $ruta_imagen
        ];
    }
    $added_product_name = $producto_Nombre;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>
    <header>
        <img src="../images/logo.png" alt="Logo de la Tienda Online" width="150">
        <nav>
            <a href="../index.php">Inicio</a>
            <a href="catalogo.php">Catalogo</a>
            <?php if (isset($_SESSION['usuario'])){ ?>
                <a href="carrito.php">Carrito</a>
                <a href="cerrarsesion.php" class="logout-btn">Cerrar Sesión</a>
            <?php } ?>
        </nav>
    </header>
    <main>
        <h2>Catálogo de Productos</h2>
        <p>Aquí puedes mostrar tu catálogo de productos.</p>
        <div class="products-grid">
        <section>
            <h3>Producto 1</h3>
            <img src="<?php echo $imagen1; ?>" alt="" width="200" height="200">
            <p>Descripción del producto 1.</p>
            <p>Precio: $10.00</p>
            <?php if (isset($_SESSION['usuario'])){ ?>
                <form action="#" method="post">
                    <input type="hidden" name="producto_Nombre" value="Producto 1">
                    <input type="hidden" name="producto_Precio" value="10.00">
                    <input type="hidden" name="producto_Descripcion" value="Descripción del producto 1.">
                    <input type="hidden" name="ruta_imagen" value="<?php echo $imagen1; ?>">
                    <input type="submit" value="Añadir al Carrito">
                </form>
            <?php } ?>
        </section>
        <section>
            <h3>Producto 2</h3>
            <img src="<?php echo $imagen2; ?>" alt="" width="200" height="200">
            <p>Descripción del producto 2.</p>
            <p>Precio: $20.00</p>
            <?php if (isset($_SESSION['usuario'])){ ?>
                <form action="#" method="post">
                    <input type="hidden" name="producto_Nombre" value="Producto 2">
                    <input type="hidden" name="producto_Precio" value="20.00">
                    <input type="hidden" name="producto_Descripcion" value="Descripción del producto 2.">
                    <input type="hidden" name="ruta_imagen" value="<?php echo $imagen2; ?>">
                    <input type="submit" value="Añadir al Carrito">
                </form>
            <?php } ?>
        </section>
        <section>
            <h3>Producto 3</h3>
            <img src="<?php echo $imagen3; ?>" alt="" width="200" height="200">
            <p>Descripción del producto 3.</p>
            <p>Precio: $30.00</p>
            <?php if (isset($_SESSION['usuario'])){ ?>
                <form action="#" method="post">
                    <input type="hidden" name="producto_Nombre" value="Producto 3">
                    <input type="hidden" name="producto_Precio" value="30.00">
                    <input type="hidden" name="producto_Descripcion" value="Descripción del producto 3.">
                    <input type="hidden" name="ruta_imagen" value="<?php echo $imagen3; ?>">
                    <input type="submit" value="Añadir al Carrito">
                </form>
            <?php } ?>
        </section>
        <section>
            <h3>Producto 4</h3>
            <img src="<?php echo $imagen4; ?>" alt="" width="200" height="200">
            <p>Descripción del producto 4.</p>
            <p>Precio: $40.00</p>
            <?php if (isset($_SESSION['usuario'])){ ?>
                <form action="#" method="post">
                    <input type="hidden" name="producto_Nombre" value="Producto 4">
                    <input type="hidden" name="producto_Precio" value="40.00">
                    <input type="hidden" name="producto_Descripcion" value="Descripción del producto 4.">
                    <input type="hidden" name="ruta_imagen" value="<?php echo $imagen4; ?>">
                    <input type="submit" value="Añadir al Carrito">
                </form>
            <?php } ?>
        </section>
        <section>
            <h3>Producto 5</h3>
            <img src="<?php echo $imagen5; ?>" alt="" width="200" height="200">
            <p>Descripción del producto 5.</p>
            <p>Precio: $50.00</p>
            <?php if (isset($_SESSION['usuario'])){ ?>
                <form action="#" method="post">
                    <input type="hidden" name="producto_Nombre" value="Producto 5">
                    <input type="hidden" name="producto_Precio" value="50.00">
                    <input type="hidden" name="producto_Descripcion" value="Descripción del producto 5.">
                    <input type="hidden" name="ruta_imagen" value="<?php echo $imagen5; ?>">
                    <input type="submit" value="Añadir al Carrito">
                </form>
            <?php } ?>
        </section>
        </div>
    </main>

    <?php if (isset($added_product_name)): ?>
        <div class="popup show" id="cartPopup">
            <p>¡<strong><?php echo htmlspecialchars($added_product_name); ?></strong> añadido al carrito!</p>
        </div>
        <script>
            setTimeout(function() {
                var popup = document.getElementById('cartPopup');
                if (popup) {
                    popup.classList.remove('show');
                }
            }, 3000);
        </script>
    <?php endif; ?>

</body>
</html>