<?php
/** @var string $content */
/** @var string|null $pageTitle */
$currentUser = Auth::user();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(($pageTitle ?? 'Panel') . ' | Admin | ' . APP_NAME) ?></title>
    <link rel="icon" type="image/png" href="<?= e(asset('img/icon.png')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="<?= e(asset('css/styles.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="admin-sidebar-top">
                <a class="admin-brand" href="<?= e(url('/admin')) ?>">
                    <img src="<?= e(asset('img/logo-solia.png')) ?>" alt="Logo" class="admin-brand-logo">
                    <div>
                        <span class="admin-brand-name">Solia Centeno</span>
                        <span class="admin-brand-sub">Panel de gestión</span>
                    </div>
                </a>
            </div>
            <nav class="admin-nav">
                <a class="admin-nav-link <?= nav_active('/admin') === 'is-active' && current_path() === '/admin' ? 'is-active' : '' ?>" href="<?= e(url('/admin')) ?>"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a>
                <a class="admin-nav-link <?= nav_active('/admin/posts') ?>" href="<?= e(url('/admin/posts')) ?>"><i class="fa-solid fa-pen-to-square"></i><span>Publicaciones</span></a>
                <a class="admin-nav-link <?= nav_active('/admin/libros') ?>" href="<?= e(url('/admin/libros')) ?>"><i class="fa-solid fa-book"></i><span>Libros</span></a>
                <a class="admin-nav-link <?= nav_active('/admin/conferencias') ?>" href="<?= e(url('/admin/conferencias')) ?>"><i class="fa-solid fa-microphone-lines"></i><span>Conferencias</span></a>
                <a class="admin-nav-link <?= nav_active('/admin/materiales') ?>" href="<?= e(url('/admin/materiales')) ?>"><i class="fa-solid fa-gift"></i><span>Material gratis</span></a>
                <a class="admin-nav-link <?= nav_active('/admin/quien-soy') ?>" href="<?= e(url('/admin/quien-soy')) ?>"><i class="fa-regular fa-id-card"></i><span>Quién soy</span></a>
                <div class="admin-nav-divider"></div>
                <a class="admin-nav-link <?= nav_active('/admin/comentarios') ?>" href="<?= e(url('/admin/comentarios')) ?>"><i class="fa-regular fa-comments"></i><span>Comentarios</span></a>
                <a class="admin-nav-link <?= nav_active('/admin/spam') ?>" href="<?= e(url('/admin/spam')) ?>"><i class="fa-solid fa-shield-halved"></i><span>Spam</span></a>
                <div class="admin-nav-divider"></div>
                <a class="admin-nav-link" href="<?= e(url('/')) ?>" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i><span>Ver sitio</span></a>
            </nav>
            <div class="admin-sidebar-bottom">
                <div class="admin-user">
                    <div class="avatar-chip avatar-chip-sm">
                        <?php if (!empty($currentUser['avatar'])): ?>
                            <img src="<?= e(upload_url($currentUser['avatar'])) ?>" alt="Avatar">
                        <?php else: ?>
                            <span class="avatar-fallback"><?= e(mb_strtoupper(mb_substr($currentUser['name'],0,1))) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="admin-user-meta">
                        <span class="admin-user-name"><?= e($currentUser['name']) ?></span>
                        <span class="admin-user-role">Administradora</span>
                    </div>
                </div>
                <form action="<?= e(url('/logout')) ?>" method="post">
                    <?= Csrf::field() ?>
                    <button type="submit" class="admin-logout-btn"><i class="fa-solid fa-arrow-right-from-bracket"></i> Salir</button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <button class="admin-sidebar-toggle" id="adminSidebarToggle" aria-label="Abrir menú">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="admin-topbar-title">
                    <h1><?= e($pageTitle ?? 'Panel') ?></h1>
                </div>
                <div class="admin-topbar-actions">
                    <a class="btn btn-sm btn-outline" href="<?= e(url('/')) ?>" target="_blank"><i class="fa-solid fa-eye"></i> Ver sitio</a>
                </div>
            </header>

            <div class="admin-content">
                <?php if (!empty($flashSuccess)): ?>
                    <div class="flash flash-success"><i class="fa-solid fa-circle-check"></i><span><?= e($flashSuccess) ?></span></div>
                <?php endif; ?>
                <?php if (!empty($flashError)): ?>
                    <div class="flash flash-error"><i class="fa-solid fa-circle-exclamation"></i><span><?= e($flashError) ?></span></div>
                <?php endif; ?>
                <?php if (!empty($flashInfo)): ?>
                    <div class="flash flash-info"><i class="fa-solid fa-circle-info"></i><span><?= e($flashInfo) ?></span></div>
                <?php endif; ?>

                <?= $content ?>
            </div>
        </div>
    </div>
    <script>
        window.APP = { baseUrl: <?= json_encode(APP_URL) ?>, csrf: <?= json_encode(Csrf::token()) ?>, isAuth: true };
    </script>
    <script src="<?= e(asset('js/main.js')) ?>"></script>
</body>
</html>
