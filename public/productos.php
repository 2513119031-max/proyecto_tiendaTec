<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/conectar.php';
require_once __DIR__ . '/../src/datos/ProductoDAO.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$busqueda = trim((string) ($_GET['q'] ?? ''));
$productos = [];
$servicioDisponible = true;

try {
    $dao = new ProductoDAO(conectar());
    $productos = $busqueda === '' ? $dao->obtenerTodos() : $dao->buscarPorNombre($busqueda);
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
    <title>Tienda Tec - Catálogo</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header>
        <h1>Catálogo</h1>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="productos.php" aria-current="page">Catálogo</a></li>
                <li><a href="agregar-producto.php">Agregar producto</a></li>
                <li><a href="contacto.php">Contacto</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <a href="agregar-producto.php" class="boton-agregar">Agregar producto +</a>

        <form class="busqueda" method="get" action="productos.php" role="search">
            <label for="q">Buscar por nombre:</label>
            <input type="search" name="q" id="q" value="<?= escapar($busqueda) ?>">
            <button type="submit" class="boton-agregar">Buscar</button>
        </form>

        <?php if (!$servicioDisponible): ?>
            <?php mostrarAvisoServicio(); ?>
        <?php elseif ($productos === []): ?>
            <p>No encontramos productos con ese nombre.</p>
        <?php else: ?>
        <section class="tarjetas-productos">
            <?php foreach ($productos as $producto): ?>
                <?php mostrarTarjetaProducto($producto); ?>
            <?php endforeach; ?>
        </section>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2026 Tienda Tec BTS pave the way</p>
    </footer>
</body>
</html>