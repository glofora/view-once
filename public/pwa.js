/**
 * View Once — Progressive Web App Controller
 * Service Worker Registration, Splash Screen & Native Install Experience
 */

let deferredPwaPrompt = null;
let pwaSplashStartTime = Date.now();

// ============================================================================
// 1. PWA Launch Splash Screen (WhatsApp-Themed, Smooth Fade-Out)
// ============================================================================
function injectPwaSplashStyles() {
    if (document.getElementById('pwaSplashStyles')) return;
    const style = document.createElement('style');
    style.id = 'pwaSplashStyles';
    style.textContent = `
        @keyframes pwaProgressBeam {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(250%); }
        }
        .pwa-progress-beam {
            animation: pwaProgressBeam 1.25s infinite cubic-bezier(0.4, 0, 0.2, 1);
        }
        @keyframes pwaSplashPulse {
            0%, 100% { opacity: 0.25; transform: scale(1); }
            50% { opacity: 0.45; transform: scale(1.08); }
        }
        .pwa-splash-pulse {
            animation: pwaSplashPulse 2.4s infinite ease-in-out;
        }
        @keyframes pwaSplashAutoFade {
            0%, 60% { opacity: 1; pointer-events: auto; visibility: visible; }
            100% { opacity: 0; pointer-events: none; visibility: hidden; }
        }
        #pwaSplashScreen {
            animation: pwaSplashAutoFade 0.5s cubic-bezier(0.16, 1, 0.3, 1) 0.6s forwards;
        }
        .pwa-splash-fade-out {
            opacity: 0 !important;
            transform: scale(1.015) !important;
            pointer-events: none !important;
            transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), transform 0.35s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
    `;
    document.head.appendChild(style);
}

function getPwaSplashHtml() {
    return `
        <div id="pwaSplashScreen" class="fixed inset-0 z-[999999] bg-[#111b21] flex flex-col items-center justify-between select-none" style="padding-top: max(2rem, env(safe-area-inset-top)); padding-bottom: max(2.5rem, env(safe-area-inset-bottom));">
            <!-- Top Spacer for balanced layout -->
            <div class="h-6"></div>

            <!-- Center Brand Showcase: Icon, Title, Subtitle, Progress Bar -->
            <div class="flex flex-col items-center justify-center text-center px-6 -translate-y-4">
                <!-- Glowing App Icon -->
                <div class="relative mb-6">
                    <!-- Ambient Emerald Halo -->
                    <div class="absolute -inset-4 bg-[#00a884]/25 rounded-3xl blur-2xl pointer-events-none pwa-splash-pulse"></div>

                    <!-- Squircle Container -->
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 rounded-[22px] sm:rounded-[26px] bg-gradient-to-br from-[#00a884] to-[#008069] shadow-2xl flex items-center justify-center p-3.5 border border-white/15">
                        <svg class="w-full h-full text-white filter drop-shadow-md" viewBox="0 0 32 32" fill="none">
                            <!-- Shackle -->
                            <path d="M11 13.5V9.5a5 5 0 0 1 10 0v4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                            <!-- Lock Body -->
                            <rect x="7.5" y="13.5" width="17" height="12" rx="3" fill="currentColor"/>
                            <!-- Number 1 -->
                            <path d="M15 17.5l1.2-0.8v5.3m-2.2 0h3.8" stroke="#005c4b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <!-- View Once 1 badge -->
                            <circle cx="23.5" cy="8.5" r="4.5" fill="#111b21" stroke="#00a884" stroke-width="1.3"/>
                            <text x="23.5" y="11.2" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="6.5" font-weight="900" fill="#00a884" text-anchor="middle">1</text>
                        </svg>
                    </div>
                </div>

                <!-- App Title -->
                <h1 class="text-white text-2xl sm:text-[26px] font-bold tracking-tight mb-1 select-none font-sans">
                    View Once
                </h1>

                <!-- Subtitle -->
                <p class="text-xs sm:text-[13px] text-[#8696a0] font-normal tracking-wide mb-7 select-none">
                    Server-Encrypted Private Notes
                </p>

                <!-- WhatsApp Shimmer Progress Bar -->
                <div class="w-48 sm:w-56 h-[3px] bg-[#202c33] rounded-full overflow-hidden relative shadow-inner">
                    <div class="pwa-progress-beam absolute inset-y-0 w-24 bg-gradient-to-r from-transparent via-[#00a884] to-transparent rounded-full"></div>
                </div>
            </div>

            <!-- Bottom Security Footnote -->
            <div class="flex flex-col items-center justify-center gap-1.5 text-center px-4 select-none pb-2">
                <div class="flex items-center gap-1.5 text-xs text-[#8696a0] font-medium tracking-wide">
                    <svg class="w-3.5 h-3.5 text-[#00a884]" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                    </svg>
                    <span>Server-Encrypted</span>
                </div>
                <span class="text-[10px] text-[#8696a0]/60 uppercase tracking-widest font-semibold">Server-side encryption</span>
            </div>
        </div>
    `;
}

