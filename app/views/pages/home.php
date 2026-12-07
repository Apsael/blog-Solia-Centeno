<?php
/** @var array $latestPosts */
/** @var array $books */
/** @var array $settings */
$heroTitle = $settings['home_hero_title'] ?? 'Transforma tu educación, sana tu historia y descubre tu propósito de vida.';
$heroSubtitle = $settings['home_hero_subtitle'] ?? 'Un espacio de autoconocimiento, espiritualidad y crecimiento personal para reconciliarte con tu historia y vivir con propósito.';
$homeIntro = $settings['home_intro'] ?? 'Bienvenidos. En este espacio comparto mi proceso de transformación personal y las herramientas que me han acompañado para encontrar equilibrio, sanar heridas y descubrir la bendición de vivir con propósito.';
?>
<section class="hero hero-home">
    <div class="hero-bg-shape hero-bg-shape-a"></div>
    <div class="hero-bg-shape hero-bg-shape-b"></div>
    <div class="container hero-grid">
        <div class="hero-copy reveal">
            <span class="eyebrow">Autoconocimiento · Espiritualidad · Propósito</span>
            <h1 class="hero-title"><?= e($heroTitle) ?></h1>
            <p class="hero-lead"><?= e($heroSubtitle) ?></p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="<?= e(url('/libros')) ?>">Conocer mis libros</a>
                <a class="btn btn-outline-light" href="<?= e(url('/quien-soy')) ?>">Mi historia</a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-number">2</span>
                    <span class="stat-label">Libros publicados</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">+20</span>
                    <span class="stat-label">Años de trayectoria</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">8</span>
                    <span class="stat-label">Historias por sanar</span>
                </div>
            </div>
        </div>
        <div class="hero-visual reveal delay-1">
            <div class="hero-portrait-frame">
                <div class="hero-portrait-glow"></div>
                <img src="<?= e(asset('img/Solia-Centeno.png')) ?>" alt="Solia Centeno" class="hero-portrait">
                <div class="hero-floating-card hero-floating-card-top">
                    <span class="floating-icon"><i class="fa-solid fa-feather-pointed"></i></span>
                    <div>
                        <strong>Escritora</strong>
                        <p>Historias que transforman</p>
                    </div>
                </div>
                <div class="hero-floating-card hero-floating-card-bottom">
                    <span class="floating-icon floating-icon-gold"><i class="fa-solid fa-heart"></i></span>
                    <div>
                        <strong>Mentora</strong>
                        <p>Desarrollo del ser</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a class="scroll-indicator" href="#bienvenida" aria-label="Desplazar hacia abajo">
        <span>Descubrir</span>
        <i class="fa-solid fa-arrow-down-long"></i>
    </a>
</section>

<section class="section section-welcome" id="bienvenida">
    <div class="container split-grid split-grid-align-center">
        <div class="welcome-media reveal">
            <div class="image-stack">
                <div class="image-stack-main">
                    <img src="<?= e(asset('img/Foto-de-Escritora.jpg')) ?>" alt="Solia Centeno de Baglivo" loading="lazy">
                </div>
                <div class="image-stack-accent">
                    <img src="<?= e(asset('img/memoria-de-papa.png')) ?>" alt="Memoria y legado" loading="lazy">
                </div>
                <div class="experience-badge">
                    <span class="experience-number">SC</span>
                    <span class="experience-text">Escritora &amp; Conferencista</span>
                </div>
            </div>
        </div>
        <div class="welcome-copy reveal delay-1">
            <span class="eyebrow eyebrow-dark">Bienvenida</span>
            <h2 class="section-title">Hola, soy <span class="text-accent">Solia Centeno de Baglivo</span></h2>
            <div class="prose">
                <p><?= nl2br(e($homeIntro)) ?></p>
                <p>Me motiva ser mejor persona para dejar un legado de ejemplo de vida a mis hijos y contenido educativo para el mundo en desarrollo del ser y autoconocimiento.</p>
            </div>
            <div class="signature-block">
                <div class="signature-line"></div>
                <div>
                    <p class="signature-name">Solia María Centeno de Baglivo</p>
                    <p class="signature-role">Escritora · Conferencista · Mentora</p>
                </div>
            </div>
            <a class="btn btn-primary" href="<?= e(url('/quien-soy')) ?>">Saber más de mí <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="section section-pillars">
    <div class="container">
        <div class="section-heading section-heading-center reveal">
            <span class="eyebrow eyebrow-dark">Un espacio para ti</span>
            <h2 class="section-title">Camina hacia una versión más consciente de ti</h2>
            <p class="section-lead">Contenido, herramientas y acompañamiento para transformar la experiencia personal en crecimiento real.</p>
        </div>
        <div class="pillars-grid">
            <article class="pillar-card reveal">
                <div class="pillar-icon"><i class="fa-solid fa-seedling"></i></div>
                <h3>Autoconocimiento</h3>
                <p>Reconoce tu historia, tus emociones y tu esencia para construir una vida más coherente y plena.</p>
            </article>
            <article class="pillar-card reveal delay-1">
                <div class="pillar-icon"><i class="fa-solid fa-sun"></i></div>
                <h3>Sanación interior</h3>
                <p>Herramientas para limpiar heridas, soltar resentimientos y transformar el dolor en aprendizaje.</p>
            </article>
            <article class="pillar-card reveal delay-2">
                <div class="pillar-icon"><i class="fa-solid fa-compass"></i></div>
                <h3>Propósito de vida</h3>
                <p>Descubre la dirección que da sentido a tu camino y conviértete en protagonista de tu propia historia.</p>
            </article>
        </div>
    </div>
