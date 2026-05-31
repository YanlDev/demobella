# Arquitectura del Proyecto

## Información General

- **PHP**: ^8.3
- **Laravel**: ^13.7
- **Base de datos**: PostgreSQL
- **Tipo de proyecto**: SPA con Inertia.js (React 19)

---

## Estructura del Proyecto

```
├── app/
│   ├── Actions/                  # Clases de acciones (Fortify)
│   │   └── Fortify/
│   │       ├── CreateNewUser.php
│   │       └── ResetUserPassword.php
│   ├── Concerns/                 # Traits reutilizables
│   │   ├── PasswordValidationRules.php
│   │   └── ProfileValidationRules.php
│   ├── Console/                  # Comandos de consola
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php
│   │   │   └── Settings/
│   │   │       ├── ProfileController.php
│   │   │       └── SecurityController.php
│   │   ├── Middleware/
│   │   │   ├── HandleAppearance.php
│   │   │   └── HandleInertiaRequests.php
│   │   └── Requests/
│   │       └── Settings/
│   │           ├── PasswordUpdateRequest.php
│   │           ├── ProfileDeleteRequest.php
│   │           ├── ProfileUpdateRequest.php
│   │           └── TwoFactorAuthenticationRequest.php
│   ├── Models/
│   │   └── User.php
│   └── Providers/
│       ├── AppServiceProvider.php
│       └── FortifyServiceProvider.php
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── actions/              # Funciones TypeScript (Wayfinder)
│   │   ├── components/           # Componentes React
│   │   ├── hooks/                # Hooks personalizados
│   │   ├── layouts/              # Layouts Inertia
│   │   ├── lib/
│   │   ├── pages/                # Páginas Inertia
│   │   ├── routes/               # Rutas generadas
│   │   ├── types/
│   │   └── app.tsx
│   └── views/
│       └── app.blade.php
├── routes/
│   ├── console.php
│   ├── settings.php
│   └── web.php
├── tests/
│   ├── Feature/
│   └── Unit/
├── composer.json
├── package.json
├── vite.config.ts
├── tsconfig.json
├── boost.json
└── .env
```

---

## Paquetes Instalados

### Composer

| Paquete | Versión | Descripción |
|---------|---------|-------------|
| laravel/framework | ^13.7 | Framework principal |
| laravel/tinker | ^3.0 | REPL para Laravel |
| laravel/fortify | ^1.37.2 | Autenticación backend |
| @laravel/passkeys | ^0.2.0 | Soporte Passkey/WebAuthn |
| inertiajs/inertia-laravel | ^3.0 | SSR para Inertia |
| laravel/wayfinder | ^0.1.14 | Generación de tipos TypeScript |
| laravel/pint | ^1.27 | Formateo de código |
| laravel/sail | ^1.53 | Extensión Laravel |
| pestphp/pest | ^4.7 | Framework de pruebas |
| fakerphp/faker | ^1.24 | Generación de datos falsos |
| laravel/boost | ^2.2 | Herramientas de desarrollo |
| laravel/pail | ^1.2.5 | Visor de logs |
| mockery/mockery | ^1.6 | Librería de mocking |

### NPM

