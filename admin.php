<?php
/**
 * TUHIN.DEV — JSON-Based Admin Panel
 * Author: MD. MAHATHE HASAN TUHIN
 */
require_once __DIR__ . '/includes/functions.php';
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store, no-cache, must-revalidate');

$admin_file     = __DIR__ . '/data/admin.json';
$portfolio_file = __DIR__ . '/data/portfolio.json';

$admin_cfg      = is_file($admin_file) ? json_decode((string) @file_get_contents($admin_file), true) : [];
$has_admin      = is_array($admin_cfg) && !empty($admin_cfg['password_hash']);
$access_hash    = (is_array($admin_cfg) && !empty($admin_cfg['access_key_hash'])) ? (string) $admin_cfg['access_key_hash'] : '';

/* Stealth Gate: when a Secret Access Key is set, anyone without it gets 404 */
if ($has_admin && $access_hash !== '' && empty($_SESSION['admin_ok'])) {
    $given_key = (string) ($_GET['access'] ?? '');
    if ($given_key !== '' && password_verify($given_key, $access_hash)) {
        $_SESSION['admin_gate_ok'] = true;
    }
    if (empty($_SESSION['admin_gate_ok'])) {
        require __DIR__ . '/error/404.php';
        exit;
    }
}

function admin_redirect($tab = 'messages', $msg = '', $err = false) {
    if ($msg !== '') {
        $_SESSION['admin_flash'] = ['msg' => $msg, 'err' => $err];
    }
    $url = app_url('admin.php') . ($tab ? '?tab=' . rawurlencode($tab) : '');
    header('Location: ' . $url, true, 303);
    exit;
}

$flash = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);

$auth_error = '';

