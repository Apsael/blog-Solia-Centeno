<?php
/** @var array $conferences */
/** @var array|null $editConference */
$isEdit = !empty($editConference);
$action = $isEdit ? url('/admin/conferencias/actualizar') : url('/admin/conferencias/guardar');
$val = function(string $k, $d='') use ($editConference) { return $editConference[$k] ?? $d; };
?>
<div class="admin-grid-2">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2 class="admin-card-title"><?= $isEdit ? 'Editar conferencia' : 'Agregar conferencia' ?></h2>
                <p class="td-muted" style="margin-top:6px;">Los eventos futuros mostrarán el botón "Agregar al calendario" en la web pública.</p>
            </div>
            <?php if ($isEdit): ?><a class="btn btn-sm btn-outline" href="<?= e(url('/admin/conferencias')) ?>">Cancelar edición</a><?php endif; ?>
        </div>
        <div class="admin-card-body">
            <form action="<?= e($action) ?>" method="post" class="admin-form-grid">
                <?= Csrf::field() ?>
                <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int)$editConference['id'] ?>"><?php endif; ?>
                <div class="form-group full">
                    <label class="form-label">Título *</label>
                    <input class="form-control" type="text" name="title" required value="<?= e($val('title')) ?>">
                </div>
                <div class="form-group full">
                    <label class="form-label">Descripción</label>
                    <textarea class="form-control" name="description" rows="4"><?= e($val('description')) ?></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Fecha del evento *</label>
                    <input class="form-control" type="date" name="event_date" required value="<?= e($val('event_date')) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Fecha fin (opcional)</label>
                    <input class="form-control" type="date" name="event_end_date" value="<?= e($val('event_end_date')) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Lugar</label>
                    <input class="form-control" type="text" name="location" value="<?= e($val('location')) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Enlace (opcional)</label>
                    <input class="form-control" type="url" name="event_url" value="<?= e($val('event_url')) ?>" placeholder="https://...">
                </div>
                <div class="form-group full">
                    <label class="inline-check"><input type="checkbox" name="is_visible" value="1" <?= (int)$val('is_visible', 1) === 1 ? 'checked' : '' ?>> Visible en la web</label>
                </div>
                <div class="form-group full admin-form-actions">
                    <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Actualizar conferencia' : 'Agregar conferencia' ?></button>
                </div>
            </form>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="admin-card-title">Conferencias registradas</h2>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead><tr><th>Fecha</th><th>Título</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody>
                    <?php foreach ($conferences as $c): ?>
                        <?php $future = is_future_date($c['event_date']); ?>
                        <tr>
                            <td class="td-muted" style="white-space:nowrap;"><?= e(format_date_short($c['event_date'])) ?></td>
                            <td>
                                <div class="td-title"><?= e(str_limit((string)$c['title'], 60)) ?></div>
                                <div class="td-muted"><?= e(str_limit((string)$c['location'], 50)) ?></div>
                            </td>
                            <td><?= $future ? '<span class="badge badge-upcoming">Próximo</span>' : '<span class="badge badge-past">Pasado</span>' ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn-icon" href="<?= e(url('/admin/conferencias?edit=' . $c['id'])) ?>" title="Editar"><i class="fa-solid fa-pen"></i></a>
                                    <form action="<?= e(url('/admin/conferencias/eliminar')) ?>" method="post" onsubmit="return confirm('¿Eliminar esta conferencia?');">
                                        <?= Csrf::field() ?>
                                        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                        <button type="submit" class="btn-icon danger" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($conferences)): ?><tr><td colspan="4" class="td-muted">No hay conferencias registradas.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
