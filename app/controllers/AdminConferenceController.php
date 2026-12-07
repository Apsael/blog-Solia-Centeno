<?php
declare(strict_types=1);

final class AdminConferenceController extends Controller
{
    private function guard(): void { require_auth(); require_admin(); }

    public function index(): void
    {
        $this->guard();
        $conferences = Conference::all(false);
        $editId = (int)($_GET['edit'] ?? 0);
        $editConference = $editId ? Conference::findById($editId) : null;
        $this->view('admin/conferences/index', [
            'pageTitle' => 'Gestión de conferencias',
            'conferences' => $conferences,
            'editConference' => $editConference,
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/conferencias');
        require_csrf();
        [$data, $error] = $this->collect();
        if ($error) { Session::flash('error', $error); store_old($_POST); $this->redirect('/admin/conferencias'); }
        Conference::create($data);
        clear_old();
        Session::flash('success', 'Conferencia agregada correctamente.');
        $this->redirect('/admin/conferencias');
    }

    public function update(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/conferencias');
        require_csrf();
        $id = (int)($_POST['id'] ?? 0);
        $existing = Conference::findById($id);
        if (!$existing) { Session::flash('error', 'Conferencia no encontrada.'); $this->redirect('/admin/conferencias'); }
        [$data, $error] = $this->collect();
        if ($error) { Session::flash('error', $error); $this->redirect('/admin/conferencias?edit=' . $id); }
        Conference::update($id, $data);
        Session::flash('success', 'Conferencia actualizada.');
        $this->redirect('/admin/conferencias');
    }

    public function delete(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/conferencias');
        require_csrf();
        $id = (int)($_POST['id'] ?? 0);
        if (Conference::findById($id)) {
            Conference::delete($id);
            Session::flash('success', 'Conferencia eliminada.');
        }
        $this->redirect('/admin/conferencias');
    }

    private function collect(): array
    {
        $title = trim((string)($_POST['title'] ?? ''));
        $date = trim((string)($_POST['event_date'] ?? ''));
        if ($title === '' || $date === '') return [null, 'El título y la fecha del evento son obligatorios.'];
        $endDate = trim((string)($_POST['event_end_date'] ?? ''));
        return [[
            'title' => $title,
            'description' => trim((string)($_POST['description'] ?? '')),
            'event_date' => $date,
            'event_end_date' => $endDate !== '' ? $endDate : null,
            'location' => trim((string)($_POST['location'] ?? '')),
            'event_url' => trim((string)($_POST['event_url'] ?? '')),
            'is_visible' => isset($_POST['is_visible']) ? 1 : 0,
        ], null];
    }
}