/* ================= AUTH ACTIONS ================= */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $auth_error = 'Session expired. Please refresh and try again.';
        if (!empty($_SESSION['admin_ok'])) {
            admin_redirect($_POST['tab'] ?? 'messages', $auth_error, true);
        }
    } elseif ($action === 'setup' && !$has_admin) {
        $akey = trim((string) ($_POST['access_key'] ?? ''));
        $pw1  = (string) ($_POST['password'] ?? '');
        $pw2  = (string) ($_POST['confirm'] ?? '');
        if (strlen($akey) < 6 || !preg_match('/^[a-zA-Z0-9_\-]+$/', $akey)) {
            $auth_error = 'Secret Access Key must be at least 6 characters (letters, numbers, - or _ only).';
        } elseif (strlen($pw1) < 6) {
            $auth_error = 'Password must be at least 6 characters.';
        } elseif ($pw1 !== $pw2) {
            $auth_error = 'Passwords do not match.';
        } else {
            $ok = save_json_file($admin_file, [
                'access_key_hash' => password_hash($akey, PASSWORD_DEFAULT),
                'password_hash'   => password_hash($pw1, PASSWORD_DEFAULT),
                'created_at'      => gmdate('c'),
            ]);
            if ($ok) {
                session_regenerate_id(true);
                $_SESSION['admin_ok'] = true;
                $_SESSION['admin_gate_ok'] = true;
                $bookmark = absolute_url('admin.php') . '?access=' . rawurlencode($akey);
                admin_redirect('security', 'Setup complete! Bookmark your private URL now: ' . $bookmark);
            }
            $auth_error = 'Could not save data/admin.json. Check folder permissions.';
        }
    } elseif ($action === 'login' && $has_admin) {
        $lock_until = (int) ($_SESSION['admin_lock_until'] ?? 0);
        if ($lock_until > time()) {
            $mins = max(1, (int) ceil(($lock_until - time()) / 60));
            $auth_error = "Too many failed attempts. Please wait {$mins} minute(s) and try again.";
        } else {
            $pw = (string) ($_POST['password'] ?? '');
            if (password_verify($pw, (string) $admin_cfg['password_hash'])) {
                session_regenerate_id(true);
                unset($_SESSION['admin_fails'], $_SESSION['admin_lock_until']);
                $_SESSION['admin_ok'] = true;
                admin_redirect('analytics', 'Welcome back!');
            }
            $fails = (int) ($_SESSION['admin_fails'] ?? 0) + 1;
            $_SESSION['admin_fails'] = $fails;
            if ($fails >= 5) {
                $_SESSION['admin_lock_until'] = time() + 600;
                $_SESSION['admin_fails'] = 0;
                $auth_error = 'Too many failed attempts. Login locked for 10 minutes.';
            } else {
                sleep(1);
                $left = 5 - $fails;
                $auth_error = "Incorrect password. {$left} attempt(s) remaining.";
            }
        }
    } elseif ($action === 'logout') {
        unset($_SESSION['admin_ok'], $_SESSION['admin_gate_ok']);
        session_regenerate_id(true);
        header('Location: ' . app_url(''), true, 303);
        exit;
    } elseif (!empty($_SESSION['admin_ok'])) {
        /* ================= DASHBOARD WRITE ACTIONS ================= */
        $current_store = [
            'profile'           => $profile,
            'contact_settings'  => $contact_settings,
            'stats'             => array_values($stats),
            'about'             => $about,
            'primary_skills'    => array_values($primary_skills),
            'additional_skills' => array_values($additional_skills),
            'experience'        => array_values($experience),
            'education'         => array_values($education),
            'certifications'    => array_values($certifications),
            'services'          => array_values($services),
            'projects'          => array_values($projects),
        ];

        if ($action === 'delete_message') {
            $idx = (int) ($_POST['index'] ?? -1);
            if ($idx >= 0 && delete_message_at($idx)) {
                admin_redirect('messages', 'Message deleted.');
            }
            admin_redirect('messages', 'Could not delete message.', true);
        }

        if ($action === 'save_project') {
            $edit_idx = isset($_POST['edit_index']) && $_POST['edit_index'] !== '' ? (int) $_POST['edit_index'] : -1;
            $title    = trim((string) ($_POST['title'] ?? ''));
            $desc     = trim((string) ($_POST['description'] ?? ''));
            $url      = trim((string) ($_POST['url'] ?? ''));
            $github   = trim((string) ($_POST['github'] ?? ''));
            $img_path = trim((string) ($_POST['existing_image'] ?? ''));
            if (!empty($_POST['remove_image'])) {
                $img_path = '';
            }
            $tech_raw = trim((string) ($_POST['tech'] ?? ''));
            $feat_raw = trim((string) ($_POST['features'] ?? ''));
            $live     = !empty($_POST['live']);
            $featured = !empty($_POST['featured']);
            $order    = max(1, (int) ($_POST['featured_order'] ?? 1));

            if ($title === '' || $desc === '') {
                admin_redirect('projects', 'Project title and description are required.', true);
            }

            [$uploaded_img, $up_err] = handle_image_upload($_FILES['image_file'] ?? null, 'assets/img/projects', $title);
            if ($up_err) {
                admin_redirect('projects', $up_err, true);
            }
            if ($uploaded_img) {
                $img_path = $uploaded_img;
            }

            $techs = array_values(array_filter(array_map('trim', explode(',', $tech_raw))));
            $features = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $feat_raw))));

            $entry = [
                'title'          => $title,
                'description'    => $desc,
                'features'       => $features,
                'image'          => $img_path,
                'tech'           => $techs,
                'url'            => $url,
                'github'         => $github,
                'live'           => $live,
                'featured'       => $featured,
                'featured_order' => $order,
            ];

            if ($edit_idx >= 0 && isset($current_store['projects'][$edit_idx])) {
                $current_store['projects'][$edit_idx] = $entry;
                $msg = 'Project "' . $title . '" updated!';
            } else {
                $current_store['projects'][] = $entry;
                $msg = 'Project "' . $title . '" added!';
            }

            if (save_json_file($portfolio_file, $current_store)) {
                admin_redirect('projects', $msg);
            }
            admin_redirect('projects', 'Could not save data/portfolio.json.', true);
        }

        if ($action === 'delete_project') {
            $idx = (int) ($_POST['index'] ?? -1);
            if (isset($current_store['projects'][$idx])) {
                array_splice($current_store['projects'], $idx, 1);
                $current_store['projects'] = array_values($current_store['projects']);
                if (save_json_file($portfolio_file, $current_store)) {
                    admin_redirect('projects', 'Project deleted.');
                }
            }
            admin_redirect('projects', 'Could not delete project.', true);
        }

        if ($action === 'save_profile') {
            $fields = ['name', 'logo', 'title', 'location', 'email', 'phone', 'phone_intl', 'linkedin', 'linkedin_label', 'github', 'github_username', 'intro', 'footer_note'];
            foreach ($fields as $f) {
                if (isset($_POST[$f])) {
                    $current_store['profile'][$f] = trim((string) $_POST[$f]);
                }
            }

            [$uploaded_photo, $up_err] = handle_image_upload($_FILES['photo_file'] ?? null, 'assets/img', 'profile');
            if ($up_err) {
                admin_redirect('profile', $up_err, true);
            }
            if ($uploaded_photo) {
                $current_store['profile']['photo_url'] = $uploaded_photo;
            }

            $stat_vals   = (array) ($_POST['stat_value'] ?? []);
            $stat_labels = (array) ($_POST['stat_label'] ?? []);
            $new_stats   = [];
            foreach ($stat_vals as $i => $sv) {
                $sv = trim((string) $sv);
                $sl = trim((string) ($stat_labels[$i] ?? ''));
                if ($sv !== '' && $sl !== '') {
                    $new_stats[] = ['value' => $sv, 'label' => $sl];
                }
            }
            if (!empty($new_stats)) {
                $current_store['stats'] = $new_stats;
            }

            if (isset($_POST['notify_email'])) {
                $ne = trim((string) $_POST['notify_email']);
                if ($ne === '' || filter_var($ne, FILTER_VALIDATE_EMAIL)) {
                    $current_store['contact_settings']['notify_email'] = $ne;
                }
            }

            if (save_json_file($portfolio_file, $current_store)) {
                admin_redirect('profile', 'Profile, contact & stats updated!');
            }
            admin_redirect('profile', 'Could not save profile changes.', true);
        }

        if ($action === 'save_about') {
            $current_store['about']['lead_prefix'] = trim((string) ($_POST['lead_prefix'] ?? ''));
            $current_store['about']['lead_em']     = trim((string) ($_POST['lead_em'] ?? ''));
            $current_store['about']['lead_suffix'] = trim((string) ($_POST['lead_suffix'] ?? ''));

            $bh = (array) ($_POST['block_heading'] ?? []);
            $bt = (array) ($_POST['block_text'] ?? []);
            $blocks = [];
            foreach ($bh as $i => $h) {
                $h = trim((string) $h);
                $t = trim((string) ($bt[$i] ?? ''));
                if ($h !== '' && $t !== '') {
                    $blocks[] = ['heading' => $h, 'text' => $t];
                }
            }
            if (!empty($blocks)) $current_store['about']['blocks'] = $blocks;

            $hi = (array) ($_POST['hl_icon'] ?? []);
            $ht = (array) ($_POST['hl_title'] ?? []);
            $hd = (array) ($_POST['hl_desc'] ?? []);
            $hls = [];
            foreach ($ht as $i => $title) {
                $title = trim((string) $title);
                $desc  = trim((string) ($hd[$i] ?? ''));
                $ico   = trim((string) ($hi[$i] ?? 'target')) ?: 'target';
                if ($title !== '' && $desc !== '') {
                    $hls[] = [$ico, $title, $desc];
                }
            }
            if (!empty($hls)) $current_store['about']['highlights'] = $hls;

            $ok = save_json_file($portfolio_file, $current_store);
            admin_redirect('about', $ok ? 'About section updated!' : 'Could not save About section.', !$ok);
        }

        if ($action === 'add_primary_skill') {
            $name = trim((string) ($_POST['skill_name'] ?? ''));
            $note = trim((string) ($_POST['skill_note'] ?? ''));
            $slug = trim((string) ($_POST['skill_icon'] ?? ''));
            if ($name === '') admin_redirect('skills', 'Skill name is required.', true);
            $icon_url = '';
            if ($slug !== '') {
                $icon_url = preg_match('#^https?://#i', $slug) ? $slug : devicon(preg_replace('/[^a-z0-9\-]/i', '', strtolower($slug)));
            }
            $current_store['primary_skills'][] = ['name' => $name, 'icon' => $icon_url, 'note' => $note];
            $ok = save_json_file($portfolio_file, $current_store);
            admin_redirect('skills', $ok ? 'Primary skill added!' : 'Could not save skill.', !$ok);
        }

        if ($action === 'delete_primary_skill') {
            $idx = (int) ($_POST['index'] ?? -1);
            if (isset($current_store['primary_skills'][$idx])) {
                array_splice($current_store['primary_skills'], $idx, 1);
                $current_store['primary_skills'] = array_values($current_store['primary_skills']);
                save_json_file($portfolio_file, $current_store);
                admin_redirect('skills', 'Primary skill removed.');
            }
            admin_redirect('skills', 'Skill not found.', true);
        }

        if ($action === 'add_additional_skill') {
            $name = trim((string) ($_POST['add_name'] ?? ''));
            $slug = trim((string) ($_POST['add_icon'] ?? ''));
            if ($name === '') admin_redirect('skills', 'Skill name is required.', true);
            $icon_url = '';
            if ($slug !== '') {
                $icon_url = preg_match('#^https?://#i', $slug) ? $slug : devicon(preg_replace('/[^a-z0-9\-]/i', '', strtolower($slug)));
            }
            $current_store['additional_skills'][] = ['name' => $name, 'icon' => $icon_url];
            $ok = save_json_file($portfolio_file, $current_store);
            admin_redirect('skills', $ok ? 'Additional skill added!' : 'Could not save skill.', !$ok);
        }

        if ($action === 'delete_additional_skill') {
            $idx = (int) ($_POST['index'] ?? -1);
            if (isset($current_store['additional_skills'][$idx])) {
                array_splice($current_store['additional_skills'], $idx, 1);
                $current_store['additional_skills'] = array_values($current_store['additional_skills']);
                save_json_file($portfolio_file, $current_store);
                admin_redirect('skills', 'Additional skill removed.');
            }
            admin_redirect('skills', 'Skill not found.', true);
        }

        if ($action === 'add_service') {
            $stitle = trim((string) ($_POST['srv_title'] ?? ''));
            $sdesc  = trim((string) ($_POST['srv_desc'] ?? ''));
            if ($stitle === '' || $sdesc === '') admin_redirect('skills', 'Service title and description are required.', true);
            $current_store['services'][] = [$stitle, $sdesc];
            $ok = save_json_file($portfolio_file, $current_store);
            admin_redirect('skills', $ok ? 'Service added!' : 'Could not save service.', !$ok);
        }

        if ($action === 'delete_service') {
            $idx = (int) ($_POST['index'] ?? -1);
            if (isset($current_store['services'][$idx])) {
                array_splice($current_store['services'], $idx, 1);
                $current_store['services'] = array_values($current_store['services']);
                save_json_file($portfolio_file, $current_store);
                admin_redirect('skills', 'Service removed.');
            }
            admin_redirect('skills', 'Service not found.', true);
        }

        if ($action === 'add_experience') {
            $role    = trim((string) ($_POST['exp_role'] ?? ''));
            $company = trim((string) ($_POST['exp_company'] ?? ''));
            $period  = trim((string) ($_POST['exp_period'] ?? ''));
            $loc     = trim((string) ($_POST['exp_location'] ?? ''));
            $desc    = trim((string) ($_POST['exp_desc'] ?? ''));
            $hls_raw = trim((string) ($_POST['exp_highlights'] ?? ''));
            if ($role === '' || $company === '') admin_redirect('resume', 'Role and company are required.', true);
            $hls = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $hls_raw))));
            array_unshift($current_store['experience'], [
                'role'        => $role,
                'company'     => $company,
                'period'      => $period,
                'location'    => $loc,
                'description' => $desc,
                'highlights'  => $hls,
            ]);
            $ok = save_json_file($portfolio_file, $current_store);
            admin_redirect('resume', $ok ? 'Experience added!' : 'Could not save experience.', !$ok);
        }

        if ($action === 'delete_experience') {
            $idx = (int) ($_POST['index'] ?? -1);
            if (isset($current_store['experience'][$idx])) {
                array_splice($current_store['experience'], $idx, 1);
                $current_store['experience'] = array_values($current_store['experience']);
                save_json_file($portfolio_file, $current_store);
                admin_redirect('resume', 'Experience removed.');
            }
            admin_redirect('resume', 'Experience not found.', true);
        }

        if ($action === 'add_education') {
            $title = trim((string) ($_POST['edu_title'] ?? ''));
            $det   = trim((string) ($_POST['edu_detail'] ?? ''));
            $inst  = trim((string) ($_POST['edu_institution'] ?? ''));
            if ($title === '') admin_redirect('resume', 'Education title is required.', true);
            array_unshift($current_store['education'], ['title' => $title, 'detail' => $det, 'institution' => $inst]);
            $ok = save_json_file($portfolio_file, $current_store);
            admin_redirect('resume', $ok ? 'Education added!' : 'Could not save education.', !$ok);
        }

        if ($action === 'delete_education') {
            $idx = (int) ($_POST['index'] ?? -1);
            if (isset($current_store['education'][$idx])) {
                array_splice($current_store['education'], $idx, 1);
                $current_store['education'] = array_values($current_store['education']);
                save_json_file($portfolio_file, $current_store);
                admin_redirect('resume', 'Education removed.');
            }
            admin_redirect('resume', 'Education not found.', true);
        }

        if ($action === 'add_certification') {
            $title  = trim((string) ($_POST['cert_title'] ?? ''));
            $level  = trim((string) ($_POST['cert_level'] ?? ''));
            $status = trim((string) ($_POST['cert_status'] ?? 'Completed')) ?: 'Completed';
            if ($title === '') admin_redirect('resume', 'Certificate title is required.', true);
            $current_store['certifications'][] = ['title' => $title, 'level' => $level, 'status' => $status];
            $ok = save_json_file($portfolio_file, $current_store);
            admin_redirect('resume', $ok ? 'Certification added!' : 'Could not save certification.', !$ok);
        }

        if ($action === 'delete_certification') {
            $idx = (int) ($_POST['index'] ?? -1);
            if (isset($current_store['certifications'][$idx])) {
                array_splice($current_store['certifications'], $idx, 1);
                $current_store['certifications'] = array_values($current_store['certifications']);
                save_json_file($portfolio_file, $current_store);
                admin_redirect('resume', 'Certification removed.');
            }
            admin_redirect('resume', 'Certification not found.', true);
        }

        if ($action === 'change_password') {
            $cur = (string) ($_POST['current_password'] ?? '');
            $npw = (string) ($_POST['new_password'] ?? '');
            $cpw = (string) ($_POST['confirm_password'] ?? '');
            if (!password_verify($cur, (string) $admin_cfg['password_hash'])) {
                admin_redirect('security', 'Current password is incorrect.', true);
            }
            if (strlen($npw) < 6) {
                admin_redirect('security', 'New password must be at least 6 characters.', true);
            }
            if ($npw !== $cpw) {
                admin_redirect('security', 'New passwords do not match.', true);
            }
            $admin_cfg['password_hash'] = password_hash($npw, PASSWORD_DEFAULT);
            $admin_cfg['updated_at']    = gmdate('c');
            $ok = save_json_file($admin_file, $admin_cfg);
            admin_redirect('security', $ok ? 'Admin password updated!' : 'Could not update password.', !$ok);
        }

        if ($action === 'save_access_key') {
            $cur  = (string) ($_POST['current_password'] ?? '');
            $akey = trim((string) ($_POST['access_key'] ?? ''));
            if (!password_verify($cur, (string) $admin_cfg['password_hash'])) {
                admin_redirect('security', 'Current password is incorrect.', true);
            }
            if (strlen($akey) < 6 || !preg_match('/^[a-zA-Z0-9_\-]+$/', $akey)) {
                admin_redirect('security', 'Secret Access Key must be at least 6 characters (letters, numbers, - or _ only).', true);
            }
            $admin_cfg['access_key_hash'] = password_hash($akey, PASSWORD_DEFAULT);
            $admin_cfg['updated_at']      = gmdate('c');
            $ok = save_json_file($admin_file, $admin_cfg);
            if ($ok) {
                $bookmark = absolute_url('admin.php') . '?access=' . rawurlencode($akey);
                admin_redirect('security', 'Stealth Access Key saved! Bookmark this private URL: ' . $bookmark);
            }
            admin_redirect('security', 'Could not save Secret Access Key.', true);
        }

        if ($action === 'save_gmail') {
            $gu = trim((string) ($_POST['gmail_user'] ?? ''));
            $gp = preg_replace('/\s+/', '', (string) ($_POST['gmail_app_password'] ?? ''));
            if ($gu !== '' && !filter_var($gu, FILTER_VALIDATE_EMAIL)) {
                admin_redirect('security', 'Please enter a valid Gmail address.', true);
            }
            $admin_cfg['gmail_user'] = $gu;
            if ($gp !== '') {
                $admin_cfg['gmail_app_password'] = $gp;
            } elseif ($gu === '') {
                $admin_cfg['gmail_app_password'] = '';
            }
            $admin_cfg['updated_at'] = gmdate('c');
            $ok = save_json_file($admin_file, $admin_cfg);
            admin_redirect('security', $ok ? 'Gmail SMTP notification settings saved!' : 'Could not save Gmail settings.', !$ok);
        }

        if ($action === 'test_gmail') {
            $gu = (string) ($admin_cfg['gmail_user'] ?? '');
            $gp = (string) ($admin_cfg['gmail_app_password'] ?? '');
            $to = (string) ($contact_settings['notify_email'] ?? $profile['email'] ?? $gu);
            if ($gu === '' || $gp === '') {
                admin_redirect('security', 'Please save your Gmail address and 16-character App Password first.', true);
            }
            $sent = send_gmail_smtp(
                $gu,
                $gp,
                $to,
                $gu,
                $profile['logo'] ?? 'TUHIN.DEV',
                'Test Notification — TUHIN.DEV Portfolio',
                "Success! Your portfolio Gmail notifications are working properly.\n\nWhenever a visitor sends a message from your website, it will arrive here instantly."
            );
            admin_redirect(
                'security',
                $sent ? "Test email sent successfully to {$to}! Check your Gmail inbox." : 'Gmail SMTP failed. Double-check your Gmail address and 16-character Google App Password (and ensure OpenSSL is enabled).',
                !$sent
            );
        }

        if ($action === 'reset_analytics') {
            $ok = save_json_file(__DIR__ . '/data/analytics.json', [
                'total_views'     => 0,
                'unique_visitors' => 0,
                'pages'           => ['home' => 0, 'about' => 0, 'projects' => 0, 'cv' => 0],
                'devices'         => ['desktop' => 0, 'mobile' => 0, 'tablet' => 0],
                'daily'           => [],
                'visitor_hashes'  => [],
                'recent'          => [],
            ]);
            admin_redirect('analytics', $ok ? 'Analytics counters reset to 0.' : 'Could not reset analytics.', !$ok);
        }
    }
}

