<?php
require_once __DIR__ . '/../includes/functions.php';
$json = stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;
function respond($ok, $msg, $errors = [], $old = [], $code = 200) {
    global $json;
    if ($json) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $msg, 'errors' => (object) $errors]);
    } else {
        $_SESSION['contact_flash'] = ['ok' => $ok, 'message' => $msg, 'errors' => $errors, 'old' => $ok ? [] : $old];
        header('Location: ' . app_url('#contact'), true, 303);
    }
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { header('Location: ' . app_url('#contact'), true, 303); exit; }
if (!csrf_valid($_POST['csrf'] ?? null)) respond(false, 'Your session expired. Please reload the page and try again.', [], [], 419);
if (!empty($_POST['hp_fax_number'])) respond(true, 'Message sent — thank you!');
[$v, $err] = validate_contact($_POST);
if ($err) respond(false, 'Please fix the highlighted fields.', $err, $v, 422);
$cd = (int) $contact_settings['cooldown'];
if ($cd > 0 && time() - (int) ($_SESSION['last_contact_at'] ?? 0) < $cd) respond(false, 'Please wait a minute before sending another message.', [], $v, 429);
if (!save_message($v)) respond(false, "Your message couldn't be sent. Please email me directly at {$profile['email']}.", [], $v, 500);
$_SESSION['last_contact_at'] = time();
notify_owner($v, $contact_settings, $profile);
respond(true, "Message sent — thank you! I'll get back to you as soon as I can.");
