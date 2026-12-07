<?php
/** @var array $books */
/** @var array|null $editBook */
$isEdit = !empty($editBook);
$action = $isEdit ? url('/admin/libros/actualizar') : url('/admin/libros/guardar');
$val = function(string $k, $d='') use ($editBook) { return $editBook[$k] ?? $d; };
?>
<div class="admin-grid-2">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2 class="admin-card-title"><?= $isEdit ? 'Editar libro' : 'Agregar libro' ?></h2>
                <p class="td-muted" style="margin-top:6px;">Gestiona los libros mostrados en la sección pública.</p>
            </div>
            <?php if ($isEdit): ?><a class="btn btn-sm btn-outline" href="<?= e(url('/admin/libros')) ?>">Cancelar edición</a><?php endif; ?>
        </div>
        <div class="admin-card-body">
            <form action="<?= e($action) ?>" method="post" enctype="multipart/form-data" class="admin-form-grid">
                <?= Csrf::field() ?>
                <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int)$editBook['id'] ?>"><?php endif; ?>
                <div class="form-group full">
                    <label class="form-label">Título *</label>
                    <input class="form-control" type="text" name="title" required value="<?= e($val('title')) ?>">
                </div>
                <div class="form-group full">
                    <label class="form-label">Género / subtítulo</label>
                    <input class="form-control" type="text" name="genre" value="<?= e($val('genre')) ?>">
                </div>
                <div class="form-group full">
                    <label class="form-label">Descripción</label>
                    <textarea class="form-control" name="description" rows="6"><?= e($val('description')) ?></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">URL de compra</label>
                    <input class="form-control" type="url" name="purchase_url" value="<?= e($val('purchase_url')) ?>" placeholder="https://...">
                </div>
                <div class="form-group">
                    <label class="form-label">URL de video/presentación</label>
                    <input class="form-control" type="url" name="video_url" value="<?= e($val('video_url')) ?>" placeholder="https://youtube.com/...">
                </div>
                <div class="form-group">
                    <label class="form-label">Nota de formato</label>
                    <input class="form-control" type="text" name="format_note" value="<?= e($val('format_note')) ?>" placeholder="Ej: Disponible en Kindle y tapa blanda">
                </div>
                <div class="form-group">
                    <label class="form-label">Orden</label>
                    <input class="form-control" type="number" name="sort_order" value="<?= e((string)$val('sort_order', 0)) ?>">
                </div>
                <div class="form-group full">
                    <label class="form-label">Imagen de portada</label>
                    <input class="form-control" type="file" name="cover_image" accept="image/*">
                    <?php if ($isEdit && !empty($editBook['cover_image'])): ?>
                        <div style="margin-top:10px;"><img src="<?= e(upload_url($editBook['cover_image'])) ?>" alt="" style="width:90px; height:120px; object-fit:cover; border-radius:8px; border:1px solid #e9e1ef;"></div>
                    <?php endif; ?>
                </div>
                <div class="form-group full">
                    <label class="inline-check"><input type="checkbox" name="is_visible" value="1" <?= (int)$val('is_visible', 1) === 1 ? 'checked' : '' ?>> Visible en la web</label>
                </div>
                <div class="form-group full admin-form-actions">
                    <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Actualizar libro' : 'Agregar libro' ?></button>
                </div>
            </form>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="admin-card-title">Libros registrados</h2>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead><tr><th>Portada</th><th>Título</th><th>Visible</th><th>Acciones</th></tr></thead>
                <tbody>
                    <?php foreach ($books as $b): ?>
                        <tr>
                            <td><?php if (!empty($b['cover_image'])): ?><img class="thumb-book" src="<?= e(upload_url($b['cover_image'])) ?>" alt=""><?php endif; ?></td>
                            <td>
                                <div class="td-title"><?= e($b['title']) ?></div>
                                <div class="td-muted"><?= e(str_limit((string)$b['genre'], 50)) ?></div>
                            </td>
                            <td><?= (int)$b['is_visible'] === 1 ? '<span class="badge badge-approved">Sí</span>' : '<span class="badge badge-past">No</span>' ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn-icon" href="<?= e(url('/admin/libros?edit=' . $b['id'])) ?>" title="Editar"><i class="fa-solid fa-pen"></i></a>
                                    <form action="<?= e(url('/admin/libros/eliminar')) ?>" method="post" onsubmit="return confirm('¿Eliminar este libro?');">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                                        <button type="submit" class="btn-icon danger" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($books)): ?><tr><td colspan="4" class="td-muted">No hay libros registrados.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
