    <!-- PWA: install as an app / add to home screen -->
    <link rel="manifest" href="../manifest.webmanifest">
    <meta name="theme-color" content="#0b1f3a">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="UniConnect">
    <link rel="icon" href="../icons/icon-192.png" sizes="192x192" type="image/png">
    <link rel="icon" href="../icons/icon-512.png" sizes="512x512" type="image/png">
    <link rel="apple-touch-icon" href="../icons/icon-180.png">
    <script>
      if ("serviceWorker" in navigator) {
        window.addEventListener("load", function () {
          navigator.serviceWorker.register("../sw.js", { scope: "../" }).catch(function () {});
        });
      }
    </script>
