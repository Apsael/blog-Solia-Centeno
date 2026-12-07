<?php
/** @var array $posts */
/** @var array $pagination */
/** @var array $categories */
/** @var string|null $activeCategory */
?>
<section class="page-hero">
    <div class="container page-hero-inner">
        <span class="eyebrow">Reflexiones</span>
        <h1 class="page-hero-title">Blog</h1>
        <p class="page-hero-lead">Ideas, aprendizajes y experiencias para acompañarte en tu proceso de autoconocimiento y crecimiento personal.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="blog-toolbar reveal">
            <div class="blog-filters">
                <a class="filter-pill <?= empty($activeCategory) ? 'is-active' : '' ?>" href="<?= e(url('/blog')) ?>">Todas</a>
                <?php foreach ($categories as $cat): ?>
                    <a class="filter-pill <?= $activeCategory === $cat ? 'is-active' : '' ?>" href="<?= e(url('/blog?categoria=' . urlencode($cat))) ?>"><?= e($cat) ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="blog-grid">
            <?php foreach ($posts as $post): ?>
                <article class="post-card reveal">
                    <a class="post-card-media" href="<?= e(url('/blog/' . $post['slug'])) ?>">
                        <?php if (!empty($post['cover_image'])): ?>
                            <img src="<?= e(upload_url($post['cover_image'])) ?>" alt="<?= e($post['title']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="post-card-placeholder"><i class="fa-solid fa-feather-pointed"></i></div>
                        <?php endif; ?>
                    </a>
                    <div class="post-card-body">
                        <div class="post-meta">
                            <span class="post-category"><?= e($post['category'] ?: 'Blog') ?></span>
                            <span class="post-date"><?= e(format_date_short($post['published_at'] ?? $post['created_at'])) ?></span>
                        </div>
                        <h2 class="post-card-title"><a href="<?= e(url('/blog/' . $post['slug'])) ?>"><?= e($post['title']) ?></a></h2>
                        <p class="post-card-excerpt"><?= e($post['excerpt'] ?: excerpt((string)$post['content'], 150)) ?></p>
                        <div class="post-card-footer">
                            <span class="post-stat"><i class="fa-regular fa-heart"></i> <?= (int)$post['likes_count'] ?></span>
                            <span class="post-stat"><i class="fa-regular fa-comment"></i> <?= (int)$post['comments_count'] ?></span>
                            <a class="post-read-more" href="<?= e(url('/blog/' . $post['slug'])) ?>">Leer</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if (empty($posts)): ?>
            <div class="empty-state">
                <p>No hay publicaciones disponibles por el momento.</p>
            </div>
        <?php endif; ?>

        <?php if (($pagination['pages'] ?? 1) > 1): ?>
            <nav class="pagination reveal" aria-label="Paginación">
                <?php $base = '/blog' . (!empty($activeCategory) ? '?categoria=' . urlencode($activeCategory) . '&' : '?'); ?>
                <?php if ($pagination['page'] > 1): ?>
                    <a class="page-link" href="<?= e(url($base . 'page=' . ($pagination['page'] - 1))) ?>"><i class="fa-solid fa-arrow-left"></i> Anterior</a>
                <?php endif; ?>
                <span class="page-info">Página <?= (int)$pagination['page'] ?> de <?= (int)$pagination['pages'] ?></span>
                <?php if ($pagination['page'] < $pagination['pages']): ?>
                    <a class="page-link" href="<?= e(url($base . 'page=' . ($pagination['page'] + 1))) ?>">Siguiente <i class="fa-solid fa-arrow-right"></i></a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>
</section>
