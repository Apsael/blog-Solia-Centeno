<?php
/** @var array $post */
/** @var array $comments */
/** @var bool $liked */
/** @var bool $saved */
/** @var array $related */
$cover = !empty($post['cover_image']) ? upload_url($post['cover_image']) : null;
$currentUser = Auth::user();
?>
<article class="post-page">
    <header class="post-hero">
        <div class="container post-hero-inner">
            <a class="back-link" href="<?= e(url('/blog')) ?>"><i class="fa-solid fa-arrow-left"></i> Volver al blog</a>
            <div class="post-hero-meta">
                <span class="post-category"><?= e($post['category'] ?: 'Blog') ?></span>
                <span class="meta-dot"></span>
                <span><?= e(format_date($post['published_at'] ?? $post['created_at'])) ?></span>
                <?php if (!empty($post['author_name'])): ?>
                    <span class="meta-dot"></span>
                    <span>Por <?= e($post['author_name']) ?></span>
                <?php endif; ?>
            </div>
            <h1 class="post-hero-title"><?= e($post['title']) ?></h1>
            <?php if (!empty($post['excerpt'])): ?>
                <p class="post-hero-lead"><?= e($post['excerpt']) ?></p>
            <?php endif; ?>
            <div class="post-hero-actions">
                <form action="<?= e(url('/blog/like')) ?>" method="post" class="inline-form js-like-form">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>">
                    <button type="submit" class="action-pill <?= $liked ? 'is-active' : '' ?>" data-liked="<?= $liked ? '1' : '0' ?>" aria-pressed="<?= $liked ? 'true' : 'false' ?>">
                        <i class="<?= $liked ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                        <span class="action-label">Me gusta</span>
                        <span class="action-count js-like-count"><?= (int)$post['likes_count'] ?></span>
                    </button>
                </form>
                <form action="<?= e(url('/blog/guardar')) ?>" method="post" class="inline-form js-save-form">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>">
                    <button type="submit" class="action-pill <?= $saved ? 'is-active' : '' ?>" data-saved="<?= $saved ? '1' : '0' ?>" aria-pressed="<?= $saved ? 'true' : 'false' ?>">
                        <i class="<?= $saved ? 'fa-solid' : 'fa-regular' ?> fa-bookmark"></i>
                        <span class="action-label js-save-label"><?= $saved ? 'Guardado' : 'Guardar' ?></span>
                    </button>
                </form>
                <span class="post-views"><i class="fa-regular fa-eye"></i> <?= (int)$post['views'] ?> lecturas</span>
            </div>
        </div>
    </header>

    <?php if ($cover): ?>
        <div class="container post-cover-wrap reveal">
            <div class="post-cover">
                <img src="<?= e($cover) ?>" alt="<?= e($post['title']) ?>">
            </div>
        </div>
    <?php endif; ?>

    <div class="container post-layout">
        <div class="post-content prose reveal">
            <?= $post['content'] ?>
        </div>

        <aside class="post-aside reveal delay-1">
            <div class="aside-card">
                <h3 class="aside-title">Compartir</h3>
                <p class="aside-text">Si este mensaje te inspiró, compártelo con alguien que lo necesite.</p>
                <div class="share-links">
                    <?php $shareUrl = urlencode(url('/blog/' . $post['slug'])); $shareText = urlencode((string)$post['title']); ?>
                    <a class="share-link" href="https://www.facebook.com/sharer/sharer.php?u=<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Compartir en Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a class="share-link" href="https://wa.me/?text=<?= $shareText ?>%20<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Compartir en WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                    <a class="share-link" href="https://x.com/intent/tweet?url=<?= $shareUrl ?>&text=<?= $shareText ?>" target="_blank" rel="noopener" aria-label="Compartir en X"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>
            <div class="aside-card aside-card-accent">
                <h3 class="aside-title">Sobre Solia</h3>
                <p class="aside-text">Escritora, conferencista y mentora en desarrollo del ser y autoconocimiento.</p>
                <a class="link-arrow" href="<?= e(url('/quien-soy')) ?>">Conocer más <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </aside>
    </div>
</article>

