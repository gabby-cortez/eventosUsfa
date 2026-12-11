# EventosUSFA

Catálogo de eventos universitarios de práctica para la materia PPS-320 de la USFA. Todos los eventos, lugares y fechas son ficticios.

## Contenido

- `index.html`: catálogo con la lista de eventos y un buscador.
- `evento.html`: página de detalle de un evento.
- `css/eventos.css`: estilos adaptables compartidos por ambas páginas.
- `evidencia/`: capturas del catálogo a 375, 768 y 1280 px.
- `api/`: API de eventos hecha con Laravel y SQLite.

## Cómo abrirlo

1. Clona o descarga el repositorio.
2. Abre `index.html` en Firefox, Chrome o Edge.
3. Usa el enlace de cada evento para ir al detalle y el menú para volver al catálogo.

## Cambios del Día 2

- Se creó `css/eventos.css` y se enlazó desde `index.html` y `evento.html`.
- Se definió una paleta rosada, tipografía del sistema, espacios y un ancho máximo de lectura.
- El diseño es mobile-first: el catálogo muestra una columna en celular, dos en tablet y tres en escritorio.
- Los enlaces, el campo de búsqueda y el botón muestran un contorno morado de foco al navegar con Tab.

## Cómo revisar el diseño adaptable

1. Abre `index.html` y presiona F12 para abrir las herramientas del navegador.
2. Activa la vista adaptable con Ctrl+Shift+M y prueba los anchos 375, 768 y 1280 px. No debe aparecer desplazamiento horizontal.
3. Recorre la página con Tab y Shift+Tab y comprueba que el foco se ve en cada elemento.
4. En la pestaña Network recarga la página y confirma que `eventos.css` responde con estado 200.
5. Repite los pasos en `evento.html`.

## API de eventos con Laravel

La carpeta `api/` contiene una API REST hecha con Laravel y SQLite con el CRUD completo del recurso Event: listar, ver, crear, editar y eliminar.

- `GET /api/events` lista los eventos.
- `GET /api/events/{id}` muestra un evento.
- `POST /api/events` crea un evento.
- `PUT` o `PATCH /api/events/{id}` edita un evento.
- `DELETE /api/events/{id}` elimina un evento.

Los ejemplos de entrada, las respuestas esperadas y los pasos para ejecutarla y correr las pruebas están en `api/README.md`.
