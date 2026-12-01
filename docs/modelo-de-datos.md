# Modelo de datos — TiendaTec

| Entidad del curso | Mi tabla | Qué guarda |
|---|---|---|
| Categoria | `categorias` | Las categorías del catálogo (Periféricos y Audio). Cada nombre se guarda una sola vez. |
| Producto | `productos` | Los artículos a la venta: nombre, descripción, precio, existencias, imagen y la categoría a la que pertenecen. |
| Cliente | `clientes` | Las personas que compran: nombre, correo único y contraseña guardada como hash. |
| Usuario | `usuarios` | Las personas que administran la tienda: nombre, correo único y contraseña guardada como hash. |
| Pedido | `pedidos` | Cada compra: qué cliente la hizo, cuándo y en qué estado va (pendiente, pagado, enviado o cancelado). |
| DetallePedido | `detalles_pedido` | Los renglones de cada pedido: qué producto, cuántas unidades y a qué precio se vendió. |