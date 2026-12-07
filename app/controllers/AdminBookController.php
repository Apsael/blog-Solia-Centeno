<?php
declare(strict_types=1);

final class AdminBookController extends Controller
{
    private function guard(): void { require_auth(); require_admin(); }

    public function index(): void
    {
        $this->guard();
        $books = Book::all(false);
        $editId = (int)($_GET['edit'] ?? 0);
        $editBook = $editId ? Book::findById($editId) : null;
        $this->view('admin/books/index', [
            'pageTitle' => 'Gestión de libros',
            'books' => $books,
            'editBook' => $editBook,
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/libros');
        require_csrf();
        [$data, $error] = $this->collect(null);
        if ($error) { Session::flash('error', $error); store_old($_POST); $this->redirect('/admin/libros'); }
        Book::create($data);
        clear_old();
        Session::flash('success', 'Libro agregado correctamente.');
        $this->redirect('/admin/libros');
    }

    public function update(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/libros');
        require_csrf();
        $id = (int)($_POST['id'] ?? 0);
        $existing = Book::findById($id);
        if (!$existing) { Session::flash('error', 'Libro no encontrado.'); $this->redirect('/admin/libros'); }
        [$data, $error] = $this->collect($existing);
        if ($error) { Session::flash('error', $error); $this->redirect('/admin/libros?edit=' . $id); }
        Book::update($id, $data);
        Session::flash('success', 'Libro actualizado.');
        $this->redirect('/admin/libros');
    }

    public function delete(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/libros');
        require_csrf();
        $id = (int)($_POST['id'] ?? 0);
        $book = Book::findById($id);
        if ($book) {
            $cover = (string)($book['cover_image'] ?? '');
            if ($cover && !str_starts_with($cover, 'img/')) delete_upload($cover);
            Book::delete($id);
            Session::flash('success', 'Libro eliminado.');
        }
        $this->redirect('/admin/libros');
    }

    private function collect(?array $existing): array
    {
        $title = trim((string)($_POST['title'] ?? ''));
        if ($title === '') return [null, 'El título del libro es obligatorio.'];
        $cover = $existing['cover_image'] ?? null;
        $upload = upload_image($_FILES['cover_image'] ?? [], 'books', 5_000_000);
        if ($upload['error']) return [null, $upload['error']];
        if ($upload['path']) {
            if (!empty($cover) && !str_starts_with((string)$cover, 'img/')) delete_upload((string)$cover);
            $cover = $upload['path'];
        }
        return [[
            'title' => $title,
            'genre' => trim((string)($_POST['genre'] ?? '')),
            'description' => trim((string)($_POST['description'] ?? '')),
            'cover_image' => $cover,
            'purchase_url' => trim((string)($_POST['purchase_url'] ?? '')),
            'video_url' => trim((string)($_POST['video_url'] ?? '')),
            'details_url' => trim((string)($_POST['details_url'] ?? '')),
            'format_note' => trim((string)($_POST['format_note'] ?? '')),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'is_visible' => isset($_POST['is_visible']) ? 1 : 0,
        ], null];
    }
}
