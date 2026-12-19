# Sistema de gestión ferroviaria

Aplicación web para la gestión de boletos de tren. Está construida con Laravel y Vue mediante Inertia.js.

## Funcionalidades

- Crear, consultar, actualizar y eliminar boletos.
- Inicio de sesión, registro y verificación de correo.
- Administración del perfil, seguridad y apariencia de la cuenta.
- Base de datos SQLite para desarrollo local.

Las rutas de boletos requieren autenticación y una cuenta con correo verificado.

## Tecnologías

- PHP 8.3 o superior y Laravel 13.
- Composer.
- Node.js 22 y npm.
- Vue 3, Inertia.js 3, Vite Plus y Tailwind CSS 4.
- SQLite con las extensiones PHP `sqlite3` y `pdo_sqlite`.

## Instalación

Desde la raíz del proyecto:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm ci
```

Si ya existe un archivo `.env`, conserva su configuración y asegúrate de que `DB_CONNECTION` esté en `sqlite`. La base de datos local se crea en `database/database.sqlite`.

## Desarrollo

Inicia Laravel en una terminal:

```bash
php artisan serve
```

Inicia Vite en otra terminal:

```bash
npm run dev
```

Después abre `http://localhost:8000`.

## Compilación

Para generar los assets de producción:

```bash
npm run build
```

## Pruebas y verificaciones

Ejecuta la suite de pruebas con Pest:

```bash
vendor/bin/pest
```

Comandos de validación disponibles:

```bash
npm run check
npm run types:check
composer lint:check
composer types:check
```
