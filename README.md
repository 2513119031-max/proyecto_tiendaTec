# proyecto-DOMINIO

Catálogo de {{qué catalogas}} con {{qué transacción}}. Proyecto de la asignatura Aplicaciones Web (E-APW-2), grupo 401.

## Vista previa

https://TU-USUARIO.github.io/proyecto-DOMINIO/public/

## Dominio y entidades

| Entidad del curso | Equivalente en mi proyecto |
|---|---|
| Categoria | {{...}} |
| Producto | {{...}} |
| Cliente / Usuario | {{...}} |
| Pedido + DetallePedido | {{...}} |

## Estructura

    proyecto-DOMINIO/
    ├── datos/datos.json
    ├── public/
    ├── docs/checklist-ux.md
    └── README.md

## Estado

Unidad II (front end) completa. Siguiente: Unidad III (back end en PHP).
## Entorno de desarrollo

Trabajo en local en Windows con WAMP (PHP 8.3 y MySQL) y Adminer, porque se me agotaron las horas de GitHub Codespaces.

- Servir la aplicación: `php -d display_errors=1 -d error_reporting=E_ALL -S localhost:3000 -t public`
- Administrar la base: Adminer, servido con `php -S localhost:8080 -t <carpeta de Adminer>` y abierto en `http://localhost:8080/adminer.php`
- Datos de desarrollo: servidor 127.0.0.1, puerto 3306, base `proyecto`, usuario `app`
- La conexión se configura copiando `src/config/conexion.ejemplo.php` como `src/config/conexion.php` (este archivo no se sube a GitHub).

## Cómo recrear la base de datos

1. Con MySQL iniciado, crea la base y el usuario de desarrollo (una sola vez) y luego importa el esquema:

        mysql -u app -papp123 -h 127.0.0.1 --default-character-set=utf8mb4 proyecto < sql/esquema.sql

2. Comprueba con esta consulta que los datos coinciden con `datos/datos.json`:

        SELECT p.id, p.nombre, c.nombre AS categoria, p.precio, p.descripcion, p.stock, p.imagen
        FROM productos p
        INNER JOIN categorias c ON c.id = p.categoria_id
        ORDER BY p.id;

3. Abre `http://localhost:3000/productos-bd.php`: debe mostrar lo mismo que `productos.php`.

## Con la base apagada

Detuve el servicio de MySQL desde el menú de WAMP y recargué `productos-bd.php`. En pantalla apareció un error fatal: una excepción `PDOException` con `SQLSTATE[HY000] [2002]`, que indica que el servidor de base de datos rechazó la conexión. El error lo lanzó `conectar.php` en la línea donde se crea el objeto `PDO`, y la página no mostró ningún producto.

Para volver a iniciar la base usé la opción de iniciar el servicio de MySQL en el menú de WAMP, y comprobé que `productos-bd.php` volvió a mostrar los 6 productos.