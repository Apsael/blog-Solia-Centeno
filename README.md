# Blog Solia Centeno

Sitio web personal y blog de Solia Centeno, desarrollado en PHP puro con arquitectura MVC ligera, MySQL y autenticación local + Google OAuth. Incluye panel de administración para gestionar publicaciones, libros, conferencias, materiales gratuitos, la sección «Quién soy», comentarios y moderación de spam.

[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8%2B%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Composer](https://img.shields.io/badge/Composer-2%2B-885630?logo=composer&logoColor=white)](https://getcomposer.org/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

---

## Tabla de contenido

- [Características](#características)
- [Stack técnico](#stack-técnico)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Configuración](#configuración)
- [Autenticación con Google](#autenticación-con-google)
- [Base de datos](#base-de-datos)
- [Rutas de la aplicación](#rutas-de-la-aplicación)
- [Seguridad](#seguridad)
- [Despliegue en producción](#despliegue-en-producción)
- [Datos de ejemplo y credenciales dummy](#datos-de-ejemplo-y-credenciales-dummy)
- [Mantenimiento y solución de problemas](#mantenimiento-y-solución-de-problemas)
- [Licencia](#licencia)

---

## Características

### Sitio público
- Página de inicio con hero, últimos posts, libros destacados y enlaces a redes sociales.
- Sección «Quién soy» con biografía y línea de tiempo editable.
- Catálogo de libros con portada, descripción, enlaces de compra/video y nota de formato.
- Sección de conferencias y eventos con descarga de evento en formato `.ics` (calendario).
- Material gratuito con recursos externos y miniaturas de YouTube.
- Blog con paginación, filtrado por categoría, búsqueda por slug, contador de vistas, posts relacionados y compartir en redes.
- Comentarios por publicación, likes y guardado de posts para usuarios autenticados.
- Diseño responsive, animaciones al hacer scroll y navegación móvil.

### Autenticación y usuarios
- Registro e inicio de sesión con email y contraseña.
- Inicio de sesión con Google OAuth 2.0 (OpenID Connect).
- Vinculación automática de una cuenta local existente con Google por email.
- Perfil de usuario con edición de nombre, biografía y avatar.
- Cambio de contraseña con validación de contraseña actual.
- Roles `admin` y `user`.

### Panel de administración
- Dashboard con métricas: publicaciones, comentarios, spam pendiente y usuarios.
- CRUD de publicaciones del blog con imagen de portada, categoría, estado (`draft`/`published`) y slug único.
- CRUD de libros, conferencias y materiales gratuitos.
- Edición de la información de «Quién soy» y de la línea de tiempo.
- Moderación de comentarios: aprobar, dejar pendientes, rechazar o eliminar.
- Revisión específica de comentarios marcados como spam.
- Subida de imágenes validada por MIME y tamaño (JPG, PNG, WEBP, GIF).

---

## Stack técnico

| Capa | Tecnología |
|---|---|
| Lenguaje | PHP 8.1+ (`declare(strict_types=1)`) |
| Arquitectura | MVC ligero propio (Router, Controller, View, Models) |
| Base de datos | MySQL 8+ / MariaDB, PDO con consultas preparadas |
| Dependencias | Composer |
| OAuth | `google/apiclient` ^2.18 |
| HTTP client | Guzzle (dependencia de Google API Client) |
| Frontend | HTML5, CSS3 y JavaScript vanilla |
| Tipografías/iconos | Google Fonts y Font Awesome 6 (CDN) |
| Servidor recomendado | Apache + `mod_rewrite` (también compatible con Nginx) |
| Zona horaria | `America/La_Paz` |

Dependencias principales declaradas en `composer.json`:

```json
{
  "require": {
    "php": ">=8.1",
    "google/apiclient": "^2.18"
  }
}
```

> `vendor/` no se versiona en Git. Se instala con `composer install`.

---

## Estructura del proyecto

```text
blog-solia/
├── app/
│   ├── config/
│   │   └── config.php            # Constantes, sesión, BD y credenciales por entorno
│   ├── core/
│   │   ├── Auth.php              # Session, Csrf y Auth
│   │   ├── Controller.php        # Controller base + clase View
│   │   ├── Database.php          # Conexión PDO singleton
│   │   ├── Router.php            # Enrutador GET/POST
│   │   └── helpers.php           # Helpers de vistas, URLs, uploads, spam y Google
│   ├── controllers/
│   │   ├── AdminAboutController.php
│   │   ├── AdminBookController.php
│   │   ├── AdminConferenceController.php
│   │   ├── AdminController.php
│   │   ├── AdminMaterialController.php
│   │   ├── AdminPostController.php
│   │   ├── AuthController.php
│   │   ├── BlogController.php
│   │   ├── PageController.php
│   │   └── ProfileController.php
│   ├── models/
│   │   ├── Book.php
│   │   ├── Comment.php
│   │   ├── Conference.php
│   │   ├── FreeMaterial.php
│   │   ├── Post.php
│   │   ├── PostLike.php
│   │   ├── SavedPost.php
│   │   ├── SiteSetting.php       # Incluye también TimelineItem
│   │   └── User.php
│   └── views/
│       ├── admin/                # Vistas del panel
│       ├── auth/                 # Login y registro
│       ├── blog/                 # Listado y detalle de posts
│       ├── layouts/              # Layout público y layout admin
│       └── pages/                # Inicio, quién soy, libros, conferencias, etc.
├── auth/
│   └── google-callback.php       # Callback OAuth de Google
├── database/
│   └── script.sql                # Esquema + datos de ejemplo
├── public/
│   ├── css/
│   │   ├── admin.css
│   │   └── styles.css
│   ├── img/                      # Imágenes estáticas del sitio
│   ├── js/
│   │   └── main.js               # Interacciones, likes/guardados AJAX
│   ├── uploads/                  # Imágenes subidas (blog, avatares, libros, materiales)
│   ├── calendar.php              # Generación de archivos .ics
│   └── index.php                 # Front controller y definición de rutas
├── .htaccess                     # Rewrite + bloqueo de carpetas internas
├── composer.json
├── composer.lock
├── index.php                     # Fallback al front controller
├── LICENSE
└── README.md
```

---

## Requisitos

- PHP **8.1 o superior** con extensiones:
  - `pdo_mysql`
  - `mbstring`
  - `fileinfo`
  - `openssl`
  - `curl` (recomendado para Google API Client)
  - `json`
- MySQL **8+** o MariaDB **10.4+**
- Composer 2+
- Apache con `mod_rewrite` habilitado o Nginx con reglas equivalentes
- Una cuenta/proyecto en Google Cloud para OAuth (opcional si solo se usa login local)

---

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/Apsael/blog-Solia-Centeno.git
cd blog-Solia-Centeno
```

### 2. Instalar dependencias

```bash
composer install --no-dev --optimize-autoloader
```

Para desarrollo:

```bash
composer install
```

### 3. Crear la base de datos

Importa el esquema y los datos de ejemplo:

```bash
mysql -u root -p < database/script.sql
```

También puedes importar `database/script.sql` desde phpMyAdmin o DBeaver.

El script:
- Crea la base de datos `blog_solia` con `utf8mb4_unicode_ci`.
- Crea las tablas y claves foráneas.
- Inserta un usuario administrador de ejemplo, configuraciones del sitio, línea de tiempo, libros, materiales, conferencias y posts de ejemplo.

> ⚠️ El script elimina las tablas existentes (`DROP TABLE IF EXISTS`) antes de crearlas. **No lo ejecutes sobre una base de datos con información real** sin hacer respaldo.

### 4. Configurar la conexión

Edita `app/config/config.php` o define variables de entorno. Por defecto:

```php
DB_HOST = 127.0.0.1
DB_NAME = blog_solia
DB_USER = root
DB_PASS = ''
```

### 5. Configurar la URL base

El valor por defecto es:

```text
http://localhost/blog-solia
```

Si tu instalación está en otra ruta o dominio, define `APP_URL` (sin barra final). Ejemplo:

```text
https://soliacenteno.com
```

### 6. Ejecutar con Apache/XAMPP

1. Copia el proyecto dentro de `htdocs/blog-solia`.
2. Inicia Apache y MySQL desde XAMPP.
3. Verifica que `mod_rewrite` esté activo.
4. Abre `http://localhost/blog-solia/`.

El archivo `.htaccess` incluido usa `RewriteBase /blog-solia/`. Si el sitio se publica en la raíz de un dominio, cambia esa línea a `RewriteBase /`.

---

## Configuración

La configuración vive en `app/config/config.php`. Los valores se leen con la función `solia_env()`, que busca primero en variables de entorno (`getenv()`, `$_ENV`, `$_SERVER`) y usa un valor por defecto si no existen.

### Variables de entorno disponibles

| Variable | Valor por defecto | Descripción |
|---|---|---|
| `APP_NAME` | `Solia Centeno` | Nombre del sitio |
| `APP_URL` | `http://localhost/blog-solia` | URL base sin barra final |
| `DB_HOST` | `127.0.0.1` | Host de MySQL |
| `DB_NAME` | `blog_solia` | Nombre de la base de datos |
| `DB_USER` | `root` | Usuario de MySQL |
| `DB_PASS` | *(vacío)* | Contraseña de MySQL |
| `DB_CHARSET` | `utf8mb4` | Charset de conexión |
| `GOOGLE_CLIENT_ID` | `YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com` | Client ID de Google |
| `GOOGLE_CLIENT_SECRET` | `YOUR_GOOGLE_CLIENT_SECRET` | Client Secret de Google |
| `GOOGLE_REDIRECT_URI` | `APP_URL/auth/google-callback.php` | URL de callback OAuth |
| `DEFAULT_ADMIN_EMAIL` | `admin@example.com` | Email de referencia del admin |
| `DEFAULT_ADMIN_PASSWORD` | `ChangeMe123!` | Contraseña de referencia del admin |

### Ejemplo con Apache

En el virtual host o en `.htaccess`:

```apache
SetEnv APP_URL "https://soliacenteno.com"
SetEnv DB_HOST "127.0.0.1"
SetEnv DB_NAME "blog_solia"
SetEnv DB_USER "blog_user"
SetEnv DB_PASS "una-contraseña-segura"
SetEnv GOOGLE_CLIENT_ID "tu-client-id.apps.googleusercontent.com"
SetEnv GOOGLE_CLIENT_SECRET "tu-client-secret"
```

### Ejemplo con PHP-FPM / systemd

```ini
env[APP_URL] = https://soliacenteno.com
env[DB_HOST] = 127.0.0.1
env[DB_NAME] = blog_solia
env[DB_USER] = blog_user
env[DB_PASS] = una-contraseña-segura
env[GOOGLE_CLIENT_ID] = tu-client-id.apps.googleusercontent.com
env[GOOGLE_CLIENT_SECRET] = tu-client-secret
```

> Si prefieres no usar variables de entorno, edita directamente los valores por defecto en `app/config/config.php`. No subas credenciales reales al repositorio.

---

## Autenticación con Google

1. Entra a [Google Cloud Console](https://console.cloud.google.com/).
2. Crea o selecciona un proyecto.
3. Configura la pantalla de consentimiento OAuth (**APIs & Services → OAuth consent screen**).
4. Crea credenciales en **APIs & Services → Credentials → Create credentials → OAuth client ID**.
5. Tipo de aplicación: **Web application**.
6. Agrega las URLs autorizadas de redirección:
   - Desarrollo: `http://localhost/blog-solia/auth/google-callback.php`
   - Producción: `https://tu-dominio.com/auth/google-callback.php`
7. Copia el **Client ID** y **Client Secret** y configúralos mediante variables de entorno o en `app/config/config.php`.

El flujo implementado:

1. `GET /auth/google` genera un `state` aleatorio y guarda el estado en sesión.
2. Redirige al consentimiento de Google con scopes `openid`, `email` y `profile`.
3. Google redirige a `auth/google-callback.php` con `code` y `state`.
4. Se valida el `state` con `hash_equals()`.
5. Se intercambia el código por un token y se obtiene el perfil.
6. Se busca al usuario por `google_id`; si no existe, por email; si tampoco existe, se crea con rol `user`.
7. Se inicia sesión y se redirige al panel admin o al inicio.

> Si el `Client ID` o `Client Secret` no están configurados, el botón de Google fallará. El login local sigue funcionando.

---

## Base de datos

Tablas principales:

| Tabla | Propósito |
|---|---|
| `users` | Usuarios, roles, hash de contraseña, `google_id`, avatar y biografía |
| `posts` | Publicaciones del blog con slug único, categoría, estado y vistas |
| `comments` | Comentarios con estado (`pending`, `approved`, `rejected`), score y motivos de spam, IP |
| `post_likes` | Likes por usuario y publicación (único por par) |
| `saved_posts` | Publicaciones guardadas por usuario |
| `books` | Libros, portadas, enlaces de compra/video y visibilidad |
| `conferences` | Conferencias y eventos con fechas y ubicación |
| `free_materials` | Recursos gratuitos (videos, conversatorios, etc.) |
| `timeline_items` | Línea de tiempo de «Quién soy» |
| `site_settings` | Configuraciones editables del sitio (textos, hero, contacto, foto) |

Relaciones principales:

- `posts.author_id → users.id`
- `comments.post_id → posts.id` y `comments.user_id → users.id`
- `post_likes.post_id/user_id → posts/users`
- `saved_posts.post_id/user_id → posts/users`

Todas las relaciones usan `ON DELETE CASCADE` salvo `posts.author_id`, que usa `RESTRICT`.

---

## Rutas de la aplicación

### Públicas

| Método | Ruta | Controlador/Acción |
|---|---|---|
| GET | `/` | `PageController@home` |
| GET | `/quien-soy` | `PageController@about` |
| GET | `/libros` | `PageController@books` |
| GET | `/material-gratis` | `PageController@materials` |
| GET | `/conferencias` | `PageController@conferences` |
| GET | `/blog` | `BlogController@index` |
| GET | `/blog/{slug}` | `BlogController@show` |
| POST | `/blog/comentar` | `BlogController@comment` |
| POST | `/blog/comentario/actualizar` | `BlogController@updateComment` |
| POST | `/blog/comentario/eliminar` | `BlogController@deleteComment` |
| POST | `/blog/like` | `BlogController@toggleLike` |
| POST | `/blog/guardar` | `BlogController@toggleSave` |
| GET | `/calendar.php?id={id}` | Genera archivo `.ics` de una conferencia |

### Autenticación y perfil

| Método | Ruta | Controlador/Acción |
|---|---|---|
| GET | `/login` | `AuthController@showLogin` |
| POST | `/login` | `AuthController@login` |
| GET | `/registro` | `AuthController@showRegister` |
| POST | `/registro` | `AuthController@register` |
| POST | `/logout` | `AuthController@logout` |
| GET | `/auth/google` | `AuthController@googleRedirect` |
| GET | `/auth/google-callback.php` | Callback OAuth |
| GET | `/perfil` | `ProfileController@show` |
| POST | `/perfil` | `ProfileController@update` |
| POST | `/perfil/password` | `ProfileController@updatePassword` |

### Administración (requiere rol `admin`)

| Método | Ruta | Acción |
|---|---|---|
| GET | `/admin` | Dashboard |
| GET | `/admin/comentarios` | Comentarios recientes |
| GET | `/admin/spam` | Comentarios marcados como spam |
| POST | `/admin/comentarios/estado` | Cambiar estado de comentario |
| POST | `/admin/comentarios/eliminar` | Eliminar comentario |
| GET/POST | `/admin/posts`, `/admin/posts/crear`, `/admin/posts/guardar`, `/admin/posts/editar`, `/admin/posts/actualizar`, `/admin/posts/eliminar` | CRUD de publicaciones |
| GET/POST | `/admin/libros/*` | CRUD de libros |
| GET/POST | `/admin/conferencias/*` | CRUD de conferencias |
| GET/POST | `/admin/materiales/*` | CRUD de materiales |
| GET/POST | `/admin/quien-soy/*` | Edición de perfil, textos y línea de tiempo |

---

## Seguridad

Medidas implementadas:

- **PDO con consultas preparadas** en todos los modelos para evitar inyección SQL.
- **Escapado de salida** con `htmlspecialchars()` mediante el helper `e()`.
- **CSRF token** en formularios POST, validado con `hash_equals()`.
- **Regeneración de ID de sesión** al iniciar sesión.
- **Hash de contraseñas** con `password_hash()` / `password_verify()` (bcrypt por defecto).
- **Validación de estado OAuth** (`state`) para prevenir CSRF en el callback.
- **Validación de subida de imágenes** por MIME real (`finfo`), extensión permitida y tamaño máximo (5 MB; avatares 3 MB).
- **Sanitización de HTML** del contenido de blog y biografías con lista blanca de etiquetas y eliminación de atributos `on*` y URLs `javascript:`.
- **Heurística anti-spam** para comentarios (enlaces, palabras clave, cirílico, repeticiones, emails incrustados, longitud).
- **Control de acceso** con `require_auth()` y `require_admin()` en todas las rutas administrativas.
- **Bloqueo HTTP** de carpetas internas (`app/`, `database/`, `vendor/`, `.git`) desde `.htaccess`.

Recomendaciones adicionales para producción:

- Servir siempre bajo **HTTPS**.
- Definir `session.cookie_secure`, `session.cookie_httponly` y `session.cookie_samesite` en la configuración de PHP.
- Rotar el `Client Secret` de Google si estuvo expuesto en una copia local o en un repositorio.
- Cambiar la contraseña del administrador inmediatamente después del primer acceso.
- Configurar respaldos automáticos de la base de datos y de `public/uploads/`.
- Agregar rate limiting o Captcha si el sitio recibe spam o ataques de fuerza bruta.
- Considerar 2FA para la cuenta administradora.
- Revisar la política de privacidad: la tabla `comments` almacena la IP del autor del comentario.

---

## Despliegue en producción

### Apache

El proyecto está pensado para servirse desde la **raíz del proyecto** (no desde `public/`), porque los assets se generan con la ruta `/public/...`.

1. Sube el proyecto al servidor.
2. Configura el virtual host con `DocumentRoot` apuntando a la carpeta del proyecto:

```apache
<VirtualHost *:80>
    ServerName soliacenteno.com
    DocumentRoot /var/www/blog-solia

    <Directory /var/www/blog-solia>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/blog-solia-error.log
    CustomLog ${APACHE_LOG_DIR}/blog-solia-access.log combined
</VirtualHost>
```

3. Ajusta `RewriteBase /` en `.htaccess` si el sitio está en la raíz del dominio.
4. Define `APP_URL` con el dominio final.
5. Verifica permisos de escritura en `public/uploads/`.
6. Instala dependencias con `composer install --no-dev --optimize-autoloader`.

### Nginx

Nginx no lee `.htaccess`. Configuración de referencia:

```nginx
server {
    listen 80;
    server_name soliacenteno.com;
    root /var/www/blog-solia;
    index index.php;

    # Bloquear rutas internas
    location ~ ^/(app|database|vendor|\.git)/ {
        deny all;
        return 404;
    }
    location ~ ^/(composer\.(json|lock)|README\.md|LICENSE|\.gitignore|\.env.*)$ {
        deny all;
        return 404;
    }

    location / {
        try_files $uri $uri/ /public/index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Permisos recomendados (Linux)

```bash
chown -R www-data:www-data /var/www/blog-solia
find /var/www/blog-solia -type d -exec chmod 755 {} \;
find /var/www/blog-solia -type f -exec chmod 644 {} \;
chmod -R 775 /var/www/blog-solia/public/uploads
```

### Checklist de publicación

- [ ] `composer install --no-dev --optimize-autoloader` ejecutado.
- [ ] Base de datos importada y respaldada.
- [ ] `APP_URL` y `GOOGLE_REDIRECT_URI` apuntan al dominio real.
- [ ] Credenciales de Google configuradas y testeadas.
- [ ] Contraseña del administrador cambiada.
- [ ] `.htaccess` con `RewriteBase` correcto.
- [ ] HTTPS activo y redirección desde HTTP.
- [ ] `public/uploads/` con permisos de escritura.
- [ ] Carpetas `app/`, `database/` y `vendor/` no accesibles por HTTP.
- [ ] Respaldos automáticos configurados.

---

## Datos de ejemplo y credenciales dummy

Este repositorio se publica como copia de portafolio/cliente. **Las credenciales reales fueron reemplazadas por placeholders**:

### Credenciales admin iniciales (cámbialas al entrar)

Al importar `database/script.sql` se crea la cuenta administradora de ejemplo con estos valores:

- **Correo:** `admin@example.com`
- **Contraseña:** `ChangeMe123!`

> 🔐 En el despliegue de producción se usa una cuenta `admin@` del dominio del sitio y su contraseña **no se versiona en este repositorio** (se entrega por un canal privado). Cambia la contraseña del administrador inmediatamente después del primer inicio de sesión.

| Elemento | Valor en el repositorio |
|---|---|
| Google Client ID | `YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com` |
| Google Client Secret | `YOUR_GOOGLE_CLIENT_SECRET` |
| Email del admin de ejemplo | `admin@example.com` |
| Contraseña del admin de ejemplo | `ChangeMe123!` |
| Hash almacenado en `database/script.sql` | bcrypt de la contraseña dummy `ChangeMe123!` |

Para generar un hash nuevo:

```bash
php -r "echo password_hash('TuNuevaContraseñaSegura', PASSWORD_DEFAULT), PHP_EOL;"
```

Luego actualiza el valor en `database/script.sql` o directamente en la tabla `users`.

> ⚠️ **Importante:** si las credenciales reales de Google OAuth estuvieron en esta copia local, revócalas o rótalas en Google Cloud Console antes de publicar el sitio. No basta con eliminarlas del archivo.

---

## Mantenimiento y solución de problemas

### Error de conexión a la base de datos

- Verifica que MySQL esté activo.
- Revisa `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS`.
- Confirma que la base de datos exista y que el usuario tenga permisos.

### Las rutas `/blog`, `/admin`, etc. devuelven 404

- Activa `mod_rewrite` en Apache (`a2enmod rewrite` en Debian/Ubuntu).
- Revisa `AllowOverride All` en el virtual host.
- Ajusta `RewriteBase` en `.htaccess` según la carpeta o dominio.
- En Nginx, usa la configuración de `try_files` mostrada arriba.

### Los estilos o imágenes no cargan

- Revisa que `APP_URL` sea correcto y no tenga barra final.
- Confirma que la carpeta `public/` sea accesible por HTTP.
- Limpia la caché del navegador.

### El login con Google muestra error

- Verifica `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` y `GOOGLE_REDIRECT_URI`.
- La URL de callback debe coincidir **exactamente** con la registrada en Google Cloud Console.
- Revisa que el proyecto de Google tenga la pantalla de consentimiento configurada.
- Si el sitio está en HTTPS, la callback también debe ser HTTPS.

### No se pueden subir imágenes

- Verifica permisos de escritura en `public/uploads/` y sus subcarpetas.
- Confirma que el archivo sea JPG, PNG, WEBP o GIF y no supere el límite.
- Revisa `upload_max_filesize` y `post_max_size` en `php.ini`.

### Cambiar la zona horaria

La zona horaria está definida al final de `app/config/config.php`:

```php
date_default_timezone_set('America/La_Paz');
```

---

## Licencia

Este proyecto se distribuye bajo la licencia **MIT**. Consulta el archivo [LICENSE](LICENSE) para más detalles.

Copyright (c) 2026 Diego Andrés Fernández Romero.
