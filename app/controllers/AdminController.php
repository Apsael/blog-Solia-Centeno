<?php
declare(strict_types=1);

final class AdminController extends Controller
{
    private function guard(): void
    {
        require_auth();
        require_admin();
    }

    public function dashboard(): void
    {
        $this->guard();
        $stats = [
            'posts' => Post::countAll(),
            'comments' => Comment::countAll(),
            'pending_spam' => Comment::countPendingSpam(),
            'users' => User::countAll(),
        ];
        $recentComments = Comment::recent(8);
        $topPosts = Post::topByLikes(5);
        $this->view('admin/dashboard', [
            'pageTitle' => 'Panel de administración',
            'stats' => $stats,
            'recentComments' => $recentComments,
            'topPosts' => $topPosts,
        ], 'layouts/admin');
    }

    public function comments(): void
    {
        $this->guard();
        $comments = Comment::recent(100);
        $this->view('admin/comments', [
            'pageTitle' => 'Comentarios recientes',
            'comments' => $comments,
            'mode' => 'all',
        ], 'layouts/admin');
    }

    public function spam(): void
    {
        $this->guard();
        $comments = Comment::pendingSpam(100);
        $this->view('admin/comments', [
            'pageTitle' => 'Revisión de spam',
            'comments' => $comments,
            'mode' => 'spam',
        ], 'layouts/admin');
    }

    public function updateCommentStatus(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/comentarios');
        require_csrf();
        $id = (int)($_POST['id'] ?? 0);
        $status = (string)($_POST['status'] ?? '');
        $allowed = ['approved', 'pending', 'rejected'];
        if ($id && in_array($status, $allowed, true)) {
            Comment::updateStatus($id, $status);
            Session::flash('success', 'Estado del comentario actualizado.');
        }
        $back = $_SERVER['HTTP_REFERER'] ?? url('/admin/comentarios');
        header('Location: ' . $back);
        exit;
    }

    public function deleteComment(): void
    {
        $this->guard();
        if (!is_post()) $this->redirect('/admin/comentarios');
        require_csrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            Comment::delete($id);
            Session::flash('success', 'Comentario eliminado.');
        }
        $back = $_SERVER['HTTP_REFERER'] ?? url('/admin/comentarios');
        header('Location: ' . $back);
        exit;
    }
}
