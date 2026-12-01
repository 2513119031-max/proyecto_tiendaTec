<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/conectar.php';
require_once __DIR__ . '/../src/datos/ProductoDAO.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$idSolicitado = (int) filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

$productoEncontrado = true;
$servicioDisponible = true;
try {
    $producto = (new ProductoDAO(conectar()))->buscarPorId($idSolicitado);
} catch (OutOfBoundsException $error) {
    $productoEncontrado = false;
    http_response_code(404);
} catch (AccesoDatosException $error) {
    $servicioDisponible = false;
    marcarServicioNoDisponible();
}

if (!$servicioDisponible) {
    $tituloPagina = 'Catálogo no disponible';
    $encabezado = 'Catálogo no disponible';
} elseif ($productoEncontrado) {
    $tituloPagina = $producto->obtenerNombre();
    $encabezado = 'Detalle de producto';
} else {
    $tituloPagina = 'Producto no encontrado';
    $encabezado = 'Producto no encontrado';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tienda Tec - <?= escapar($tituloPagina) ?></title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header>
        <h1><?= escapar($encabezado) ?></h1>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="productos.php" aria-current="true">Catálogo</a></li>
                <li><a href="agregar-producto.php">Agregar producto</a></li>
                <li><a href="contacto.php">Contacto</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <nav class="migas" aria-label="Ruta de navegación">
            <ol>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="productos.php">Catálogo</a></li>
                <li aria-current="page"><?= escapar($tituloPagina) ?></li>
            </ol>
        </nav>

        <?php if (!$servicioDisponible): ?>
            <?php mostrarAvisoServicio(); ?>
        <?php elseif ($productoEncontrado): ?>
            <article>
                <img src="<?= escapar($producto->obtenerImagen()) ?>" width="100" height="100" alt="Foto de <?= escapar($producto->obtenerNombre()) ?>">
                <div class="tarjetas-productos-info">
                    <h2><?= escapar($producto->obtenerNombre()) ?></h2>
                    <p class="etiqueta-categoria">Categoría: <?= escapar($producto->obtenerCategoria()->obtenerNombre()) ?></p>
                    <p class="texto-secundario"><?= escapar($producto->obtenerDescripcion()) ?></p>
                    <p class="tarjeta-producto-precio">Precio: <?= escapar($producto->obtenerPrecioFormateado()) ?></p>
                    <?php mostrarDisponibilidad($producto); ?>
                    <a class="enlace-detalle" href="productos.php">&larr; Volver al catálogo</a>
                </div>
            </article>
        <?php else: ?>
            <section>
                <h2>No encontramos ese producto</h2>
                <p>El producto que buscas no existe o ya no está disponible.</p>
                <a class="boton-agregar" href="productos.php">Volver al catálogo</a>
            </section>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2026 Tienda Tec BTS pave the way</p>
    </footer>
</body>
</html>