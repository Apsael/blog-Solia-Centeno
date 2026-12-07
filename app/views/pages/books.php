<?php
/** @var array $books */
?>
<section class="page-hero">
    <div class="container page-hero-inner">
        <span class="eyebrow">Publicaciones</span>
        <h1 class="page-hero-title">Mis libros</h1>
        <p class="page-hero-lead">Obras escritas desde la experiencia, la consciencia y el deseo de aportar luz a otros caminos.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="books-list">
            <?php foreach ($books as $index => $book): ?>
                <article class="book-feature reveal <?= $index % 2 !== 0 ? 'book-feature-reverse' : '' ?>">
                    <div class="book-feature-media">
                        <div class="book-feature-cover">
                            <img src="<?= e(upload_url($book['cover_image'])) ?>" alt="<?= e($book['title']) ?>" loading="lazy">
                        </div>
                    </div>
                    <div class="book-feature-body">
                        <span class="card-tag"><?= e($book['genre'] ?: 'Libro') ?></span>
                        <h2 class="book-feature-title"><?= e($book['title']) ?></h2>
                        <div class="prose">
                            <p><?= nl2br(e($book['description'])) ?></p>
                        </div>
                        <?php if (!empty($book['format_note'])): ?>
                            <p class="book-format-note"><i class="fa-solid fa-circle-info"></i> <?= e($book['format_note']) ?></p>
                        <?php endif; ?>
                        <div class="book-feature-actions">
                            <?php if (!empty($book['purchase_url'])): ?>
                                <a class="btn btn-primary" href="<?= e($book['purchase_url']) ?>" target="_blank" rel="noopener">
                                    <i class="fa-solid fa-bag-shopping"></i> Comprar ahora
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($book['video_url'])): ?>
                                <a class="btn btn-outline" href="<?= e($book['video_url']) ?>" target="_blank" rel="noopener">
                                    <i class="fa-brands fa-youtube"></i> Ver presentación
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if (empty($books)): ?>
            <div class="empty-state">
                <p>Pronto se publicarán los libros en esta sección.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section section-soft">
    <div class="container narrow-container center-text reveal">
        <span class="eyebrow eyebrow-dark">Más contenido</span>
        <h2 class="section-title">La lectura también puede ser un inicio de sanación</h2>
        <p class="section-lead">Cada libro es una invitación a mirar la vida con mayor consciencia, responsabilidad y amor propio.</p>
        <a class="btn btn-primary" href="https://www.amazon.com/-/es/Solia-Ma-Centeno-Baglivo/dp/1720002762" target="_blank" rel="noopener">Ver en Amazon</a>
    </div>
</section>