$logged_in = !empty($_SESSION['admin_ok']) && $has_admin;
$raw_tab   = (string) ($_GET['tab'] ?? 'analytics');
$tab       = in_array($raw_tab, ['analytics', 'messages', 'projects', 'about', 'skills', 'resume', 'profile', 'security'], true) ? $raw_tab : 'analytics';
$messages  = $logged_in ? load_messages() : [];
$analytics = $logged_in ? load_analytics() : [];

try {
    $tz_bd = new DateTimeZone('Asia/Dhaka');
    $today_key = (new DateTime('now', $tz_bd))->format('Y-m-d');
} catch (Exception $e) {
    $today_key = gmdate('Y-m-d');
}
$today_views = (int) ($analytics['daily'][$today_key]['views'] ?? 0);

$edit_proj_idx = isset($_GET['edit']) && is_numeric($_GET['edit']) ? (int) $_GET['edit'] : -1;
$edit_proj     = ($edit_proj_idx >= 0 && isset($projects[$edit_proj_idx])) ? $projects[$edit_proj_idx] : null;
$live_count    = count(array_filter($projects, function ($p) { return !empty($p['live']) && !empty($p['url']); }));
$feat_count    = count(array_filter($projects, function ($p) { return !empty($p['featured']); }));
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <meta name="author" content="MD. MAHATHE HASAN TUHIN">
  <title>Admin Panel — <?= e($profile['logo'] ?? 'TUHIN.DEV') ?></title>
  <link rel="icon" href="<?= e(app_url('favicon.svg')) ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>?v=16">
  <style>
    .adm-wrap { max-width: 74rem; margin: 0 auto; padding: 2rem 1.25rem 4rem; }
    .adm-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.75rem; }
    .adm-brand { font: 800 1.35rem/1 var(--fs); letter-spacing: -0.04em; display: inline-flex; align-items: center; gap: 0.6rem; }
    .adm-pill { font: 500 0.7rem var(--fm); padding: 0.25rem 0.65rem; border-radius: 999px; background: color-mix(in oklab, var(--primary) 18%, transparent); color: var(--electric); border: 1px solid var(--glass-b); }
    .adm-tabs { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.75rem; }
    .adm-tab { padding: 0.55rem 1.15rem; border-radius: 999px; border: 1px solid var(--border); color: var(--muted); font: 600 0.88rem var(--fs); transition: 0.2s; }
    .adm-tab:hover { border-color: var(--electric); color: var(--fg); }
    .adm-tab.active { background: var(--grad); color: #fff; border-color: transparent; }
    .adm-flash { padding: 0.9rem 1.2rem; border-radius: 1rem; margin-bottom: 1.5rem; font-weight: 500; border: 1px solid color-mix(in oklab, var(--success) 45%, transparent); background: color-mix(in oklab, var(--success) 12%, var(--secondary)); color: var(--fg); }
    .adm-flash.err { border-color: color-mix(in oklab, var(--danger) 55%, transparent); background: color-mix(in oklab, var(--danger) 14%, var(--secondary)); }
    .adm-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 1.75rem; }
    @media (min-width: 768px) { .adm-stats { grid-template-columns: repeat(4, 1fr); } }
    .adm-stat { padding: 1.25rem; border-radius: 1.25rem; }
    .adm-stat b { display: block; font: 800 1.9rem/1.1 var(--fd); margin-top: 0.35rem; }
    .adm-msg { padding: 1.35rem; border-radius: 1.25rem; display: grid; gap: 0.7rem; }
    .adm-proj-row { display: grid; gap: 1rem; padding: 1.25rem; border-radius: 1.25rem; align-items: center; }
    @media (min-width: 768px) { .adm-proj-row { grid-template-columns: 7.5rem 1fr auto; } }
    .adm-thumb { width: 100%; aspect-ratio: 16/10; border-radius: 0.75rem; overflow: hidden; background: var(--secondary); display: grid; place-items: center; font: 700 1.1rem var(--fd); color: var(--electric); }
    .adm-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .adm-checks { display: flex; flex-wrap: wrap; gap: 1.25rem; align-items: center; }
    .adm-check { display: inline-flex; align-items: center; gap: 0.45rem; font-size: 0.9rem; cursor: pointer; }
    .adm-check input { width: 1rem; height: 1rem; accent-color: var(--primary); }
    .adm-auth { min-height: 100vh; display: grid; place-items: center; padding: 1.5rem; }
    .adm-auth-card { width: 100%; max-width: 27rem; padding: 2.25rem; border-radius: 1.5rem; display: grid; gap: 1.25rem; }
    .btn-danger { border-color: color-mix(in oklab, var(--danger) 50%, transparent); color: var(--danger); background: transparent; }
    .btn-danger:hover { background: color-mix(in oklab, var(--danger) 15%, transparent); border-color: var(--danger); }
    .adm-upload { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; padding: 1rem; border-radius: 1rem; border: 1px dashed var(--glass-b); background: color-mix(in oklab, var(--secondary) 45%, transparent); }
    .adm-upload-preview { width: 8.5rem; aspect-ratio: 16/10; border-radius: 0.7rem; overflow: hidden; background: var(--secondary); display: grid; place-items: center; font: 600 0.72rem var(--fm); color: var(--muted); flex-shrink: 0; border: 1px solid var(--border); }
    .adm-upload-preview img { width: 100%; height: 100%; object-fit: cover; }
    .adm-upload-body { flex: 1; min-width: 14rem; display: grid; gap: 0.45rem; }
    .adm-bars { display: grid; grid-template-columns: repeat(7, 1fr); gap: 0.6rem; align-items: end; height: 11rem; padding-top: 1.25rem; }
    .adm-bar-col { display: flex; flex-direction: column; align-items: center; gap: 0.45rem; height: 100%; justify-content: flex-end; }
    .adm-bar-track { width: 100%; max-width: 2.5rem; flex: 1; display: flex; align-items: flex-end; background: color-mix(in oklab, var(--secondary) 65%, transparent); border-radius: 0.55rem; overflow: hidden; border: 1px solid var(--border); }
    .adm-bar-fill { width: 100%; background: var(--grad); border-radius: 0.45rem 0.45rem 0 0; min-height: 3px; transition: height 0.4s ease; }
    .adm-prog-row { display: grid; gap: 0.35rem; }
    .adm-prog-track { height: 0.5rem; border-radius: 999px; background: var(--secondary); overflow: hidden; }
    .adm-prog-fill { height: 100%; border-radius: 999px; background: var(--grad); }
    .adm-table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
    .adm-table th, .adm-table td { text-align: left; padding: 0.7rem 0.5rem; border-bottom: 1px solid var(--border); }
    .adm-table th { font: 500 0.72rem var(--fm); text-transform: uppercase; letter-spacing: 0.1em; color: var(--muted); }
  </style>
