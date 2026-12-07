<?php
/** @var string $content */
/** @var string|null $pageTitle */
/** @var string|null $pageDescription */
$siteTitle = $pageTitle ? $pageTitle . ' | ' . APP_NAME : APP_NAME . ' | Autoconocimiento y propósito de vida';
$siteDescription = $pageDescription ?? 'Sitio oficial de Solia Centeno. Autoconocimiento, espiritualidad, libros y conferencias.';
$ogImage = $pageOgImage ?? asset('img/logo-solia.png');
$canonical = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '/');
$currentUser = Auth::user();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($siteTitle) ?></title>
    <meta name="description" content="<?= e($siteDescription) ?>">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($siteTitle) ?>">
    <meta property="og:description" content="<?= e($siteDescription) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta name="theme-color" content="#7A00DF">
    <link rel="icon" type="image/png" href="<?= e(asset('img/icon.png')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="<?= e(asset('css/styles.css')) ?>">
</head>
<body>
    <a class="skip-link" href="#contenido">Saltar al contenido</a>
    <header class="site-header" id="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="<?= e(url('/')) ?>" aria-label="Inicio Solia Centeno">
                <img src="<?= e(asset('img/logo-solia.png')) ?>" alt="Logo Solia Centeno" class="brand-logo">
                <span class="brand-name">Solia Centeno</span>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="mainNav">
                <span></span><span></span><span></span>
            </button>
            <nav class="main-nav" id="mainNav">
                <a class="nav-link <?= nav_active('/') ?>" href="<?= e(url('/')) ?>">Inicio</a>
                <a class="nav-link <?= nav_active('/quien-soy') ?>" href="<?= e(url('/quien-soy')) ?>">Quién soy</a>
                <a class="nav-link <?= nav_active('/libros') ?>" href="<?= e(url('/libros')) ?>">Libros</a>
                <a class="nav-link <?= nav_active('/material-gratis') ?>" href="<?= e(url('/material-gratis')) ?>">Material gratis</a>
                <a class="nav-link <?= nav_active('/conferencias') ?>" href="<?= e(url('/conferencias')) ?>">Conferencias</a>
                <a class="nav-link <?= nav_active('/blog') ?>" href="<?= e(url('/blog')) ?>">Blog</a>
            </nav>
            <div class="nav-actions">
                <?php if ($currentUser): ?>
                    <div class="user-menu">
                        <button class="user-menu-trigger" id="userMenuTrigger" aria-haspopup="true" aria-expanded="false">
                            <span class="avatar-chip">
                                <?php if (!empty($currentUser['avatar'])): ?>
                                    <img src="<?= e(upload_url($currentUser['avatar'])) ?>" alt="Avatar">
                                <?php else: ?>
                                    <span class="avatar-fallback"><?= e(mb_strtoupper(mb_substr($currentUser['name'],0,1))) ?></span>
                                <?php endif; ?>
                            </span>
                            <span class="user-menu-name"><?= e(strtok($currentUser['name'], ' ')) ?></span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="user-menu-dropdown" id="userMenuDropdown">
                            <a href="<?= e(url('/perfil')) ?>"><i class="fa-regular fa-user"></i> Mi perfil</a>
                            <?php if (Auth::isAdmin()): ?>
                                <a href="<?= e(url('/admin')) ?>"><i class="fa-solid fa-gauge-high"></i> Panel admin</a>
                            <?php endif; ?>
                            <form action="<?= e(url('/logout')) ?>" method="post" class="logout-form">
                                <?= Csrf::field() ?>
                                <button type="submit" class="menu-logout"><i class="fa-solid fa-arrow-right-from-bracket"></i> Cerrar sesión</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <a class="btn btn-ghost btn-sm" href="<?= e(url('/login')) ?>">Ingresar</a>
                    <a class="btn btn-primary btn-sm" href="<?= e(url('/registro')) ?>">Crear cuenta</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main id="contenido">
        <?php if (!empty($flashSuccess)): ?>
            <div class="container flash-wrap"><div class="flash flash-success"><i class="fa-solid fa-circle-check"></i><span><?= e($flashSuccess) ?></span></div></div>
        <?php endif; ?>
        <?php if (!empty($flashError)): ?>
            <div class="container flash-wrap"><div class="flash flash-error"><i class="fa-solid fa-circle-exclamation"></i><span><?= e($flashError) ?></span></div></div>
        <?php endif; ?>
        <?php if (!empty($flashInfo)): ?>
            <div class="container flash-wrap"><div class="flash flash-info"><i class="fa-solid fa-circle-info"></i><span><?= e($flashInfo) ?></span></div></div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="site-footer">
        <div class="footer-glow"></div>
        <div class="container footer-grid">
            <div class="footer-brand">
                <img src="<?= e(asset('img/logo-solia.png')) ?>" alt="Solia Centeno" class="footer-logo">
                <p class="footer-tagline">Autoconocimiento, espiritualidad y propósito de vida.</p>
                <p class="footer-text">Un espacio para sanar, crecer y transformar la historia personal en inspiración para otros.</p>
                <div class="social-links">
                    <a href="https://www.amazon.com/-/es/Solia-Ma-Centeno-Baglivo/dp/1720002762" target="_blank" rel="noopener" aria-label="Amazon" title="Amazon"><i class="fa-brands fa-amazon"></i></a>
                    <a href="https://www.facebook.com/SoliaMa.CentenoDeBaglivo" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/solia_centeno_de_baglivo/" target="_blank" rel="noopener" aria-label="Instagram" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.youtube.com/channel/UC5hSXmsReO_AgHeiKYKrYBw" target="_blank" rel="noopener" aria-label="YouTube" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    <a href="https://www.tiktok.com/@soliacentenodebaglivo" target="_blank" rel="noopener" aria-label="TikTok" title="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                    <a href="https://x.com/solia_ma" target="_blank" rel="noopener" aria-label="X" title="X"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="https://wa.link/iamobc" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4 class="footer-title">Navegación</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('/')) ?>">Inicio</a></li>
                    <li><a href="<?= e(url('/quien-soy')) ?>">Quién soy</a></li>
                    <li><a href="<?= e(url('/libros')) ?>">Mis libros</a></li>
                    <li><a href="<?= e(url('/material-gratis')) ?>">Material gratis</a></li>
                    <li><a href="<?= e(url('/conferencias')) ?>">Conferencias</a></li>
                    <li><a href="<?= e(url('/blog')) ?>">Blog</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4 class="footer-title">Comunidad</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('/registro')) ?>">Crear cuenta</a></li>
                    <li><a href="<?= e(url('/login')) ?>">Iniciar sesión</a></li>
                    <li><a href="https://www.youtube.com/channel/UC5hSXmsReO_AgHeiKYKrYBw" target="_blank" rel="noopener">Canal de YouTube</a></li>
                    <li><a href="https://wa.link/iamobc" target="_blank" rel="noopener">Contacto por WhatsApp</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4 class="footer-title">Mensaje</h4>
                <p class="footer-quote">"La mayor satisfacción del ser humano es hacer cosas que amamos hacer. El amor es la fuente más poderosa de energía."</p>
                <span class="footer-quote-author">Solia Centeno</span>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>&copy; <?= date('Y') ?> Solia Centeno. Todos los derechos reservados.</p>
            <p class="footer-made">Hecho con dedicación para una comunidad consciente.</p>
        </div>
    </footer>

    <a class="whatsapp-float" href="https://wa.link/iamobc" target="_blank" rel="noopener" aria-label="Escribir por WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
        <span class="whatsapp-tooltip">Escríbeme</span>
    </a>

    <script>
        window.APP = {
            baseUrl: <?= json_encode(APP_URL) ?>,
            csrf: <?= json_encode(Csrf::token()) ?>,
            isAuth: <?= json_encode(Auth::check()) ?>,
            loginUrl: <?= json_encode(url('/login')) ?>
        };
    </script>
    <script src="<?= e(asset('js/main.js')) ?>?v=20260406-2"></script>
</body>
</html>

