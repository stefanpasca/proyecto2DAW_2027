# Educate

Proyecto intermodular de 2.º DAW (curso 2026-2027).

Educate es un classroom con actividades tipo Kahoot. Los profesores crean clases, tareas y cuestionarios (opción múltiple, verdadero/falso, ordenar, emparejar y completar huecos). Los alumnos se unen a una clase con un código y ganan puntos al acertar. Esos puntos se gastan en una tienda de recompensas: privilegios o bonus de nota que el profesor configura y aprueba. Cada clase tiene su ranking, con alias.

**Equipo:** Hugo, David y Stefan Pasca

## Tecnologías

- Laravel 13 (PHP 8.4)
- MySQL 8.4
- Docker y Docker Compose (app con Apache, base de datos y phpMyAdmin)
- GitHub Actions (tests, imagen Docker y PDF de la documentación)

## Puesta en marcha

Solo hacen falta **Docker Desktop** y **Git**. PHP y Composer los pone el contenedor.

```bash
git clone https://github.com/stefanpasca/proyecto2DAW_2027.git
cd proyecto2DAW_2027
cp .env.example .env
docker compose up -d --build
docker compose exec -u www-data app composer install
docker compose exec -u www-data app php artisan key:generate
docker compose exec -u www-data app php artisan migrate --seed
```

En Windows (PowerShell), `cp` funciona igual. Si no, usa `copy .env.example .env`.

| Servicio | Dirección | Acceso |
|---|---|---|
| Aplicación | http://localhost:8080 | ver usuarios de prueba |
| phpMyAdmin | http://localhost:8081 | `educate` / `educate` |
| MySQL (DBeaver, Workbench...) | `localhost:3307` | `educate` / `educate` |

### Usuarios de prueba

| Usuario | Rol | Contraseña |
|---|---|---|
| `admin` | admin | `Educate2026!` |
| `profe.ruiz`, `profe.gomez` | profesor | `Educate2026!` |
| `ana.garcia`, `marco.lopez`, `sara.perez` | alumno | `Educate2026!` |
| `LeonAzul42` | alumno menor de 14 | PIN `1234` |

Códigos de clase: `K7P4QX` (Matemáticas) y `LEN4AB` (Lengua).

## Trabajo diario

```bash
docker compose up -d                                          # arrancar
docker compose down                                           # parar
docker compose logs -f app                                    # ver errores
docker compose exec -u www-data app php artisan test          # pasar los tests
docker compose exec -u www-data app php artisan migrate:fresh --seed   # rehacer la BD con datos de prueba
```

## Ramas

- `main`: versión estable. Solo se cambia con Pull Request.
- `feature/<nombre>`: una rama por funcionalidad (por ejemplo `feature/login`). Al terminar se abre una Pull Request a `main`.

## Estructura

```
app/Models/            modelos Eloquent (diagrama de clases)
database/migrations/   tablas del modelo de datos v3
database/seeders/      datos de prueba
docker/, docker-compose.yml   entorno Docker
docs/anexos/           diagramas E/R, relacional y de clases, y el SQL original
tests/                 tests de PHPUnit
```

## Problemas frecuentes

| Síntoma | Solución |
|---|---|
| `SQLSTATE[HY000] [2002] Connection refused` | En `.env` tiene que poner `DB_HOST=db` |
| `vendor/autoload.php: No such file` | `docker compose exec -u www-data app composer install` |
| `port is already allocated` | Otro programa usa el 8080, 8081 o 3307. Cambia el número de la izquierda en `docker-compose.yml` |
| Cambias `DB_PASSWORD` y deja de conectar | `docker compose down -v` (borra la BD) y `docker compose up -d` |
