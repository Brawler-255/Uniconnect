/**
 * Client-side inactivity watcher.
 *
 * Works together with includes/session_timeout.php (90s server-side
 * timeout). If the tab sits idle with no mouse/keyboard/scroll/touch
 * activity for the configured duration, we redirect to the login page
 * ourselves instead of waiting for the user to click something and
 * get bounced by the server.
 *
 * Add data-logout-url="../php/logout.php" and data-timeout-seconds="90"
 * on the <body> tag to configure per page; both are optional and
 * default to the values below.
 */
(function () {
    const body = document.body;
    const timeoutSeconds = parseInt(body.dataset.timeoutSeconds || "90", 10);
    const logoutUrl = body.dataset.logoutUrl || "../php/logout.php";

    let timer = null;

    function goToLogin() {
        window.location.href = logoutUrl + "?timeout=1";
    }

    function resetTimer() {
        if (timer) {
            clearTimeout(timer);
        }
        timer = setTimeout(goToLogin, timeoutSeconds * 1000);
    }

    ["mousemove", "mousedown", "keydown", "scroll", "touchstart"].forEach(
        function (evt) {
            document.addEventListener(evt, resetTimer, { passive: true });
        }
    );

    resetTimer();
})();
