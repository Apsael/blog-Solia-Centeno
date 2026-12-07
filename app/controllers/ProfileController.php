<?php
declare(strict_types=1);

final class ProfileController extends Controller
{
    public function show(): void
    {
        require_auth();
        Auth::refresh();
        $user = Auth::user();
        $full = User::findById((int)$user['id']);
        $saved = SavedPost::forUser((int)$user['id']);
        $this->view('pages/profile', [
            'pageTitle' => 'Mi perfil',
            'pageDescription' => 'Gestiona tu perfil y tus publicaciones guardadas.',
            'profile' => $full,
            'savedPosts' => $saved,
        ]);
    }

    public function update(): void
    {
        if (!is_post()) $this->redirect('/perfil');
        require_csrf();
        require_auth();

        $user = Auth::user();
        $full = User::findById((int)$user['id']);
        if (!$full) { Auth::logout(); $this->redirect('/login'); }

        $name = trim((string)($_POST['name'] ?? ''));
        $bio = trim((string)($_POST['bio'] ?? ''));
        if (mb_strlen($name) < 3) {
            Session::flash('error', 'El nombre debe tener al menos 3 caracteres.');
            $this->redirect('/perfil');
        }
        $avatarPath = $full['avatar'] ?? null;
        $upload = upload_image($_FILES['avatar'] ?? [], 'avatars', 3_000_000);
        if ($upload['error']) {
            Session::flash('error', $upload['error']);
            $this->redirect('/perfil');
        }
        if ($upload['path']) {
            if (!empty($avatarPath) && !str_starts_with((string)$avatarPath, 'http')) {
                delete_upload((string)$avatarPath);
            }
            $avatarPath = $upload['path'];
        }

        User::updateProfile((int)$user['id'], ['name' => $name, 'bio' => $bio, 'avatar' => $avatarPath]);
        Auth::refresh();
        Session::flash('success', 'Perfil actualizado correctamente.');
        $this->redirect('/perfil');
    }

    public function updatePassword(): void
    {
        if (!is_post()) $this->redirect('/perfil');
        require_csrf();
        require_auth();
        $user = Auth::user();
        $full = User::findById((int)$user['id']);
        if (!$full) { $this->redirect('/login'); }

        $current = (string)($_POST['current_password'] ?? '');
        $new = (string)($_POST['new_password'] ?? '');
        $confirm = (string)($_POST['new_password_confirmation'] ?? '');

        if (!empty($full['password_hash'])) {
            if (!password_verify($current, (string)$full['password_hash'])) {
                Session::flash('error', 'La contraseña actual no es correcta.');
                $this->redirect('/perfil');
            }
        }
        if (mb_strlen($new) < 8) {
            Session::flash('error', 'La nueva contraseña debe tener al menos 8 caracteres.');
            $this->redirect('/perfil');
        }
        if ($new !== $confirm) {
            Session::flash('error', 'La confirmación de contraseña no coincide.');
            $this->redirect('/perfil');
        }
        User::updatePassword((int)$user['id'], password_hash($new, PASSWORD_DEFAULT));
        Session::flash('success', 'Contraseña actualizada correctamente.');
        $this->redirect('/perfil');
    }
}
