<?php
declare(strict_types=1);

final class PageController extends Controller
{
    public function home(): void
    {
        $latestPosts = Post::latest(3);
        $books = array_slice(Book::all(true), 0, 2);
        $settings = SiteSetting::all();
        $this->view('pages/home', [
            'pageTitle' => 'Inicio',
            'pageDescription' => 'Sitio oficial de Solia Centeno. Autoconocimiento, libros, conferencias y blog personal.',
            'latestPosts' => $latestPosts,
            'books' => $books,
            'settings' => $settings,
        ]);
    }

    public function about(): void
    {
        $settings = SiteSetting::all();
        $timeline = TimelineItem::all(true);
        $this->view('pages/about', [
            'pageTitle' => 'Quién soy',
            'pageDescription' => 'Conoce la historia, trayectoria y propósito de Solia Centeno de Baglivo.',
            'settings' => $settings,
            'timeline' => $timeline,
        ]);
    }

    public function books(): void
    {
        $books = Book::all(true);
        $this->view('pages/books', [
            'pageTitle' => 'Mis libros',
            'pageDescription' => 'Libros y publicaciones de Solia Centeno de Baglivo.',
            'books' => $books,
        ]);
    }

    public function materials(): void
    {
        $materials = FreeMaterial::all(true);
        $this->view('pages/materials', [
            'pageTitle' => 'Material gratis',
            'pageDescription' => 'Conferencias, conversatorios y recursos gratuitos de Solia Centeno.',
            'materials' => $materials,
        ]);
    }

    public function conferences(): void
    {
        $conferences = Conference::all(true);
        $this->view('pages/conferences', [
            'pageTitle' => 'Conferencias',
            'pageDescription' => 'Conferencias, entrevistas y actividades de Solia Centeno.',
            'conferences' => $conferences,
        ]);
    }

    public function notFound(): void
    {
        http_response_code(404);
        $this->view('pages/404', [
            'pageTitle' => 'Página no encontrada',
            'pageDescription' => 'La página que buscas no existe.',
        ]);
    }
}
