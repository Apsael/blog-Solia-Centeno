<?php
/** @var array|null $post */
$isEdit = !empty($post);
$action = $isEdit ? url('/admin/posts/actualizar') : url('/admin/posts/guardar');
$val = function(string $key, string $default = '') use ($post) {
    $old = old($key, '');
    if ($old !== '') return $old;
    return $post[$key] ?? $default;
};
?>
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-card-title"><?= $isEdit ? 'Editar publicación' : 'Nueva publicación' ?></h2>
            <p class="td-muted" style="margin-top:6px;">Completa la información de la entrada del blog.</p>
        </div>
        <a class="btn btn-sm btn-outline" href="<?= e(url('/admin/posts')) ?>"><i class="fa-solid fa-arrow-left"></i> Volver</a>
    </div>
    <div class="admin-card-body">
        <form action="<?= e($action) ?>" method="post" enctype="multipart/form-data" class="admin-form-grid">
            <?= Csrf::field() ?>
            <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int)$post['id'] ?>"><?php endif; ?>

            <div class="form-group full">
                <label class="form-label" for="title">Título *</label>
                <input class="form-control" type="text" id="title" name="title" required value="<?= e($val('title')) ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="slug">Slug (URL)</label>
                <input class="form-control" type="text" id="slug" name="slug" value="<?= e($val('slug')) ?>" placeholder="se-genera-automaticamente">
                <p class="form-hint">Déjalo vacío para generarlo desde el título.</p>
            </div>

            <div class="form-group">
                <label class="form-label" for="category">Categoría</label>
                <input class="form-control" type="text" id="category" name="category" value="<?= e($val('category')) ?>" placeholder="Ej: Crecimiento personal">
            </div>

            <div class="form-group full">
                <label class="form-label" for="excerpt">Extracto</label>
                <textarea class="form-control" id="excerpt" name="excerpt" rows="3" placeholder="Resumen corto para listados..."><?= e($val('excerpt')) ?></textarea>
            </div>

            <div class="form-group full">
                <label class="form-label" for="content">Contenido *</label>
                <textarea class="form-control" id="content" name="content" rows="16" required placeholder="Escribe el contenido de la publicación. Puedes usar HTML básico (p, h2, h3, strong, em, ul, li, blockquote, a, img)."><?= e($val('content')) ?></textarea>
                <p class="form-hint">Puedes usar etiquetas HTML básicas para dar formato (párrafos, subtítulos, negritas, listas, enlaces, etc.).</p>
            </div>

            <div class="form-group">
                <label class="form-label" for="cover_image">Imagen de portada</label>
                <input class="form-control" type="file" id="cover_image" name="cover_image" accept="image/*">
                <?php if ($isEdit && !empty($post['cover_image'])): ?>
                    <div style="margin-top:10px; display:flex; gap:12px; align-items:center;">
                        <img src="<?= e(upload_url($post['cover_image'])) ?>" alt="" style="width:120px; height:80px; object-fit:cover; border-radius:8px; border:1px solid #e9e1ef;">
                        <label class="inline-check"><input type="checkbox" name="remove_cover" value="1"> Quitar imagen actual</label>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="status">Estado</label>
                <select class="form-control" id="status" name="status">
                    <option value="published" <?= $val('status', 'published') === 'published' ? 'selected' : '' ?>>Publicado</option>
                    <option value="draft" <?= $val('status') === 'draft' ? 'selected' : '' ?>>Borrador</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="published_at">Fecha de publicación</label>
                <input class="form-control" type="datetime-local" id="published_at" name="published_at" value="<?= e($val('published_at') ? date('Y-m-d\TH:i', strtotime((string)$val('published_at'))) : date('Y-m-d\TH:i')) ?>">
            </div>

            <div class="form-group full admin-form-actions">
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Guardar cambios' : 'Crear publicación' ?></button>
                <a class="btn btn-outline" href="<?= e(url('/admin/posts')) ?>">Cancelar</a>
            </div>
        </form>
    </div>
</div>
