<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/conectar.php';
require_once __DIR__ . '/../src/datos/ProductoDAO.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$destacados = [];
$servicioDisponible = true;

try {
    $destacados = array_slice((new ProductoDAO(conectar()))->obtenerTodos(), 0, 3);
} catch (AccesoDatosException $error) {
    $servicioDisponible = false;
    marcarServicioNoDisponible();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tienda Tec - Inicio</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header>
        <h1>Bienvenido a Tienda Tec</h1>
        <nav>
            <ul>
                <li><a href="index.php" aria-current="page">Inicio</a></li>
                <li><a href="productos.php">Catálogo</a></li>
                <li><a href="agregar-producto.php">Agregar producto</a></li>
                <li><a href="contacto.php">Contacto</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section>
            <h2>Productos destacados</h2>
            <p>Encuentra los mejores productos.</p>
        </section>
        <?php if ($servicioDisponible): ?>
        <section class="tarjetas-productos">
            <?php foreach ($destacados as $producto): ?>
                <?php mostrarTarjetaProducto($producto, 3); ?>
            <?php endforeach; ?>
        </section>
        <a href="productos.php" class="boton-agregar">Ver catálogo</a>
        <?php else: ?>
            <?php mostrarAvisoServicio(); ?>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2026 Tienda Tec BTS pave the way</p>
    </footer>
</body>
</html>