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
## Día 3: API de eventos con Laravel

Se creó la carpeta `api/` con Laravel y SQLite. La API permite listar eventos, ver un evento y crear un evento nuevo.

- `GET /api/events` lista los eventos.
- `GET /api/events/{id}` muestra un evento.
- `POST /api/events` crea un evento.

Al crear un evento, la API valida los datos. Si faltan campos o los valores no son correctos, responde con estado 422 y no guarda nada. Las pruebas automatizadas cubren la lista, el detalle, la creación válida y la validación.

## Día 4: CRUD completo, validación y pruebas

Se completó el CRUD de eventos agregando edición y eliminación.

- `PUT /api/events/{id}` reemplaza todos los datos de un evento.
- `PATCH /api/events/{id}` cambia solo los campos enviados.
- `DELETE /api/events/{id}` elimina un evento y responde con estado 204.

Si el evento no existe, las rutas de detalle, edición y eliminación responden con estado 404. Las ediciones inválidas responden con estado 422 y no cambian la base de datos. Las pruebas automatizadas revisan cada ruta y el estado de la base de datos antes y después de cada operación.

Los ejemplos de entrada, las respuestas esperadas y los pasos para ejecutar la API y las pruebas están en `api/README.md`.

## Día 5: SPA de eventos con Vue

La carpeta `spa/` contiene una aplicación Vue creada con Vite. Consume `GET /api/events` y muestra los eventos en tarjetas. Maneja cuatro estados: carga, error, lista vacía y lista con datos.

Para probarla, inicia la API con `php artisan serve` dentro de `api/`, y después inicia la SPA con `npm run dev` dentro de `spa/`. Abre `http://localhost:5173` en el navegador.

Evidencia: la SPA muestra los eventos tomados desde la API, y con la API apagada muestra un mensaje de error.

Limitación: la SPA todavía no usa los estilos rosados del proyecto.

Siguiente paso: aplicar el diseño del Día 2 a los componentes Vue.
## Día 6: Crear y editar eventos con validación

Desde la SPA se pueden registrar eventos nuevos con el botón Guardar y editar eventos existentes con el botón Editar. El formulario envía los datos a la API con POST para crear y con PATCH para editar, y la lista se actualiza al terminar.

Cuando la API responde 201, la SPA muestra "Evento guardado correctamente." y recarga la lista. Cuando responde 422, la SPA muestra el error debajo de cada campo y conserva los datos escritos para que se puedan corregir. Al editar, la API responde 200 y la SPA muestra "Evento actualizado correctamente."

Evidencias: la carpeta evidencia contiene el alta válida, el alta inválida con errores 422 y la edición con respuesta 200 y método PATCH.

Limitación: el formulario todavía no tiene estilos y los mensajes de validación de Laravel aparecen en inglés porque el idioma de la API está en inglés.

Siguiente paso: cambiar el idioma de la API a español y dar estilo al formulario.
## Día 7: Docker y separación del proyecto

En este día el proyecto se separó en tres repositorios para poder desplegar cada parte por separado. El repositorio `eventosusfa-api` contiene la API en Laravel con su Dockerfile. El repositorio `eventosusfa-spa` contiene la aplicación Vue que se publica en Vercel. El repositorio `eventosusfa-web` contiene el sitio estático de los primeros días.

La API se empaqueta con Docker usando la imagen `php:8.5-apache`. Se usó PHP 8.5 porque el archivo `composer.lock` tiene dependencias de Laravel 13 que requieren una versión más reciente de PHP que la 8.3. La imagen se construyó localmente y el contenedor respondió en `localhost:8080`: la ruta `/up` muestra "Application up" y la ruta `/api/events` devuelve una lista vacía en formato JSON. Las pruebas automatizadas pasan: 12 pruebas con 44 aserciones.

La API está desplegada en Render con base de datos PostgreSQL en Supabase. La conexión se hace con el Session pooler, porque la conexión directa de Supabase en el plan gratuito usa IPv6 y Render no la alcanza. Las claves y la cadena de conexión se guardan como variables secretas en Render y no están en el repositorio.

La aplicación Vue se publica en Vercel. La dirección de la API se lee desde la variable `VITE_API_URL`, que se configura en el panel de Vercel. Con esa configuración la página carga la lista de eventos desde la API de Render y permite registrar, editar y ver el detalle de cada evento. El formulario revisa los campos obligatorios antes de enviar.

### Estado de verificación

Se verificó que la API en Render responde en `/up` y en `/api/events`. Se verificó que la SPA en Vercel carga la lista de eventos y que el formulario revisa los campos obligatorios.

No se ha verificado todavía lo siguiente: los flujos de integración continua con GitHub Actions no están configurados, el archivo `config/cors.php` todavía permite cualquier origen y debería limitarse a la variable `FRONTEND_URL`, y el archivo `vercel.json` no se ha creado.
