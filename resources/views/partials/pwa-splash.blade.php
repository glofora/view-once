<!-- PWA Launch Splash Screen -->
<div id="pwaSplashScreen" class="fixed inset-0 z-[999999] bg-[#111b21] flex flex-col items-center justify-between select-none" style="padding-top: max(2rem, env(safe-area-inset-top)); padding-bottom: max(2.5rem, env(safe-area-inset-bottom));">
    <div class="h-6"></div>

    <div class="flex flex-col items-center justify-center text-center px-6">
        <div class="mb-6">
            <div class="w-20 h-20 rounded-2xl bg-[#008069] flex items-center justify-center p-4 border border-[#e9edef]/[0.12]">
                <svg class="w-full h-full text-[#e9edef]" viewBox="0 0 32 32" fill="none">
                    <path d="M11 13.5V9.5a5 5 0 0 1 10 0v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <rect x="7.5" y="13.5" width="17" height="12" rx="3" fill="currentColor"/>
                    <path d="M15 17.5l1.2-0.8v5.3m-2.2 0h3.8" stroke="#0b141a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="23.5" cy="8.5" r="4.5" fill="#111b21" stroke="#00a884" stroke-width="1.3"/>
                    <text x="23.5" y="11" font-family="'Instrument Sans', sans-serif" font-size="6.5" font-weight="600" fill="#00a884" text-anchor="middle">1</text>
                </svg>
            </div>
        </div>

        <h1 class="text-[#e9edef] text-2xl font-medium tracking-tight mb-1 select-none">
            View Once
        </h1>

        <p class="text-[13px] text-[#8696a0] font-normal mb-6 select-none">
            Server-Encrypted Private Notes
        </p>

        <div class="w-48 h-1 bg-[#202c33] rounded-full overflow-hidden relative">
            <div class="pwa-progress-beam absolute inset-y-0 w-24 bg-[#00a884] rounded-full"></div>
        </div>
    </div>

    <div class="flex flex-col items-center justify-center gap-1 text-center px-4 select-none pb-2">
        <div class="flex items-center gap-1.5 text-xs text-[#8696a0] font-medium">
            <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
            </svg>
            <span>Server-Encrypted</span>
        </div>
        <span class="text-xs text-[#8696a0]/70">Server-side encryption</span>
    </div>
</div>
<script>
    (function() {
        var s = document.getElementById('pwaSplashScreen');
        if (!s) return;
        function closeSplash() {
            if (!s || s.classList.contains('pwa-splash-fade-out')) return;
            s.classList.add('pwa-splash-fade-out');
            s.style.pointerEvents = 'none';
            setTimeout(function() { if (s && s.parentNode) s.parentNode.removeChild(s); }, 260);
        }
        window.dismissPwaSplash = closeSplash;
        s.addEventListener('click', closeSplash);
        s.addEventListener('touchstart', closeSplash, { passive: true });
        if (document.readyState === 'complete' || document.readyState === 'interactive') {
            setTimeout(closeSplash, 450);
        } else {
            document.addEventListener('DOMContentLoaded', function() { setTimeout(closeSplash, 450); });
            window.addEventListener('load', function() { setTimeout(closeSplash, 250); });
        }
        setTimeout(closeSplash, 850);
    })();
</script>