</head>
<body>

<?php if (!$logged_in): ?>
  <main class="adm-auth">
    <form method="post" class="adm-auth-card glass gradient-border">
      <div>
        <p class="eyebrow"><?= $has_admin ? 'Admin Login' : 'First-Time Setup' ?></p>
        <h1 style="font-size:1.85rem"><?= $has_admin ? 'TUHIN.DEV Admin' : 'Create Admin Password' ?></h1>
        <p class="muted small mt">
          <?= $has_admin ? 'Sign in to manage projects, messages, and profile settings.' : 'Set a strong password to protect your JSON-based Admin Panel.' ?>
        </p>
      </div>

      <?php if ($flash): ?>
        <p class="adm-flash<?= !empty($flash['err']) ? ' err' : '' ?>" style="margin:0"><?= e($flash['msg']) ?></p>
      <?php endif; ?>
      <?php if ($auth_error): ?>
        <p class="adm-flash err" style="margin:0"><?= e($auth_error) ?></p>
      <?php endif; ?>

      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="<?= $has_admin ? 'login' : 'setup' ?>">

      <?php if (!$has_admin): ?>
        <div class="field">
          <label for="access_key">Secret Access Key (hides admin URL)</label>
          <input id="access_key" type="text" name="access_key" placeholder="e.g. tuhin-vault-2026" required autofocus>
          <p class="muted tiny">Without <code>?access=YOUR_KEY</code>, visitors will see a 404 page.</p>
        </div>
      <?php endif; ?>

      <div class="field">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" placeholder="<?= $has_admin ? 'Enter admin password' : 'At least 6 characters' ?>" required<?= $has_admin ? ' autofocus' : '' ?>>
      </div>

      <?php if (!$has_admin): ?>
        <div class="field">
          <label for="confirm">Confirm Password</label>
          <input id="confirm" type="password" name="confirm" placeholder="Repeat password" required>
        </div>
      <?php endif; ?>

      <button type="submit" class="btn btn-hero btn-xl" style="width:100%">
        <?= $has_admin ? 'Sign In to Dashboard' : 'Save Password & Enter' ?>
      </button>

      <a class="muted small center" href="<?= e(app_url('')) ?>">&larr; Back to Portfolio</a>
    </form>
  </main>
