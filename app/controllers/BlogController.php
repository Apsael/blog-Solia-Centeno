<?php
declare(strict_types=1);

final class BlogController extends Controller
{
    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $category = trim((string)($_GET['categoria'] ?? ''));
        $category = $category !== '' ? $category : null;
        $perPage = 9;
        $total = Post::countPublished($category);
        $pagination = paginate($total, $perPage, $page);
        $posts = Post::published($perPage, $pagination['offset'], $category);
        $categories = Post::categories();

        $this->view('blog/index', [
            'pageTitle' => 'Blog',
            'pageDescription' => 'Reflexiones, autoconocimiento y crecimiento personal en el blog de Solia Centeno.',
            'posts' => $posts,
            'pagination' => $pagination,
            'categories' => $categories,
            'activeCategory' => $category,
        ]);
    }

    public function show(): void
    {
        $slug = trim((string)($_GET['slug'] ?? ''));
        if ($slug === '') {
            $this->redirect('/blog');
        }
        $post = Post::findBySlug($slug);
        if (!$post || ($post['status'] ?? '') !== 'published') {
            (new PageController())->notFound();
            return;
        }

        Post::incrementViews((int)$post['id']);
        $post['views'] = (int)$post['views'] + 1;
        $comments = Comment::approvedForPost((int)$post['id']);
        $liked = false;
        $saved = false;
        if (Auth::check()) {
            $liked = PostLike::isLiked((int)$post['id'], Auth::id());
            $saved = SavedPost::isSaved((int)$post['id'], Auth::id());
        }
        $related = array_filter(Post::latest(4), fn($p) => (int)$p['id'] !== (int)$post['id']);
        $related = array_slice(array_values($related), 0, 3);

        $this->view('blog/show', [
            'pageTitle' => (string)$post['title'],
            'pageDescription' => (string)($post['excerpt'] ?: excerpt((string)$post['content'], 160)),
            'post' => $post,
            'comments' => $comments,
            'liked' => $liked,
            'saved' => $saved,
            'related' => $related,
            'pageOgImage' => $post['cover_image'] ? upload_url($post['cover_image']) : asset('img/logo-solia.png'),
        ]);
    }

    public function comment(): void
    {
        if (!is_post()) $this->redirect('/blog');
        require_csrf();
        require_auth();

        $postId = (int)($_POST['post_id'] ?? 0);
        $post = Post::findById($postId);
        $body = trim((string)($_POST['body'] ?? ''));
        $redirectTo = $post ? '/blog/' . $post['slug'] . '#comentarios' : '/blog';

        if (!$post || ($post['status'] ?? '') !== 'published') {
            Session::flash('error', 'La publicación no existe o no está disponible.');
            $this->redirect('/blog');
        }
        if (mb_strlen($body) < 5 || mb_strlen($body) > 2000) {
            store_old(['body' => $body]);
            Session::flash('error', 'El comentario debe tener entre 5 y 2000 caracteres.');
            $this->redirect($redirectTo);
        }

        $user = Auth::user();
        $analysis = spam_score((string)$user['name'], (string)$user['email'], $body);
        $status = $analysis['is_spam'] ? 'pending' : 'approved';

        Comment::create([
            'post_id' => $postId,
            'user_id' => (int)$user['id'],
            'body' => $body,
            'status' => $status,
            'is_spam' => $analysis['is_spam'],
            'spam_score' => $analysis['score'],
            'spam_reasons' => implode(', ', $analysis['reasons']),
            'ip_address' => substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
        ]);

        clear_old();
        if ($analysis['is_spam']) {
            Session::flash('info', 'Tu comentario fue recibido y quedó en revisión para evitar spam. Será publicado una vez aprobado.');
        } else {
            Session::flash('success', 'Tu comentario fue publicado correctamente.');
        }
        $this->redirect($redirectTo);
    }

    public function updateComment(): void
    {
        if (!is_post()) $this->redirect('/blog');
        require_csrf();
        require_auth();

        $commentId = (int)($_POST['comment_id'] ?? 0);
        $comment = Comment::findById($commentId);
        $body = trim((string)($_POST['body'] ?? ''));

        $post = $comment ? Post::findById((int)$comment['post_id']) : null;
        $redirectTo = $post ? '/blog/' . $post['slug'] . '#comentarios' : '/blog';

        if (!$comment) {
            Session::flash('error', 'El comentario no existe.');
            $this->redirect($redirectTo);
        }
        $isOwner = (int)$comment['user_id'] === (int)Auth::id();
        if (!$isOwner && !Auth::isAdmin()) {
            Session::flash('error', 'No tienes permiso para editar este comentario.');
            $this->redirect($redirectTo);
        }
        if (mb_strlen($body) < 5 || mb_strlen($body) > 2000) {
            Session::flash('error', 'El comentario debe tener entre 5 y 2000 caracteres.');
            $this->redirect($redirectTo);
        }

        Comment::updateBody($commentId, $body);
        Session::flash('success', 'Tu comentario fue actualizado.');
        $this->redirect($redirectTo);
    }

    public function deleteComment(): void
    {
        if (!is_post()) $this->redirect('/blog');
        require_csrf();
        require_auth();

        $commentId = (int)($_POST['comment_id'] ?? 0);
        $comment = Comment::findById($commentId);
        $post = $comment ? Post::findById((int)$comment['post_id']) : null;
        $redirectTo = $post ? '/blog/' . $post['slug'] . '#comentarios' : '/blog';

        if (!$comment) {
            Session::flash('error', 'El comentario no existe.');
            $this->redirect($redirectTo);
        }
        $isOwner = (int)$comment['user_id'] === (int)Auth::id();
        if (!$isOwner && !Auth::isAdmin()) {
            Session::flash('error', 'No tienes permiso para eliminar este comentario.');
            $this->redirect($redirectTo);
        }

        Comment::delete($commentId);
        Session::flash('success', 'Comentario eliminado.');
        $this->redirect($redirectTo);
    }

    public function toggleLike(): void
    {
        if (!is_post()) $this->redirect('/blog');
        require_csrf();
        if (!Auth::check()) {
            if ($this->wantsJson()) json_response(['ok' => false, 'error' => 'auth'], 401);
            Session::flash('error', 'Inicia sesión para dar me gusta.');
            $this->redirect('/login');
        }
        $postId = (int)($_POST['post_id'] ?? 0);
        $post = Post::findById($postId);
        if (!$post) {
            if ($this->wantsJson()) json_response(['ok' => false, 'error' => 'not_found'], 404);
            $this->redirect('/blog');
        }
        $result = PostLike::toggle($postId, Auth::id());
        if ($this->wantsJson()) {
            json_response(['ok' => true, 'liked' => $result['liked'], 'count' => $result['count']]);
        }
        $this->redirect('/blog/' . $post['slug']);
    }

    public function toggleSave(): void
    {
        if (!is_post()) $this->redirect('/blog');
        require_csrf();
        if (!Auth::check()) {
            if ($this->wantsJson()) json_response(['ok' => false, 'error' => 'auth'], 401);
            Session::flash('error', 'Inicia sesión para guardar publicaciones.');
            $this->redirect('/login');
        }
        $postId = (int)($_POST['post_id'] ?? 0);
        $post = Post::findById($postId);
        if (!$post) {
            if ($this->wantsJson()) json_response(['ok' => false, 'error' => 'not_found'], 404);
            $this->redirect('/blog');
        }
        $result = SavedPost::toggle($postId, Auth::id());
        if ($this->wantsJson()) {
            json_response(['ok' => true, 'saved' => $result['saved']]);
        }
        Session::flash('success', $result['saved'] ? 'Publicación guardada en tu perfil.' : 'Publicación eliminada de guardados.');
        $this->redirect('/blog/' . $post['slug']);
    }

    private function wantsJson(): bool
    {
        $accept = (string)($_SERVER['HTTP_ACCEPT'] ?? '');
        $xrw = (string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '');
        return str_contains($accept, 'application/json') || strtolower($xrw) === 'xmlhttprequest';
    }
}
