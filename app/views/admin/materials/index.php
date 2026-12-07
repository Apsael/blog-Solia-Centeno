<?php
/** @var array $materials */
/** @var array|null $editMaterial */
$isEdit = !empty($editMaterial);
$action = $isEdit ? url('/admin/materiales/actualizar') : url('/admin/materiales/guardar');
$val = function(string $k, $d='') use ($editMaterial) { return $editMaterial[$k] ?? $d; };
?>
<div class="admin-grid-2 admin-grid-materials">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2 class="admin-card-title"><?= $isEdit ? 'Editar material' : 'Agregar material gratis' ?></h2>
                <p class="td-muted" style="margin-top:6px;">Recursos, videos y materiales visibles en la sección pública.</p>
            </div>
            <?php if ($isEdit): ?><a class="btn btn-sm btn-outline" href="<?= e(url('/admin/materiales')) ?>">Cancelar edición</a><?php endif; ?>
        </div>
        <div class="admin-card-body">
            <form action="<?= e($action) ?>" method="post" enctype="multipart/form-data" class="admin-form-grid">
                <?= Csrf::field() ?>
                <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int)$editMaterial['id'] ?>"><?php endif; ?>
                <div class="form-group full">
                    <label class="form-label">Título *</label>
                    <input class="form-control" type="text" name="title" required value="<?= e($val('title')) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Tipo</label>
                    <input class="form-control" type="text" name="material_type" value="<?= e($val('material_type', 'Video')) ?>" placeholder="Video, PDF, Artículo...">
                </div>
                <div class="form-group">
                    <label class="form-label">Orden</label>
                    <input class="form-control" type="number" name="sort_order" value="<?= e((string)$val('sort_order', 0)) ?>">
                </div>
                <div class="form-group full">
                    <label class="form-label">Enlace al recurso *</label>
                    <input class="form-control" type="url" name="resource_url" required value="<?= e($val('resource_url')) ?>" placeholder="https://youtube.com/...">
                </div>
                <div class="form-group full">
                    <label class="form-label">Descripción</label>
                    <textarea class="form-control" name="description" rows="4"><?= e($val('description')) ?></textarea>
                </div>
                <div class="form-group full">
                    <label class="form-label">Imagen de portada (opcional)</label>
                    <input class="form-control" type="file" name="cover_image" accept="image/*">
                    <p class="form-hint">Si el enlace es de YouTube y no subes imagen, se usará la miniatura automáticamente.</p>
                </div>
                <div class="form-group full">
                    <label class="inline-check"><input type="checkbox" name="is_visible" value="1" <?= (int)$val('is_visible', 1) === 1 ? 'checked' : '' ?>> Visible en la web</label>
                </div>
                <div class="form-group full admin-form-actions">
                    <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Actualizar material' : 'Agregar material' ?></button>
                </div>
            </form>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="admin-card-title">Materiales registrados</h2>
            <span class="td-muted"><?= count($materials) ?> en total</span>
        </div>
        <div class="table-wrap">
            <table class="admin-table admin-table-compact">
                <thead><tr><th>Material</th><th class="col-hide-mobile">Tipo</th><th>Visible</th><th>Acciones</th></tr></thead>
                <tbody>
                    <?php foreach ($materials as $m): ?>
                        <tr>
                            <td>
                                <div class="td-title td-title-wrap"><?= e(str_limit((string)$m['title'], 60)) ?></div>
                                <div class="td-muted td-url"><?= e(str_limit((string)$m['resource_url'], 48)) ?></div>
                                <div class="td-muted show-mobile-only" style="margin-top:4px;"><?= e($m['material_type']) ?></div>
                            </td>
                            <td class="td-muted col-hide-mobile"><?= e($m['material_type']) ?></td>
                            <td><?= (int)$m['is_visible'] === 1 ? '<span class="badge badge-approved">Sí</span>' : '<span class="badge badge-past">No</span>' ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn-icon" href="<?= e($m['resource_url']) ?>" target="_blank" rel="noopener" title="Abrir"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                                    <a class="btn-icon" href="<?= e(url('/admin/materiales?edit=' . $m['id'])) ?>" title="Editar"><i class="fa-solid fa-pen"></i></a>
                                    <form action="<?= e(url('/admin/materiales/eliminar')) ?>" method="post" onsubmit="return confirm('¿Eliminar este material?');">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                                        <button type="submit" class="btn-icon danger" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($materials)): ?><tr><td colspan="4" class="td-muted" style="padding:28px; text-align:center;">No hay materiales registrados.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
