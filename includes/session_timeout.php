<?php
/**
 * Shared inactivity timeout guard.
 *
 * Include this AFTER session_start() in every *_auth.php file
 * (student_auth.php, cr_auth.php, admin_auth.php).
 *
 * How it works:
 *  - Every request updates $_SESSION['last_activity'].
 *  - If more than SESSION_TIMEOUT_SECONDS pass between requests,
 *    the session is destroyed and the user is bounced back to login
 *    with a "timed out" message.
 *  - A small heartbeat script (session_timeout.js) also watches for
 *    mouse/keyboard inactivity client-side so an idle tab logs itself
 *    out even without a new page request.
 */

const SESSION_TIMEOUT_SECONDS = 90;

if (!isset($_SESSION['last_activity'])) {
    $_SESSION['last_activity'] = time();
}

if ((time() - $_SESSION['last_activity']) > SESSION_TIMEOUT_SECONDS) {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }

    session_destroy();

    // $login_redirect must be set by the including *_auth.php file
    // (e.g. '../login.php' or '../Admin/admin_login.php').
    $target = isset($login_redirect) ? $login_redirect : '../login.php';
    header('Location: ' . $target . '?timeout=1');
    exit;
}

$_SESSION['last_activity'] = time();