</section>

<section class="section section-books-preview">
    <div class="container">
        <div class="section-heading-row reveal">
            <div>
                <span class="eyebrow eyebrow-dark">Mis libros</span>
                <h2 class="section-title">Palabras que invitan a despertar</h2>
            </div>
            <a class="link-arrow" href="<?= e(url('/libros')) ?>">Ver todos los libros <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="books-preview-grid">
            <?php foreach ($books as $book): ?>
                <article class="book-card reveal">
                    <a class="book-card-cover" href="<?= e(url('/libros')) ?>">
                        <img src="<?= e(upload_url($book['cover_image'])) ?>" alt="<?= e($book['title']) ?>" loading="lazy">
                    </a>
                    <div class="book-card-body">
                        <span class="card-tag"><?= e($book['genre'] ?: 'Libro') ?></span>
                        <h3 class="book-card-title"><?= e($book['title']) ?></h3>
                        <p class="book-card-text"><?= e(str_limit((string)$book['description'], 160)) ?></p>
                        <a class="link-arrow" href="<?= e(url('/libros')) ?>">Conocer más <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-quote-banner">
    <div class="quote-banner-bg" style="background-image:url('<?= e(asset('img/Solia-Centeno-Bandera.png')) ?>')"></div>
    <div class="quote-banner-overlay"></div>
    <div class="container quote-banner-inner reveal">
        <span class="eyebrow">Un mensaje para el alma</span>
        <blockquote class="quote-banner-text">"Estamos a tiempo de reconstruir el mundo de felicidad y prosperidad para todos."</blockquote>
        <p class="quote-banner-author">Solia Centeno de Baglivo</p>
        <a class="btn btn-primary" href="<?= e(url('/blog')) ?>">Leer el blog</a>
    </div>
</section>

