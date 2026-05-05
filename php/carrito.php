<?php
session_start();
if(!isset($_SESSION["usuario"])){
    // El usuario no ha iniciado sesión, redirigir al formulario de inicio de sesión
    header("Location: ../index.php");
    exit();
}

if (isset($_POST["borrar"])){
    $producto_a_borrar = $_POST["producto"];
    if (isset($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $key => &$producto) {
            if ($producto['nombre'] === $producto_a_borrar) {
                if (isset($producto['cantidad']) && ($producto['cantidad'] > 1)) {
                    $producto['cantidad']--;
                } else {
                    unset($_SESSION['carrito'][$key]);
                    $_SESSION['carrito'] = array_values($_SESSION['carrito']); // Reindex array
                }
            }
        }
        unset($producto);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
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
        <h2>Carrito de Compras</h2>
        <p>Aquí puedes ver los productos que has agregado al carrito.</p>
        <div class="cart-container">
        <?php
        if (isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0) {
            echo '<div class="cart-items">';
            $total = 0;
            foreach ($_SESSION['carrito'] as $producto) {
                $cantidad = isset($producto['cantidad']) ? $producto['cantidad'] : 1;
                $precio_total_producto = $producto['precio'] * $cantidad;
                $total += $precio_total_producto;
                echo "<div class='cart-item'>";
                echo "<img src='{$producto['ruta_imagen']}' alt='{$producto['nombre']}' width='100'>";
                echo "<span><strong>{$producto['nombre']}</strong>";
                if ($cantidad > 1) {
                    echo " <span class='cart-item-quantity'>x{$cantidad}</span>";
                }
                echo " - {$producto['descripcion']}</span>";
                echo "<div class='cart-item-actions'>"; 
                echo "<span class='cart-item-price'>$" . number_format($precio_total_producto, 2) . "</span>";
                echo "<form method='POST' action='carrito.php' class='cart-item-form'>";
                echo "<input type='hidden' name='producto' value='{$producto['nombre']}'>";
                echo "<button type='submit' name='borrar' class='btn-danger'>Borrar</button>";
                echo "</form>";
                echo "</div>";
                echo "</div>";
            }
            echo "<div class='cart-total'>";
            echo "<h3>Total: $" . number_format($total, 2) . "</h3>";
            echo "</div>";
            echo '</div>';
        } else {
            echo "<p class='cart-empty'>El carrito está vacío.</p>";
        }
        ?>
        </div>
    </main>
</body>
</html>