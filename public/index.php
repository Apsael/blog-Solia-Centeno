<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config/config.php';

$autoload = __DIR__ . '/../vendor/autoload.php';
if (is_file($autoload)) {
    require_once $autoload;
}

spl_autoload_register(function (string $class): void {
    $paths = [
        BASE_PATH . '/app/core/' . $class . '.php',
        BASE_PATH . '/app/controllers/' . $class . '.php',
        BASE_PATH . '/app/models/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (is_file($path)) {
            require_once $path;
            return;
        }
    }
});

require_once BASE_PATH . '/app/core/Auth.php';
require_once BASE_PATH . '/app/core/helpers.php';

// Bootstrap: ensure DB exists schema? no, handled by script. But we can fail gracefully.
try {
    Database::connection();
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Error de conexión</h1><p>No se pudo conectar a la base de datos. Verifica la configuración en app/config/config.php y que la base de datos exista.</p>';
    exit;
}

$router = new Router();

// Public pages
$router->get('/', 'PageController', 'home');
$router->get('/quien-soy', 'PageController', 'about');
$router->get('/libros', 'PageController', 'books');
$router->get('/material-gratis', 'PageController', 'materials');
$router->get('/conferencias', 'PageController', 'conferences');

// Blog
$router->get('/blog', 'BlogController', 'index');
$router->get('/blog/{slug}', 'BlogController', 'show'); // handled via query fallback
$router->post('/blog/comentar', 'BlogController', 'comment');
$router->post('/blog/comentario/actualizar', 'BlogController', 'updateComment');
$router->post('/blog/comentario/eliminar', 'BlogController', 'deleteComment');
$router->post('/blog/like', 'BlogController', 'toggleLike');
$router->post('/blog/guardar', 'BlogController', 'toggleSave');

// Auth
$router->get('/login', 'AuthController', 'showLogin');
$router->post('/login', 'AuthController', 'login');
$router->get('/registro', 'AuthController', 'showRegister');
$router->post('/registro', 'AuthController', 'register');
$router->post('/logout', 'AuthController', 'logout');
$router->get('/auth/google', 'AuthController', 'googleRedirect');
$router->get('/perfil', 'ProfileController', 'show');
$router->post('/perfil', 'ProfileController', 'update');
$router->post('/perfil/password', 'ProfileController', 'updatePassword');

// Admin
$router->get('/admin', 'AdminController', 'dashboard');
$router->get('/admin/comentarios', 'AdminController', 'comments');
$router->get('/admin/spam', 'AdminController', 'spam');
$router->post('/admin/comentarios/estado', 'AdminController', 'updateCommentStatus');
$router->post('/admin/comentarios/eliminar', 'AdminController', 'deleteComment');

$router->get('/admin/posts', 'AdminPostController', 'index');
$router->get('/admin/posts/crear', 'AdminPostController', 'create');
$router->post('/admin/posts/guardar', 'AdminPostController', 'store');
$router->get('/admin/posts/editar', 'AdminPostController', 'edit');
$router->post('/admin/posts/actualizar', 'AdminPostController', 'update');
$router->post('/admin/posts/eliminar', 'AdminPostController', 'delete');

$router->get('/admin/libros', 'AdminBookController', 'index');
$router->post('/admin/libros/guardar', 'AdminBookController', 'store');
$router->post('/admin/libros/actualizar', 'AdminBookController', 'update');
$router->post('/admin/libros/eliminar', 'AdminBookController', 'delete');

$router->get('/admin/conferencias', 'AdminConferenceController', 'index');
$router->post('/admin/conferencias/guardar', 'AdminConferenceController', 'store');
$router->post('/admin/conferencias/actualizar', 'AdminConferenceController', 'update');
$router->post('/admin/conferencias/eliminar', 'AdminConferenceController', 'delete');

$router->get('/admin/materiales', 'AdminMaterialController', 'index');
$router->post('/admin/materiales/guardar', 'AdminMaterialController', 'store');
$router->post('/admin/materiales/actualizar', 'AdminMaterialController', 'update');
$router->post('/admin/materiales/eliminar', 'AdminMaterialController', 'delete');

$router->get('/admin/quien-soy', 'AdminAboutController', 'index');
$router->post('/admin/quien-soy/guardar', 'AdminAboutController', 'saveProfile');
$router->post('/admin/quien-soy/timeline/guardar', 'AdminAboutController', 'storeTimeline');
$router->post('/admin/quien-soy/timeline/actualizar', 'AdminAboutController', 'updateTimeline');
$router->post('/admin/quien-soy/timeline/eliminar', 'AdminAboutController', 'deleteTimeline');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$router->dispatch($method, $uri);