<?php else: ?>
  <main class="adm-wrap">
    <header class="adm-top">
      <div class="adm-brand">
        <a href="<?= e(app_url('admin.php')) ?>"><?= render_logo($profile['logo'] ?? 'TUHIN.DEV') ?></a>
        <span class="adm-pill">ADMIN</span>
      </div>
      <div class="row" style="align-items:center;gap:0.65rem">
        <a class="btn btn-glass btn-sm" href="<?= e(app_url('')) ?>" target="_blank" rel="noopener">View Site ↗</a>
        <form method="post">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="logout">
          <button type="submit" class="btn btn-ghost btn-sm">Log Out</button>
        </form>
      </div>
    </header>

    <?php if ($flash): ?>
      <div class="adm-flash<?= !empty($flash['err']) ? ' err' : '' ?>"><?= e($flash['msg']) ?></div>
    <?php endif; ?>
    <?php if ($access_hash === ''): ?>
      <div class="adm-flash err">
        Stealth mode is not active yet — go to the <a href="<?= e(app_url('admin.php?tab=security')) ?>" style="text-decoration:underline;font-weight:700">Security tab</a> to set a Secret Access Key so others get a 404 page.
      </div>
    <?php endif; ?>

    <section class="adm-stats">
      <div class="adm-stat glass">
        <span class="mono tiny muted upper">Total Views</span>
        <b class="text-gradient"><?= (int) ($analytics['total_views'] ?? 0) ?></b>
        <span class="mono tiny muted"><?= $today_views ?> today</span>
      </div>
      <div class="adm-stat glass">
        <span class="mono tiny muted upper">Unique Visitors</span>
        <b class="text-gradient"><?= (int) ($analytics['unique_visitors'] ?? 0) ?></b>
        <span class="mono tiny muted">All-time</span>
      </div>
      <div class="adm-stat glass">
        <span class="mono tiny muted upper">Messages</span>
        <b class="text-gradient"><?= count($messages) ?></b>
        <span class="mono tiny muted">Contact inbox</span>
      </div>
      <div class="adm-stat glass">
        <span class="mono tiny muted upper">Projects</span>
        <b class="text-gradient"><?= count($projects) ?></b>
        <span class="mono tiny muted"><?= $live_count ?> live · <?= $feat_count ?> featured</span>
      </div>
    </section>

    <nav class="adm-tabs" aria-label="Admin sections">
      <a class="adm-tab<?= $tab === 'analytics' ? ' active' : '' ?>" href="<?= e(app_url('admin.php?tab=analytics')) ?>">Analytics</a>
      <a class="adm-tab<?= $tab === 'messages' ? ' active' : '' ?>" href="<?= e(app_url('admin.php?tab=messages')) ?>">Messages (<?= count($messages) ?>)</a>
      <a class="adm-tab<?= $tab === 'projects' ? ' active' : '' ?>" href="<?= e(app_url('admin.php?tab=projects')) ?>">Projects (<?= count($projects) ?>)</a>
      <a class="adm-tab<?= $tab === 'about' ? ' active' : '' ?>" href="<?= e(app_url('admin.php?tab=about')) ?>">About</a>
      <a class="adm-tab<?= $tab === 'skills' ? ' active' : '' ?>" href="<?= e(app_url('admin.php?tab=skills')) ?>">Skills &amp; Services</a>
      <a class="adm-tab<?= $tab === 'resume' ? ' active' : '' ?>" href="<?= e(app_url('admin.php?tab=resume')) ?>">Experience &amp; Edu</a>
      <a class="adm-tab<?= $tab === 'profile' ? ' active' : '' ?>" href="<?= e(app_url('admin.php?tab=profile')) ?>">Profile &amp; Contact</a>
      <a class="adm-tab<?= $tab === 'security' ? ' active' : '' ?>" href="<?= e(app_url('admin.php?tab=security')) ?>">Security</a>
    </nav>

    <?php if ($tab === 'analytics'):
      $days = [];
      $max_day = 1;
      for ($d = 6; $d >= 0; $d--) {
          $dt = isset($tz_bd) ? (new DateTime('now', $tz_bd))->modify("-{$d} days") : (new DateTime())->modify("-{$d} days");
          $k  = $dt->format('Y-m-d');
          $v  = (int) ($analytics['daily'][$k]['views'] ?? 0);
          if ($v > $max_day) $max_day = $v;
          $days[] = ['label' => $dt->format('D'), 'date' => $dt->format('d M'), 'views' => $v];
      }
      $total_v = max(1, (int) ($analytics['total_views'] ?? 0));
      $page_labels = ['home' => 'Home Page', 'projects' => 'Projects Page', 'about' => 'About Page', 'cv' => 'CV / Resume'];
      $dev_labels  = ['mobile' => 'Mobile', 'desktop' => 'Desktop', 'tablet' => 'Tablet'];
    ?>
      <section class="stack" style="gap:1.5rem">
        <div class="card glass gradient-border">
          <div class="between wrap">
            <div>
              <p class="eyebrow">Traffic Trend</p>
              <h2 style="font-size:1.3rem">Last 7 Days Page Views</h2>
            </div>
            <form method="post" onsubmit="return confirm('Reset all visitor analytics to 0?')">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="action" value="reset_analytics">
              <button type="submit" class="btn btn-danger btn-sm">Reset Stats</button>
            </form>
          </div>
          <div class="adm-bars">
            <?php foreach ($days as $day):
              $pct = $day['views'] > 0 ? max(8, round(($day['views'] / $max_day) * 100)) : 0;
            ?>
              <div class="adm-bar-col" title="<?= e($day['date'] . ': ' . $day['views'] . ' views') ?>">
                <span class="mono tiny primary"><?= $day['views'] ?></span>
                <div class="adm-bar-track">
                  <div class="adm-bar-fill" style="height:<?= $pct ?>%"></div>
                </div>
                <span class="mono tiny muted"><?= e($day['label']) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="grid2">
          <div class="card glass">
            <p class="eyebrow">Top Pages</p>
            <div class="stack mt">
              <?php foreach ($page_labels as $pk => $pl):
                $pv = (int) ($analytics['pages'][$pk] ?? 0);
                $pp = round(($pv / $total_v) * 100);
              ?>
                <div class="adm-prog-row">
                  <div class="between">
                    <span class="small"><?= e($pl) ?></span>
                    <span class="mono tiny muted"><?= $pv ?> (<?= $pp ?>%)</span>
                  </div>
                  <div class="adm-prog-track"><div class="adm-prog-fill" style="width:<?= $pp ?>%"></div></div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="card glass">
            <p class="eyebrow">Devices</p>
            <div class="stack mt">
              <?php foreach ($dev_labels as $dk => $dl):
                $dv = (int) ($analytics['devices'][$dk] ?? 0);
                $dp = round(($dv / $total_v) * 100);
              ?>
                <div class="adm-prog-row">
                  <div class="between">
                    <span class="small"><?= e($dl) ?></span>
                    <span class="mono tiny muted"><?= $dv ?> (<?= $dp ?>%)</span>
                  </div>
                  <div class="adm-prog-track"><div class="adm-prog-fill" style="width:<?= $dp ?>%"></div></div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <div class="card glass">
          <p class="eyebrow">Recent Activity</p>
          <h3 style="font-size:1.15rem;margin-bottom:0.75rem">Latest Visits</h3>
          <?php if (empty($analytics['recent'])): ?>
            <p class="muted small">No visits recorded yet. (Note: your own visits while logged into Admin are automatically excluded.)</p>
          <?php else: ?>
            <div style="overflow-x:auto">
              <table class="adm-table">
                <thead>
                  <tr><th>Time (BD)</th><th>Page</th><th>Device</th><th>Source</th></tr>
                </thead>
                <tbody>
                  <?php foreach ($analytics['recent'] as $rv): ?>
                    <tr>
                      <td class="mono tiny muted"><?= e($rv['time'] ?? '') ?></td>
                      <td><?= e(ucfirst((string) ($rv['page'] ?? 'home'))) ?></td>
                      <td class="mono tiny"><?= e(ucfirst((string) ($rv['device'] ?? 'desktop'))) ?></td>
                      <td class="muted small"><?= e($rv['ref'] ?? 'Direct') ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>

    <?php elseif ($tab === 'messages'): ?>
      <section class="stack">
        <?php if (empty($messages)): ?>
          <div class="card glass center">
            <p class="muted">No contact form messages yet.</p>
          </div>
        <?php else: ?>
          <?php foreach ($messages as $i => $m): ?>
            <article class="adm-msg glass gradient-border">
              <div class="between wrap">
                <div>
                  <h2 style="font-size:1.15rem"><?= e($m['subject'] ?? '(No subject)') ?></h2>
                  <p class="muted small">
                    <strong><?= e($m['name'] ?? '') ?></strong> ·
                    <a class="primary" href="mailto:<?= e($m['email'] ?? '') ?>"><?= e($m['email'] ?? '') ?></a> ·
                    <span class="mono tiny"><?= e(!empty($m['created_at']) ? date('d M Y, H:i', strtotime($m['created_at'])) . ' UTC' : '') ?></span>
                  </p>
                </div>
                <div class="row" style="gap:0.5rem">
                  <a class="btn btn-glass btn-sm" href="mailto:<?= e($m['email'] ?? '') ?>?subject=<?= rawurlencode('Re: ' . ($m['subject'] ?? '')) ?>">Reply</a>
                  <form method="post" onsubmit="return confirm('Delete this message?')">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete_message">
                    <input type="hidden" name="index" value="<?= $i ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </div>
              </div>
              <p class="pre small"><?= e($m['message'] ?? '') ?></p>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </section>

    <?php elseif ($tab === 'projects'): ?>
      <section class="stack" style="gap:2rem">
        <form method="post" enctype="multipart/form-data" class="form glass gradient-border">
          <div class="between wrap">
            <h2 style="font-size:1.35rem"><?= $edit_proj ? 'Edit Project: ' . e($edit_proj['title']) : 'Add New Project' ?></h2>
            <?php if ($edit_proj): ?>
              <a class="btn btn-ghost btn-sm" href="<?= e(app_url('admin.php?tab=projects')) ?>">Cancel Edit</a>
            <?php endif; ?>
          </div>

          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="save_project">
          <input type="hidden" name="edit_index" value="<?= $edit_proj ? $edit_proj_idx : '' ?>">

          <div class="two">
            <div class="field">
              <label for="p-title">Project Title *</label>
              <input id="p-title" name="title" required value="<?= e($edit_proj['title'] ?? '') ?>" placeholder="e.g. Portfolio Website">
            </div>
            <div class="field">
              <label for="p-tech">Tech Stack (comma separated)</label>
              <input id="p-tech" name="tech" value="<?= e(implode(', ', (array) ($edit_proj['tech'] ?? []))) ?>" placeholder="HTML5, CSS3, JavaScript, PHP">
            </div>
          </div>

          <div class="field">
            <label for="p-desc">Description *</label>
            <textarea id="p-desc" name="description" rows="3" required placeholder="Short summary of what the project does…"><?= e($edit_proj['description'] ?? '') ?></textarea>
          </div>

          <div class="field">
            <label for="p-feat">Key Highlights (one per line, shown in Quick-View Modal)</label>
            <textarea id="p-feat" name="features" rows="3" placeholder="Responsive mobile-first layout&#10;Fast PHP backend&#10;Clean UI animations"><?= e(implode("\n", (array) ($edit_proj['features'] ?? []))) ?></textarea>
          </div>

          <div class="two">
            <div class="field">
              <label for="p-url">Live Demo URL</label>
              <input id="p-url" name="url" type="url" value="<?= e($edit_proj['url'] ?? '') ?>" placeholder="https://example.com">
            </div>
            <div class="field">
              <label for="p-gh">GitHub Repository URL</label>
              <input id="p-gh" name="github" type="url" value="<?= e($edit_proj['github'] ?? '') ?>" placeholder="https://github.com/...">
            </div>
          </div>

          <?php
          $cur_img     = trim((string) ($edit_proj['image'] ?? ''));
          $cur_has_img = $cur_img !== '' && is_file(__DIR__ . '/' . ltrim($cur_img, '/'));
          ?>
          <input type="hidden" name="existing_image" value="<?= e($cur_img) ?>">
          <div class="field">
            <label for="p-file">Project Screenshot (PNG / JPG / WEBP, max 10MB)</label>
            <div class="adm-upload">
              <div class="adm-upload-preview" id="p-preview">
                <?php if ($cur_has_img): ?>
                  <img src="<?= e(app_url($cur_img)) ?>" alt="Current screenshot">
                <?php else: ?>
                  <span>No Image</span>
                <?php endif; ?>
              </div>
              <div class="adm-upload-body">
                <input id="p-file" name="image_file" type="file" accept="image/png,image/jpeg,image/webp">
                <p class="muted tiny">Choose an image from your device — it uploads automatically to <code>assets/img/projects/</code>.</p>
                <?php if ($cur_has_img): ?>
                  <label class="adm-check tiny muted"><input type="checkbox" name="remove_image" value="1"> Remove current screenshot</label>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <div class="between wrap">
            <div class="adm-checks">
              <label class="adm-check">
                <input type="checkbox" name="live" value="1"<?= !empty($edit_proj['live']) ? ' checked' : '' ?>> Live Website
              </label>
              <label class="adm-check">
                <input type="checkbox" name="featured" value="1"<?= (!$edit_proj || !empty($edit_proj['featured'])) ? ' checked' : '' ?>> Featured on Home
              </label>
              <label class="adm-check">
                Order: <input type="number" name="featured_order" min="1" max="99" value="<?= (int) ($edit_proj['featured_order'] ?? (count($projects) + 1)) ?>" style="width:4.5rem;padding:0.35rem 0.55rem">
              </label>
            </div>
            <button type="submit" class="btn btn-hero"><?= $edit_proj ? 'Update Project' : 'Save Project' ?></button>
          </div>
        </form>

        <div class="stack">
          <?php foreach ($projects as $idx => $p):
            $img = trim((string) ($p['image'] ?? ''));
            $has_img = $img !== '' && is_file(__DIR__ . '/' . ltrim($img, '/'));
          ?>
            <div class="adm-proj-row glass">
              <div class="adm-thumb">
                <?php if ($has_img): ?>
                  <img src="<?= e(app_url($img)) ?>" alt="<?= e($p['title']) ?>">
                <?php else: ?>
                  <span><?= e(strtoupper(substr($p['title'] ?? 'P', 0, 2))) ?></span>
                <?php endif; ?>
              </div>
              <div class="min0">
                <h3 style="font-size:1.1rem"><?= e($p['title']) ?></h3>
                <p class="muted small"><?= e($p['description']) ?></p>
                <p class="mono tiny muted mt">
                  <?= !empty($p['featured']) ? 'Featured #' . (int) ($p['featured_order'] ?? 1) : 'Archive' ?> ·
                  <?= !empty($p['live']) ? 'Live' : 'Offline/Showcase' ?> ·
                  <?= e(implode(', ', (array) ($p['tech'] ?? []))) ?>
                </p>
              </div>
              <div class="row" style="gap:0.5rem">
                <a class="btn btn-glass btn-sm" href="<?= e(app_url('admin.php?tab=projects&edit=' . $idx)) ?>">Edit</a>
                <form method="post" onsubmit="return confirm('Delete this project?')">
                  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="delete_project">
                  <input type="hidden" name="index" value="<?= $idx ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>

    <?php elseif ($tab === 'about'): ?>
      <form method="post" class="form glass gradient-border">
        <h2 style="font-size:1.35rem">About Me Content</h2>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="save_about">

        <p class="eyebrow">Lead Headline</p>
        <div class="field"><label>Lead Prefix</label><input name="lead_prefix" value="<?= e($about['lead_prefix'] ?? '') ?>"></div>
        <div class="two">
          <div class="field"><label>Highlighted Italic Phrase</label><input name="lead_em" value="<?= e($about['lead_em'] ?? '') ?>"></div>
          <div class="field"><label>Lead Suffix</label><input name="lead_suffix" value="<?= e($about['lead_suffix'] ?? '') ?>"></div>
        </div>

        <p class="eyebrow mt">Story Blocks (leave blank to remove, use extra empty slot to add)</p>
        <?php
        $about_blocks = array_values((array) ($about['blocks'] ?? []));
        $about_blocks[] = ['heading' => '', 'text' => ''];
        foreach ($about_blocks as $bi => $blk): ?>
          <div class="two" style="align-items:start">
            <div class="field"><label>Block #<?= $bi + 1 ?> Heading</label><input name="block_heading[]" value="<?= e($blk['heading'] ?? '') ?>" placeholder="e.g. My Philosophy"></div>
            <div class="field"><label>Block #<?= $bi + 1 ?> Paragraph</label><textarea name="block_text[]" rows="2" placeholder="Write paragraph…"><?= e($blk['text'] ?? '') ?></textarea></div>
          </div>
        <?php endforeach; ?>

        <p class="eyebrow mt">Highlight Cards (leave blank to remove, use extra empty slot to add)</p>
        <?php
        $about_hls = array_values((array) ($about['highlights'] ?? []));
        $about_hls[] = ['target', '', ''];
        $icon_opts = ['cap', 'award', 'briefcase', 'target', 'code', 'devices'];
        foreach ($about_hls as $hi => $hl): ?>
          <div class="two">
            <div class="two" style="gap:0.5rem">
              <div class="field">
                <label>Icon #<?= $hi + 1 ?></label>
                <select name="hl_icon[]" style="width:100%;border-radius:1rem;border:1px solid var(--input);background:var(--secondary);padding:0.85rem 0.9rem;color:var(--fg)">
                  <?php foreach ($icon_opts as $io): ?>
                    <option value="<?= $io ?>"<?= (($hl[0] ?? 'target') === $io) ? ' selected' : '' ?>><?= ucfirst($io) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="field"><label>Title #<?= $hi + 1 ?></label><input name="hl_title[]" value="<?= e($hl[1] ?? '') ?>" placeholder="e.g. Frontend Focus"></div>
            </div>
            <div class="field"><label>Subtitle #<?= $hi + 1 ?></label><input name="hl_desc[]" value="<?= e($hl[2] ?? '') ?>" placeholder="Short description"></div>
          </div>
        <?php endforeach; ?>

        <div><button type="submit" class="btn btn-hero btn-xl">Save About Section</button></div>
      </form>

    <?php elseif ($tab === 'skills'): ?>
      <section class="stack" style="gap:2rem">
        <div class="grid2">
          <form method="post" class="form glass gradient-border">
            <h2 style="font-size:1.25rem">Add Primary Skill</h2>
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="add_primary_skill">
            <div class="field"><label>Skill Name *</label><input name="skill_name" required placeholder="e.g. Tailwind CSS"></div>
            <div class="field"><label>Short Note</label><input name="skill_note" placeholder="e.g. Utility-first modern styling"></div>
            <div class="field"><label>Devicon Name (optional)</label><input name="skill_icon" placeholder="e.g. tailwindcss, react, figma, php"></div>
            <div><button type="submit" class="btn btn-hero">Add Primary Skill</button></div>
          </form>

          <form method="post" class="form glass gradient-border">
            <h2 style="font-size:1.25rem">Add Additional Skill</h2>
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="add_additional_skill">
            <div class="field"><label>Skill Name *</label><input name="add_name" required placeholder="e.g. Git & GitHub"></div>
            <div class="field"><label>Devicon Name (optional)</label><input name="add_icon" placeholder="e.g. git, mysql, php, react"></div>
            <div><button type="submit" class="btn btn-hero">Add Additional Skill</button></div>
          </form>
        </div>

        <div class="grid2">
          <div class="card glass">
            <p class="eyebrow">Primary Skills (<?= count($primary_skills) ?>)</p>
            <div class="stack mt">
              <?php foreach ($primary_skills as $si => $sk): ?>
                <div class="between wrap" style="padding:0.65rem 0;border-bottom:1px solid var(--border)">
                  <div><strong><?= e($sk['name']) ?></strong><p class="muted tiny"><?= e($sk['note'] ?? '') ?></p></div>
                  <form method="post" onsubmit="return confirm('Remove this skill?')">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete_primary_skill">
                    <input type="hidden" name="index" value="<?= $si ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="card glass">
            <p class="eyebrow">Additional Skills (<?= count($additional_skills) ?>)</p>
            <div class="stack mt">
              <?php foreach ($additional_skills as $ai => $ask): ?>
                <div class="between wrap" style="padding:0.65rem 0;border-bottom:1px solid var(--border)">
                  <strong><?= e($ask['name']) ?></strong>
                  <form method="post" onsubmit="return confirm('Remove this skill?')">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete_additional_skill">
                    <input type="hidden" name="index" value="<?= $ai ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <form method="post" class="form glass gradient-border">
          <h2 style="font-size:1.25rem">Add Service</h2>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="add_service">
          <div class="two">
            <div class="field"><label>Service Title *</label><input name="srv_title" required placeholder="e.g. Custom Portfolio Website"></div>
            <div class="field"><label>Description *</label><input name="srv_desc" required placeholder="Clean, fast, mobile-first web builds."></div>
          </div>
          <div><button type="submit" class="btn btn-hero">Add Service</button></div>
        </form>

        <div class="card glass">
          <p class="eyebrow">Services (<?= count($services) ?>)</p>
          <div class="stack mt">
            <?php foreach ($services as $vi => $sv): ?>
              <div class="between wrap" style="padding:0.75rem 0;border-bottom:1px solid var(--border)">
                <div><strong><?= sprintf('%02d', $vi + 1) ?>. <?= e($sv[0]) ?></strong><p class="muted small"><?= e($sv[1]) ?></p></div>
                <form method="post" onsubmit="return confirm('Remove this service?')">
                  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="delete_service">
                  <input type="hidden" name="index" value="<?= $vi ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

    <?php elseif ($tab === 'resume'): ?>
      <section class="stack" style="gap:2rem">
        <form method="post" class="form glass gradient-border">
          <h2 style="font-size:1.25rem">Add Experience</h2>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="add_experience">
          <div class="two">
            <div class="field"><label>Role *</label><input name="exp_role" required placeholder="e.g. Frontend Developer"></div>
            <div class="field"><label>Company *</label><input name="exp_company" required placeholder="e.g. NextSphere Technologies"></div>
          </div>
          <div class="two">
            <div class="field"><label>Period</label><input name="exp_period" placeholder="e.g. 2025 – Present"></div>
            <div class="field"><label>Location</label><input name="exp_location" placeholder="e.g. Dhaka, Bangladesh"></div>
          </div>
          <div class="field"><label>Description</label><textarea name="exp_desc" rows="2" placeholder="Summary of your responsibilities…"></textarea></div>
          <div class="field"><label>Bullet Highlights (one per line)</label><textarea name="exp_highlights" rows="3" placeholder="Built responsive UI components&#10;Improved page load speed"></textarea></div>
          <div><button type="submit" class="btn btn-hero">Add Experience</button></div>
        </form>

        <div class="card glass">
          <p class="eyebrow">Experience (<?= count($experience) ?>)</p>
          <div class="stack mt">
            <?php foreach ($experience as $ei => $ex): ?>
              <div class="between wrap" style="padding:0.75rem 0;border-bottom:1px solid var(--border)">
                <div>
                  <strong><?= e($ex['role']) ?></strong> — <span class="primary"><?= e($ex['company']) ?></span>
                  <p class="muted tiny mono"><?= e(trim(($ex['period'] ?? '') . ' · ' . ($ex['location'] ?? ''), ' ·')) ?></p>
                </div>
                <form method="post" onsubmit="return confirm('Remove this experience?')">
                  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="delete_experience">
                  <input type="hidden" name="index" value="<?= $ei ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="grid2">
          <form method="post" class="form glass gradient-border">
            <h2 style="font-size:1.25rem">Add Education</h2>
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="add_education">
            <div class="field"><label>Degree / Title *</label><input name="edu_title" required placeholder="e.g. B.Sc. in CSE"></div>
            <div class="field"><label>Detail / Session</label><input name="edu_detail" placeholder="e.g. Computer Science (2022–2026)"></div>
            <div class="field"><label>Institution</label><input name="edu_institution" placeholder="e.g. Dhaka Polytechnic Institute"></div>
            <div><button type="submit" class="btn btn-hero">Add Education</button></div>
          </form>

          <form method="post" class="form glass gradient-border">
            <h2 style="font-size:1.25rem">Add Certification</h2>
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="add_certification">
            <div class="field"><label>Certificate Title *</label><input name="cert_title" required placeholder="e.g. Modern JavaScript"></div>
            <div class="two">
              <div class="field"><label>Level / Issuer</label><input name="cert_level" placeholder="e.g. Level 4 / NSDA"></div>
              <div class="field"><label>Status</label><input name="cert_status" value="Completed"></div>
            </div>
            <div><button type="submit" class="btn btn-hero">Add Certification</button></div>
          </form>
        </div>

        <div class="grid2">
          <div class="card glass">
            <p class="eyebrow">Education (<?= count($education) ?>)</p>
            <div class="stack mt">
              <?php foreach ($education as $edi => $ed): ?>
                <div class="between wrap" style="padding:0.65rem 0;border-bottom:1px solid var(--border)">
                  <div><strong><?= e($ed['title']) ?></strong><p class="muted tiny"><?= e($ed['detail']) ?><?= !empty($ed['institution']) ? ' — ' . e($ed['institution']) : '' ?></p></div>
                  <form method="post" onsubmit="return confirm('Remove this education entry?')">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete_education">
                    <input type="hidden" name="index" value="<?= $edi ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="card glass">
            <p class="eyebrow">Certifications (<?= count($certifications) ?>)</p>
            <div class="stack mt">
              <?php foreach ($certifications as $ci => $ct): ?>
                <div class="between wrap" style="padding:0.65rem 0;border-bottom:1px solid var(--border)">
                  <div><strong><?= e($ct['title']) ?></strong><p class="muted tiny"><?= e($ct['level']) ?> · <?= e($ct['status']) ?></p></div>
                  <form method="post" onsubmit="return confirm('Remove this certification?')">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete_certification">
                    <input type="hidden" name="index" value="<?= $ci ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>

    <?php elseif ($tab === 'profile'): ?>
      <form method="post" enctype="multipart/form-data" class="form glass gradient-border">
        <h2 style="font-size:1.35rem">Profile, Contact &amp; Quick Stats</h2>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="save_profile">

        <div class="two">
          <div class="field"><label for="pr-name">Full Name</label><input id="pr-name" name="name" value="<?= e($profile['name'] ?? '') ?>"></div>
          <div class="field"><label for="pr-logo">Brand Logo</label><input id="pr-logo" name="logo" value="<?= e($profile['logo'] ?? '') ?>"></div>
        </div>
        <div class="two">
          <div class="field"><label for="pr-title">Role / Title</label><input id="pr-title" name="title" value="<?= e($profile['title'] ?? '') ?>"></div>
          <div class="field"><label for="pr-loc">Location</label><input id="pr-loc" name="location" value="<?= e($profile['location'] ?? '') ?>"></div>
        </div>
        <div class="two">
          <div class="field"><label for="pr-email">Public Email</label><input id="pr-email" name="email" type="email" value="<?= e($profile['email'] ?? '') ?>"></div>
          <div class="field"><label for="pr-nemail">Contact Form Notify Email</label><input id="pr-nemail" name="notify_email" type="email" value="<?= e($contact_settings['notify_email'] ?? ($profile['email'] ?? '')) ?>"></div>
        </div>
        <div class="two">
          <div class="field"><label for="pr-phone">Phone (Display)</label><input id="pr-phone" name="phone" value="<?= e($profile['phone'] ?? '') ?>"></div>
          <div class="field"><label for="pr-phonei">Phone (International for tel:)</label><input id="pr-phonei" name="phone_intl" value="<?= e($profile['phone_intl'] ?? '') ?>"></div>
        </div>
        <div class="two">
          <div class="field"><label for="pr-li">LinkedIn URL</label><input id="pr-li" name="linkedin" value="<?= e($profile['linkedin'] ?? '') ?>"></div>
          <div class="field"><label for="pr-lil">LinkedIn Display Label</label><input id="pr-lil" name="linkedin_label" value="<?= e($profile['linkedin_label'] ?? '') ?>"></div>
        </div>
        <div class="two">
          <div class="field"><label for="pr-gh">GitHub URL</label><input id="pr-gh" name="github" value="<?= e($profile['github'] ?? '') ?>"></div>
          <div class="field"><label for="pr-ghu">GitHub Username</label><input id="pr-ghu" name="github_username" value="<?= e($profile['github_username'] ?? '') ?>"></div>
        </div>
        <div class="field">
          <label for="pr-intro">Hero Intro</label>
          <textarea id="pr-intro" name="intro" rows="3"><?= e($profile['intro'] ?? '') ?></textarea>
        </div>
        <div class="field">
          <label for="pr-fnote">Footer Note</label>
          <textarea id="pr-fnote" name="footer_note" rows="2"><?= e($profile['footer_note'] ?? '') ?></textarea>
        </div>
        <div class="field">
          <label for="pr-photo">Replace Profile Photo (PNG / JPG / WEBP, max 10MB)</label>
          <input id="pr-photo" name="photo_file" type="file" accept="image/png,image/jpeg,image/webp">
        </div>

        <p class="eyebrow mt">Quick Stats Bar (4 items)</p>
        <div class="two">
          <?php for ($i = 0; $i < 4; $i++): ?>
            <div class="two" style="gap:0.6rem">
              <div class="field">
                <label>Value #<?= $i + 1 ?></label>
                <input name="stat_value[]" value="<?= e($stats[$i]['value'] ?? '') ?>" placeholder="3+">
              </div>
              <div class="field">
                <label>Label #<?= $i + 1 ?></label>
                <input name="stat_label[]" value="<?= e($stats[$i]['label'] ?? '') ?>" placeholder="Featured Projects">
              </div>
            </div>
          <?php endfor; ?>
        </div>

        <div>
          <button type="submit" class="btn btn-hero btn-xl">Save Profile &amp; Stats</button>
        </div>
      </form>

    <?php elseif ($tab === 'security'): ?>
      <div class="grid2">
        <form method="post" class="form glass gradient-border">
          <div>
            <p class="eyebrow">Stealth Protection</p>
            <h2 style="font-size:1.35rem">Secret Access Key</h2>
            <p class="muted small mt">
              Status: <strong style="color:<?= $access_hash !== '' ? 'var(--success)' : 'var(--danger)' ?>"><?= $access_hash !== '' ? 'Active (Hidden behind 404)' : 'Not Set' ?></strong>
            </p>
          </div>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="save_access_key">

          <div class="field">
            <label for="ak-cur">Current Admin Password</label>
            <input id="ak-cur" type="password" name="current_password" required>
          </div>
          <div class="field">
            <label for="ak-new">New Secret Access Key</label>
            <input id="ak-new" type="text" name="access_key" placeholder="e.g. tuhin-vault-99" required>
            <p class="muted tiny">Letters, numbers, <code>-</code> or <code>_</code> only (min 6 chars). Anyone visiting <code>admin.php</code> without <code>?access=YOUR_KEY</code> will see the 404 page.</p>
          </div>
          <div>
            <button type="submit" class="btn btn-hero">Save Secret Key</button>
          </div>
        </form>

        <form method="post" class="form glass gradient-border">
          <div>
            <p class="eyebrow">Login Credentials</p>
            <h2 style="font-size:1.35rem">Change Admin Password</h2>
          </div>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="change_password">

          <div class="field">
            <label for="cur-pw">Current Password</label>
            <input id="cur-pw" type="password" name="current_password" required>
          </div>
          <div class="field">
            <label for="new-pw">New Password (min 6 chars)</label>
            <input id="new-pw" type="password" name="new_password" required>
          </div>
          <div class="field">
            <label for="cnf-pw">Confirm New Password</label>
            <input id="cnf-pw" type="password" name="confirm_password" required>
          </div>
          <div>
            <button type="submit" class="btn btn-hero">Update Password</button>
          </div>
        </form>
      </div>

      <?php $gmail_ready = !empty($admin_cfg['gmail_user']) && !empty($admin_cfg['gmail_app_password']); ?>
      <div class="form glass gradient-border mt">
        <div class="between wrap">
          <div>
            <p class="eyebrow">Instant Email Alerts</p>
            <h2 style="font-size:1.35rem">Gmail Notifications (SMTP)</h2>
            <p class="muted small mt">
              Status: <strong style="color:<?= $gmail_ready ? 'var(--success)' : 'var(--muted)' ?>"><?= $gmail_ready ? 'Configured (' . e($admin_cfg['gmail_user']) . ')' : 'Not Configured' ?></strong>
            </p>
          </div>
          <?php if ($gmail_ready): ?>
            <form method="post">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="action" value="test_gmail">
              <button type="submit" class="btn btn-glass btn-sm">Send Test Email</button>
            </form>
          <?php endif; ?>
        </div>

        <form method="post" class="stack">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="save_gmail">
          <div class="two">
            <div class="field">
              <label for="gm-user">Your Gmail Address</label>
              <input id="gm-user" type="email" name="gmail_user" value="<?= e($admin_cfg['gmail_user'] ?? ($profile['email'] ?? '')) ?>" placeholder="you@gmail.com">
            </div>
            <div class="field">
              <label for="gm-pass">Google App Password (16 characters)</label>
              <input id="gm-pass" type="password" name="gmail_app_password" placeholder="<?= $gmail_ready ? 'Leave blank to keep saved password' : 'xxxx xxxx xxxx xxxx' ?>">
            </div>
          </div>
          <p class="muted tiny">
            How to get an App Password: Google Account &rarr; Security &rarr; turn on 2-Step Verification &rarr; search <strong>App passwords</strong> &rarr; create one for "Portfolio" &rarr; paste the 16-character code here. Stored locally in <code>data/admin.json</code> (ignored by Git).
          </p>
          <div>
            <button type="submit" class="btn btn-hero">Save Gmail Settings</button>
          </div>
        </form>
      </div>
    <?php endif; ?>
  </main>
<?php endif; ?>

<script>
(function () {
  var inp = document.getElementById('p-file'), prev = document.getElementById('p-preview');
  if (inp && prev) {
    inp.addEventListener('change', function () {
      var f = inp.files && inp.files[0];
      if (!f) return;
      var url = URL.createObjectURL(f);
      prev.innerHTML = '<img src="' + url + '" alt="Selected preview">';
    });
  }
})();
</script>
</body>
</html>
