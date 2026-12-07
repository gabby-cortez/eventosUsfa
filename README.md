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

La carpeta `api/` contiene una API REST hecha con Laravel y SQLite. Expone el recurso Event con los campos `id`, `title`, `description`, `starts_at`, `venue`, `capacity` y `status`.

La API tiene tres rutas:

- `GET /api/events` devuelve la lista de eventos con estado 200.
- `GET /api/events/{id}` devuelve un evento con estado 200, o 404 si ese id no existe.
- `POST /api/events` crea un evento nuevo y responde 201. Si faltan datos o no son válidos, responde 422.

### Requisitos

PHP 8.3 o superior con la extensión pdo_sqlite, y Composer 2. No se usa XAMPP, Apache ni MySQL.

### Cómo ejecutarla

Desde la carpeta `api/`:

1. `composer install` para descargar las dependencias en `vendor/`.
2. Copia `.env.example` como `.env`. El archivo `.env` no se sube al repositorio.
3. `php artisan key:generate` para crear la clave local.
4. Crea el archivo vacío `database/database.sqlite`.
5. `php artisan migrate:fresh --seed` para crear las tablas y cargar tres eventos ficticios.
6. `php artisan test` para correr las pruebas; deben terminar en verde.
7. `php artisan serve` y abre `http://127.0.0.1:8000/api/events` en el navegador, o envía las peticiones de `api.http` con la extensión REST Client de VS Code.
