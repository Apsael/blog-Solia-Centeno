<?php
/** @var array $comments */
/** @var string $mode */
$isSpam = $mode === 'spam';
?>
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-card-title"><?= $isSpam ? 'Comentarios detectados como spam' : 'Comentarios recientes' ?></h2>
            <p class="td-muted" style="margin-top:6px;">
                <?= $isSpam
                    ? 'Estos comentarios fueron retenidos automáticamente para revisión. Puedes aprobarlos o eliminarlos.'
                    : 'Listado de los últimos comentarios realizados en el blog.' ?>
            </p>
        </div>
        <?php if (!$isSpam): ?>
            <a class="btn btn-sm btn-outline" href="<?= e(url('/admin/spam')) ?>"><i class="fa-solid fa-shield-halved"></i> Ver cola de spam</a>
        <?php else: ?>
            <a class="btn btn-sm btn-outline" href="<?= e(url('/admin/comentarios')) ?>">Ver todos los comentarios</a>
        <?php endif; ?>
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
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($comments as $c): ?>
                    <tr>
                        <td>
                            <div class="td-title"><?= e($c['user_name']) ?></div>
                            <div class="td-muted"><?= e($c['user_email']) ?></div>
                            <?php if (!empty($c['is_spam'])): ?>
                                <div class="td-muted" style="margin-top:6px; color:#b05a00;">Spam score: <?= (int)$c['spam_score'] ?><?= $c['spam_reasons'] ? ' · ' . e($c['spam_reasons']) : '' ?></div>
                            <?php endif; ?>
                        </td>
                        <td style="max-width:360px;"><?= nl2br(e($c['body'])) ?></td>
                        <td>
                            <a href="<?= e(url('/blog/' . $c['post_slug'])) ?>" target="_blank" class="td-title" style="font-size:0.84rem;"><?= e(str_limit((string)$c['post_title'], 50)) ?></a>
                        </td>
                        <td>
                            <?php if ($c['status'] === 'approved'): ?>
                                <span class="badge badge-approved">Aprobado</span>
                            <?php elseif ($c['status'] === 'pending'): ?>
                                <span class="badge badge-pending">Pendiente</span>
                            <?php else: ?>
                                <span class="badge badge-rejected">Rechazado</span>
                            <?php endif; ?>
                        </td>
                        <td class="td-muted"><?= e(format_date($c['created_at'])) ?></td>
                        <td>
                            <div class="table-actions">
                                <?php if ($c['status'] !== 'approved'): ?>
                                    <form action="<?= e(url('/admin/comentarios/estado')) ?>" method="post">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="btn-icon success" title="Aprobar"><i class="fa-solid fa-check"></i></button>
                                    </form>
                                <?php endif; ?>
                                <?php if ($c['status'] !== 'rejected'): ?>
                                    <form action="<?= e(url('/admin/comentarios/estado')) ?>" method="post">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn-icon" title="Rechazar"><i class="fa-solid fa-ban"></i></button>
                                    </form>
                                <?php endif; ?>
                                <form action="<?= e(url('/admin/comentarios/eliminar')) ?>" method="post" onsubmit="return confirm('¿Eliminar este comentario?');">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                    <button type="submit" class="btn-icon danger" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($comments)): ?>
                    <tr><td colspan="6" class="td-muted" style="padding:28px; text-align:center;"><?= $isSpam ? 'No hay comentarios en la cola de spam. ¡Buen trabajo!' : 'No hay comentarios para mostrar.' ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