| Paquete | Versión | Descripción |
|---------|---------|-------------|
| react | ^19 | Biblioteca UI |
| @inertiajs/react | ^3.0 | Adaptador React para Inertia |
| @inertiajs/vite | ^3.0 | Plugin Vite para Inertia |
| tailwindcss | ^4 | Framework CSS |
| @tailwindcss/vite | ^4 | Plugin Vite para Tailwind |
| lucide-react | latest | Biblioteca de iconos |
| radix-ui/* | latest | Componentes UI primitivos |
| sonner | latest | Notificaciones toast |
| vite | ^8 | Bundler |
| typescript | ^5.7 | Lenguaje tipado |
| eslint | ^9 | Linting |

---

## Base de Datos

### Motor: PostgreSQL

### Migraciones

| Archivo | Descripción |
|---------|-------------|
| `0001_01_01_000000_create_users_table.php` | Tabla users + password_reset_tokens + sessions |
| `0001_01_01_000001_create_cache_table.php` | Tabla cache |
| `0001_01_01_000002_create_jobs_table.php` | Tabla jobs |
| `2024_01_01_000000_create_passkeys_table.php` | Passkeys para WebAuthn |
| `2025_08_14_170933_add_two_factor_columns_to_users_table.php` | Columnas 2FA |

### Configuración de Conexión (.env)

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nombre_db
DB_USERNAME=usuario
DB_PASSWORD=contraseña
```

---

## Autenticación (Fortify)

### Características Habilitadas

- Registro de usuarios
- Recuperación de contraseña
- Verificación de email
- Autenticación de dos factores (2FA)
- Passkeys (WebAuthn)

### Rate Limiters

- `login`: 5 por minuto por email/IP
- `two-factor`: 5 por minuto por login ID
- `passkeys`: 10 por minuto por credencial/IP

### Modelo User

```php
traits: HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable
fillable: ['name', 'email', 'password']
hidden: ['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token']
```

---

## Rutas

### Web Routes (routes/web.php)

```php
Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
```

### Settings Routes (routes/settings.php)

```php
// Protegido por middleware 'auth'
Route::redirect('settings', '/settings/profile');
Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');

// Protegido por middleware 'auth' + 'verified'
Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
Route::get('settings/security', [SecurityController::class, 'edit'])->name('security.edit');
Route::put('settings/password', [SecurityController::class, 'update'])->name('user-password.update');
Route::inertia('settings/appearance', 'settings/appearance')->name('appearance.edit');
```

---

## Frontend

### Stack

- **React 19** con TypeScript
- **Inertia.js v3** para SSR/SPAs
- **Tailwind CSS v4** con sistema de colores OKLCH
- **Radix UI** para componentes primitivos
- **Vite 8** como bundler
- **Wayfinder** para generación de tipos de rutas

### Configuración Vite

- Plugin Laravel Vite
- Plugin Inertia.js Vite
- Plugin React (con Babel compiler)
- Plugin Tailwind CSS
- Plugin Wayfinder

### Alias de Path

```
@/* → ./resources/js/*
```

---

## Inertia.js

### Configuración SSR

```php
'ssr' => [
    'enabled' => true,
    'url' => 'http://127.0.0.1:13714',
],
```

### Layouts

- **AppLayout**: Layout principal con sidebar
- **AuthLayout**: Layout para páginas de autenticación
- **SettingsLayout**: Layout anidado para páginas de configuración

### Páginas Principales

- `/` - Welcome
- `/dashboard` - Dashboard (requiere auth)
- `/settings/profile` - Perfil de usuario
- `/settings/security` - Seguridad (2FA, password)
- `/settings/appearance` - Apariencia (dark mode)

---

## Testing

- **Framework**: Pest v4
- **Test Case Base**: `Tests\TestCase` con `RefreshDatabase`
- **Tests Feature**: `tests/Feature/`
- **Tests Unit**: `tests/Unit/`

---

## Servicios y Configuraciones Especiales

### Wayfinder

Genera funciones TypeScript tipadas para las rutas de Laravel.

### Dark Mode

- Sistema de colores con tema claro/oscuro
- Cookie `appearance` para persistencia
- Clase `.dark` de Tailwind CSS v4

### Mail

- Driver: `log` (desarrollo)

### Sesiones y Colas

- Driver de sesión: `database`
- Cola: `database`
- Cache: `database`

---

## Variables de Entorno (.env)

```env
APP_NAME="Demo Estetica"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=demo_estetica
DB_USERNAME=postgres
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_DRIVER=database
QUEUE_CONNECTION=database

MAIL_MAILER=log
```
