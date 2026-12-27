<?php
require_once __DIR__ . '/config.php';
if (!headers_sent()) {
    header_remove('X-Powered-By');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
}
if (session_status() === PHP_SESSION_NONE) {
    $is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443)
        || (strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_start([
        'cookie_httponly'  => true,
        'cookie_secure'    => $is_https,
        'cookie_samesite'  => 'Lax',
        'use_strict_mode'  => true,
        'use_only_cookies' => true,
    ]);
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
function cv_href($p) { return $p['cv_url'] !== '' ? app_url($p['cv_url']) : app_url('cv.php'); }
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
function save_json_file($file, $data) {
    $dir = dirname($file);
    if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
        return false;
    }
    $encoded = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($encoded === false) return false;
    $fp = @fopen($file, 'c+');
    if (!$fp) return false;
    if (!flock($fp, LOCK_EX)) {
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
function delete_message_at($rev_index) {
    $file = dirname(__DIR__) . '/data/messages.json';
    $list = is_file($file) ? json_decode((string) @file_get_contents($file), true) : [];
    if (!is_array($list)) return false;
    $orig_index = count($list) - 1 - (int) $rev_index;
    if (!isset($list[$orig_index])) return false;
    array_splice($list, $orig_index, 1);
    return save_json_file($file, array_values($list));
}
function handle_image_upload($file, $rel_dir, $prefix = 'img') {
    if (empty($file) || !is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return [null, 'Upload failed. Please try a smaller image.'];
    }
    if (($file['size'] ?? 0) > 10 * 1024 * 1024) {
        return [null, 'Image must be under 10 MB.'];
    }
    $tmp = $file['tmp_name'] ?? '';
    if (!is_uploaded_file($tmp)) {
        return [null, 'Invalid uploaded file.'];
    }
    $mime = '';
    if (function_exists('finfo_open')) {
        $fi = finfo_open(FILEINFO_MIME_TYPE);
        if ($fi) {
            $mime = (string) finfo_file($fi, $tmp);
            finfo_close($fi);
        }
    } elseif (function_exists('mime_content_type')) {
        $mime = (string) mime_content_type($tmp);
    }
    $map = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
    if (!isset($map[$mime]) || @getimagesize($tmp) === false) {
        return [null, 'Only valid PNG, JPG, and WEBP images are allowed.'];
    }
    $root = dirname(__DIR__);
    $dir  = $root . '/' . trim($rel_dir, '/');
    if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
        return [null, 'Could not create upload directory.'];
    }
    $slug = preg_replace('/[^a-z0-9\-]+/i', '-', strtolower((string) $prefix));
    $slug = trim($slug, '-') ?: 'img';
    $name = $slug . '-' . substr(bin2hex(random_bytes(3)), 0, 6) . '.' . $map[$mime];
    $dest = $dir . '/' . $name;
    if (!move_uploaded_file($tmp, $dest)) {
        return [null, 'Could not save uploaded image.'];
    }
    return [trim($rel_dir, '/') . '/' . $name, null];
}
function load_analytics() {
    $file = dirname(__DIR__) . '/data/analytics.json';
    $def = [
        'total_views'     => 0,
        'unique_visitors' => 0,
        'pages'           => ['home' => 0, 'about' => 0, 'projects' => 0, 'cv' => 0],
        'devices'         => ['desktop' => 0, 'mobile' => 0, 'tablet' => 0],
        'daily'           => [],
        'visitor_hashes'  => [],
        'recent'          => [],
    ];
    if (!is_file($file)) return $def;
    $data = json_decode((string) @file_get_contents($file), true);
    return is_array($data) ? array_merge($def, $data) : $def;
}
function track_visit($page = 'home') {
    if (!empty($_SESSION['admin_ok'])) return;
    $ua = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
    if ($ua === '' || preg_match('/bot|crawl|spider|slurp|mediapartners|facebookexternalhit|lighthouse|headless/i', $ua)) {
        return;
    }

    $dir  = dirname(__DIR__) . '/data';
    $file = $dir . '/analytics.json';
    if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) return;

    $fp = @fopen($file, 'c+');
    if (!$fp) return;
    if (!flock($fp, LOCK_EX)) { fclose($fp); return; }

    rewind($fp);
    $raw  = stream_get_contents($fp);
    $data = json_decode($raw ?: '{}', true);
    if (!is_array($data)) $data = [];

    $data['total_views']     = (int) ($data['total_views'] ?? 0) + 1;
    $data['unique_visitors'] = (int) ($data['unique_visitors'] ?? 0);
    if (!isset($data['pages']) || !is_array($data['pages'])) $data['pages'] = [];
    if (!isset($data['devices']) || !is_array($data['devices'])) $data['devices'] = ['desktop' => 0, 'mobile' => 0, 'tablet' => 0];
    if (!isset($data['daily']) || !is_array($data['daily'])) $data['daily'] = [];
    if (!isset($data['visitor_hashes']) || !is_array($data['visitor_hashes'])) $data['visitor_hashes'] = [];
    if (!isset($data['recent']) || !is_array($data['recent'])) $data['recent'] = [];

    $page = preg_replace('/[^a-z0-9_\-]/i', '', strtolower((string) $page)) ?: 'home';
    $data['pages'][$page] = (int) ($data['pages'][$page] ?? 0) + 1;

    $device = 'desktop';
    if (preg_match('/ipad|tablet|playbook|silk/i', $ua)) $device = 'tablet';
    elseif (preg_match('/mobile|android|iphone|ipod|blackberry|opera mini|iemobile/i', $ua)) $device = 'mobile';
    $data['devices'][$device] = (int) ($data['devices'][$device] ?? 0) + 1;

    try {
        $tz = new DateTimeZone('Asia/Dhaka');
        $now = new DateTime('now', $tz);
        $today = $now->format('Y-m-d');
        $time_str = $now->format('d M, h:i A');
    } catch (Exception $e) {
        $today = gmdate('Y-m-d');
        $time_str = gmdate('d M, H:i') . ' UTC';
    }

    if (!isset($data['daily'][$today]) || !is_array($data['daily'][$today])) {
        $data['daily'][$today] = ['views' => 0, 'uniques' => 0];
    }
    $data['daily'][$today]['views'] = (int) ($data['daily'][$today]['views'] ?? 0) + 1;

    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    $overall_hash = substr(hash('sha256', $ip . '|' . $ua), 0, 16);
    $daily_hash   = substr(hash('sha256', $today . '|' . $ip . '|' . $ua), 0, 16);

    if (!in_array($overall_hash, $data['visitor_hashes'], true)) {
        $data['unique_visitors']++;
        $data['visitor_hashes'][] = $overall_hash;
        if (count($data['visitor_hashes']) > 5000) {
            $data['visitor_hashes'] = array_slice($data['visitor_hashes'], -5000);
        }
    }
    if (empty($_SESSION['tracked_day']) || $_SESSION['tracked_day'] !== $today || empty($_SESSION['tracked_hash']) || $_SESSION['tracked_hash'] !== $daily_hash) {
        $data['daily'][$today]['uniques'] = (int) ($data['daily'][$today]['uniques'] ?? 0) + 1;
        $_SESSION['tracked_day']  = $today;
        $_SESSION['tracked_hash'] = $daily_hash;
    }

    // Keep last 30 days only
    if (count($data['daily']) > 30) {
        ksort($data['daily']);
        $data['daily'] = array_slice($data['daily'], -30, 30, true);
    }

    $ref = '';
    if (!empty($_SERVER['HTTP_REFERER'])) {
        $ref_host = parse_url((string) $_SERVER['HTTP_REFERER'], PHP_URL_HOST);
        $cur_host = $_SERVER['HTTP_HOST'] ?? '';
        if ($ref_host && stripos($cur_host, $ref_host) === false) {
            $ref = $ref_host;
        }
    }
    array_unshift($data['recent'], [
        'page'   => $page,
        'device' => $device,
        'ref'    => $ref ?: 'Direct',
        'time'   => $time_str,
    ]);
    if (count($data['recent']) > 15) {
        $data['recent'] = array_slice($data['recent'], 0, 15);
    }

    $encoded = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($encoded !== false) {
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, $encoded . "\n");
        fflush($fp);
    }
    flock($fp, LOCK_UN);
    fclose($fp);
}
function send_gmail_smtp($gmail_user, $app_password, $to_email, $reply_to, $from_name, $subject, $body) {
    $gmail_user   = trim((string) $gmail_user);
    $app_password = preg_replace('/\s+/', '', (string) $app_password);
    $to_email     = trim((string) $to_email);
    $reply_to     = preg_replace('/[\r\n]+/', '', trim((string) $reply_to));
    $from_name    = preg_replace('/[\r\n]+/', ' ', trim((string) $from_name));
    $subject      = preg_replace('/[\r\n]+/', ' ', trim((string) $subject));

    if ($gmail_user === '' || $app_password === '' || $to_email === '') return false;

    $ctx = stream_context_create([
        'ssl' => [
            'verify_peer'      => true,
            'verify_peer_name' => true,
        ],
    ]);
    $fp = @stream_socket_client('ssl://smtp.gmail.com:465', $errno, $errstr, 10, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) return false;
    stream_set_timeout($fp, 10);

    $read = function () use ($fp) {
        $resp = '';
        while (($line = fgets($fp, 515)) !== false) {
            $resp .= $line;
            if (strlen($line) >= 4 && $line[3] === ' ') break;
        }
        return $resp;
    };
    $cmd = function ($c, $expect) use ($fp, $read) {
        fwrite($fp, $c . "\r\n");
        $r = $read();
        return strpos($r, (string) $expect) === 0;
    };

    $ok = strpos($read(), '220') === 0
        && $cmd('EHLO localhost', 250)
        && $cmd('AUTH LOGIN', 334)
        && $cmd(base64_encode($gmail_user), 334)
        && $cmd(base64_encode($app_password), 235)
        && $cmd("MAIL FROM:<$gmail_user>", 250)
        && $cmd("RCPT TO:<$to_email>", 250)
        && $cmd('DATA', 354);

    if ($ok) {
        $enc_sub  = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $enc_name = '=?UTF-8?B?' . base64_encode($from_name) . '?=';
        $safe_body = str_replace("\r\n.", "\r\n..", str_replace(["\r\n", "\r"], "\n", $body));
        $safe_body = str_replace("\n", "\r\n", $safe_body);
        $msg  = "From: $enc_name <$gmail_user>\r\n";
        $msg .= "To: <$to_email>\r\n";
        if (filter_var($reply_to, FILTER_VALIDATE_EMAIL)) {
            $msg .= "Reply-To: <$reply_to>\r\n";
        }
        $msg .= "Subject: $enc_sub\r\n";
        $msg .= "MIME-Version: 1.0\r\n";
        $msg .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
        $msg .= $safe_body . "\r\n.";
        $ok = $cmd($msg, 250);
    }
    @fwrite($fp, "QUIT\r\n");
    @fclose($fp);
    return $ok;
}
function notify_owner(array $v, array $s, array $p) {
    $to = trim((string) ($s['notify_email'] ?? $p['email'] ?? ''));
    if ($to === '') return false;

    $subject = 'New Portfolio Message: ' . $v['subject'];
    $body    = "You received a new message from your portfolio ({$p['logo']}).\n\n"
             . "Name: {$v['name']}\n"
             . "Email: {$v['email']}\n"
             . "Subject: {$v['subject']}\n"
             . "----------------------------------------\n\n"
             . "{$v['message']}\n";

    // 1. Prefer Gmail SMTP if configured in Admin Panel (data/admin.json)
    $adm_file = dirname(__DIR__) . '/data/admin.json';
    if (is_file($adm_file)) {
        $adm = json_decode((string) @file_get_contents($adm_file), true);
        if (is_array($adm) && !empty($adm['gmail_user']) && !empty($adm['gmail_app_password'])) {
            $sent = send_gmail_smtp(
                $adm['gmail_user'],
                $adm['gmail_app_password'],
                $to,
                $v['email'],
                $p['logo'] ?? 'TUHIN.DEV',
                $subject,
                $body
            );
            if ($sent) return true;
        }
    }

    // 2. Fallback to PHP mail() on live hosts (skip on localhost)
    if (!function_exists('mail')) return false;
    $raw_host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
    if (strpos($raw_host, 'localhost') === 0 || strpos($raw_host, '127.0.0.1') === 0) return false;
    $host = preg_replace('/^www\./', '', preg_replace('/[^a-z0-9.\-]/i', '', $raw_host));
    $from = $s['from_email'] ?: "no-reply@$host";
    $reply = preg_replace('/[\r\n]+/', '', $v['email']);
    $h = "From: {$p['logo']} <$from>\r\nReply-To: $reply\r\nContent-Type: text/plain; charset=UTF-8";
    return @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $h);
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