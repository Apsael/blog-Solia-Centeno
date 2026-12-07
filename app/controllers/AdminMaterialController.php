<?php
declare(strict_types=1);

final class AdminMaterialController extends Controller
{
    private function guard(): void { require_auth(); require_admin(); }

    public function index(): void
    {
        $this->guard();
        $materials = FreeMaterial::all(false);
        $editId = (int)($_GET['edit'] ?? 0);
        $editMaterial = $editId ? FreeMaterial::findById($editId) : null;
        $this->view('admin/materials/index', [
            'pageTitle' => 'Gestión de material gratis',
            'materials' => $materials,
            'editMaterial' => $editMaterial,
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/materiales');
        require_csrf();
        [$data, $error] = $this->collect(null);
        if ($error) { Session::flash('error', $error); store_old($_POST); $this->redirect('/admin/materiales'); }
        FreeMaterial::create($data);
        clear_old();
        Session::flash('success', 'Material agregado correctamente.');
        $this->redirect('/admin/materiales');
    }

    public function update(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/materiales');
        require_csrf();
        $id = (int)($_POST['id'] ?? 0);
        $existing = FreeMaterial::findById($id);
        if (!$existing) { Session::flash('error', 'Material no encontrado.'); $this->redirect('/admin/materiales'); }
        [$data, $error] = $this->collect($existing);
        if ($error) { Session::flash('error', $error); $this->redirect('/admin/materiales?edit=' . $id); }
        FreeMaterial::update($id, $data);
        Session::flash('success', 'Material actualizado.');
        $this->redirect('/admin/materiales');
    }

    public function delete(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/materiales');
        require_csrf();
        $id = (int)($_POST['id'] ?? 0);
        $item = FreeMaterial::findById($id);
        if ($item) {
            if (!empty($item['cover_image'])) delete_upload((string)$item['cover_image']);
            FreeMaterial::delete($id);
            Session::flash('success', 'Material eliminado.');
        }
        $this->redirect('/admin/materiales');
    }

    private function collect(?array $existing): array
    {
        $title = trim((string)($_POST['title'] ?? ''));
        $url = trim((string)($_POST['resource_url'] ?? ''));
        if ($title === '' || $url === '') return [null, 'El título y el enlace del recurso son obligatorios.'];
        $cover = $existing['cover_image'] ?? null;
        $upload = upload_image($_FILES['cover_image'] ?? [], 'materials', 5_000_000);
        if ($upload['error']) return [null, $upload['error']];
        if ($upload['path']) {
            if (!empty($cover)) delete_upload((string)$cover);
            $cover = $upload['path'];
        }
        return [[
            'title' => $title,
            'description' => trim((string)($_POST['description'] ?? '')),
            'material_type' => trim((string)($_POST['material_type'] ?? 'Video')),
            'resource_url' => $url,
            'cover_image' => $cover,
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'is_visible' => isset($_POST['is_visible']) ? 1 : 0,
        ], null];
    }
}
