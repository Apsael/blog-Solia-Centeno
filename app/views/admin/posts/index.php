<?php /** @var array $posts */ ?>
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-card-title">Publicaciones del blog</h2>
            <p class="td-muted" style="margin-top:6px;">Crea, edita y gestiona las publicaciones del sitio.</p>
        </div>
        <a class="btn btn-primary" href="<?= e(url('/admin/posts/crear')) ?>"><i class="fa-solid fa-plus"></i> Nueva publicación</a>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Portada</th>
                    <th>Título</th>
                    <th>Categoría</th>
                    <th>Estado</th>
                    <th>Likes</th>
                    <th>Comentarios</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $p): ?>
                    <tr>
                        <td>
                            <?php if (!empty($p['cover_image'])): ?>
                                <img class="thumb-sm" src="<?= e(upload_url($p['cover_image'])) ?>" alt="">
                            <?php else: ?>
                                <div class="thumb-sm" style="display:flex;align-items:center;justify-content:center;color:#b794d6;"><i class="fa-solid fa-image"></i></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="td-title"><?= e($p['title']) ?></div>
                            <div class="td-muted"><?= e($p['slug']) ?></div>
                        </td>
                        <td class="td-muted"><?= e($p['category'] ?: '—') ?></td>
                        <td><span class="status-pill <?= $p['status'] === 'published' ? 'status-published' : 'status-draft' ?>"><?= $p['status'] === 'published' ? 'Publicado' : 'Borrador' ?></span></td>
                        <td><?= (int)$p['likes_count'] ?></td>
                        <td><?= (int)$p['comments_count'] ?></td>
                        <td class="td-muted"><?= e(format_date_short($p['published_at'] ?? $p['created_at'])) ?></td>
                        <td>
                            <div class="table-actions">
                                <a class="btn-icon" href="<?= e(url('/blog/' . $p['slug'])) ?>" target="_blank" title="Ver"><i class="fa-solid fa-eye"></i></a>
                                <a class="btn-icon" href="<?= e(url('/admin/posts/editar?id=' . $p['id'])) ?>" title="Editar"><i class="fa-solid fa-pen"></i></a>
                                <form action="<?= e(url('/admin/posts/eliminar')) ?>" method="post" onsubmit="return confirm('¿Eliminar esta publicación? Esta acción no se puede deshacer.');">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                    <button type="submit" class="btn-icon danger" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($posts)): ?>
                    <tr><td colspan="8" class="td-muted" style="padding:28px; text-align:center;">No hay publicaciones todavía.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
