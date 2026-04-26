# EduNova Laravel

Plataforma de educación en línea hecha con **Laravel + MySQL + .env**, pensada para probar primero en local con **XAMPP** y luego subir a **Hostinger**.

## Qué incluye

- Rol **Administrador**
- Rol **Profesor**
- Rol **Alumno**
- Registro de alumnos
- Alta de profesores por administrador
- Alta de cursos por administrador
- Alta de secciones y lecciones por profesor
- Reproducción de videos en secuencia
- Bloqueo de avance: el alumno no puede saltarse lecciones
- Calificación y comentario obligatorios al terminar
- Reportes de cursos mejor valorados
- Conteo de visualizaciones de videos
- Perfil con imagen, cambio de tema y cambio de contraseña
- Recuperación de contraseña
- Envío de correos por SMTP usando Gmail
- Reconocimiento final descargable en SVG y opción de imprimir a PDF

## Credenciales iniciales

### Administrador
- Correo: `luisangell8336@gmail.com`
- Contraseña: `Sparta 117`

### Profesor demo
- Correo: `profesor@edunova.local`
- Contraseña: `Profesor123!`

## Qué instalar en tu PC

1. **XAMPP**
2. **PHP 8.2 o superior**
3. **Composer**
4. **MySQL** desde XAMPP
5. **VS Code** opcional

## Extensiones PHP que deben estar activas

En `php.ini` verifica estas:

- `openssl`
- `pdo_mysql`
- `mbstring`
- `fileinfo`
- `tokenizer`
- `xml`
- `ctype`
- `json`

## Cómo levantarlo localmente

### 1) Crear la base de datos
En phpMyAdmin crea una base llamada:

```sql
edunova
```

### 2) Colocar el proyecto
Descomprime el ZIP en la carpeta que quieras, por ejemplo:

```bash
C:\xampp\htdocs\EduNovaLaravel
```

### 3) Instalar dependencias de Laravel
Abre terminal dentro del proyecto y ejecuta:

```bash
composer install
```

### 4) Revisar `.env`
Ya viene preparado, pero revisa estos datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=edunova
DB_USERNAME=root
DB_PASSWORD=
```

Si en tu XAMPP tienes contraseña para MySQL, colócala ahí.

### 5) Generar clave de aplicación

```bash
php artisan key:generate
```

### 6) Ejecutar migraciones y datos iniciales

```bash
php artisan migrate --seed
```

### 7) Crear enlace de storage

```bash
php artisan storage:link
```

### 8) Levantar servidor local

```bash
php artisan serve
```

Abre en tu navegador:

```bash
http://127.0.0.1:8000
```

## Configuración del correo

El archivo `.env` ya viene con configuración SMTP para Gmail.

Si Gmail bloquea el envío:
- confirma que el App Password siga vigente
- revisa `storage/logs/laravel.log`
- verifica que `openssl` esté activo en PHP

## Estructura importante

- `app/Models` → modelos
- `app/Http/Controllers` → controladores
- `database/migrations` → tablas
- `database/seeders` → usuario admin y curso demo
- `resources/views` → vistas blade
- `public/css/app.css` → estilos
- `.env` → configuración local y futura para Hostinger

## Subir después a Hostinger

Cuando ya lo pruebes en local:

1. Subes el proyecto completo al hosting
2. Importante: ejecutar también `composer install` en Hostinger o subir el proyecto ya con vendor si lo preparas desde tu PC
3. Configuras el `.env` con los datos de MySQL de Hostinger
4. Ejecutas:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan config:cache
php artisan route:cache
```

5. El contenido de `public` es el que debe apuntar desde `public_html`

## Nota importante

Este ZIP sí está armado como **proyecto Laravel** con `.env`, pero en este entorno no pude descargar `vendor` porque depende de `composer install` en tu máquina. El código fuente, rutas, vistas, migraciones y seeders ya van listos para eso.
