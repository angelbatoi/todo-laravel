# Todo DDAW

Aplicación Laravel 13 de tareas (crear, marcar como hecha y eliminar) para practicar
el despliegue automático con **Deployer** (SA04AQ4.2 · Despliegue de Aplicaciones Web · 2º DAW).

- Sin Vite ni npm: el CSS está en `public/css/app.css`, así que no hace falta compilar assets en el servidor.
- Base de datos MySQL en producción (`.env.example` ya viene preparado).
- El pie de página (`resources/views/layouts/app.blade.php`) es el sitio pensado para el cambio del vídeo.

## Puesta en marcha en local (Arch Linux)

```bash
sudo pacman -S --needed php composer git
# en /etc/php/php.ini descomenta: extension=pdo_mysql, extension=pdo_sqlite, extension=iconv

composer install
cp .env.example .env
php artisan key:generate
```

Para probar en local sin MySQL, usa SQLite. En `.env`:

```
DB_CONNECTION=sqlite
# borra o comenta las otras líneas DB_*
```

```bash
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Abre http://localhost:8000.

Tests:

```bash
php artisan test
```

## Despliegue

```bash
composer require --dev deployer/deployer:^7.5
vendor/bin/dep init
vendor/bin/dep deploy -v
```

- Servidor: `amolla.cipfpbatoi.lan`
- Usuario: `amolla-deployer`
- Ruta: `/var/www/lan-cipfpbatoi-amolla/html`
- Document root de nginx: `.../html/current/public`
- El `.env` de producción vive en `.../html/shared/.env` y **nunca** se sube al repositorio.

## Rutas

| Método | URL | Acción |
|---|---|---|
| GET | `/` | Listado y formulario |
| POST | `/tasks` | Crear tarea |
| PATCH | `/tasks/{task}/toggle` | Marcar / desmarcar |
| DELETE | `/tasks/{task}` | Eliminar |
| GET | `/up` | Health check de Laravel |
