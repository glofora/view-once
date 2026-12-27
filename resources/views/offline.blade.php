<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>View Once — Offline</title>
    <meta name="theme-color" content="#202c33">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <link rel="stylesheet" href="/build/community.css">
    @include('partials.wa-theme')
</head>
<body class="min-h-screen flex flex-col justify-between relative selection:bg-[#00a884] selection:text-[#0b141a]">

    <div class="wa-top-bar hidden sm:block"></div>

    <!-- Header Navigation -->
    <header class="relative z-10 w-full max-w-4xl mx-auto pt-4 pb-2 px-4 flex items-center justify-between select-none">
        <a href="/" class="flex items-center gap-3 text-white group">
            <div class="w-10 h-10 rounded-full bg-[#111b21] border border-[#e9edef]/[0.08] flex items-center justify-center transition-colors group-hover:border-[#e9edef]/20">
                <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <div>
                <span class="font-semibold text-lg tracking-tight text-white block leading-tight">View Once</span>
                <span class="text-xs text-[#0b141a]/80 font-medium block">Offline Mode</span>
            </div>
        </a>
    </header>

    <!-- Main Offline Card -->
    <main class="relative z-10 flex-1 flex items-center justify-center px-4 py-8 w-full max-w-md mx-auto">
        <div class="wa-window w-full rounded-2xl p-6 sm:p-8 text-center space-y-5">
            <!-- Offline Icon -->
            <div class="relative inline-flex items-center justify-center">
                <div class="w-16 h-16 rounded-full bg-[#202c33] border border-[#e9edef]/[0.08] flex items-center justify-center text-[#ffd279]">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636a9 9 0 010 12.728m0 0l-2.829-2.829m2.829 2.829L21 21M15.536 8.464a5 5 0 010 7.072m0 0l-2.829-2.829m-4.243 4.243a9 9 0 01-2.829-2.829m0 0l2.829-2.829m-2.829 2.829L3 21M8.464 8.464a5 5 0 017.072 0m-7.072 0L3 3m12.536 12.536L21 3"/>
                    </svg>
                </div>
                <span class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-[#ffd279] border-2 border-[#111b21]"></span>
            </div>

            <div>
                <h1 class="text-lg sm:text-xl font-semibold text-[#e9edef] mb-1.5">You're offline</h1>
                <p class="text-xs sm:text-sm text-[#aebac1] leading-relaxed">
                    View Once requires an internet connection to securely exchange server-side encrypted messages with zero server retention.
                </p>
            </div>

            <!-- Retry Button -->
            <div class="pt-2 flex flex-col gap-3">
                <button type="button" onclick="window.location.reload()" class="wa-btn w-full h-11 px-5 rounded-xl font-semibold text-xs sm:text-sm flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span>Check connection again</span>
                </button>
                <a href="/" class="text-xs text-[#00a884] hover:underline">Return to home</a>
            </div>

            <div class="pt-3 border-t border-[#e9edef]/[0.08] text-xs text-[#8696a0]">
                <span>Automatic reconnection enabled</span>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-4 text-center text-xs text-[#8696a0] select-none">
        <p>View Once • Progressive Web App</p>
    </footer>

    <script>
        // Auto-reload as soon as internet connection is restored
        window.addEventListener('online', () => {
            window.location.reload();
        });
    </script>
    <!-- PWA Service Worker & Install Handler -->
    <script src="/pwa.js"></script>
</body>
</html>
