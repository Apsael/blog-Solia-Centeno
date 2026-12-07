<?php
/** @var array $stats */
/** @var array $recentComments */
/** @var array $topPosts */
?>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-icon purple"><i class="fa-solid fa-pen-nib"></i></div>
        <div>
            <span class="stat-card-value"><?= (int)$stats['posts'] ?></span>
            <span class="stat-card-label">Publicaciones</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon blue"><i class="fa-regular fa-comments"></i></div>
        <div>
            <span class="stat-card-value"><?= (int)$stats['comments'] ?></span>
            <span class="stat-card-label">Comentarios</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon rose"><i class="fa-solid fa-shield-halved"></i></div>
        <div>
            <span class="stat-card-value"><?= (int)$stats['pending_spam'] ?></span>
            <span class="stat-card-label">Spam por revisar</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon gold"><i class="fa-regular fa-user"></i></div>
        <div>
            <span class="stat-card-value"><?= (int)$stats['users'] ?></span>
            <span class="stat-card-label">Usuarios registrados</span>
        </div>
    </div>
</div>

<div class="admin-grid-2">
    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="admin-card-title">Ranking de publicaciones por likes</h2>
            <a class="link-arrow" href="<?= e(url('/admin/posts')) ?>">Ver publicaciones <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Publicación</th>
                        <th>Likes</th>
                        <th>Comentarios</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($topPosts as $p): ?>
                        <tr>
                            <td class="td-title"><?= e($p['title']) ?></td>
                            <td><span class="post-stat"><i class="fa-solid fa-heart" style="color:#e2557b"></i> <?= (int)$p['likes_count'] ?></span></td>
                            <td><?= (int)$p['comments_count'] ?></td>
                            <td class="td-muted"><?= e(format_date_short($p['published_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($topPosts)): ?>
                        <tr><td colspan="4" class="td-muted">Aún no hay publicaciones.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="admin-card-title">Acciones rápidas</h2>
        </div>
        <div class="admin-card-body" style="display:flex; flex-direction:column; gap:12px;">
            <a class="btn btn-primary" href="<?= e(url('/admin/posts/crear')) ?>"><i class="fa-solid fa-plus"></i> Nueva publicación</a>
            <a class="btn btn-outline" href="<?= e(url('/admin/libros')) ?>"><i class="fa-solid fa-book"></i> Gestionar libros</a>
            <a class="btn btn-outline" href="<?= e(url('/admin/conferencias')) ?>"><i class="fa-solid fa-microphone-lines"></i> Gestionar conferencias</a>
            <a class="btn btn-outline" href="<?= e(url('/admin/quien-soy')) ?>"><i class="fa-regular fa-id-card"></i> Editar "Quién soy"</a>
            <a class="btn btn-outline" href="<?= e(url('/admin/spam')) ?>"><i class="fa-solid fa-shield-halved"></i> Revisar spam (<?= (int)$stats['pending_spam'] ?>)</a>
        </div>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title">Comentarios recientes</h2>
        <a class="link-arrow" href="<?= e(url('/admin/comentarios')) ?>">Ver todos <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Comentario</th>
                    <th>Publicación</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentComments as $c): ?>
                    <tr>
                        <td>
                            <div class="td-title"><?= e($c['user_name']) ?></div>
                            <div class="td-muted"><?= e($c['user_email']) ?></div>
                        </td>
                        <td><?= e(str_limit((string)$c['body'], 90)) ?></td>
                        <td class="td-muted"><?= e(str_limit((string)$c['post_title'], 42)) ?></td>
                        <td>
                            <span class="status-pill <?= $c['status'] === 'approved' ? 'status-published' : ($c['status'] === 'pending' ? 'badge-pending' : 'status-draft') ?>">
                                <?= e($c['status']) ?>
                            </span>
                        </td>
                        <td class="td-muted"><?= e(format_date_short($c['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($recentComments)): ?>
                    <tr><td colspan="5" class="td-muted">No hay comentarios aún.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