<section class="section section-blog-preview">
    <div class="container">
        <div class="section-heading-row reveal">
            <div>
                <span class="eyebrow eyebrow-dark">Últimas entradas</span>
                <h2 class="section-title">Reflexiones para el camino</h2>
            </div>
            <a class="link-arrow" href="<?= e(url('/blog')) ?>">Ver todo el blog <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="blog-grid">
            <?php if (empty($latestPosts)): ?>
                <div class="empty-state">
                    <p>Pronto habrá nuevas publicaciones en el blog.</p>
                </div>
            <?php else: ?>
                <?php foreach ($latestPosts as $post): ?>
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
                            <h3 class="post-card-title"><a href="<?= e(url('/blog/' . $post['slug'])) ?>"><?= e($post['title']) ?></a></h3>
                            <p class="post-card-excerpt"><?= e($post['excerpt'] ?: excerpt((string)$post['content'], 140)) ?></p>
                            <div class="post-card-footer">
                                <span class="post-stat"><i class="fa-regular fa-heart"></i> <?= (int)$post['likes_count'] ?></span>
                                <span class="post-stat"><i class="fa-regular fa-comment"></i> <?= (int)$post['comments_count'] ?></span>
                                <a class="post-read-more" href="<?= e(url('/blog/' . $post['slug'])) ?>">Leer</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section section-soft section-communities">
    <div class="container">
        <div class="section-heading section-heading-center reveal">
            <span class="eyebrow eyebrow-dark">Proyectos y comunidades</span>
            <h2 class="section-title">Espacios que inspiran y conectan</h2>
            <p class="section-lead">Acompaña también estas comunidades dedicadas a la reflexión, los valores y la identidad cultural.</p>
        </div>
        <div class="communities-grid">
            <article class="community-card reveal">
                <div class="community-card-top">
                    <span class="community-icon"><i class="fa-solid fa-dove"></i></span>
                    <div>
                        <h3 class="community-name">Filosofía Noájida</h3>
                        <p class="community-desc">Un espacio para reflexionar, aprender y compartir valores desde la filosofía noájida.</p>
                    </div>
                </div>
                <div class="community-links" aria-label="Redes de Filosofía Noájida">
                    <a class="community-link" href="https://www.facebook.com/profile.php?id=100087750334829" target="_blank" rel="noopener" aria-label="Facebook de Filosofía Noájida"><i class="fa-brands fa-facebook-f"></i><span>Facebook</span></a>
                    <a class="community-link" href="https://www.instagram.com/filosofianoajida/" target="_blank" rel="noopener" aria-label="Instagram de Filosofía Noájida"><i class="fa-brands fa-instagram"></i><span>Instagram</span></a>
                    <a class="community-link" href="https://www.youtube.com/@filosofianoajida5380" target="_blank" rel="noopener" aria-label="YouTube de Filosofía Noájida"><i class="fa-brands fa-youtube"></i><span>YouTube</span></a>
                    <a class="community-link" href="https://www.tiktok.com/@filosofianoajida" target="_blank" rel="noopener" aria-label="TikTok de Filosofía Noájida"><i class="fa-brands fa-tiktok"></i><span>TikTok</span></a>
                </div>
            </article>

            <article class="community-card reveal delay-1">
                <div class="community-card-top">
                    <span class="community-icon community-icon-gold"><i class="fa-solid fa-book-open"></i></span>
                    <div>
                        <h3 class="community-name">Crónicas del Gran Chaco</h3>
                        <p class="community-desc">Historias, cultura y memoria del Gran Chaco para mantener viva su identidad y su voz.</p>
                    </div>
                </div>
                <div class="community-links" aria-label="Redes de Crónicas del Gran Chaco">
                    <a class="community-link" href="https://www.facebook.com/cronicasgranchaco" target="_blank" rel="noopener" aria-label="Facebook de Crónicas del Gran Chaco"><i class="fa-brands fa-facebook-f"></i><span>Facebook</span></a>
                    <a class="community-link" href="https://www.youtube.com/@cronicasdelgranchaco" target="_blank" rel="noopener" aria-label="YouTube de Crónicas del Gran Chaco"><i class="fa-brands fa-youtube"></i><span>YouTube</span></a>
                    <a class="community-link" href="https://www.tiktok.com/@cronicasdelchaco?lang=es" target="_blank" rel="noopener" aria-label="TikTok de Crónicas del Gran Chaco"><i class="fa-brands fa-tiktok"></i><span>TikTok</span></a>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section section-cta">
    <div class="container cta-box reveal">
        <div class="cta-copy">
            <span class="eyebrow">Comunidad</span>
            <h2 class="section-title">Únete a esta comunidad de crecimiento</h2>
            <p>Crea tu cuenta para comentar las publicaciones, guardar tus reflexiones favoritas y ser parte de este espacio.</p>
        </div>
        <div class="cta-actions">
            <a class="btn btn-primary" href="<?= e(url('/registro')) ?>">Crear mi cuenta</a>
            <a class="btn btn-outline" href="https://www.youtube.com/channel/UC5hSXmsReO_AgHeiKYKrYBw" target="_blank" rel="noopener"><i class="fa-brands fa-youtube"></i> Suscribirme</a>
        </div>
    </div>
</section>
