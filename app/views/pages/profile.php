<?php
/** @var array $profile */
/** @var array $savedPosts */
$avatar = $profile['avatar'] ?? null;
?>
<section class="page-hero page-hero-sm">
    <div class="container page-hero-inner">
        <span class="eyebrow">Mi cuenta</span>
        <h1 class="page-hero-title">Mi perfil</h1>
        <p class="page-hero-lead">Actualiza tu información personal y revisa tus publicaciones guardadas.</p>
    </div>
</section>

<section class="section">
    <div class="container profile-grid">
        <div class="profile-main reveal">
            <div class="panel-card">
                <div class="panel-card-header">
                    <h2 class="panel-card-title">Información personal</h2>
                </div>
                <form action="<?= e(url('/perfil')) ?>" method="post" enctype="multipart/form-data" class="form-stack">
                    <?= Csrf::field() ?>
                    <div class="profile-avatar-row">
                        <div class="profile-avatar-preview">
                            <?php if (!empty($avatar)): ?>
                                <img src="<?= e(upload_url($avatar)) ?>" alt="Avatar">
                            <?php else: ?>
                                <span class="avatar-fallback avatar-fallback-lg"><?= e(mb_strtoupper(mb_substr((string)$profile['name'],0,1))) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="profile-avatar-fields">
                            <label class="form-label" for="avatar">Foto de perfil</label>
                            <input class="form-control" type="file" id="avatar" name="avatar" accept="image/png,image/jpeg,image/webp,image/gif">
                            <p class="form-hint">JPG, PNG, WEBP o GIF. Máximo 3 MB.</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="profile-name">Nombre completo</label>
                        <input class="form-control" type="text" id="profile-name" name="name" value="<?= e($profile['name']) ?>" required minlength="3">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="profile-email">Correo electrónico</label>
                        <input class="form-control" type="email" id="profile-email" value="<?= e($profile['email']) ?>" disabled>
                        <p class="form-hint">El correo no se puede modificar.</p>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="profile-bio">Sobre mí (opcional)</label>
                        <textarea class="form-control" id="profile-bio" name="bio" rows="3" maxlength="500" placeholder="Una breve descripción..."><?= e($profile['bio'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                </form>
            </div>

            <div class="panel-card">
                <div class="panel-card-header">
                    <h2 class="panel-card-title">Cambiar contraseña</h2>
                </div>
                <form action="<?= e(url('/perfil/password')) ?>" method="post" class="form-stack">
                    <?= Csrf::field() ?>
                    <?php if (!empty($profile['password_hash'])): ?>
                        <div class="form-group">
                            <label class="form-label" for="current-password">Contraseña actual</label>
                            <input class="form-control" type="password" id="current-password" name="current_password" autocomplete="current-password">
                        </div>
                    <?php else: ?>
                        <p class="form-hint">Tu cuenta fue creada con Google. Puedes definir una contraseña para también ingresar con correo.</p>
                    <?php endif; ?>
                    <div class="form-group">
                        <label class="form-label" for="new-password">Nueva contraseña</label>
                        <input class="form-control" type="password" id="new-password" name="new_password" required minlength="8" autocomplete="new-password">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="new-password-confirm">Confirmar nueva contraseña</label>
                        <input class="form-control" type="password" id="new-password-confirm" name="new_password_confirmation" required minlength="8" autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-outline">Actualizar contraseña</button>
                </form>
            </div>
        </div>

        <div class="profile-side reveal delay-1">
            <div class="panel-card">
                <div class="panel-card-header">
                    <h2 class="panel-card-title">Publicaciones guardadas</h2>
                    <span class="count-badge"><?= count($savedPosts) ?></span>
                </div>
                <?php if (empty($savedPosts)): ?>
                    <p class="empty-muted">Aún no has guardado publicaciones. Explora el <a href="<?= e(url('/blog')) ?>">blog</a> y guarda tus favoritas.</p>
                <?php else: ?>
                    <div class="saved-list">
                        <?php foreach ($savedPosts as $sp): ?>
                            <a class="saved-item" href="<?= e(url('/blog/' . $sp['slug'])) ?>">
                                <div class="saved-item-thumb">
                                    <?php if (!empty($sp['cover_image'])): ?>
                                        <img src="<?= e(upload_url($sp['cover_image'])) ?>" alt="">
                                    <?php else: ?>
                                        <span class="saved-thumb-fallback"><i class="fa-solid fa-feather"></i></span>
                                    <?php endif; ?>
                                </div>
                                <div class="saved-item-body">
                                    <span class="saved-item-title"><?= e($sp['title']) ?></span>
                                    <span class="saved-item-meta"><?= e(format_date_short($sp['published_at'] ?? $sp['created_at'])) ?></span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