function initPwaSplashScreen() {
    injectPwaSplashStyles();
    pwaSplashStartTime = Date.now();

    let splash = document.getElementById('pwaSplashScreen');
    if (!splash) {
        // If not already in DOM, check if standalone mode or cold entry
        const isStandalone = isPwaInstalled();
        const hasSession = sessionStorage.getItem('pwa_splash_session');
        if (isStandalone || !hasSession) {
            const wrapper = document.createElement('div');
            wrapper.innerHTML = getPwaSplashHtml().trim();
            splash = wrapper.firstElementChild;
            if (document.body) {
                document.body.prepend(splash);
            } else {
                document.addEventListener('DOMContentLoaded', () => {
                    if (document.body && !document.getElementById('pwaSplashScreen')) {
                        document.body.prepend(splash);
                    }
                });
            }
        }
    }

    try {
        sessionStorage.setItem('pwa_splash_session', '1');
    } catch(e) {}

    const MIN_SPLASH_DURATION = 400; // ms to ensure smooth branding visibility
    const MAX_FALLBACK_TIMEOUT = 1000; // safety ceiling: max 1s before forced dismissal

    function scheduleDismiss() {
        const elapsed = Date.now() - pwaSplashStartTime;
        const delay = Math.max(0, MIN_SPLASH_DURATION - elapsed);
        setTimeout(dismissPwaSplash, delay);
    }

    if (splash) {
        splash.addEventListener('click', dismissPwaSplash);
        splash.addEventListener('touchstart', dismissPwaSplash, { passive: true });
    }

    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        scheduleDismiss();
    } else {
        document.addEventListener('DOMContentLoaded', scheduleDismiss);
        window.addEventListener('load', scheduleDismiss);
    }

    // Hard fallback: never stay visible longer than 1 second
    setTimeout(dismissPwaSplash, MAX_FALLBACK_TIMEOUT);
}

function dismissPwaSplash() {
    const splash = document.getElementById('pwaSplashScreen');
    if (!splash || splash.classList.contains('pwa-splash-fade-out')) return;

    splash.classList.add('pwa-splash-fade-out');
    splash.style.pointerEvents = 'none';
    setTimeout(() => {
        if (splash && splash.parentNode) {
            splash.parentNode.removeChild(splash);
        }
    }, 380);
}
window.dismissPwaSplash = dismissPwaSplash;

// Run splash screen init immediately
if (document.readyState === 'loading') {
    initPwaSplashScreen();
} else {
    initPwaSplashScreen();
}

window.addEventListener('pageshow', (e) => {
    if (e.persisted) {
        dismissPwaSplash();
    }
});


// ============================================================================
// 2. Service Worker Registration
// ============================================================================
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then((registration) => {
                registration.addEventListener('updatefound', () => {
                    const newWorker = registration.installing;
                    if (newWorker) {
                        newWorker.addEventListener('statechange', () => {
                            if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                                console.log('[PWA] New version available. Refresh to update.');
                            }
                        });
                    }
                });
            })
            .catch((error) => {
                console.warn('[PWA] Service worker registration failed:', error);
            });
    });
}


// ============================================================================
// 3. Native Install Prompt & UI Trigger
// ============================================================================
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPwaPrompt = e;
    showPwaInstallUi(true);
});

window.addEventListener('appinstalled', () => {
    deferredPwaPrompt = null;
    showPwaInstallUi(false);
    console.log('[PWA] View Once app installed successfully!');
});

function isPwaInstalled() {
    return window.matchMedia('(display-mode: standalone)').matches ||
           window.navigator.standalone === true;
}

function showPwaInstallUi(visible) {
    if (isPwaInstalled()) {
        visible = false;
    }
    const installBtns = document.querySelectorAll('.pwa-install-btn');
    installBtns.forEach(btn => {
        if (visible) {
            btn.classList.remove('hidden');
            btn.style.display = '';
        } else {
            btn.classList.add('hidden');
        }
    });
}


