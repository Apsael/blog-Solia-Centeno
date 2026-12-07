<?php
declare(strict_types=1);

session_start();

/**
 * Lee un valor de configuración desde variables de entorno.
 * Compatible con getenv(), $_ENV y $_SERVER (Apache SetEnv / PHP-FPM / paneles de hosting).
 * Si la variable no existe o está vacía, devuelve el valor por defecto.
 */
function solia_env(string $key, string $default = ''): string
{
    $value = getenv($key);
    if ($value === false && isset($_ENV[$key])) {
        $value = $_ENV[$key];
    }
    if ($value === false && isset($_SERVER[$key])) {
        $value = $_SERVER[$key];
    }
    return ($value === false || $value === null || $value === '') ? $default : (string)$value;
}

define('APP_NAME', solia_env('APP_NAME', 'Solia Centeno'));
define('APP_URL', rtrim(solia_env('APP_URL', 'http://localhost/blog-solia'), '/'));
define('BASE_PATH', dirname(__DIR__, 2));
define('PUBLIC_PATH', BASE_PATH . '/public');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');
define('UPLOADS_URL', APP_URL . '/public/uploads');

define('DB_HOST', solia_env('DB_HOST', '127.0.0.1'));
define('DB_NAME', solia_env('DB_NAME', 'blog_solia'));
define('DB_USER', solia_env('DB_USER', 'root'));
define('DB_PASS', solia_env('DB_PASS', ''));
define('DB_CHARSET', solia_env('DB_CHARSET', 'utf8mb4'));

// Reemplaza estos placeholders por credenciales reales mediante variables de entorno.
define('GOOGLE_CLIENT_ID', solia_env('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com'));
define('GOOGLE_CLIENT_SECRET', solia_env('GOOGLE_CLIENT_SECRET', 'YOUR_GOOGLE_CLIENT_SECRET'));
define('GOOGLE_REDIRECT_URI', solia_env('GOOGLE_REDIRECT_URI', APP_URL . '/auth/google-callback.php'));

// Valores de referencia para el alta inicial del administrador. Cámbialos en producción.
define('DEFAULT_ADMIN_EMAIL', solia_env('DEFAULT_ADMIN_EMAIL', 'admin@example.com'));
define('DEFAULT_ADMIN_PASSWORD', solia_env('DEFAULT_ADMIN_PASSWORD', 'ChangeMe123!'));

date_default_timezone_set('America/La_Paz');