<section class="section section-soft" id="comentarios">
    <div class="container comments-layout">
        <div class="comments-main reveal">
            <div class="section-heading">
                <span class="eyebrow eyebrow-dark">Comunidad</span>
                <h2 class="section-title">Comentarios <span class="count-badge"><?= count($comments) ?></span></h2>
            </div>

            <?php if (Auth::check()): ?>
                <form action="<?= e(url('/blog/comentar')) ?>" method="post" class="comment-form">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>">
                    <label class="form-label" for="comment-body">Deja tu comentario</label>
                    <textarea id="comment-body" name="body" class="form-control" rows="4" maxlength="2000" required placeholder="Escribe una reflexión respetuosa..."><?= e(old('body')) ?></textarea>
                    <div class="form-row-between">
                        <p class="form-hint">Tu comentario será publicado de forma inmediata si pasa la revisión automática contra spam.</p>
                        <button type="submit" class="btn btn-primary">Publicar comentario</button>
                    </div>
                </form>
            <?php else: ?>
                <div class="auth-prompt">
                    <p><strong>¿Quieres comentar?</strong> Inicia sesión o crea una cuenta para participar en la conversación.</p>
                    <div class="auth-prompt-actions">
                        <a class="btn btn-primary btn-sm" href="<?= e(url('/login')) ?>">Iniciar sesión</a>
                        <a class="btn btn-outline btn-sm" href="<?= e(url('/registro')) ?>">Crear cuenta</a>
                    </div>
                </div>
            <?php endif; ?>

            <div class="comments-list">
                <?php foreach ($comments as $comment): ?>
                    <?php $canManageComment = $currentUser && ((int)$comment['user_id'] === (int)$currentUser['id'] || Auth::isAdmin()); ?>
                    <article class="comment-item" id="comment-<?= (int)$comment['id'] ?>">
                        <div class="comment-avatar">
                            <?php if (!empty($comment['user_avatar'])): ?>
                                <img src="<?= e(upload_url($comment['user_avatar'])) ?>" alt="<?= e($comment['user_name']) ?>">
                            <?php else: ?>
                                <span class="avatar-fallback"><?= e(mb_strtoupper(mb_substr((string)$comment['user_name'],0,1))) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="comment-body">
                            <div class="comment-head">
                                <div class="comment-head-main">
                                    <strong class="comment-author"><?= e($comment['user_name']) ?></strong>
                                    <span class="comment-date"><?= e(format_date($comment['created_at'])) ?></span>
                                </div>
                                <?php if ($canManageComment): ?>
                                    <div class="comment-actions">
                                        <button type="button" class="comment-action-btn js-edit-comment" data-target="edit-form-<?= (int)$comment['id'] ?>">
                                            <i class="fa-solid fa-pen"></i> Editar
                                        </button>
                                        <form action="<?= e(url('/blog/comentario/eliminar')) ?>" method="post" class="inline-form" onsubmit="return confirm('¿Eliminar este comentario? Esta acción no se puede deshacer.');">
                                            <?= Csrf::field() ?>
                                            <input type="hidden" name="comment_id" value="<?= (int)$comment['id'] ?>">
                                            <button type="submit" class="comment-action-btn danger">
                                                <i class="fa-solid fa-trash"></i> Eliminar
                                            </button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <p class="comment-text" id="comment-text-<?= (int)$comment['id'] ?>"><?= nl2br(e($comment['body'])) ?></p>
                            <?php if ($canManageComment): ?>
                                <form action="<?= e(url('/blog/comentario/actualizar')) ?>" method="post" class="comment-edit-form" id="edit-form-<?= (int)$comment['id'] ?>" hidden>
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="comment_id" value="<?= (int)$comment['id'] ?>">
                                    <label class="form-label" for="comment-edit-<?= (int)$comment['id'] ?>">Editar tu comentario</label>
                                    <textarea id="comment-edit-<?= (int)$comment['id'] ?>" name="body" class="form-control" rows="3" maxlength="2000" required><?= e($comment['body']) ?></textarea>
                                    <div class="comment-edit-actions">
                                        <button type="submit" class="btn btn-primary btn-sm">Guardar cambios</button>
                                        <button type="button" class="btn btn-outline btn-sm js-cancel-edit" data-target="edit-form-<?= (int)$comment['id'] ?>">Cancelar</button>
                                    </div>
                                </form>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
                <?php if (empty($comments)): ?>
                    <p class="empty-comments">Aún no hay comentarios. Sé la primera persona en compartir una reflexión.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($related)): ?>
<section class="section">
    <div class="container">
        <div class="section-heading-row reveal">
            <div>
                <span class="eyebrow eyebrow-dark">Sigue leyendo</span>
                <h2 class="section-title">Más publicaciones</h2>
            </div>
            <a class="link-arrow" href="<?= e(url('/blog')) ?>">Ver todo <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="blog-grid blog-grid-3">
            <?php foreach ($related as $rel): ?>
                <article class="post-card reveal">
                    <a class="post-card-media" href="<?= e(url('/blog/' . $rel['slug'])) ?>">
                        <?php if (!empty($rel['cover_image'])): ?>
                            <img src="<?= e(upload_url($rel['cover_image'])) ?>" alt="<?= e($rel['title']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="post-card-placeholder"><i class="fa-solid fa-feather-pointed"></i></div>
                        <?php endif; ?>
                    </a>
                    <div class="post-card-body">
                        <div class="post-meta">
                            <span class="post-category"><?= e($rel['category'] ?: 'Blog') ?></span>
                            <span class="post-date"><?= e(format_date_short($rel['published_at'] ?? $rel['created_at'])) ?></span>
                        </div>
                        <h3 class="post-card-title"><a href="<?= e(url('/blog/' . $rel['slug'])) ?>"><?= e($rel['title']) ?></a></h3>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