// ============================================================================
// 4. Beautiful PWA Install Modal (Replaces browser alert)
// ============================================================================
function openPwaInstallModal() {
    closePwaInstallModal(); // remove existing if any

    const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
    const isStandalone = isPwaInstalled();

    const modal = document.createElement('div');
    modal.id = 'pwaInstallModal';
    modal.className = 'fixed inset-0 z-[999998] bg-black/65 backdrop-blur-sm flex items-center justify-center p-4 select-none animate-in fade-in duration-200';
    modal.onclick = (e) => {
        if (e.target === modal) closePwaInstallModal();
    };

    let bodyHtml = '';

    if (isStandalone) {
        bodyHtml = `
            <div class="w-14 h-14 mx-auto mb-3.5 rounded-2xl bg-[#00a884]/20 border border-[#00a884]/30 text-[#00a884] flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h3 class="text-white text-lg font-bold mb-1">App Already Installed</h3>
            <p class="text-xs text-[#8696a0] leading-relaxed mb-5">
                View Once is currently installed on this device. You can access it directly from your home screen or applications menu.
            </p>
            <button type="button" onclick="closePwaInstallModal()" class="w-full py-2.5 rounded-full bg-[#00a884] hover:bg-[#02906f] active:scale-95 text-white font-semibold text-xs shadow transition-all cursor-pointer">
                Got It
            </button>
        `;
    } else if (isIOS) {
        bodyHtml = `
            <div class="relative w-16 h-16 mx-auto mb-3.5 rounded-[20px] bg-gradient-to-br from-[#00a884] to-[#008069] shadow-lg flex items-center justify-center p-2.5 border border-white/15">
                <svg class="w-full h-full text-white" viewBox="0 0 32 32" fill="none">
                    <path d="M11 13.5V9.5a5 5 0 0 1 10 0v4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    <rect x="7.5" y="13.5" width="17" height="12" rx="3" fill="currentColor"/>
                    <path d="M15 17.5l1.2-0.8v5.3m-2.2 0h3.8" stroke="#005c4b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="23.5" cy="8.5" r="4.5" fill="#111b21" stroke="#00a884" stroke-width="1.3"/>
                    <text x="23.5" y="11.2" font-family="-apple-system, sans-serif" font-size="6.5" font-weight="900" fill="#00a884" text-anchor="middle">1</text>
                </svg>
            </div>
            <h3 class="text-white text-lg font-bold mb-1">Install View Once</h3>
            <p class="text-xs text-[#8696a0] leading-relaxed mb-4">
                Install as a standalone web app for full-screen private chat, instant launch, and zero browser bars.
            </p>
            <div class="bg-[#111b21] rounded-xl p-3 text-left space-y-2.5 border border-white/5 mb-5 text-xs text-[#d1d7db]">
                <div class="flex items-center gap-2.5">
                    <div class="w-6 h-6 rounded-md bg-white/10 flex items-center justify-center flex-shrink-0 text-[#53bdeb]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                    </div>
                    <span>1. Tap the <strong class="text-white">Share</strong> button in Safari's bottom toolbar</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <div class="w-6 h-6 rounded-md bg-white/10 flex items-center justify-center flex-shrink-0 text-[#00a884]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <span>2. Scroll down and tap <strong class="text-white">Add to Home Screen</strong></span>
                </div>
            </div>
            <button type="button" onclick="closePwaInstallModal()" class="w-full py-2.5 rounded-full bg-[#00a884] hover:bg-[#02906f] active:scale-95 text-white font-semibold text-xs shadow transition-all cursor-pointer">
                Done
            </button>
        `;
    } else if (deferredPwaPrompt) {
        bodyHtml = `
            <div class="relative w-16 h-16 mx-auto mb-3.5 rounded-[20px] bg-gradient-to-br from-[#00a884] to-[#008069] shadow-lg flex items-center justify-center p-2.5 border border-white/15">
                <svg class="w-full h-full text-white" viewBox="0 0 32 32" fill="none">
                    <path d="M11 13.5V9.5a5 5 0 0 1 10 0v4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    <rect x="7.5" y="13.5" width="17" height="12" rx="3" fill="currentColor"/>
                    <path d="M15 17.5l1.2-0.8v5.3m-2.2 0h3.8" stroke="#005c4b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="23.5" cy="8.5" r="4.5" fill="#111b21" stroke="#00a884" stroke-width="1.3"/>
                    <text x="23.5" y="11.2" font-family="-apple-system, sans-serif" font-size="6.5" font-weight="900" fill="#00a884" text-anchor="middle">1</text>
                </svg>
            </div>
            <h3 class="text-white text-lg font-bold mb-1">Install View Once</h3>
            <p class="text-xs text-[#8696a0] leading-relaxed mb-5">
                Install as a standalone web app for full-screen private chat, instant launch, and zero browser bars.
            </p>
            <div class="flex items-center gap-3">
                <button type="button" onclick="closePwaInstallModal()" class="flex-1 py-2.5 rounded-full border border-white/10 hover:bg-white/5 active:scale-95 text-xs font-semibold text-white/80 transition-all cursor-pointer">
                    Not Now
                </button>
                <button type="button" onclick="executePwaInstall()" class="flex-1 py-2.5 rounded-full bg-[#00a884] hover:bg-[#02906f] active:scale-95 text-xs font-semibold text-white shadow transition-all cursor-pointer">
                    Install App
                </button>
            </div>
        `;
    } else {
        bodyHtml = `
            <div class="relative w-16 h-16 mx-auto mb-3.5 rounded-[20px] bg-gradient-to-br from-[#00a884] to-[#008069] shadow-lg flex items-center justify-center p-2.5 border border-white/15">
                <svg class="w-full h-full text-white" viewBox="0 0 32 32" fill="none">
                    <path d="M11 13.5V9.5a5 5 0 0 1 10 0v4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    <rect x="7.5" y="13.5" width="17" height="12" rx="3" fill="currentColor"/>
                    <path d="M15 17.5l1.2-0.8v5.3m-2.2 0h3.8" stroke="#005c4b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="23.5" cy="8.5" r="4.5" fill="#111b21" stroke="#00a884" stroke-width="1.3"/>
                    <text x="23.5" y="11.2" font-family="-apple-system, sans-serif" font-size="6.5" font-weight="900" fill="#00a884" text-anchor="middle">1</text>
                </svg>
            </div>
            <h3 class="text-white text-lg font-bold mb-1">Install View Once</h3>
            <p class="text-xs text-[#8696a0] leading-relaxed mb-4">
                To install View Once, open your browser menu (three dots ⋮) and tap <strong class="text-white">Install App</strong> or <strong class="text-white">Add to Home screen</strong>.
            </p>
            <button type="button" onclick="closePwaInstallModal()" class="w-full py-2.5 rounded-full bg-[#00a884] hover:bg-[#02906f] active:scale-95 text-white font-semibold text-xs shadow transition-all cursor-pointer">
                Close
            </button>
        `;
    }

    modal.innerHTML = `
        <div class="w-full max-w-sm bg-[#222e35] rounded-2xl shadow-2xl border border-white/10 p-5 text-[#d1d7db] text-center animate-in zoom-in-95 duration-150">
            ${bodyHtml}
        </div>
    `;

    document.body.appendChild(modal);
}

