<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    $url = str_starts_with($path, 'http') ? $path : APP_URL . $path;
    header('Location: ' . $url);
    exit;
}

function url(string $path = ''): string
{
    return APP_URL . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('public/' . ltrim($path, '/'));
}

function upload_url(?string $path): string
{
    if (!$path) return '';
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) return $path;
    $path = ltrim($path, '/');
    if (str_starts_with($path, 'img/')) return asset($path);
    return UPLOADS_URL . '/' . $path;
}

function old(string $key, string $default = ''): string
{
    $old = Session::get('_old', []);
    if (is_array($old) && array_key_exists($key, $old)) {
        return (string)$old[$key];
    }
    return $default;
}

function store_old(array $data): void
{
    Session::set('_old', $data);
}

function clear_old(): void
{
    Session::forget('_old');
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function require_csrf(): void
{
    if (!Csrf::validate($_POST['_csrf'] ?? null)) {
        http_response_code(419);
        Session::flash('error', 'La sesión expiró. Por favor, intenta nuevamente.');
        $back = $_SERVER['HTTP_REFERER'] ?? url('/');
        header('Location: ' . $back);
        exit;
    }
}

function require_auth(): void
{
    if (!Auth::check()) {
        Session::flash('error', 'Debes iniciar sesión para continuar.');
        redirect('/login');
    }
}

function require_admin(): void
{
    if (!Auth::isAdmin()) {
        Session::flash('error', 'No tienes permisos para acceder a esta sección.');
        redirect('/');
    }
}

function slugify(string $text): string
{
    $text = trim(mb_strtolower($text, 'UTF-8'));
    $replacements = [
        'á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','ü'=>'u',
        'Á'=>'a','É'=>'e','Í'=>'i','Ó'=>'o','Ú'=>'u','Ñ'=>'n','Ü'=>'u',
    ];
    $text = strtr($text, $replacements);
    $text = preg_replace('/[^a-z0-9]+/u', '-', $text) ?? $text;
    $text = trim($text, '-');
    return $text !== '' ? $text : 'item-' . bin2hex(random_bytes(3));
}

function excerpt(string $html, int $limit = 160): string
{
    $text = trim(preg_replace('/\s+/u', ' ', strip_tags($html)) ?? '');
    if (mb_strlen($text, 'UTF-8') <= $limit) return $text;
    return rtrim(mb_substr($text, 0, $limit - 1, 'UTF-8')) . '…';
}

function format_date(?string $date, string $format = "d 'de' MMMM 'de' yyyy"): string
{
    if (!$date) return '';
    $ts = strtotime($date);
    if ($ts === false) return $date;
    $months = [1=>'enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    $day = date('j', $ts);
    $month = $months[(int)date('n', $ts)];
    $year = date('Y', $ts);
    if (str_contains($format, 'HH:mm')) {
        return $day . ' de ' . $month . ' de ' . $year . ', ' . date('H:i', $ts);
    }
    return $day . ' de ' . $month . ' de ' . $year;
}

function format_date_short(?string $date): string
{
    if (!$date) return '';
    $ts = strtotime($date);
    if ($ts === false) return $date;
    $months = [1=>'ene','feb','mar','abr','may','jun','jul','ago','sep','oct','nov','dic'];
    return date('j', $ts) . ' ' . $months[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

function is_future_date(?string $date): bool
{
    if (!$date) return false;
    $ts = strtotime($date);
    return $ts !== false && $ts >= strtotime(date('Y-m-d'));
}

function str_limit(string $value, int $limit = 100): string
{
    if (mb_strlen($value, 'UTF-8') <= $limit) return $value;
    return rtrim(mb_substr($value, 0, $limit - 1, 'UTF-8')) . '…';
}

function sanitize_text(string $value): string
{
    return trim(strip_tags($value));
}

function sanitize_html(string $value): string
{
    // Allow a conservative set of tags for blog content authored by admin
    $allowed = '<p><br><strong><b><em><i><u><ul><ol><li><h2><h3><h4><blockquote><a><img><figure><figcaption><hr><span><div>';
    $clean = strip_tags($value, $allowed);
    // Remove on* attributes and javascript: URLs
    $clean = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]*)/iu', '', $clean) ?? $clean;
    $clean = preg_replace('/(href|src)\s*=\s*("[\s]*javascript:[^"]*"|\'[\s]*javascript:[^\']*\')/iu', '$1="#"', $clean) ?? $clean;
    return trim($clean);
}

function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $scriptDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    $candidates = array_values(array_unique(array_filter([
        $scriptDir,
        rtrim(str_replace('\\', '/', dirname($scriptDir)), '/'),
        '/blog-solia/public',
        '/blog-solia',
    ], function ($p) { return $p !== '' && $p !== '/' && $p !== '.'; })));
    usort($candidates, function ($a, $b) { return strlen($b) - strlen($a); });
    foreach ($candidates as $prefix) {
        if ($path === $prefix) { $path = '/'; break; }
        if (str_starts_with($path, $prefix . '/')) {
            $path = substr($path, strlen($prefix)) ?: '/';
            break;
        }
    }
    $path = '/' . trim($path, '/');
    return $path === '//' ? '/' : $path;
}

function nav_active(string $path): string
{
    $current = current_path();
    $path = '/' . trim($path, '/');
    if ($path === '/') {
        return $current === '/' ? 'is-active' : '';
    }
    return ($current === $path || str_starts_with($current, $path . '/')) ? 'is-active' : '';
}
function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function paginate(int $total, int $perPage, int $page): array
{
    $pages = max(1, (int)ceil($total / max(1, $perPage)));
    $page = max(1, min($page, $pages));
    $offset = ($page - 1) * $perPage;
    return ['total' => $total, 'perPage' => $perPage, 'page' => $page, 'pages' => $pages, 'offset' => $offset];
}

function upload_image(array $file, string $subdir, int $maxBytes = 5_000_000): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['path' => null, 'error' => null];
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['path' => null, 'error' => 'Error al subir el archivo.'];
    }
    if (($file['size'] ?? 0) > $maxBytes) {
        return ['path' => null, 'error' => 'La imagen supera el tamaño máximo permitido (5MB).'];
    }
    $tmp = (string)$file['tmp_name'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp) ?: '';
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    if (!isset($allowed[$mime])) {
        return ['path' => null, 'error' => 'Formato de imagen no permitido. Usa JPG, PNG, WEBP o GIF.'];
    }
    $dir = UPLOADS_PATH . '/' . trim($subdir, '/');
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $name = date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $allowed[$mime];
    $dest = $dir . '/' . $name;
    if (!move_uploaded_file($tmp, $dest)) {
        return ['path' => null, 'error' => 'No se pudo guardar la imagen.'];
    }
    return ['path' => trim($subdir, '/') . '/' . $name, 'error' => null];
}

