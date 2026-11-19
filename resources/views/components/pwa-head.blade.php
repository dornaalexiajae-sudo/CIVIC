{{-- PWA: manifest, icons and service worker registration. Include once inside <head>. --}}
<link rel="manifest" href="/manifest.webmanifest">
<meta name="theme-color" content="#0b5134">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="icon" type="image/png" sizes="192x192" href="/icons/icon-192.png">
<link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black">
<meta name="apple-mobile-web-app-title" content="CivicPatrol">
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/sw.js').catch(function () {});
        });
    }
    // Hold the browser's install prompt until the navbar's "Install app" button asks for it.
    window.addEventListener('beforeinstallprompt', function (event) {
        event.preventDefault();
        window.__cpInstallPrompt = event;
        document.dispatchEvent(new Event('cp:installable'));
    });
</script>
