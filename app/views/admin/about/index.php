<?php
/** @var array $settings */
/** @var array $timeline */
/** @var array|null $editItem */
$val = fn(string $k, string $d='') => $settings[$k] ?? $d;
$isEditTimeline = !empty($editItem);
$tAction = $isEditTimeline ? url('/admin/quien-soy/timeline/actualizar') : url('/admin/quien-soy/timeline/guardar');
$tv = function(string $k, $d='') use ($editItem) { return $editItem[$k] ?? $d; };
?>
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-card-title">Contenido de "Quién soy" y portada</h2>
            <p class="td-muted" style="margin-top:6px;">Edita la información principal que se muestra en la página de inicio y en Quién soy.</p>
        </div>
    </div>
    <div class="admin-card-body">
        <form action="<?= e(url('/admin/quien-soy/guardar')) ?>" method="post" class="admin-form-grid">
            <?= Csrf::field() ?>
            <div class="form-group">
                <label class="form-label">Nombre público</label>
                <input class="form-control" type="text" name="about_name" value="<?= e($val('about_name')) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Foto (ruta en /public, ej: img/Solia-Centeno-Pose-Parada.png)</label>
                <input class="form-control" type="text" name="about_photo" value="<?= e($val('about_photo')) ?>">
            </div>
            <div class="form-group full">
                <label class="form-label">Título principal (portada)</label>
                <input class="form-control" type="text" name="home_hero_title" value="<?= e($val('home_hero_title')) ?>">
            </div>
            <div class="form-group full">
                <label class="form-label">Subtítulo (portada)</label>
                <textarea class="form-control" name="home_hero_subtitle" rows="2"><?= e($val('home_hero_subtitle')) ?></textarea>
            </div>
            <div class="form-group full">
                <label class="form-label">Introducción (portada)</label>
                <textarea class="form-control" name="home_intro" rows="3"><?= e($val('home_intro')) ?></textarea>
            </div>
            <div class="form-group full">
                <label class="form-label">Introducción "Quién soy"</label>
                <textarea class="form-control" name="about_intro" rows="3"><?= e($val('about_intro')) ?></textarea>
            </div>
            <div class="form-group full">
                <label class="form-label">Biografía principal (HTML permitido)</label>
                <textarea class="form-control" name="about_bio" rows="8"><?= e($val('about_bio')) ?></textarea>
            </div>
            <div class="form-group full">
                <label class="form-label">Biografía secundaria / trayectoria (HTML permitido)</label>
                <textarea class="form-control" name="about_bio_secondary" rows="8"><?= e($val('about_bio_secondary')) ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">WhatsApp (URL)</label>
                <input class="form-control" type="url" name="contact_whatsapp" value="<?= e($val('contact_whatsapp')) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Correo público (opcional)</label>
                <input class="form-control" type="email" name="contact_email_public" value="<?= e($val('contact_email_public')) ?>">
            </div>
            <div class="form-group full admin-form-actions">
                <button type="submit" class="btn btn-primary">Guardar información</button>
            </div>
        </form>
    </div>
</div>

<div class="admin-grid-2" style="margin-top:24px;">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2 class="admin-card-title"><?= $isEditTimeline ? 'Editar hito' : 'Agregar hito a la línea de tiempo' ?></h2>
                <p class="td-muted" style="margin-top:6px;">Momentos mostrados en la sección "Mi camino de transformación".</p>
            </div>
            <?php if ($isEditTimeline): ?><a class="btn btn-sm btn-outline" href="<?= e(url('/admin/quien-soy')) ?>">Cancelar</a><?php endif; ?>
        </div>
        <div class="admin-card-body">
            <form action="<?= e($tAction) ?>" method="post" class="admin-form-grid">
                <?= Csrf::field() ?>
                <?php if ($isEditTimeline): ?><input type="hidden" name="id" value="<?= (int)$editItem['id'] ?>"><?php endif; ?>
                <div class="form-group">
                    <label class="form-label">Año / etiqueta *</label>
                    <input class="form-control" type="text" name="year_label" required value="<?= e($tv('year_label')) ?>" placeholder="Ej: 2017">
                </div>
                <div class="form-group">
                    <label class="form-label">Orden</label>
                    <input class="form-control" type="number" name="sort_order" value="<?= e((string)$tv('sort_order', 0)) ?>">
                </div>
                <div class="form-group full">
                    <label class="form-label">Título *</label>
                    <input class="form-control" type="text" name="title" required value="<?= e($tv('title')) ?>">
                </div>
                <div class="form-group full">
                    <label class="form-label">Descripción *</label>
                    <textarea class="form-control" name="description" rows="5" required><?= e($tv('description')) ?></textarea>
                </div>
                <div class="form-group full">
                    <label class="inline-check"><input type="checkbox" name="is_visible" value="1" <?= (int)$tv('is_visible', 1) === 1 ? 'checked' : '' ?>> Visible</label>
                </div>
                <div class="form-group full admin-form-actions">
                    <button type="submit" class="btn btn-primary"><?= $isEditTimeline ? 'Actualizar hito' : 'Agregar hito' ?></button>
                </div>
            </form>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="admin-card-title">Hitos registrados</h2>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead><tr><th>Año</th><th>Título</th><th>Visible</th><th>Acciones</th></tr></thead>
                <tbody>
                    <?php foreach ($timeline as $item): ?>
                        <tr>
                            <td class="td-title" style="white-space:nowrap;"><?= e($item['year_label']) ?></td>
                            <td><?= e(str_limit((string)$item['title'], 55)) ?></td>
                            <td><?= (int)$item['is_visible'] === 1 ? '<span class="badge badge-approved">Sí</span>' : '<span class="badge badge-past">No</span>' ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn-icon" href="<?= e(url('/admin/quien-soy?edit_timeline=' . $item['id'])) ?>" title="Editar"><i class="fa-solid fa-pen"></i></a>
                                    <form action="<?= e(url('/admin/quien-soy/timeline/eliminar')) ?>" method="post" onsubmit="return confirm('¿Eliminar este hito?');">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                        <button type="submit" class="btn-icon danger" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($timeline)): ?><tr><td colspan="4" class="td-muted">No hay hitos registrados.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
