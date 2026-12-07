<?php /** @var string $googleAuthUrl */ ?>
<section class="section auth-section">
    <div class="container auth-grid">
        <div class="auth-side reveal">
            <span class="eyebrow">Únete a la comunidad</span>
            <h1 class="section-title">Crea tu cuenta</h1>
            <p class="section-lead">Guarda publicaciones, comenta en el blog y forma parte de este espacio de crecimiento personal.</p>
            <ul class="auth-benefits">
                <li><i class="fa-solid fa-check"></i> Comenta las publicaciones del blog</li>
                <li><i class="fa-solid fa-check"></i> Guarda tus reflexiones favoritas</li>
                <li><i class="fa-solid fa-check"></i> Gestiona tu perfil personal</li>
            </ul>
        </div>
        <div class="auth-card reveal delay-1">
            <h2 class="auth-card-title">Crear cuenta</h2>
            <p class="auth-card-sub">Regístrate con Google o con tu correo electrónico.</p>

            <a class="btn btn-google" href="<?= e($googleAuthUrl) ?>">
                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="" width="18" height="18">
                Registrarme con Google
            </a>

            <div class="auth-divider"><span>o con tu correo</span></div>

            <form action="<?= e(url('/registro')) ?>" method="post" class="form-stack">
                <?= Csrf::field() ?>
                <div class="form-group">
                    <label class="form-label" for="reg-name">Nombre completo</label>
                    <input class="form-control" type="text" id="reg-name" name="name" value="<?= e(old('name')) ?>" required minlength="3" autocomplete="name" placeholder="Tu nombre">
                </div>
                <div class="form-group">
                    <label class="form-label" for="reg-email">Correo electrónico</label>
                    <input class="form-control" type="email" id="reg-email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email" placeholder="tu@correo.com">
                </div>
                <div class="form-group">
                    <label class="form-label" for="reg-password">Contraseña</label>
                    <input class="form-control" type="password" id="reg-password" name="password" required minlength="8" autocomplete="new-password" placeholder="Mínimo 8 caracteres">
                </div>
                <div class="form-group">
                    <label class="form-label" for="reg-password-confirm">Confirmar contraseña</label>
                    <input class="form-control" type="password" id="reg-password-confirm" name="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Repite tu contraseña">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Crear mi cuenta</button>
            </form>

            <p class="auth-alt">¿Ya tienes cuenta? <a href="<?= e(url('/login')) ?>">Inicia sesión</a></p>
        </div>
    </div>
</section>