function closePwaInstallModal() {
    const modal = document.getElementById('pwaInstallModal');
    if (modal) modal.remove();
}

async function executePwaInstall() {
    closePwaInstallModal();
    if (!deferredPwaPrompt) return;
    try {
        deferredPwaPrompt.prompt();
        const { outcome } = await deferredPwaPrompt.userChoice;
        if (outcome === 'accepted') {
            console.log('[PWA] User accepted install prompt');
        }
        deferredPwaPrompt = null;
        showPwaInstallUi(false);
    } catch (err) {
        console.error('[PWA] Install prompt error:', err);
    }
}

async function triggerPwaInstall() {
    if (deferredPwaPrompt) {
        openPwaInstallModal();
    } else {
        openPwaInstallModal();
    }
}


// ============================================================================
// 5. Web Share Target Prefill Support
// ============================================================================
document.addEventListener('DOMContentLoaded', () => {
    if (isPwaInstalled()) {
        showPwaInstallUi(false);
    }

    const params = new URLSearchParams(window.location.search);
    const sharedText = params.get('text');
    const sharedTitle = params.get('title');
    const sharedUrl = params.get('url');

    if (sharedText || sharedTitle || sharedUrl) {
        const input = document.getElementById('secretInput') || document.getElementById('messageInput');
        if (input && !input.value) {
            let combined = [];
            if (sharedTitle) combined.push(sharedTitle);
            if (sharedText) combined.push(sharedText);
            if (sharedUrl && (!sharedText || !sharedText.includes(sharedUrl))) combined.push(sharedUrl);
            input.value = combined.join('\n\n');
            if (typeof updateCharCounter === 'function') updateCharCounter();
            if (typeof handleInputState === 'function') handleInputState(input);
        }
    }
});


// ============================================================================
// 6. Seamless PWA Single-Window Navigation
// ============================================================================
function isPwaInternalUrl(urlStr) {
    if (!urlStr) return false;
    try {
        const parsed = new URL(urlStr, window.location.origin);
        return parsed.origin === window.location.origin;
    } catch (e) {
        return false;
    }
}

document.addEventListener('click', (e) => {
    const a = e.target.closest('a');
    if (!a || !a.href) return;

    const rawHref = a.getAttribute('href') || '';
    if (a.hasAttribute('download') ||
        rawHref.startsWith('#') ||
        rawHref.startsWith('mailto:') ||
        rawHref.startsWith('tel:') ||
        rawHref.startsWith('javascript:')) {
        return;
    }

    const isInternal = isPwaInternalUrl(a.href);

    if (isInternal) {
        if (a.getAttribute('target') === '_blank') {
            a.removeAttribute('target');
        }

        if (isPwaInstalled() || window.navigator.standalone) {
            e.preventDefault();
            window.location.assign(a.href);
        }
    } else {
        a.setAttribute('target', '_blank');
        a.setAttribute('rel', 'noopener noreferrer');
    }
}, false);
