# API de EventosUSFA

API REST hecha con Laravel y SQLite para el catálogo de eventos de práctica de PPS-320. Todos los datos son ficticios.

## Recurso Event

Cada evento tiene estos campos:

- `id`: número que asigna la base de datos.
- `title`: texto de 4 a 120 caracteres.
- `description`: texto de hasta 2000 caracteres.
- `starts_at`: fecha y hora, por ejemplo `2026-12-20T09:00:00Z`.
- `venue`: lugar, hasta 160 caracteres.
- `capacity`: número entero de 1 a 10000.
- `status`: `draft`, `published` o `cancelled`.

## Rutas

Todas las rutas empiezan con `http://127.0.0.1:8000/api` cuando el servidor corre en local.

### Listar eventos

- Método y URL: `GET /api/events`
- Respuesta: 200 con la lista de eventos ordenada por fecha.

### Ver un evento

- Método y URL: `GET /api/events/{id}`
- Respuesta: 200 con el evento, o 404 si ese id no existe.

### Crear un evento

- Método y URL: `POST /api/events`
- Ejemplo de entrada:

```json
{
  "title": "Hackatón USFA",
  "description": "Evento ficticio de práctica",
  "starts_at": "2026-12-22T10:00:00Z",
  "venue": "Aula 105",
  "capacity": 60,
  "status": "draft"
}
```

- Respuesta: 201 con el evento creado. Si falta un campo o no es válido, 422 con la lista de errores y no se guarda nada.

### Editar un evento completo

- Método y URL: `PUT /api/events/{id}`
- Ejemplo de entrada:

```json
{
  "title": "Taller de Git avanzado",
  "description": "Ramas, merge y pull requests",
  "starts_at": "2026-12-13T15:00:00Z",
  "venue": "Laboratorio 3",
  "capacity": 30,
  "status": "published"
}
```

- Respuesta: 200 con el evento actualizado, 422 si algún dato no es válido o 404 si el id no existe.

### Editar solo algunos campos

- Método y URL: `PATCH /api/events/{id}`
- Ejemplo de entrada:

```json
{
  "status": "cancelled"
}
```

- Respuesta: 200 con el evento actualizado. Los campos que no se envían quedan igual. Responde 422 si un campo enviado no es válido, por ejemplo `"capacity": 0`, y 404 si el id no existe.

### Eliminar un evento

- Método y URL: `DELETE /api/events/{id}`
- Respuesta: 204 sin contenido cuando se borra, o 404 si el id no existe.

## Cómo ejecutarla

Desde esta carpeta `api/`:

1. `composer install` para descargar las dependencias en `vendor/`.
2. Copia `.env.example` como `.env`. El archivo `.env` no se sube al repositorio.
3. `php artisan key:generate` para crear la clave local.
4. Crea el archivo vacío `database/database.sqlite`.
5. `php artisan migrate:fresh --seed` para crear las tablas y cargar tres eventos ficticios.
6. `php artisan route:list --path=api/events` para ver las cinco rutas.
7. `php artisan test` para correr las pruebas; deben terminar en verde.
8. `php artisan serve` y envía las peticiones de `api.http` con la extensión REST Client de VS Code.

## Pruebas

`tests/Feature/EventApiTest.php` comprueba:

- Listado vacío y con datos.
- Detalle de un evento y 404 para un id inexistente.
- Creación con 201 y rechazo con 422 sin guardar nada.
- PUT que cambia todos los campos y PATCH que cambia solo uno, revisando la base de datos después.
- Edición inválida con 422 sin cambiar la base, y edición de un id inexistente con 404.
- DELETE que borra el registro con 204, y DELETE de un id inexistente con 404.
