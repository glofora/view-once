<!DOCTYPE html>
<html lang="en" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="no-referrer">

    <!-- Primary SEO & Social Link Preview -->
    <title>🔒 Private Message Expired</title>
    <meta name="description" content="This private message has already been read and permanently deleted.">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="bingbot" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="theme-color" content="#111b21">

    <!-- Open Graph (No image or site branding) -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="🔒 Private Message Expired">
    <meta property="og:description" content="This private message has already been read and permanently deleted.">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="🔒 Private Message Expired">
    <meta name="twitter:description" content="This private message has already been read and permanently deleted.">

    <!-- Favicons & PWA -->
    <link rel="manifest" href="/manifest.json">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="View Once">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <link rel="stylesheet" href="/build/community.css">
    @include('partials.wa-theme')
</head>
<body class="min-h-screen flex flex-col justify-between relative selection:bg-[#00a884] selection:text-[#0b141a]">

    <!-- WhatsApp Desktop Top Green Accent Bar -->
    <div class="wa-top-bar hidden sm:block"></div>

    <!-- Header Navigation (Desktop/Web Only - Single WhatsApp Green Top) -->
    <header class="hidden sm:flex relative z-10 w-full max-w-4xl mx-auto pt-4 pb-2 px-4 items-center justify-between select-none">
        <a href="{{ route('notes.create') }}" class="flex items-center gap-3 text-white group" title="View Once - Server-Encrypted Private Messages">
            <div class="w-10 h-10 rounded-full bg-[#111b21] border border-[#e9edef]/[0.08] flex items-center justify-center transition-colors group-hover:border-[#e9edef]/20">
                <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <div>
                <span class="font-semibold text-base sm:text-lg tracking-tight text-white block leading-tight">View Once</span>
                <span class="text-xs text-[#0b141a]/80 font-medium block">Note Destroyed</span>
            </div>
        </a>

        <!-- Right: Status Badge + New Note Button -->
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 h-8 px-3 rounded-full text-xs font-medium bg-[#111b21]/95 text-[#e5484d] border border-[#e9edef]/[0.08]" title="Deleted from Server">
                <span class="w-1.5 h-1.5 rounded-full bg-[#e5484d]"></span>
                <span>Single-use link</span>
            </span>
            <a href="{{ route('notes.create') }}" class="inline-flex items-center gap-1.5 h-8 px-3 rounded-full bg-[#111b21]/95 hover:bg-[#111b21] text-[#e9edef] text-xs font-medium border border-[#e9edef]/[0.08] transition-colors" title="Write New Secret Note">
                <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>New note</span>
            </a>
        </div>
    </header>

    <!-- Main Content: WhatsApp Message Deleted Chat Screen -->
    <main class="relative z-10 flex-1 flex items-start justify-center px-2 sm:px-4 py-2 sm:py-3 w-full max-w-2xl mx-auto">
        <div class="wa-window w-full rounded-xl sm:rounded-2xl overflow-hidden flex flex-col relative">

            <!-- Chat Window Header -->
            <div class="wa-header px-3 sm:px-5 py-3 flex items-center justify-between select-none">
                <!-- Left: Avatar + Contact Info (Click to open Info Drawer) -->
                <div class="flex items-center gap-3 min-w-0 cursor-pointer group" onclick="toggleWaInfo()" title="Click to view message info">
                    <div class="relative w-10 h-10 rounded-full bg-[#e5484d]/15 border border-[#e5484d]/30 flex items-center justify-center text-[#e5484d] flex-shrink-0">
                        <svg class="w-4 h-4 text-[#e5484d]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <div class="min-w-0 text-left">
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm sm:text-base font-semibold text-[#e9edef] leading-tight truncate">Secret message</h2>
                            <span class="px-2 py-0.5 rounded-full text-[11px] bg-[#e5484d]/15 text-[#e5484d] border border-[#e5484d]/30 font-medium hidden xs:inline-block">Purged</span>
                        </div>
                        <p class="text-xs text-[#e5484d] flex items-center gap-1 mt-0.5 truncate">
                            <span>Link closed</span>
                            <span class="text-[#8696a0]/60">•</span>
                            <span class="text-[#00a884] group-hover:underline font-medium">info</span>
                        </p>
                    </div>
                </div>

                <!-- Right: Action Icons (Status Badge + Three dots Menu) -->
                <div class="flex items-center gap-2 flex-shrink-0">
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-[#111b21] border border-[#e9edef]/[0.08] text-xs text-[#aebac1]">
                        <svg class="w-4 h-4 text-[#e5484d]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Single-use link</span>
                    </span>

                    <!-- Three dots menu in top right: Opens Message Info Drawer inside message window -->
                    <button type="button" id="waInfoBtn" onclick="toggleWaInfo()" class="p-2 rounded-full hover:bg-[#e9edef]/[0.06] hover:text-[#e9edef] text-[#aebac1] transition-colors cursor-pointer" title="Message info & security details">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 7a2 2 0 100-4 2 2 0 000 4zm0 7a2 2 0 100-4 2 2 0 000 4zm0 7a2 2 0 100-4 2 2 0 000 4z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- WhatsApp Message Info Side Drawer (Inside Message Window) -->
            <div id="waInfoDrawer" class="absolute inset-0 z-40 pointer-events-none transition-opacity duration-300">
                <!-- Backdrop -->
                <div id="waInfoBackdrop" onclick="toggleWaInfo(false)"
                     class="absolute inset-0 bg-black/60 opacity-0 transition-opacity duration-300 pointer-events-none"></div>

                <!-- Side Drawer Panel (Sliding in from Right inside Message Window) -->
                <div id="waInfoPanel"
                     class="absolute top-0 right-0 h-full w-full sm:w-[360px] md:w-[380px] max-w-full bg-[#111b21] border-l border-[#e9edef]/[0.08] shadow-2xl flex flex-col translate-x-full transition-transform duration-300 ease-out pointer-events-auto">

                    <!-- Drawer Header (Authentic WhatsApp Settings style) -->
                    <div class="h-14 bg-[#202c33] px-4 flex items-center justify-between border-b border-[#e9edef]/[0.08] flex-shrink-0 select-none">
                        <div class="flex items-center gap-3">
                            <button type="button" onclick="toggleWaInfo(false)" class="p-2 rounded-full text-[#8696a0] hover:text-[#e9edef] hover:bg-[#e9edef]/[0.06] transition-colors cursor-pointer" title="Back">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                            </button>
                            <div>
                                <h3 class="text-sm font-semibold text-[#e9edef] leading-tight">Message info</h3>
                                <p class="text-[11px] text-[#8696a0]">Destruction & security audit</p>
                            </div>
                        </div>
                        <button type="button" onclick="toggleWaInfo(false)" class="wa-btn px-3.5 h-8 rounded-full text-xs font-semibold cursor-pointer">
                            Done
                        </button>
                    </div>

                    <!-- Drawer Body -->
                    <div class="flex-1 overflow-y-auto wa-input-scroll bg-[#111b21] text-left text-xs divide-y divide-[#e9edef]/[0.08]">

                        <!-- Section 1: Security & Destruction Status -->
                        <div class="bg-[#111b21]">
                            <div class="px-4 pt-3 pb-1 text-xs font-medium text-[#e5484d] select-none">
                                Destruction status
                            </div>

                            <!-- Detail 1: Permanent Purge -->
                            <div class="px-4 py-3 hover:bg-[#182229] transition-colors border-b border-[#e9edef]/[0.06]">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#e5484d]/15 text-[#e5484d] flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-xs font-medium text-[#e9edef] leading-tight">Database record</span>
                                            <span class="text-[11px] text-[#e5484d] font-medium">Deleted</span>
                                        </div>
                                        <p class="text-xs text-[#8696a0] mt-1 leading-snug">
                                            The link is closed. Media may remain accessible in the original reader session for up to ten minutes.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Detail 2: Zero Logs -->
                            <div class="px-4 py-3 hover:bg-[#182229] transition-colors border-b border-[#e9edef]/[0.06]">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#00a884]/15 text-[#00a884] flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-xs font-medium text-[#e9edef] leading-tight">private</span>
                                            <span class="text-[11px] text-[#00a884] font-medium">Link closed</span>
                                        </div>
                                        <p class="text-xs text-[#8696a0] mt-1 leading-snug">
                                            Server logs, backups and copies made by recipients may persist.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Actions -->
                        <div class="bg-[#111b21] p-4 space-y-2">
                            <a href="{{ route('notes.create') }}" class="wa-btn w-full h-10 px-4 rounded-lg text-xs font-semibold flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span>Send new secret note</span>
                            </a>
                        </div>

                        <!-- Legal & Privacy Info in Drawer -->
                        <div class="p-4 text-center text-xs text-[#8696a0] bg-[#111b21] border-t border-[#e9edef]/[0.08] select-none">
                            <p class="mb-1 text-[#aebac1] font-medium">View Once — Server-Encrypted Disappearing Notes</p>
                            <p class="text-xs text-[#8696a0]">
                                <a href="{{ route('notes.terms') }}" class="text-[#00a884] hover:underline transition-colors">Privacy & Terms</a>
                                <span class="mx-2 text-[#e9edef]/20">•</span>
                                <a href="https://glofora.com" target="_blank" rel="noopener noreferrer" class="hover:text-[#e9edef] transition-colors">glofora.com</a>
                            </p>
                        </div>

                    </div>

                    <!-- Drawer Footer -->
                    <div class="px-4 py-3 bg-[#202c33] border-t border-[#e9edef]/[0.08] flex items-center justify-between text-xs text-[#8696a0] select-none flex-shrink-0">
                        <span class="flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#00a884]"></span>
                            <span>View Once security</span>
                        </span>
                        <button type="button" onclick="toggleWaInfo(false)" class="wa-btn px-4 h-8 font-semibold text-xs rounded-full cursor-pointer">
                            Done
                        </button>
                    </div>
                </div>
            </div>

            <!-- WhatsApp Chat Canvas Area -->
            <div class="wa-chat-canvas p-4 sm:p-5 flex flex-col gap-3 sm:gap-4 overflow-y-auto">

                <!-- Date Divider -->
                <div class="flex items-center justify-center my-1">
                    <span class="bg-[#182229] text-[#8696a0] text-xs font-medium px-3 py-1 rounded-md border border-[#e9edef]/[0.08]">
                        Today
                    </span>
                </div>

                <!-- Iconic WhatsApp "This message was deleted" Bubble -->
                <div class="flex justify-start">
                    <div class="max-w-lg w-full bg-[#202c33] text-[#8696a0] rounded-lg rounded-tl-none p-3 sm:p-4 relative border border-[#e9edef]/[0.08]">
                        <!-- Chat Bubble Left Tail SVG -->
                        <span class="absolute -top-0 -left-2 text-[#202c33]">
                            <svg width="8" height="13" viewBox="0 0 8 13">
                                <path opacity="1" fill="#202c33" d="M1.533 2.568L8 11.193V1H2.812C1.042 1 .474 2.156 1.533 2.568z"/>
                            </svg>
                        </span>

                        <!-- Deleted Message Content (Iconic WhatsApp Style) -->
                        <div class="flex items-center gap-2 text-xs sm:text-sm text-[#8696a0] py-0.5">
                            <svg class="w-4 h-4 text-[#8696a0] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                            </svg>
                            <span class="font-normal select-none">This message was deleted.</span>
                        </div>

                        <!-- Sub-info Timestamp -->
                        <div class="flex items-center justify-end text-[11px] font-mono tabular-nums text-[#8696a0] mt-1 pt-1 border-t border-[#e9edef]/[0.06]">
                            <span>{{ now()->format('H:i') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Explanation Card (WhatsApp System Notification Style) -->
                <div class="bg-[#111b21] border border-[#e9edef]/[0.08] rounded-xl p-4 flex flex-col gap-3">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-[#00a884]/15 text-[#00a884] flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-[#e9edef]">Why is this message deleted?</h3>
                    </div>

                    @if($errors->has('brute_force'))
                        <div class="p-3 rounded-lg bg-[#e5484d]/15 border border-[#e5484d]/30 text-[#e5484d] text-xs">
                            <span class="font-semibold block mb-1">Security self-destruct triggered</span>
                            {{ $errors->first('brute_force') }}
                        </div>
                    @elseif(isset($manual) && $manual)
                        <p class="text-xs text-[#aebac1] leading-relaxed">
                            You or the sender clicked <strong class="text-[#e9edef] font-medium">Delete message now</strong>. The encrypted contents were immediately wiped from our database.
                        </p>
                    @else
                        <p class="text-xs text-[#aebac1] leading-relaxed">
                            This link has expired or was already opened. View Once downloads are available only in the original reader’s session for up to 10 minutes.
                        </p>
                    @endif

                    <!-- Compact stats strip -->
                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-[#e9edef]/[0.06]">
                        <div class="bg-[#202c33] p-2 rounded-lg text-center border border-[#e9edef]/[0.06]">
                            <span class="text-xs font-medium text-[#e9edef] block truncate">1-time read</span>
                            <span class="text-[11px] text-[#8696a0] block truncate">Destroyed</span>
                        </div>
                        <div class="bg-[#202c33] p-2 rounded-lg text-center border border-[#e9edef]/[0.06]">
                            <span class="text-xs font-medium text-[#00a884] block truncate">Server encryption</span>
                            <span class="text-[11px] text-[#8696a0] block truncate">No account required</span>
                        </div>
                        <div class="bg-[#202c33] p-2 rounded-lg text-center border border-[#e9edef]/[0.06]">
                            <span class="text-xs font-medium text-[#e9edef] block truncate">Link closed</span>
                            <span class="text-[11px] text-[#8696a0] block truncate">Link closed</span>
                        </div>
                    </div>

                    <!-- Create New Note CTA -->
                    <div class="pt-1">
                        <a href="{{ route('notes.create') }}"
                           class="wa-btn w-full h-11 rounded-xl font-semibold text-xs sm:text-sm flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Send a new secret message</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- WhatsApp Window Bottom Bar -->
            <div class="bg-[#202c33] px-4 py-3 border-t border-[#e9edef]/[0.08] flex items-center justify-between text-xs text-[#8696a0]">
                <span>View Once • Private links</span>
                <span>Link closed</span>
            </div>
        </div>
    </main>

    <script>
        function toggleWaInfo(force) {
            const drawer = document.getElementById('waInfoDrawer');
            const backdrop = document.getElementById('waInfoBackdrop');
            const panel = document.getElementById('waInfoPanel');
            const btn = document.getElementById('waInfoBtn');
            if (!drawer || !backdrop || !panel) return;

            const isCurrentlyOpen = panel.classList.contains('translate-x-0');
            const willOpen = force !== undefined ? force : !isCurrentlyOpen;

            if (willOpen) {
                drawer.classList.remove('pointer-events-none');
                drawer.classList.add('pointer-events-auto');
                backdrop.classList.remove('opacity-0', 'pointer-events-none');
                backdrop.classList.add('opacity-100', 'pointer-events-auto');
                panel.classList.remove('translate-x-full');
                panel.classList.add('translate-x-0');
                if (btn) btn.classList.add('text-[#00a884]', 'bg-white/10');
            } else {
                panel.classList.remove('translate-x-0');
                panel.classList.add('translate-x-full');
                backdrop.classList.remove('opacity-100', 'pointer-events-auto');
                backdrop.classList.add('opacity-0', 'pointer-events-none');
                setTimeout(() => {
                    if (panel.classList.contains('translate-x-full')) {
                        drawer.classList.remove('pointer-events-auto');
                        drawer.classList.add('pointer-events-none');
                    }
                }, 300);
                if (btn) btn.classList.remove('text-[#00a884]', 'bg-white/10');
            }
        }

        // Close on Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                toggleWaInfo(false);
            }
        });
    </script>
    <!-- PWA Service Worker & Install Handler -->
    <script src="/pwa.js?v=3"></script>
</body>
</html>
