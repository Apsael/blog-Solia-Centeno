<?php
declare(strict_types=1);

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) $this->redirect('/');
        $this->view('auth/login', [
            'pageTitle' => 'Iniciar sesión',
            'pageDescription' => 'Accede a tu cuenta en el sitio de Solia Centeno.',
            'googleAuthUrl' => google_auth_url(),
        ]);
    }

    public function login(): void
    {
        if (!is_post()) $this->redirect('/login');
        require_csrf();
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        store_old(['email' => $email]);

        if ($email === '' || $password === '') {
            Session::flash('error', 'Completa tu correo y contraseña.');
            $this->redirect('/login');
        }
        $user = User::findByEmail($email);
        if (!$user || empty($user['password_hash']) || !password_verify($password, (string)$user['password_hash'])) {
            Session::flash('error', 'Credenciales inválidas. Verifica tus datos.');
            $this->redirect('/login');
        }

        Auth::login($user);
        clear_old();
        Session::flash('success', 'Bienvenida, ' . $user['name'] . '.');
        $this->redirect(Auth::isAdmin() ? '/admin' : '/');
    }

    public function showRegister(): void
    {
        if (Auth::check()) $this->redirect('/');
        $this->view('auth/register', [
            'pageTitle' => 'Crear cuenta',
            'pageDescription' => 'Crea tu cuenta para comentar y guardar publicaciones.',
            'googleAuthUrl' => google_auth_url(),
        ]);
    }

    public function register(): void
    {
        if (!is_post()) $this->redirect('/registro');
        require_csrf();
        $name = trim((string)($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        $passwordConfirm = (string)($_POST['password_confirmation'] ?? '');
        store_old(['name' => $name, 'email' => $email]);

        $errors = [];
        if (mb_strlen($name) < 3) $errors[] = 'El nombre debe tener al menos 3 caracteres.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Ingresa un correo electrónico válido.';
        if (mb_strlen($password) < 8) $errors[] = 'La contraseña debe tener al menos 8 caracteres.';
        if ($password !== $passwordConfirm) $errors[] = 'Las contraseñas no coinciden.';
        if (User::findByEmail($email)) $errors[] = 'Ya existe una cuenta con ese correo.';

        if ($errors) {
            Session::flash('error', implode(' ', $errors));
            $this->redirect('/registro');
        }

        $id = User::create([
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'user',
        ]);
        $user = User::findById($id);
        if ($user) Auth::login($user);
        clear_old();
        Session::flash('success', 'Tu cuenta fue creada con éxito.');
        $this->redirect('/');
    }

    public function logout(): void
    {
        if (!is_post()) $this->redirect('/');
        require_csrf();
        Auth::logout();
        session_start();
        Session::flash('success', 'Sesión cerrada correctamente.');
        $this->redirect('/');
    }

    public function googleRedirect(): void
    {
        $this->redirect(google_auth_url());
    }
}
