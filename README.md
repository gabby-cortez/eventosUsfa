# EventosUSFA

Catálogo de eventos universitarios de práctica para la materia PPS-320 de la USFA. Todos los eventos, lugares y fechas son ficticios.

## Contenido

- `index.html`: catálogo con la lista de eventos y un buscador.
- `evento.html`: página de detalle de un evento.
- `css/eventos.css`: estilos adaptables compartidos por ambas páginas.
- `evidencia/`: capturas del catálogo y del detalle a 375, 768 y 1280 px.

## Cómo abrirlo

1. Clona o descarga el repositorio.
2. Abre `index.html` en Firefox o Chrome.
3. Usa el enlace de cada evento para ir al detalle y el menú para volver al catálogo.

## Cómo revisar el diseño adaptable

1. Abre `index.html` y presiona F12 para abrir las herramientas del navegador.
2. Activa la vista adaptable con Ctrl+Shift+M y prueba los anchos 375, 768 y 1280 px. El catálogo muestra una, dos y tres columnas sin desplazamiento horizontal.
3. Recorre la página con Tab y Shift+Tab: cada enlace, el campo de búsqueda y el botón muestran un contorno morado de foco.
4. En la pestaña Network recarga la página y confirma que `eventos.css` responde con estado 200.
5. Repite los pasos en `evento.html`.