function delete_upload(?string $relativePath): void
{
    if (!$relativePath) return;
    $relativePath = str_replace(['..', '\\'], ['', '/'], $relativePath);
    $full = UPLOADS_PATH . '/' . ltrim($relativePath, '/');
    if (is_file($full)) {
        @unlink($full);
    }
}

function spam_score(string $name, string $email, string $body): array
{
    $score = 0;
    $reasons = [];
    $text = strtolower($name . ' ' . $email . ' ' . $body);

    $linkCount = preg_match_all('/https?:\/\//i', $body) ?: 0;
    if ($linkCount >= 2) { $score += 3; $reasons[] = 'multiples enlaces'; }
    elseif ($linkCount === 1) { $score += 1; $reasons[] = 'contiene enlace'; }

    $keywords = ['crypto','bitcoin','btc','eth','forex','casino','viagra','cialis','porn','xxx','loan','payday','seo service','backlink','telegram','whatsapp +','usdt','binance','investment profit','earn money','click here','buy now'];
    foreach ($keywords as $kw) {
        if (str_contains($text, $kw)) { $score += 2; $reasons[] = 'palabra sospechosa: ' . $kw; }
    }

    if (preg_match('/[А-Яа-яЁё]{6,}/u', $body)) { $score += 2; $reasons[] = 'caracteres cirílicos inusuales'; }
    if (preg_match('/(.)\1{6,}/u', $body)) { $score += 1; $reasons[] = 'repetición excesiva'; }
    if (mb_strlen($body) < 5) { $score += 1; $reasons[] = 'mensaje muy corto'; }
    if (mb_strlen($body) > 2000) { $score += 1; $reasons[] = 'mensaje muy largo'; }
    if (preg_match('/\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}\b/i', $body, $m) && strtolower($m[0]) !== strtolower($email)) {
        $score += 1; $reasons[] = 'email incrustado en el mensaje';
    }

    $isSpam = $score >= 3;
    return ['is_spam' => $isSpam, 'score' => $score, 'reasons' => $reasons];
}

function google_client(): \Google\Client
{
    $client = new \Google\Client();
    $client->setClientId(GOOGLE_CLIENT_ID);
    $client->setClientSecret(GOOGLE_CLIENT_SECRET);
    $client->setRedirectUri(GOOGLE_REDIRECT_URI);
    $client->setHttpClient(new \GuzzleHttp\Client(['timeout' => 15]));
    $client->addScope('openid');
    $client->addScope('email');
    $client->addScope('profile');
    $client->setPrompt('select_account');
    $client->setAccessType('online');
    $client->setIncludeGrantedScopes(true);
    return $client;
}

function google_auth_url(): string
{
    $client = google_client();
    $state = bin2hex(random_bytes(16));
    Session::set('google_oauth_state', $state);
    $client->setState($state);
    return $client->createAuthUrl();
}

function google_fetch_profile_from_code(string $code): ?array
{
    $client = google_client();
    $token = $client->fetchAccessTokenWithAuthCode($code);
    if (!is_array($token) || isset($token['error'])) {
        return null;
    }
    $client->setAccessToken($token);
    $oauth2 = new \Google\Service\Oauth2($client);
    $me = $oauth2->userinfo->get();
    return [
        'sub' => (string)$me->getId(),
        'email' => (string)$me->getEmail(),
        'name' => (string)$me->getName(),
        'picture' => (string)$me->getPicture(),
        'email_verified' => (bool)$me->getVerifiedEmail(),
    ];
}