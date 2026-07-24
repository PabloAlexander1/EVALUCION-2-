# Taller Automotriz — Módulo Servicios (2do Examen Parcial)

Sistema de autenticación manual (Auth::attempt) + módulo **Servicios** conectado a MySQL, hecho en Laravel.

## Requisitos

- PHP **8.4 o superior** (el proyecto ya viene con `vendor/` incluido).
- MySQL / MariaDB con phpMyAdmin (XAMPP, Laragon, etc.).

## Instalación

1. Descomprime el proyecto y colócalo donde prefieras (por ejemplo `C:\xampp\htdocs\examen_servicios_taller`).

2. Crea en phpMyAdmin una base de datos vacía llamada exactamente:
   ```
   examen_servicios_taller
   ```

3. Revisa el archivo `.env` en la raíz del proyecto y ajusta si hace falta:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=examen_servicios_taller
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   (Cambia `DB_PORT` si tu MySQL corre en otro puerto, y `DB_USERNAME`/`DB_PASSWORD` si no usas el `root` sin contraseña por defecto de XAMPP).

4. Abre una terminal (PowerShell o CMD) **dentro de la carpeta del proyecto** y ejecuta las migraciones:
   ```
   php artisan migrate
   ```
   Esto crea las tablas `users`, `servicios`, `cache`, `jobs`, etc.

5. Crea los usuarios de prueba (con contraseña encriptada con Hash) ejecutando el seeder:
   ```
   php artisan db:seed
   ```

6. Levanta el servidor:
   ```
   php artisan serve
   ```

7. Abre en el navegador: **http://127.0.0.1:8000**

## Usuarios de prueba

| Correo                  | Contraseña      |
|-------------------------|-----------------|
| admin@taller.com        | Admin1234!      |
| recepcion@taller.com    | Recepcion1234!  |

## Estructura del módulo Servicios

- **Modelo:** `app/Models/Servicio.php` — `belongsTo(User::class)`
- **Modelo:** `app/Models/User.php` — `hasMany(Servicio::class)`
- **Migración:** `database/migrations/2026_07_23_233311_create_servicios_table.php`
- **Controlador:** `app/Http/Controllers/ServicioController.php` (`index`, `create`, `store`)
- **Autenticación:** `app/Http/Controllers/AuthController.php` (`showLogin`, `login`, `logout`)
- **Rutas:** `routes/web.php`, separadas en grupos `middleware('guest')` y `middleware('auth')`
- **Vistas:** `resources/views/auth/login.blade.php`, `resources/views/servicios/index.blade.php`, `resources/views/servicios/create.blade.php`

El `user_id` de cada servicio **siempre** se asigna desde `auth()->id()` en el controlador — nunca se pide ni se recibe desde el formulario.

## Checklist de pruebas obligatorias

> Marca cada casilla y añade tu captura de pantalla debajo una vez que la hayas verificado en tu propia máquina.

- [ ] El Login es la primera pantalla (entrar a `http://127.0.0.1:8000` muestra el login, no `welcome.blade.php`).

  _(captura aquí)_

- [ ] Existen al menos dos usuarios (verificar en phpMyAdmin, tabla `users`, contraseñas hasheadas con bcrypt).

  _(captura aquí)_

- [ ] Ambos usuarios pueden iniciar sesión correctamente.

  _(captura aquí)_

- [ ] Cada usuario puede registrar servicios desde `/servicios/crear`.

  _(captura aquí)_

- [ ] Los servicios se almacenan realmente en MySQL (verificar en phpMyAdmin, tabla `servicios`).

  _(captura aquí)_

- [ ] La tabla de `/servicios` muestra correctamente el usuario que registró cada servicio (columna "Registrado por").

  _(captura aquí)_

- [ ] Logout funciona correctamente (botón "Cerrar sesión" destruye la sesión y regresa al login).

  _(captura aquí)_

- [ ] No es posible acceder a `/servicios` sin autenticación (probar en una ventana de incógnito: debe redirigir al login).

  _(captura aquí)_

## Repositorio

- Enlace al repositorio: _(pega aquí el enlace de GitHub)_
- Commits realizados: _(lista o captura del historial de commits)_
