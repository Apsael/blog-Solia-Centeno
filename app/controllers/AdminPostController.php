<?php
declare(strict_types=1);

final class AdminPostController extends Controller
{
    private function guard(): void { require_auth(); require_admin(); }

    public function index(): void
    {
        $this->guard();
        $posts = Post::allForAdmin();
        $this->view('admin/posts/index', ['pageTitle' => 'Gestión de publicaciones', 'posts' => $posts], 'layouts/admin');
    }

    public function create(): void
    {
        $this->guard();
        $this->view('admin/posts/form', ['pageTitle' => 'Nueva publicación', 'post' => null], 'layouts/admin');
    }

    public function store(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/posts');
        require_csrf();
        [$data, $error] = $this->collectData(null);
        if ($error) { Session::flash('error', $error); store_old($_POST); $this->redirect('/admin/posts/crear'); }
        Post::create($data);
        clear_old();
        Session::flash('success', 'Publicación creada correctamente.');
        $this->redirect('/admin/posts');
    }

    public function edit(): void
    {
        $this->guard();
        $id = (int)($_GET['id'] ?? 0);
        $post = Post::findById($id);
        if (!$post) { Session::flash('error', 'Publicación no encontrada.'); $this->redirect('/admin/posts'); }
        $this->view('admin/posts/form', ['pageTitle' => 'Editar publicación', 'post' => $post], 'layouts/admin');
    }

    public function update(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/posts');
        require_csrf();
        $id = (int)($_POST['id'] ?? 0);
        $existing = Post::findById($id);
        if (!$existing) { Session::flash('error', 'Publicación no encontrada.'); $this->redirect('/admin/posts'); }
        [$data, $error] = $this->collectData($existing);
        if ($error) { Session::flash('error', $error); store_old($_POST); $this->redirect('/admin/posts/editar?id=' . $id); }
        Post::update($id, $data);
        clear_old();
        Session::flash('success', 'Publicación actualizada.');
        $this->redirect('/admin/posts');
    }

    public function delete(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/posts');
        require_csrf();
        $id = (int)($_POST['id'] ?? 0);
        $post = Post::findById($id);
        if ($post) {
            if (!empty($post['cover_image'])) delete_upload((string)$post['cover_image']);
            Post::delete($id);
            Session::flash('success', 'Publicación eliminada.');
        }
        $this->redirect('/admin/posts');
    }

    private function collectData(?array $existing): array
    {
        $title = trim((string)($_POST['title'] ?? ''));
        $slug = slugify((string)($_POST['slug'] ?? $title));
        $excerptInput = trim((string)($_POST['excerpt'] ?? ''));
        $content = sanitize_html((string)($_POST['content'] ?? ''));
        $category = trim((string)($_POST['category'] ?? ''));
        $status = (string)($_POST['status'] ?? 'draft');
        $publishedAt = trim((string)($_POST['published_at'] ?? ''));

        if ($title === '' || $content === '') return [null, 'El título y el contenido son obligatorios.'];
        if (!in_array($status, ['draft','published'], true)) $status = 'draft';
        if ($publishedAt === '') $publishedAt = date('Y-m-d H:i:s');
        else $publishedAt = date('Y-m-d H:i:s', strtotime($publishedAt));

        $cover = $existing['cover_image'] ?? null;
        $upload = upload_image($_FILES['cover_image'] ?? [], 'blog', 5_000_000);
        if ($upload['error']) return [null, $upload['error']];
        if ($upload['path']) {
            if (!empty($cover)) delete_upload((string)$cover);
            $cover = $upload['path'];
        }
        if (isset($_POST['remove_cover']) && $_POST['remove_cover'] === '1') {
            if (!empty($cover)) delete_upload((string)$cover);
            $cover = null;
        }

        $excerpt = $excerptInput !== '' ? $excerptInput : excerpt($content, 180);

        // unique slug
        $baseSlug = $slug;
        $pdo = Database::connection();
        $i = 1;
        while (true) {
            $stmt = $pdo->prepare('SELECT id FROM posts WHERE slug = ? LIMIT 1');
            $stmt->execute([$slug]);
            $row = $stmt->fetch();
            if (!$row || ($existing && (int)$row['id'] === (int)$existing['id'])) break;
            $slug = $baseSlug . '-' . $i;
            $i++;
        }

        return [[
            'author_id' => Auth::id(),
            'title' => $title,
            'slug' => $slug,
            'excerpt' => $excerpt,
            'content' => $content,
            'cover_image' => $cover,
            'category' => $category,
            'status' => $status,
            'published_at' => $status === 'published' ? $publishedAt : $publishedAt,
        ], null];
    }
}
