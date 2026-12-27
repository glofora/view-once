<!DOCTYPE html>
<html lang="en" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary SEO -->
    <title>View Once — Privacy Policy & Terms of Service</title>
    <meta name="description" content="Read our privacy first terms. Message retention, AES-256 encryption, and self-destructing notes.">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#111b21">
    <link rel="canonical" href="{{ url('/terms') }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="View Once">
    <meta property="og:title" content="View Once — Privacy Policy & Terms of Service">
    <meta property="og:description" content="Privacy policy and terms of service for View Once, the secure self-destructing note service.">
    <meta property="og:image" content="{{ url('/og-image.png') }}">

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

    <!-- WhatsApp Desktop Top Light Green Accent Bar -->
    <div class="wa-top-bar hidden sm:block"></div>

    <!-- Header Navigation (Desktop/Web Only - Single WhatsApp Green Top) -->
    <header class="hidden sm:flex relative z-10 w-full max-w-4xl mx-auto pt-4 pb-2 px-4 items-center justify-between select-none">
        <a href="{{ route('notes.create') }}" class="flex items-center gap-3 text-white group" title="View Once - Privacy Policy & Terms">
            <div class="w-10 h-10 rounded-full bg-[#111b21] border border-[#e9edef]/[0.08] flex items-center justify-center transition-colors group-hover:border-[#e9edef]/20">
                <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <div>
                <span class="font-semibold text-base sm:text-lg tracking-tight text-white block leading-tight">View Once</span>
                <span class="text-xs text-[#0b141a]/80 font-medium block">Privacy Policy &amp; Terms</span>
            </div>
        </a>

        <!-- Right: private Badge + Back to Chat Button -->
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 h-8 px-3 rounded-full text-xs font-medium bg-[#111b21]/95 text-[#e9edef] border border-[#e9edef]/[0.08]" title="Server-side encryption">
                <span class="w-1.5 h-1.5 rounded-full bg-[#00a884]"></span>
                <span>private</span>
            </span>
            <a href="{{ route('notes.create') }}" class="inline-flex items-center gap-1.5 h-8 px-3 rounded-full bg-[#111b21]/95 hover:bg-[#111b21] text-[#e9edef] text-xs font-medium border border-[#e9edef]/[0.08] transition-colors" title="Back to Chat">
                <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Back to chat</span>
            </a>
        </div>
    </header>

    <!-- Main Content: Privacy & Terms Document -->
    <main class="relative z-10 flex-1 flex items-start justify-center px-2 sm:px-4 py-2 sm:py-3 w-full max-w-4xl mx-auto">
        <div class="wa-window w-full rounded-xl sm:rounded-2xl overflow-hidden flex flex-col">

            <!-- Header -->
            <div class="wa-header px-4 py-3 sm:px-6 sm:py-4 flex items-center justify-between select-none">
                <div class="flex items-center gap-3 min-w-0 flex-1">
                    <a href="{{ route('notes.create') }}" class="sm:hidden p-2 -ml-2 text-[#8696a0] hover:text-[#e9edef] flex-shrink-0" title="Back to chat">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <div class="w-10 h-10 rounded-full bg-[#111b21] border border-[#e9edef]/[0.08] flex items-center justify-center text-[#00a884] flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h1 class="text-sm sm:text-lg font-semibold text-[#e9edef] leading-tight truncate sm:whitespace-normal">Privacy Policy &amp; Terms of Service</h1>
                        <p class="text-xs text-[#8696a0] truncate">Effective October 2026 • Version 2.0</p>
                    </div>
                </div>

                <span class="hidden sm:inline-flex items-center text-xs text-[#00a884] bg-[#00a884]/10 border border-[#00a884]/25 px-3 py-1 rounded-full font-medium whitespace-nowrap flex-shrink-0 ml-3">
                    Message retention
                </span>
            </div>

            <!-- Content Area with WhatsApp Wallpaper -->
            <div class="wa-chat-canvas p-4 sm:p-8 flex flex-col gap-6 overflow-y-auto max-h-[680px]">

                <!-- WhatsApp Security Banner -->
                <div class="bg-[#182229] border border-[#ffd279]/25 rounded-xl p-4 flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-[#ffd279]/15 text-[#ffd279] flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-[#e9edef] mb-1">Who can read messages</h3>
                        <p class="text-xs text-[#aebac1] leading-relaxed">
                            The server processes message content and passwords. Trust the operator and share links only with intended readers. Anyone with access can copy what they see.
                        </p>
                    </div>
                </div>

                <!-- Section Cards -->
                <div class="space-y-4">
                    <!-- Section 1 -->
                    <div class="bg-[#111b21] border border-[#e9edef]/[0.08] rounded-xl p-5">
                        <h2 class="text-sm sm:text-base font-semibold text-[#e9edef] mb-2 flex items-center gap-2">
                            <span class="text-[#00a884] font-mono tabular-nums">01.</span> Message access and deletion
                        </h2>
                        <p class="text-xs sm:text-sm text-[#aebac1] leading-relaxed">
                            Opening a View Once note closes the link and deletes the message. Images and voice notes remain available to the opening browser session for 10 minutes or until the reader selects Shred. Timed notes become inaccessible at expiry. Expired records are cleaned up on subsequent visits.
                        </p>
                    </div>

                    <!-- Section 2 -->
                    <div class="bg-[#111b21] border border-[#e9edef]/[0.08] rounded-xl p-5">
                        <h2 class="text-sm sm:text-base font-semibold text-[#e9edef] mb-2 flex items-center gap-2">
                            <span class="text-[#00a884] font-mono tabular-nums">02.</span> Encryption mechanics &amp; message security
                        </h2>
                        <p class="text-xs sm:text-sm text-[#aebac1] leading-relaxed mb-4">
                            Use HTTPS for transport. The server encrypts stored messages and decrypts them for readers.
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="bg-[#202c33] p-4 rounded-lg border border-[#e9edef]/[0.06]">
                                <span class="text-xs font-semibold text-[#00a884] block mb-1">Standard encryption</span>
                                <p class="text-xs text-[#8696a0] leading-normal">
                                    The server encrypts stored content. Operators with access to the application can read messages.
                                </p>
                            </div>
                            <div class="bg-[#202c33] p-4 rounded-lg border border-[#e9edef]/[0.06]">
                                <span class="text-xs font-semibold text-[#00a884] block mb-1">Password key derivation</span>
                                <p class="text-xs text-[#8696a0] leading-normal">
                                    Derived via PBKDF2-HMAC-SHA256 with 100,000 iterations and random cryptographic salt. Three failed attempts permanently purge the note against brute-force attacks.
                                </p>
                            </div>
                            <div class="bg-[#202c33] p-4 rounded-lg border border-[#e9edef]/[0.06]">
                                <span class="text-xs font-semibold text-[#00a884] block mb-1">Images and voice notes</span>
                                <p class="text-xs text-[#8696a0] leading-normal">
                                    Attach up to 30 images or voice notes. Use the microphone to record voice notes. Audio files from your device cannot be selected. Each file can be up to 16 MB. The server also limits the combined upload size. Documents and videos are not supported.
                                </p>
                            </div>
                            <div class="bg-[#202c33] p-4 rounded-lg border border-[#e9edef]/[0.06]">
                                <span class="text-xs font-semibold text-[#00a884] block mb-1">Timed chat</span>
                                <p class="text-xs text-[#8696a0] leading-normal">
                                    Replies and their attachments expire with the original note.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3 -->
                    <div class="bg-[#111b21] border border-[#e9edef]/[0.08] rounded-xl p-5">
                        <h2 class="text-sm sm:text-base font-semibold text-[#e9edef] mb-2 flex items-center gap-2">
                            <span class="text-[#00a884] font-mono tabular-nums">03.</span> Sessions and optional services
                        </h2>
                        <p class="text-xs sm:text-sm text-[#aebac1] leading-relaxed">
                            Session cookies and browser storage support chat. Hosts and mail providers can retain metadata. Optional notification emails use encrypted addresses stored temporarily on the server. Enabling URL shortening shares the link with the provider.
                        </p>
                    </div>

                    <!-- Section 4 -->
                    <div class="bg-[#111b21] border border-[#e9edef]/[0.08] rounded-xl p-5">
                        <h2 class="text-sm sm:text-base font-semibold text-[#e9edef] mb-2 flex items-center gap-2">
                            <span class="text-[#00a884] font-mono tabular-nums">04.</span> Acceptable use policy
                        </h2>
                        <p class="text-xs sm:text-sm text-[#aebac1] leading-relaxed">
                            You agree not to use View Once to distribute malicious software, phishing payloads, spyware, or illegal materials. You are solely responsible for the links you generate and distribute. Because we do not possess decryption keys for stored notes, we cannot view or monitor transmissions, but will execute cryptographic deletion on any valid token upon request.
                        </p>
                    </div>

                    <!-- Section 5 -->
                    <div class="bg-[#111b21] border border-[#e9edef]/[0.08] rounded-xl p-5">
                        <h2 class="text-sm sm:text-base font-semibold text-[#e9edef] mb-2 flex items-center gap-2">
                            <span class="text-[#00a884] font-mono tabular-nums">05.</span> Support &amp; security inquiries
                        </h2>
                        <p class="text-xs sm:text-sm text-[#aebac1] leading-relaxed mb-3">
                            For security advisories, bug disclosures, feedback, or support inquiries, contact the engineering team:
                        </p>
                        <div class="flex flex-wrap gap-4 text-xs font-medium">
                            <a href="mailto:info@glofora.com" class="text-[#00a884] hover:underline flex items-center gap-1.5">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span>info@glofora.com</span>
                            </a>
                            <a href="https://glofora.com" target="_blank" rel="noopener noreferrer" class="text-[#00a884] hover:underline flex items-center gap-1.5">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                </svg>
                                <span>glofora.com</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="text-center pt-2">
                    <a href="{{ route('notes.create') }}" class="wa-btn inline-flex items-center gap-2 h-11 px-6 rounded-xl font-semibold text-xs sm:text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Start writing a secret note</span>
                    </a>
                </div>
            </div>

            <!-- WhatsApp Window Bottom Bar -->
            <div class="bg-[#202c33] px-4 py-3 border-t border-[#e9edef]/[0.08] flex items-center justify-between text-xs text-[#8696a0]">
                <span>View Once • Terms &amp; privacy protocol</span>
                <span>Glofora Privacy Systems</span>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 py-4 text-center text-xs text-[#8696a0] border-t border-[#e9edef]/[0.06]">
        <p class="mb-1">View Once — Server-Encrypted Disappearing Notes</p>
        <p>
            <a href="{{ route('notes.create') }}" class="hover:text-[#e9edef] transition-colors">Create Note</a>
            <span class="mx-2">•</span>
            <a href="https://glofora.com" target="_blank" rel="noopener noreferrer" class="hover:text-[#e9edef] transition-colors">glofora.com</a>
        </p>
    </footer>

    <!-- PWA Service Worker & Install Handler -->
    <script src="/pwa.js?v=3"></script>
</body>
</html>
