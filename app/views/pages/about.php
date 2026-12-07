<?php
/** @var array $settings */
/** @var array $timeline */
$name = $settings['about_name'] ?? 'Solia María Centeno de Baglivo';
$intro = $settings['about_intro'] ?? 'Bienvenidos. A través de esta página comparto mi proceso de transformación personal y las herramientas que me han acompañado para sanar, crecer y vivir con propósito.';
$bio = $settings['about_bio'] ?? '';
$bio2 = $settings['about_bio_secondary'] ?? '';
$photo = $settings['about_photo'] ?? 'img/Solia-Centeno-Pose-Parada.png';
?>
<section class="page-hero page-hero-about">
    <div class="container page-hero-inner">
        <span class="eyebrow">Mi historia</span>
        <h1 class="page-hero-title">Quién soy</h1>
        <p class="page-hero-lead">Una vida de aprendizajes, resiliencia y propósito puesta al servicio del crecimiento humano.</p>
    </div>
</section>

<section class="section">
    <div class="container about-intro-grid">
        <div class="about-intro-media reveal">
            <div class="about-portrait-frame">
                <img src="<?= e(asset($photo)) ?>" alt="<?= e($name) ?>" class="about-portrait">
                <div class="about-portrait-note">
                    <span>Solia Centeno</span>
                </div>
            </div>
        </div>
        <div class="about-intro-copy reveal delay-1">
            <span class="eyebrow eyebrow-dark">Conóceme</span>
            <h2 class="section-title">Soy <span class="text-accent"><?= e($name) ?></span></h2>
            <p class="lead-text"><?= e($intro) ?></p>
            <div class="prose">
                <?= $bio ?>
            </div>
            <div class="about-highlights">
                <div class="about-highlight"><span class="about-highlight-num">01</span><span>Escritora y conferencista</span></div>
                <div class="about-highlight"><span class="about-highlight-num">02</span><span>Mentora en desarrollo del ser</span></div>
                <div class="about-highlight"><span class="about-highlight-num">03</span><span>Activista por la educación consciente</span></div>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container narrow-container reveal">
        <span class="eyebrow eyebrow-dark">Trayectoria</span>
        <h2 class="section-title">Una vocación construida con experiencia</h2>
        <div class="prose prose-columns">
            <?= $bio2 ?>
        </div>
    </div>
</section>

<section class="section section-timeline">
    <div class="container">
        <div class="section-heading section-heading-center reveal">
            <span class="eyebrow eyebrow-dark">Momentos que marcaron mi vida</span>
            <h2 class="section-title">Mi camino de transformación</h2>
            <p class="section-lead">Cada etapa fue una lección que me llevó a comprender el valor de la vida, la resiliencia y el amor.</p>
        </div>
        <div class="timeline">
            <?php foreach ($timeline as $index => $item): ?>
                <article class="timeline-item reveal <?= $index % 2 === 0 ? '' : 'delay-1' ?>">
                    <div class="timeline-marker">
                        <span class="timeline-year"><?= e($item['year_label']) ?></span>
                        <span class="timeline-dot"></span>
                    </div>
                    <div class="timeline-card">
                        <h3 class="timeline-title"><?= e($item['title']) ?></h3>
                        <p class="timeline-text"><?= nl2br(e($item['description'])) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-cta">
    <div class="container cta-box reveal">
        <div class="cta-copy">
            <span class="eyebrow">Conectemos</span>
            <h2 class="section-title">Mi historia también puede inspirar la tuya</h2>
            <p>Descubre mis libros, conferencias y reflexiones creadas para acompañarte en tu proceso de crecimiento personal.</p>
        </div>
        <div class="cta-actions">
            <a class="btn btn-primary" href="<?= e(url('/libros')) ?>">Ver mis libros</a>
            <a class="btn btn-outline" href="<?= e(url('/blog')) ?>">Ir al blog</a>
        </div>
    </div>
</section>
