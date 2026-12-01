<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tienda Tec - Agregar producto</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header>
        <h1>Agregar producto</h1>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="productos.php">Catálogo</a></li>
                <li><a href="agregar-producto.php" aria-current="page">Agregar producto</a></li>
                <li><a href="contacto.php">Contacto</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section>
            <h2>Datos del nuevo producto</h2>
            <!-- PENDIENTE (U3): al enviar aún no hay confirmación; se resuelve con el servidor. -->
            <form action="#" method="post">
                <div class="campo">
                    <label for="nombre">Nombre del producto</label>
                    <input type="text" name="nombre" id="nombre" required maxlength="80">
                </div>
                <div class="campo">
                    <label for="categoria">Categoría</label>
                    <select name="categoria" id="categoria" required>
                        <option value="">Selecciona una categoría</option>
                        <option>Periféricos</option>
                        <option>Componentes</option>
                        <option>Accesorios</option>
                    </select>
                </div>
                <div class="campo">
                    <label for="precio">Precio (MXN)</label>
                    <input type="number" name="precio" id="precio" required min="1" max="100000" step="0.01" aria-describedby="precio-ayuda">
                    <small id="precio-ayuda">Entre 1 y 100,000 pesos.</small>
                </div>
                <div class="campo">
                    <label for="stock">Existencias</label>
                    <input type="number" name="stock" id="stock" required min="0" max="9999" step="1" aria-describedby="stock-ayuda">
                    <small id="stock-ayuda">Número entero entre 0 y 9,999.</small>
                </div>
                <button type="submit" class="boton-agregar">Agregar producto</button>
            </form>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 Tienda Tec BTS pave the way</p>
    </footer>
</body>
</html>