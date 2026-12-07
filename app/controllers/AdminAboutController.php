<?php
declare(strict_types=1);

final class AdminAboutController extends Controller
{
    private function guard(): void { require_auth(); require_admin(); }

    public function index(): void
    {
        $this->guard();
        $settings = SiteSetting::all();
        $timeline = TimelineItem::all(false);
        $editId = (int)($_GET['edit_timeline'] ?? 0);
        $editItem = $editId ? TimelineItem::findById($editId) : null;
        $this->view('admin/about/index', [
            'pageTitle' => 'Gestión de "Quién soy"',
            'settings' => $settings,
            'timeline' => $timeline,
            'editItem' => $editItem,
        ], 'layouts/admin');
    }

    public function saveProfile(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/quien-soy');
        require_csrf();
        $fields = [
            'about_name', 'about_intro', 'about_bio', 'about_bio_secondary',
            'about_photo', 'home_hero_title', 'home_hero_subtitle', 'home_intro',
            'contact_whatsapp', 'contact_email_public'
        ];
        foreach ($fields as $field) {
            if (array_key_exists($field, $_POST)) {
                $value = trim((string)$_POST[$field]);
                // allow basic html for bios
                if (in_array($field, ['about_bio','about_bio_secondary','home_intro'], true)) {
                    $value = sanitize_html($value);
                } else {
                    $value = sanitize_text($value);
                }
                SiteSetting::set($field, $value);
            }
        }
        Session::flash('success', 'Información de "Quién soy" actualizada.');
        $this->redirect('/admin/quien-soy');
    }

    public function storeTimeline(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/quien-soy');
        require_csrf();
        $data = $this->collectTimeline();
        if (!$data) { $this->redirect('/admin/quien-soy'); }
        TimelineItem::create($data);
        Session::flash('success', 'Hito agregado a la línea de tiempo.');
        $this->redirect('/admin/quien-soy');
    }

    public function updateTimeline(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/quien-soy');
        require_csrf();
        $id = (int)($_POST['id'] ?? 0);
        if (!TimelineItem::findById($id)) { $this->redirect('/admin/quien-soy'); }
        $data = $this->collectTimeline();
        if (!$data) { $this->redirect('/admin/quien-soy?edit_timeline=' . $id); }
        TimelineItem::update($id, $data);
        Session::flash('success', 'Hito actualizado.');
        $this->redirect('/admin/quien-soy');
    }

    public function deleteTimeline(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/quien-soy');
        require_csrf();
        $id = (int)($_POST['id'] ?? 0);
        if (TimelineItem::findById($id)) {
            TimelineItem::delete($id);
            Session::flash('success', 'Hito eliminado.');
        }
        $this->redirect('/admin/quien-soy');
    }

    private function collectTimeline(): ?array
    {
        $year = trim((string)($_POST['year_label'] ?? ''));
        $title = trim((string)($_POST['title'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        if ($year === '' || $title === '' || $description === '') {
            Session::flash('error', 'Año, título y descripción son obligatorios para el hito.');
            return null;
        }
        return [
            'year_label' => $year,
            'title' => $title,
            'description' => $description,
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'is_visible' => isset($_POST['is_visible']) ? 1 : 0,
        ];
    }
}
