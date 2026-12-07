<?php /** @var string $googleAuthUrl */ ?>
<section class="section auth-section">
    <div class="container auth-grid">
        <div class="auth-side reveal">
            <span class="eyebrow">Bienvenida de nuevo</span>
            <h1 class="section-title">Inicia sesión en tu cuenta</h1>
            <p class="section-lead">Accede para comentar en el blog, guardar tus publicaciones favoritas y participar en la comunidad.</p>
            <div class="auth-side-art">
                <img src="<?= e(asset('img/Solia-Centeno-Pose-Parada.png')) ?>" alt="Solia Centeno" loading="lazy">
            </div>
        </div>
        <div class="auth-card reveal delay-1">
            <h2 class="auth-card-title">Ingresar</h2>
            <p class="auth-card-sub">Usa tu correo y contraseña o continúa con Google.</p>

            <a class="btn btn-google" href="<?= e($googleAuthUrl) ?>">
                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="" width="18" height="18">
                Continuar con Google
            </a>

            <div class="auth-divider"><span>o con tu correo</span></div>

            <form action="<?= e(url('/login')) ?>" method="post" class="form-stack">
                <?= Csrf::field() ?>
                <div class="form-group">
                    <label class="form-label" for="login-email">Correo electrónico</label>
                    <input class="form-control" type="email" id="login-email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email" placeholder="tu@correo.com">
                </div>
                <div class="form-group">
                    <label class="form-label" for="login-password">Contraseña</label>
                    <input class="form-control" type="password" id="login-password" name="password" required autocomplete="current-password" placeholder="Tu contraseña">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Iniciar sesión</button>
            </form>

            <p class="auth-alt">¿No tienes cuenta? <a href="<?= e(url('/registro')) ?>">Regístrate aquí</a></p>
        </div>
    </div>
</section>
