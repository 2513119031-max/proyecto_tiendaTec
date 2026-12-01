# Laboratorio de fallas — U3S07

Antes de cada experimento escribe tu predicción. Después rompe, observa el mensaje real y restaura.

| # | Qué rompí | Lo que predije | Excepción y mensaje real | ¿El mensaje me orienta? |
|---|---|---|---|---|
| 1 | La ruta del archivo: en `probar-modelos.php` escribí `datos/dato.json` (sin la `s`) en el `new RepositorioProductos(...)` |  |  |  |
| 2 | El JSON: en `datos.json` borré una coma entre dos registros |  |  |  |
| 3 | Un campo: en `datos.json` borré la línea `"stock"` completa de un registro |  |  |  |
| 4 | La búsqueda: pedí `buscarPorId(9999)` sin `try/catch` |  |  |  |
| 5 | Un tipo de dato: en `datos.json` cambié el precio de un ítem a `"gratis"` (texto) |  |  |  |


## Cómo restauré

- Experimentos 2, 3 y 5: `git restore datos/datos.json`
- Experimento 1: corregí la ruta
- Experimento 4: volví a poner el `try/catch`