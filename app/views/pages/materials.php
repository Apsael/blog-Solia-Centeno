<?php
/** @var array $materials */
?>
<section class="page-hero">
    <div class="container page-hero-inner">
        <span class="eyebrow">Recursos</span>
        <h1 class="page-hero-title">Material gratis</h1>
        <p class="page-hero-lead">Conferencias, conversatorios y recursos para seguir aprendiendo y creciendo desde cualquier lugar.</p>
        <a class="btn btn-primary" href="https://www.youtube.com/channel/UC5hSXmsReO_AgHeiKYKrYBw" target="_blank" rel="noopener" style="margin-top:20px;">
            <i class="fa-brands fa-youtube"></i> Suscribirme al canal
        </a>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="materials-grid">
            <?php foreach ($materials as $item): ?>
                <?php
                    $thumb = $item['cover_image'] ? upload_url($item['cover_image']) : null;
                    $url = (string)$item['resource_url'];
                    // try to get youtube thumb
                    if (!$thumb && preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_-]{6,})~', $url, $m)) {
                        $thumb = 'https://img.youtube.com/vi/' . $m[1] . '/hqdefault.jpg';
                    }
                ?>
                <article class="material-card reveal">
                    <a class="material-card-media" href="<?= e($url) ?>" target="_blank" rel="noopener">
                        <?php if ($thumb): ?>
                            <img src="<?= e($thumb) ?>" alt="<?= e($item['title']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="material-card-placeholder"><i class="fa-solid fa-play"></i></div>
                        <?php endif; ?>
                        <span class="material-play"><i class="fa-solid fa-play"></i></span>
                    </a>
                    <div class="material-card-body">
                        <span class="card-tag"><?= e($item['material_type'] ?: 'Video') ?></span>
                        <h3 class="material-card-title"><a href="<?= e($url) ?>" target="_blank" rel="noopener"><?= e($item['title']) ?></a></h3>
                        <?php if (!empty($item['description'])): ?>
                            <p class="material-card-text"><?= e(str_limit((string)$item['description'], 130)) ?></p>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php if (empty($materials)): ?>
            <div class="empty-state"><p>Pronto se compartirán nuevos recursos gratuitos.</p></div>
        <?php endif; ?>
    </div>
</section>
