<?php
declare(strict_types=1);

require_once __DIR__ . '/../modelos/Producto.php';

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function mostrarTarjetaProducto(Producto $producto, int $nivelTitulo = 2): void
{
    $titulo = 'h' . $nivelTitulo;
    $nombre = escapar($producto->obtenerNombre());
    $categoria = escapar($producto->obtenerCategoria()->obtenerNombre());
    ?>
    <article>
        <img src="<?= escapar($producto->obtenerImagen()) ?>" width="100" height="100" alt="Foto de <?= $nombre ?>">
        <div class="tarjetas-productos-info">
            <<?= $titulo ?>><?= $nombre ?></<?= $titulo ?>>
            <p class="etiqueta-categoria">Categoría: <?= $categoria ?></p>
            <p class="texto-secundario"><?= escapar($producto->obtenerDescripcion()) ?></p>
            <p class="tarjeta-producto-precio">Precio: <?= escapar($producto->obtenerPrecioFormateado()) ?></p>
            <?php mostrarDisponibilidad($producto); ?>
            <a class="enlace-detalle" href="producto-detalle.php?id=<?= $producto->obtenerId() ?>">Ver detalle<span class="solo-lectores"> de <?= $nombre ?></span></a>
        </div>
    </article>
    <?php
}

function mostrarDisponibilidad(Producto $producto): void
{
    if ($producto->estaDisponible()) {
        echo '<p class="disponibilidad disponible">Disponible: ' . $producto->obtenerStock() . ' unidades</p>';
        return;
    }

    echo '<p class="disponibilidad agotado">Agotado</p>';
}

function marcarServicioNoDisponible(): void
{
    http_response_code(503);
}

function mostrarAvisoServicio(): void
{
    echo '<p class="aviso-servicio" role="alert">El catálogo no está disponible por el momento. Intenta de nuevo en unos minutos.</p>';
}