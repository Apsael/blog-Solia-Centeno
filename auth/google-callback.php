<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config/config.php';
$autoload = __DIR__ . '/../vendor/autoload.php';
if (is_file($autoload)) { require_once $autoload; }
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/helpers.php';
require_once __DIR__ . '/../app/models/User.php';

spl_autoload_register(function (string $class): void {
    $paths = [
        BASE_PATH . '/app/core/' . $class . '.php',
        BASE_PATH . '/app/controllers/' . $class . '.php',
        BASE_PATH . '/app/models/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (is_file($path)) { require_once $path; return; }
    }
});

// Handle Google OAuth callback
$state = (string)($_GET['state'] ?? '');
$code = (string)($_GET['code'] ?? '');
$error = (string)($_GET['error'] ?? '');

if ($error !== '') {
    Session::flash('error', 'No se pudo completar el inicio de sesión con Google.');
    header('Location: ' . APP_URL . '/login');
    exit;
}

$storedState = Session::get('google_oauth_state');
Session::forget('google_oauth_state');

if (!$code || !$state || !is_string($storedState) || !hash_equals($storedState, $state)) {
    Session::flash('error', 'La validación de seguridad de Google falló. Intenta nuevamente.');
    header('Location: ' . APP_URL . '/login');
    exit;
}

$profile = google_fetch_profile_from_code($code);
if (!$profile || empty($profile['email'])) {
    Session::flash('error', 'No se pudo obtener tu perfil de Google. Intenta nuevamente.');
    header('Location: ' . APP_URL . '/login');
    exit;
}

$googleId = (string)($profile['sub'] ?? '');
$email = mb_strtolower(trim((string)$profile['email']));
$name = trim((string)($profile['name'] ?? 'Usuario Google'));
$avatar = trim((string)($profile['picture'] ?? ''));

if ($googleId === '' || $email === '') {
    Session::flash('error', 'Los datos recibidos de Google son incompletos.');
    header('Location: ' . APP_URL . '/login');
    exit;
}

try {
    $user = User::findByGoogleId($googleId);
    if (!$user) {
        $user = User::findByEmail($email);
        if ($user) {
            // Link existing account to google id
            User::attachGoogleId((int)$user['id'], $googleId);
            $user = User::findById((int)$user['id']);
        } else {
            // Create new user
            $newId = User::create([
                'name' => $name !== '' ? $name : 'Usuario',
                'email' => $email,
                'password_hash' => null,
                'role' => 'user',
                'avatar' => $avatar ?: null,
                'google_id' => $googleId,
            ]);
            $user = User::findById($newId);
        }
    }

    if (!$user) {
        Session::flash('error', 'No se pudo crear o localizar tu cuenta.');
        header('Location: ' . APP_URL . '/login');
        exit;
    }

    Auth::login($user);
    Session::flash('success', 'Bienvenida, ' . $user['name'] . '.');
    header('Location: ' . APP_URL . (Auth::isAdmin() ? '/admin' : '/'));
    exit;
} catch (Throwable $e) {
    Session::flash('error', 'Ocurrió un error al iniciar sesión con Google.');
    header('Location: ' . APP_URL . '/login');
    exit;
}
