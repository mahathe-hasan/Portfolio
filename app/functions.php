<?php
require_once __DIR__ . '/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
}
function app_base() {
    $root = str_replace('\\', '/', realpath(dirname(__DIR__)) ?: dirname(__DIR__));
    $docRaw = $_SERVER['DOCUMENT_ROOT'] ?? '';
    $doc  = str_replace('\\', '/', ($docRaw !== '' && realpath($docRaw)) ? realpath($docRaw) : $docRaw);
    $doc  = rtrim($doc, '/');
    if ($doc !== '' && stripos($root, $doc) === 0) {
        $rel = trim(substr($root, strlen($doc)), '/');
        return $rel === '' ? '' : '/' . $rel;
    }
    return '';
}
function app_url($path = '') {
    $base = app_base();
    $path = (string) $path;
    if ($path === '' || $path === '/') {
        return ($base === '' ? '' : $base) . '/';
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    if ($path[0] === '#') {
        return ($base === '' ? '' : $base) . '/' . $path;
    }
    $hash = '';
    if (($pos = strpos($path, '#')) !== false) {
        $hash = substr($path, $pos);
        $path = substr($path, 0, $pos);
    }
    $query = '';
    if (($pos = strpos($path, '?')) !== false) {
        $query = substr($path, $pos);
        $path = substr($path, 0, $pos);
    }
    $clean = ltrim($path, '/');
    if ($clean !== '') {
        $clean = implode('/', array_map('rawurlencode', explode('/', $clean)));
    }
    return ($base === '' ? '' : $base) . ($clean === '' ? '/' : '/' . $clean) . $query . $hash;
}
function absolute_url($path = '') {
    $url = app_url($path);
    if (preg_match('#^https?://#i', $url)) {
        return $url;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443)
        || (strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $scheme = $https ? 'https' : 'http';
    $host = preg_replace('/[^a-z0-9.\-:]/i', '', $_SERVER['HTTP_HOST'] ?? '');
    if ($host === '') {
        return $url;
    }
    return $scheme . '://' . $host . $url;
}
function render_logo($logo) {
    $logo = (string) $logo;
    $dot = strpos($logo, '.');
    if ($dot !== false) {
        return e(substr($logo, 0, $dot)) . '<span class="text-gradient">' . e(substr($logo, $dot)) . '</span>';
    }
    return e($logo);
}
function sorted_featured_projects(array $projects, $limit = 3) {
    $featured = array_values(array_filter($projects, function ($p) {
        return !empty($p['featured']);
    }));
    if (empty($featured)) {
        $featured = array_values($projects);
    }
    usort($featured, function ($a, $b) {
        $oa = isset($a['featured_order']) ? (int) $a['featured_order'] : 999;
        $ob = isset($b['featured_order']) ? (int) $b['featured_order'] : 999;
        return $oa <=> $ob;
    });
    return $limit > 0 ? array_slice($featured, 0, $limit) : $featured;
}
function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_valid($t) { return is_string($t) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $t); }
function cv_href($p) { return $p['cv_url'] !== '' ? app_url($p['cv_url']) : app_url('app/pages/cv.php'); }
function slen($s) { return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s); }
function validate_contact(array $in) {
    $v = [];
    foreach (['name', 'email', 'subject', 'message'] as $k) $v[$k] = is_string($in[$k] ?? null) ? trim($in[$k]) : '';
    $v['name'] = preg_replace('/[\r\n]+/', ' ', $v['name']);
    $v['subject'] = preg_replace('/[\r\n]+/', ' ', $v['subject']);
    $err = [];
    $n = slen($v['name']); if ($n < 2) $err['name'] = 'Please enter your name'; elseif ($n > 100) $err['name'] = 'Name is too long';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $err['email'] = 'Please enter a valid email'; elseif (slen($v['email']) > 255) $err['email'] = 'Email is too long';
    $s = slen($v['subject']); if ($s < 2) $err['subject'] = 'Please add a subject'; elseif ($s > 150) $err['subject'] = 'Subject is too long';
    $m = slen($v['message']); if ($m < 10) $err['message'] = 'Message should be at least 10 characters'; elseif ($m > 2000) $err['message'] = 'Message must be under 2000 characters';
    return [$v, $err];
}
function save_message(array $v) {
    $dir  = dirname(__DIR__) . '/data';
    $file = $dir . '/messages.json';
    if (!is_dir($dir)) {
        if (!@mkdir($dir, 0775, true) && !is_dir($dir)) {
            return false;
        }
    }
    $fp = @fopen($file, 'c+');
    if (!$fp) return false;
    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return false;
    }
    rewind($fp);
    $raw = stream_get_contents($fp);
    $list = json_decode($raw ?: '[]', true);
    if (!is_array($list)) $list = [];
    $v['created_at'] = gmdate('c');
    $list[] = $v;
    $encoded = json_encode($list, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($encoded === false) {
        flock($fp, LOCK_UN);
        fclose($fp);
        return false;
    }
    ftruncate($fp, 0);
    rewind($fp);
    $ok = fwrite($fp, $encoded . "\n") !== false;
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $ok;
}
function load_messages() {
    $f = dirname(__DIR__) . '/data/messages.json';
    $l = is_file($f) ? json_decode((string) file_get_contents($f), true) : [];
    return is_array($l) ? array_reverse($l) : [];
}
function notify_owner(array $v, array $s, array $p) {
    if (empty($s['notify_email']) || !function_exists('mail')) return;
    $host = preg_replace('/^www\./', '', preg_replace('/[^a-z0-9.\-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost'));
    $from = $s['from_email'] ?: "no-reply@$host";
    $body = "Name: {$v['name']}\nEmail: {$v['email']}\nSubject: {$v['subject']}\n\n{$v['message']}\n";
    $h = "From: {$p['logo']} <$from>\r\nReply-To: {$v['email']}\r\nContent-Type: text/plain; charset=UTF-8";
    @mail($s['notify_email'], '=?UTF-8?B?' . base64_encode('New portfolio message: ' . $v['subject']) . '?=', $body, $h);
}
function icon($name, $cls = 'icon') {
    static $p = [
        'arrow' => '<path d="m7 7 10 10"/><path d="M17 7v10H7"/>',
        'up' => '<path d="m5 12 7-7 7 7"/><path d="M12 19V5"/>',
        'left' => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
        'pin' => '<path d="M20 10c0 5-5.5 10.2-7.4 11.8a1 1 0 0 1-1.2 0C9.5 20.2 4 15 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
        'message' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
        'linkedin' => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>',
        'download' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'x' => '<path d="M18 6 6 18M6 6l12 12"/>',
        'cap' => '<path d="M21.4 10.9a1 1 0 0 0 0-1.8L12.8 5.2a2 2 0 0 0-1.7 0L2.6 9.1a1 1 0 0 0 0 1.8l8.6 3.9a2 2 0 0 0 1.7 0z"/><path d="M22 10v6M6 12.5V16a6 6 0 0 0 12 0v-3.5"/>',
        'award' => '<path d="m15.5 12.9 1.5 8.5a.5.5 0 0 1-.8.5l-3.6-2.7a1 1 0 0 0-1.2 0l-3.6 2.7a.5.5 0 0 1-.8-.5l1.5-8.5"/><circle cx="12" cy="8" r="6"/>',
        'briefcase' => '<path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><rect width="20" height="14" x="2" y="6" rx="2"/>',
        'target' => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
        'code' => '<path d="m18 16 4-4-4-4M6 8l-4 4 4 4M14.5 4l-5 16"/>',
        'devices' => '<rect width="20" height="14" x="2" y="3" rx="2"/><path d="M8 21h8M12 17v4"/>',
        'github' => '<path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.4 5.4 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"/><path d="M9 18c-4.51 2-5-2-7-2"/>',
        'mail' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-9 5.7a2 2 0 0 1-2 0L2 7"/>',
        'phone' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
        'send' => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
        'search' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'printer' => '<path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 9V3h12v6"/><rect x="6" y="14" width="12" height="8" rx="1"/>',
        'check' => '<path d="M20 6 9 17l-5-5"/>',
        'refresh' => '<path d="M21 12a9 9 0 0 0-15.7-6L3 8M3 3v5h5M3 12a9 9 0 0 0 15.7 6L21 16M16 16h5v5"/>',
        'external' => '<path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
        'copy' => '<rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>',
    ];
    return '<svg class="' . $cls . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$name] ?? $p['code']) . '</svg>';
}