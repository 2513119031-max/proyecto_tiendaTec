# Hallazgos de TiendaTec (`docs/checklist-ux.md`)

Tareas evaluadas: (a) encontrar un producto de la categoría Periféricos, (b) abrir su ficha y regresar al catálogo, (c) agregar un producto nuevo. Recorridas en escritorio y en 375 px. Los hallazgos con prioridad "Sí" son los que se corrigen en el video.

| # | Heurística | Dónde ocurre | Sev. | Mejora (como acción) | Prioridad |
|---|---|---|---|---|---|
| 1 | H4 Consistencia y estándares | `producto-detalle` y `agregar-producto` no cargan `estilos.css` | 4 | Vincula `estilos.css` en todas las vistas | Sí |
| 2 | H1 Visibilidad del estado | Menú de todas las vistas: no indica en cuál estás | 3 | Marca la página actual con `aria-current` y un subrayado | Sí |
| 3 | H4 Consistencia y estándares | Menú: en `agregar-producto` y `producto-detalle` los enlaces van sueltos y en las demás vistas van en lista, así que se ve distinto | 3 | Usa la misma lista `<ul>` en el menú de todas las vistas | Sí |
| 4 | H5 Prevención de errores y H10 Ayuda | Formulario: precio y existencias sin `required`, sin límites y sin texto de ayuda | 3 | Agrega `required`, `min` y `max`, y una línea de ayuda bajo cada campo | Sí |
| 5 | H5 Prevención de errores | Formulario: existencias es `type="text"` y acepta letras | 3 | Cambia el campo a `type="number"` con `step="1"` | Sí |
| 6 | Accesibilidad: contraste | Hover del menú 2.80, etiqueta de categoría 3.83, "Ver detalle" 4.11, botón "Agregar producto +" 4.11 | 3 | Oscurece `--color-acento` a `#1f6a8a` y quita el color de hover del menú | Sí |
| 7 | H3 Control y libertad | `producto-detalle`: solo se regresa con el menú | 3 | Agrega una ruta de migas de pan | No |
| 8 | H10 Ayuda y documentación | `contacto`: dice "Contáctanos" pero no da ningún medio | 3 | Agrega un correo de contacto | No |
| 9 | H1 Visibilidad del estado | Formulario: al enviar no hay confirmación (`action="#"`) | 3 | Se resuelve con servidor en U3; anótalo como pendiente | No |
| 10 | H4 Consistencia (CSS) | Botón "Agregar producto +" sin relleno: `padding` sin espacio entre `var(--espaciado-base)` y `calc(...)` | 2 | Separa los dos valores con un espacio en `padding` | No |
| 11 | H4 Consistencia (CSS) | Tarjetas: no hay separación entre la imagen y el texto por `gap: 16 px` | 2 | Escribe `gap: 16px` | No |
| 12 | H2 Lenguaje del usuario | "Catalogo", "Perifericos", "Categoria", "Contactanos", "Inalambrico" sin tilde y con espacios dentro de los enlaces del menú | 2 | Corrige la ortografía y quita los espacios | No |
| 13 | H2 Lenguaje del usuario | `alt` "Detalle de foto" en todas las imágenes del catálogo | 2 | Describe cada foto en su `alt` | No |
| 14 | H4 Consistencia | `agregar-producto` y `contacto` repiten el `h1` "Bienvenido a Tienda Tec" | 2 | Escribe un `h1` que nombre la vista | No |
| 15 | Estructura del documento | Sin `<!DOCTYPE html>`, `lang`, `meta charset` ni `meta viewport` | 2 | Agrega los cuatro en todas las vistas | No |
| 16 | Accesibilidad: zonas táctiles | En 375 px los enlaces del menú, "Ver detalle" y los campos del formulario miden menos de 44 px de alto | 2 | Da `min-height: 44px` a enlaces, botones y campos | No |
| 17 | H6 Reconocer en lugar de recordar | `productos`: cuatro enlaces "Ver detalle" con el mismo texto y el mismo `id=1` | 2 | Haz que cada enlace nombre su producto y use su propio `id` | No |
| 18 | H6 Reconocer en lugar de recordar | `index`: "Productos destacados" no muestra productos ni enlaza al catálogo | 2 | Agrega un enlace al catálogo | No |
| 19 | H8 Diseño minimalista | Pie de página pegado al borde | 1 | Agrega `padding` al pie | No |
| 20 | Estructura del documento | `agregar-producto`: hay tres `</form>` y solo se abre un `<form>` | 1 | Deja un solo `</form>` | No |