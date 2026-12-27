<!DOCTYPE html>
<html lang="en" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="no-referrer">

    <!-- Primary SEO -->
    <title>View Once — Server-Encrypted Disappearing Notes & Private Chat</title>
    <meta name="description" content="Send secure, server-side encrypted disappearing messages, photos and voice notes. Self-destructs after reading with private AES-256 security. Modern WhatsApp-style Privnote alternative.">
    <meta name="keywords" content="view once, server-side encryption, disappearing messages, self-deleting notes, privnote alternative, image and voice note sharing, secure voice notes, ephemeral chat, private privacy, aes-256 encrypted messages, whatsapp view once web">
    <meta name="author" content="View Once">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <meta name="theme-color" content="#111b21">
    <!-- PWA & Mobile Web App Meta -->
    <link rel="manifest" href="/manifest.json">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="View Once">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <link rel="canonical" href="{{ url('/') }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:site_name" content="View Once">
    <meta property="og:title" content="View Once — Server-Encrypted Disappearing Notes & Private Chat">
    <meta property="og:description" content="Send secure, server-side encrypted disappearing messages, photos and voice notes. Self-destructs after reading with private AES-256 security. Modern WhatsApp-style Privnote alternative.">
    <meta property="og:image" content="{{ url('/og-image.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="View Once — Private Disappearing Messages & Encrypted Chat">
    <meta property="og:locale" content="en_US">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="View Once — Server-Encrypted Disappearing Notes & Private Chat">
    <meta name="twitter:description" content="Send secure, server-side encrypted disappearing messages, photos and voice notes. Self-destructs after reading with private AES-256 security. Free, and no sign-up.">
    <meta name="twitter:image" content="{{ url('/og-image.png') }}">
    <meta name="twitter:image:alt" content="View Once — Private Disappearing Messages & Encrypted Chat">

    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "WebApplication",
      "name": "View Once",
      "url": "{{ url('/') }}",
      "description": "Send secure, server-side encrypted disappearing notes, photos and voice notes that self-destruct after reading. No registration required.",
      "applicationCategory": "SecurityApplication",
      "operatingSystem": "Any",
      "browserRequirements": "Requires JavaScript",
      "offers": {
        "@@type": "Offer",
        "price": "0",
        "priceCurrency": "USD"
      },
      "featureList": [
        "server-side AES-256-CBC Encryption",
        "Self-destructing View Once notes & 2-way ephemeral chat",
        "Images and recorded voice notes up to 16 MB each",
        "Multi-attachment batch sharing up to 30 files",
        "HD & standard media quality optimization",
        "Encrypted voice notes with live waveform audio",
        "Expiring file access and request-triggered cleanup",
        "Optional PBKDF2 password protection (100,000 iterations)",
        "Self-destruct timer options (View Once, 1m, 1h, 24h, 7d, 30d)",
        "No account required"
      ],
      "screenshot": "{{ url('/og-image.png') }}"
    }
    </script>
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "FAQPage",
      "mainEntity": [
        {
          "@@type": "Question",
          "name": "What is View Once?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "View Once is a free web service that lets you send private messages, images, and voice notes that disappear after they are viewed. The server can read messages. Only use a host you trust."
          }
        },
        {
          "@@type": "Question",
          "name": "How does a disappearing message link work?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Opening a View Once note deletes the message and closes the link. Only the browser session that opened it can download the encrypted attachments for the next 10 minutes."
          }
        },
        {
          "@@type": "Question",
          "name": "What can I attach?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Attach up to 30 images or voice notes. Use the microphone to record voice notes. Audio files from your device cannot be selected. Each file can be up to 16 MB. The server also limits the combined upload size. Documents and videos are not supported.",
          }
        },
        {
          "@@type": "Question",
          "name": "Can the recipient reply to my secret note?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes. View Once features a server-side encrypted two-way ephemeral chat room. Once your recipient opens the secret link, both of you can chat in real time, record voice notes with interactive waveforms, send attachments, react with emojis, and view read receipts. All messages in the room share the same self-destruct countdown timer."
          }
        },
        {
          "@@type": "Question",
          "name": "How are uploaded files and messages shredded?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Choose Shred to end download access early. Otherwise access ends after 10 minutes. Later visits trigger cleanup of expired files unless another active note or download still needs them."
          }
        },
        {
          "@@type": "Question",
          "name": "How is my message encrypted and secured?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Every note and attachment is encrypted using AES-256-CBC encryption with unique initialization vectors (IVs). For optional password protection, encryption keys are derived using PBKDF2-HMAC-SHA256 with 100,000 iterations. Three failed password attempts trigger automatic self-destruction to defeat brute-force attacks."
          }
        },
        {
          "@@type": "Question",
          "name": "What self-destruct timeout options are available?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "View Once links expire when opened. The recipient has 10 minutes to download images and voice notes in the same session. Timed notes and unopened links become inaccessible at expiry. Later site visits trigger cleanup of expired data."
          }
        }
      ]
    }
    </script>

    <!-- Favicons -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/favicon.svg">
    <link rel="stylesheet" href="/build/community.css">
    <script src="/build/heic2any.min.js"></script>
    @include('partials.wa-theme')
    <style>
        textarea:focus { outline: none; }
        .char-counter { transition: color 150ms var(--wa-ease); }
        select:focus,
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: rgba(0, 168, 132, 0.7);
        }
        .wa-bubble-glow {
            transition: box-shadow 180ms var(--wa-ease);
        }
        .wa-bubble-glow:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.28);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between relative selection:bg-[#00a884] selection:text-[#0b141a]">

    @include('partials.pwa-splash')

    <!-- WhatsApp Desktop Top Light Green Accent Bar -->
    <div class="wa-top-bar hidden sm:block"></div>

    <!-- Header Navigation -->
    <header class="hidden sm:flex relative z-10 w-full max-w-4xl mx-auto pt-4 pb-2 px-4 items-center justify-between select-none">
        <a href="{{ route('notes.create') }}" class="flex items-center gap-3 text-[#e9edef] group" title="View Once — Server-Encrypted Private Messages">
            <div class="w-10 h-10 rounded-full bg-[#111b21] border border-[#e9edef]/[0.08] flex items-center justify-center">
                <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                </svg>
            </div>
            <div>
                <span class="font-semibold text-base text-[#0b141a] block leading-tight">View Once</span>
                <span class="text-xs text-[#0b141a]/80 block">Disappearing encrypted notes</span>
            </div>
        </a>

        <div class="flex items-center gap-2">
            <x-source-link class="inline-flex w-8 h-8 bg-[#111b21] hover:bg-[#182229] border border-[#e9edef]/[0.08]" />
            <button type="button" onclick="triggerPwaInstall()" class="pwa-install-btn hidden inline-flex items-center gap-1.5 h-8 px-3 rounded-lg text-xs font-medium bg-[#111b21] hover:bg-[#182229] text-[#e9edef] border border-[#e9edef]/[0.08] transition-colors duration-150 cursor-pointer" title="Install View Once Web App">
                <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                </svg>
                <span>Install</span>
            </button>
            <span class="inline-flex items-center gap-2 h-8 px-3 rounded-lg text-xs font-medium bg-[#111b21] text-[#e9edef] border border-[#e9edef]/[0.08]" title="AES-256 Encrypted">
                <span class="w-1.5 h-1.5 rounded-full bg-[#00a884]"></span>
                <span>AES-256</span>
            </span>
            <a href="{{ route('notes.terms') }}" class="inline-flex items-center h-8 px-3 rounded-lg bg-[#111b21] hover:bg-[#182229] text-[#e9edef] text-xs font-medium border border-[#e9edef]/[0.08] transition-colors duration-150" title="Privacy and Terms">
                <span>Terms</span>
            </a>
        </div>
    </header>

    <!-- Main -->
    <main class="relative z-10 flex-1 flex items-start justify-center px-2 sm:px-4 py-2 sm:py-3 w-full max-w-4xl mx-auto">
        <div class="w-full max-w-3xl fade-in">

            <!-- WhatsApp Chat Window -->
            <div class="wa-window rounded-2xl overflow-hidden relative">
                <form id="noteForm" method="POST" action="{{ route('notes.store') }}" enctype="multipart/form-data" class="relative" autocomplete="off">
                    @csrf

                    <!-- WhatsApp Window Header Bar -->
                    <div class="wa-header flex items-center justify-between px-4 py-3 select-none">
                        <!-- Left: Avatar + Contact Info -->
                        <div class="flex items-center gap-3 min-w-0 cursor-pointer group" onclick="toggleWaOptions(true, true)" title="Edit recipient label and settings">
                            <div class="relative w-10 h-10 rounded-full bg-[#005c4b] border border-[#e9edef]/[0.08] flex items-center justify-center flex-shrink-0 text-[#e9edef]">
                                <svg id="chatHeaderAvatarIcon" class="w-4 h-4 text-[#e9edef]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                                </svg>
                                <span id="chatHeaderAvatarInitial" class="hidden font-medium text-base"></span>
                                <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-[#00a884] border-2 border-[#202c33] rounded-full"></span>
                            </div>
                            <div class="min-w-0 text-left">
                                <div class="flex items-center gap-2">
                                    <span id="chatHeaderTitle" class="text-[#e9edef] font-medium text-sm sm:text-base leading-tight truncate">Secret Recipient</span>
                                    <span id="waCustomBadge" class="hidden text-xs bg-[#ffd279]/10 text-[#ffd279] px-1.5 py-0.5 rounded font-medium border border-[#ffd279]/25">Custom</span>
                                </div>
                                <span class="text-xs text-[#8696a0] flex items-center gap-1.5 leading-tight mt-0.5 truncate">
                                    <span id="pillExpiration">Destroys after reading</span>
                                    <span id="pillPassword" class="text-xs hidden"></span>
                                    <span class="text-[#8696a0]/50">•</span>
                                    <span class="text-[#00a884] group-hover:underline font-medium">Settings</span>
                                </span>
                            </div>
                        </div>

                        <!-- Right: Action Icons -->
                        <div class="flex items-center gap-1 text-[#aebac1]">
                            <x-source-link class="flex sm:hidden w-9 h-9 hover:bg-[#2a3942]" />
                            <button type="button" onclick="toggleMarkdownModal(true)" class="w-9 h-9 rounded-lg flex items-center justify-center hover:bg-[#2a3942] hover:text-[#e9edef] transition-colors duration-150 cursor-pointer" title="Formatting guide">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/>
                                </svg>
                            </button>
                            <button type="button" id="waOptionsBtn" onclick="toggleWaOptions()" class="relative w-9 h-9 rounded-lg flex items-center justify-center hover:bg-[#2a3942] hover:text-[#e9edef] transition-colors duration-150 cursor-pointer" title="Note settings">
                                <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="5" r="1.75"/>
                                    <circle cx="12" cy="12" r="1.75"/>
                                    <circle cx="12" cy="19" r="1.75"/>
                                </svg>
                                <span id="waOptionsBadge" class="hidden absolute top-2 right-2 w-2 h-2 rounded-full bg-[#00a884] ring-2 ring-[#202c33]"></span>
                            </button>
                        </div>
                    </div>

                    <!-- WhatsApp Settings Side Drawer (Inside Message Window) -->
                    <div id="waOptionsDrawer" class="absolute inset-0 z-40 pointer-events-none">
                        <div id="waDrawerBackdrop" onclick="toggleWaOptions(false)"
                             class="absolute inset-0 bg-black/55 opacity-0 transition-opacity duration-200 pointer-events-none"></div>

                        <div id="waDrawerPanel"
                             class="absolute top-0 right-0 h-full w-full sm:w-[360px] max-w-full bg-[#111b21] border-l border-[#e9edef]/[0.08] shadow-2xl flex flex-col translate-x-full transition-transform duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] pointer-events-auto">

                            <div class="h-14 bg-[#202c33] px-4 flex items-center justify-between border-b border-[#e9edef]/[0.08] flex-shrink-0 select-none">
                                <div class="flex items-center gap-3">
                                    <button type="button" onclick="toggleWaOptions(false)" class="w-8 h-8 rounded-lg flex items-center justify-center text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] transition-colors duration-150 cursor-pointer" title="Back">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
                                        </svg>
                                    </button>
                                    <div>
                                        <h3 class="text-sm font-medium text-[#e9edef] leading-tight">Settings</h3>
                                        <p class="text-xs text-[#8696a0]">Privacy and retention</p>
                                    </div>
                                </div>
                                <button type="button" onclick="toggleWaOptions(false)" class="wa-btn h-8 px-3 rounded-lg text-xs font-medium cursor-pointer">
                                    Done
                                </button>
                            </div>

                            <div class="flex-1 overflow-y-auto wa-input-scroll bg-[#111b21] text-left text-xs divide-y divide-[#e9edef]/[0.06]">
                                <div class="bg-[#111b21]">
                                    <div class="px-4 pt-4 pb-2 text-xs font-medium text-[#00a884] select-none">
                                        Privacy and security
                                    </div>

                                    <!-- Sender Name -->
                                    <div class="px-4 py-3 hover:bg-[#182229] transition-colors duration-150">
                                        <div class="flex items-start gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-[#202c33] flex items-center justify-center flex-shrink-0 text-[#aebac1]">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center justify-between">
                                                    <label for="sender_name" class="text-xs font-medium text-[#e9edef] cursor-pointer">Sender name</label>
                                                    <span class="text-xs text-[#8696a0]">Chat header</span>
                                                </div>
                                                <div class="mt-2">
                                                    <input type="text" name="sender_name" id="sender_name" oninput="handleSenderNameInput(this.value); updateOptionsPills();" value="{{ old('sender_name') }}" placeholder="Optional display name" class="wa-input w-full rounded-lg h-9 px-3 text-xs placeholder-[#8696a0]/60">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Disappearing Messages Timer -->
                                    <div class="px-4 py-3 hover:bg-[#182229] transition-colors duration-150">
                                        <div class="flex items-start gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-[#202c33] flex items-center justify-center flex-shrink-0 text-[#aebac1]">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center justify-between">
                                                    <label for="expiration" class="text-xs font-medium text-[#e9edef] cursor-pointer">Disappearing timer</label>
                                                    <span id="waExpValue" class="text-xs text-[#00a884] font-medium tabular-nums">View Once</span>
                                                </div>
                                                <div class="mt-2">
                                                    <select name="expiration" id="expiration" onchange="handleExpirationChange(); updateOptionsPills();" class="w-full rounded-lg h-9 px-2.5 text-xs">
                                                        <option value="read" {{ old('expiration','read') === 'read' ? 'selected' : '' }}>Delete on read (View Once)</option>
                                                        <option value="1m"   {{ old('expiration') === '1m'  ? 'selected' : '' }}>Delete in 1 minute</option>
                                                        <option value="1h"   {{ old('expiration') === '1h'  ? 'selected' : '' }}>Delete in 1 hour</option>
                                                        <option value="24h"  {{ old('expiration') === '24h' ? 'selected' : '' }}>Delete in 24 hours</option>
                                                        <option value="7d"   {{ old('expiration') === '7d'  ? 'selected' : '' }}>Delete in 7 days</option>
                                                        <option value="30d"  {{ old('expiration') === '30d' ? 'selected' : '' }}>Delete in 30 days</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Chat Lock / Password -->
                                    <div class="px-4 py-3 hover:bg-[#182229] transition-colors duration-150">
                                        <div class="flex items-start gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-[#202c33] flex items-center justify-center flex-shrink-0 text-[#aebac1]">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center justify-between">
                                                    <label for="password" class="text-xs font-medium text-[#e9edef] cursor-pointer">Chat lock</label>
                                                    <span class="text-xs text-[#8696a0] font-mono">PBKDF2</span>
                                                </div>
                                                <div class="relative mt-2">
                                                    <input type="password" name="password" id="password" oninput="updateOptionsPills()" placeholder="Optional password" class="wa-input w-full rounded-lg h-9 pl-3 pr-9 text-xs placeholder-[#8696a0]/60">
                                                    <button type="button" onclick="togglePasswordVisibility('password')" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[#8696a0] hover:text-[#e9edef] transition-colors duration-150 cursor-pointer" title="Show or hide password">
                                                        <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Read Receipt Notification -->
                                    <div class="px-4 py-3 hover:bg-[#182229] transition-colors duration-150">
                                        <div class="flex items-start gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-[#202c33] flex items-center justify-center flex-shrink-0 text-[#aebac1]">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center justify-between">
                                                    <label for="notify_email" class="text-xs font-medium text-[#e9edef] cursor-pointer">Read receipts</label>
                                                    <span class="text-xs text-[#8696a0]">Email alert</span>
                                                </div>
                                                <div class="mt-2">
                                                    <input type="email" name="notify_email" id="notify_email" oninput="updateOptionsPills()" value="{{ old('notify_email') }}" placeholder="Optional email" class="wa-input w-full rounded-lg h-9 px-3 text-xs placeholder-[#8696a0]/60">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Direct View Toggle Switch -->
                                    <div class="px-4 py-3 hover:bg-[#182229] transition-colors duration-150 flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-8 h-8 rounded-lg bg-[#202c33] flex items-center justify-center flex-shrink-0 text-[#aebac1]">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <label for="skip_confirm" class="text-xs font-medium text-[#e9edef] cursor-pointer block">Direct view</label>
                                                <span class="text-xs text-[#8696a0]">Skip confirmation prompt</span>
                                            </div>
                                        </div>
                                        <label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
                                            <input type="checkbox" name="skip_confirm" id="skip_confirm" onchange="updateOptionsPills()" value="1" class="sr-only peer" {{ old('skip_confirm') ? 'checked' : '' }}>
                                            <div class="w-9 h-5 bg-[#2a3942] peer-focus-visible:ring-2 peer-focus-visible:ring-[#00a884] rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-[#e9edef] after:rounded-full after:h-4 after:w-4 after:transition-transform peer-checked:bg-[#00a884]"></div>
                                        </label>
                                    </div>

                                    <!-- Reset Form -->
                                    <div class="px-4 py-3 hover:bg-[#182229] transition-colors duration-150 cursor-pointer flex items-center justify-between" onclick="resetCreateForm(); toggleWaOptions(false);" title="Reset form and clear draft">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-8 h-8 rounded-lg bg-[#e5484d]/10 flex items-center justify-center flex-shrink-0 text-[#e5484d]">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <span class="text-xs font-medium text-[#e5484d] block">Reset form</span>
                                                <span class="text-xs text-[#8696a0]">Clear text and attachments</span>
                                            </div>
                                        </div>
                                        <span class="text-xs text-[#e5484d] font-medium">Clear</span>
                                    </div>

                                    <!-- PWA Install Option -->
                                    <div class="pwa-install-btn hidden px-4 py-3 hover:bg-[#182229] transition-colors duration-150 cursor-pointer" onclick="triggerPwaInstall()">
                                        <div class="flex items-center justify-between gap-3">
                                            <div class="flex items-center gap-3 min-w-0">
                                                <div class="w-8 h-8 rounded-lg bg-[#00a884]/15 flex items-center justify-center flex-shrink-0 text-[#00a884]">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-medium text-[#e9edef] block">Install app</span>
                                                    <span class="text-xs text-[#8696a0]">Add to home screen</span>
                                                </div>
                                            </div>
                                            <span class="text-xs text-[#00a884] font-medium">Install</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-4 text-center text-xs text-[#8696a0] bg-[#111b21] select-none">
                                    <p class="mb-1 text-[#aebac1] font-medium">View Once — Disappearing Notes</p>
                                    <p>
                                        <a href="{{ route('notes.terms') }}" class="text-[#00a884] hover:underline">Privacy and Terms</a>
                                        <span class="mx-2 text-[#8696a0]/40">•</span>
                                        <a href="https://glofora.com" target="_blank" rel="noopener noreferrer" class="hover:text-[#e9edef] transition-colors duration-150">glofora.com</a>
                                    </p>
                                </div>
                            </div>

                            <div class="px-4 py-3 bg-[#202c33] border-t border-[#e9edef]/[0.08] flex items-center justify-between text-xs text-[#8696a0] select-none flex-shrink-0">
                                <span>Applies to this note</span>
                                <button type="button" onclick="toggleWaOptions(false)" class="wa-send-btn wa-btn h-8 px-4 font-medium text-xs rounded-lg cursor-pointer">
                                    Done
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Error messages -->
                    @if($errors->any())
                        <div class="m-3 p-3 rounded-lg bg-red-500/15 border border-red-500/30 text-red-300 text-xs text-left space-y-1">
                            @foreach($errors->all() as $error)
                                <p>• {{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <!-- WhatsApp Chat Area Canvas (Hidden: Above message preview not required on create page) -->
                    <div id="waChatCanvas" class="hidden" style="display: none !important;">
                        <!-- Dynamic Outgoing Bubbles Container (List of chat bubbles) -->
                        <div id="outgoingBubblesContainer" class="space-y-2.5"></div>

                        <!-- Hidden Template & Backward Compatibility Elements for Tests -->
                        <div id="waOutgoingBubbleWrapper" class="hidden" style="display: none !important;">
                            <div id="waOutgoingBubble" class="wa-bubble-glow relative max-w-[90%] sm:max-w-[80%] bg-[#005c4b] rounded-lg rounded-tr-none p-3 shadow-md text-[#e9edef] text-[14.2px] leading-relaxed transition-all">
                                <!-- Tail SVG Right -->
                                <svg class="absolute -top-[0px] -right-[8px] text-[#005c4b]" width="8" height="13" viewBox="0 0 8 13">
                                    <path fill="currentColor" d="M5.188 1H0v11.193l6.467-8.625C7.526 2.156 6.958 1 5.188 1z"/>
                                </svg>

                                <!-- Attachment Preview Inside Outgoing Bubble -->
                                <div id="waBubbleAttachment" class="hidden mb-2.5 rounded-lg overflow-hidden relative">
                                    <!-- Dynamic Grouped Media Grid (1 item or 2, 3, 4, 5+ WhatsApp Album Grid) -->
                                    <div id="waBubbleMediaGrid" class="hidden"></div>

                                    <!-- Document Preview Cards Container (No image preview, in-app PDF preview) -->
                                    <div id="waBubbleDocContainer" class="hidden space-y-1.5"></div>

                                    <!-- Hidden backward-compatibility elements -->
                                    <div class="hidden">
                                        <div id="waBubbleImageWrapper"><img id="imagePreview" src=""></div>
                                        <div id="waBubbleDocWrapper">
                                            <svg id="filePreviewIcon"></svg>
                                            <span id="filePreviewName"></span>
                                            <span id="filePreviewSize"></span>
                                        </div>
                                    </div>

                                    <!-- Voice Note Preview -->
                                    <div id="waBubbleVoiceWrapper" class="hidden p-2 bg-black/25 rounded-lg border border-[#e9edef]/[0.08] mb-2">
                                        <div class="flex items-center justify-between mb-1 text-xs text-[#00a884] font-medium px-1">
                                            <span class="flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 0 1-3-3V4.5a3 3 0 1 1 6 0v8.25a3 3 0 0 1-3 3Z"/></svg>
                                                <span>Voice note</span>
                                            </span>
                                            <button type="button" onclick="clearFileAttachment()" class="text-[#8696a0] hover:text-[#e9edef] p-1 cursor-pointer" title="Remove voice note">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                        <div id="waBubbleVoiceContainer"></div>
                                    </div>

                                    <!-- WhatsApp Circular Progress Loader Overlay for Large Attachments -->
                                    <div id="waBubbleLoaderOverlay" class="hidden absolute inset-0 bg-black/60 backdrop-blur-[2px] rounded-lg flex flex-col items-center justify-center z-30 transition-opacity">
                                        <div class="relative w-11 h-11 flex items-center justify-center">
                                            <svg class="w-11 h-11 animate-spin text-[#00a884]" viewBox="0 0 48 48" fill="none">
                                                <circle class="opacity-25" cx="24" cy="24" r="18" stroke="white" stroke-width="3"></circle>
                                                <circle cx="24" cy="24" r="18" stroke="currentColor" stroke-width="3" stroke-dasharray="80" stroke-dashoffset="60" stroke-linecap="round"></circle>
                                            </svg>
                                            <svg class="w-4 h-4 text-white absolute" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19V5m-7 7l7-7 7 7"/>
                                            </svg>
                                        </div>
                                        <span id="waBubbleLoaderText" class="text-[10px] text-white font-medium mt-1.5 px-2.5 py-0.5 rounded-full bg-black/70 shadow">Processing attachment...</span>
                                    </div>
                                </div>

                                <!-- The Live Message Content -->
                                <div id="bubbleTextDisplay" onclick="focusMainInput()" class="cursor-text text-left whitespace-pre-wrap break-words min-h-[22px] text-[14.2px] leading-[19px] select-text"></div>

                                <!-- Bubble Metadata (Time, View Once ① icon, Double Checkmarks) -->
                                <div class="flex items-center justify-end gap-1.5 mt-2 text-[11px] text-[#8696a0] select-none">
                                    <!-- WhatsApp View Once ① icon -->
                                    <span id="waBubbleViewOnceBadge" class="inline-flex items-center gap-0.5 text-[#00a884] font-semibold text-[11px] {{ old('expiration', 'read') === 'read' ? '' : 'hidden' }}" title="View Once enabled: note destroys after reading">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="9" stroke-dasharray="3 3"></circle>
                                            <path d="M12 8v8M10 10l2-2"></path>
                                        </svg>
                                        <span>1</span>
                                    </span>
                                    <span id="waCurrentTime">10:31 AM</span>
                                    <!-- Double blue checkmarks ✓✓ -->
                                    <svg class="w-4 h-3 text-[#53bdeb]" viewBox="0 0 16 11" fill="currentColor">
                                        <path d="M11.15 1.08a.75.75 0 0 0-1.06 0L5.75 5.42 4.41 4.08a.75.75 0 1 0-1.06 1.06l1.86 1.86a.75.75 0 0 0 1.06 0l4.88-4.86a.75.75 0 0 0 0-1.06zm4 0a.75.75 0 0 0-1.06 0L9.75 5.42l-.29-.29a.75.75 0 1 0-1.06 1.06l.82.82a.75.75 0 0 0 1.06 0l4.87-4.87a.75.75 0 0 0 0-1.06z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Hidden Native File Upload Control & Backwards-Compatible Elements -->
                    <div id="attachmentContainer" class="hidden">
                        <input type="file" name="attachments[]" id="attachment" multiple accept="image/jpeg,image/png,image/webp,image/gif,image/bmp,image/avif,.heic,.heif" onchange="handleMultipleFileInput(this)">
                        <input type="file" id="cameraAttachment" accept="image/*" capture="environment" class="hidden" onchange="handleCameraCapture(this)">
                        <span id="fileLabel">Choose file</span>
                        <div id="uploadZone"></div>
                        <div id="filePreviewContainer"></div>
                    </div>



                    <!-- Hidden Emoji Picker Panel Container (Removed from chat input UI for maximum typing space) -->
                    <div id="emojiPickerPanel" class="hidden" style="display: none !important;">
                        <div class="flex items-center justify-between border-b border-white/10 pb-2 mb-2 px-1 text-xs text-[#8696a0]">
                            <span class="font-semibold text-white">Emojis</span>
                            <button type="button" onclick="toggleEmojiPicker(false)" class="text-[#8696a0] hover:text-white">✕</button>
                        </div>
                        <div class="grid grid-cols-7 gap-1.5 max-h-48 overflow-y-auto text-xl p-1 text-center">
                            <button type="button" onclick="insertEmoji('😀')" class="hover:scale-125 transition-transform p-1">😀</button>
                            <button type="button" onclick="insertEmoji('😂')" class="hover:scale-125 transition-transform p-1">😂</button>
                            <button type="button" onclick="insertEmoji('😍')" class="hover:scale-125 transition-transform p-1">😍</button>
                            <button type="button" onclick="insertEmoji('🥰')" class="hover:scale-125 transition-transform p-1">🥰</button>
                            <button type="button" onclick="insertEmoji('😎')" class="hover:scale-125 transition-transform p-1">😎</button>
                            <button type="button" onclick="insertEmoji('🤫')" class="hover:scale-125 transition-transform p-1">🤫</button>
                            <button type="button" onclick="insertEmoji('🤔')" class="hover:scale-125 transition-transform p-1">🤔</button>
                            <button type="button" onclick="insertEmoji('🔒')" class="hover:scale-125 transition-transform p-1">🔒</button>
                            <button type="button" onclick="insertEmoji('🔥')" class="hover:scale-125 transition-transform p-1">🔥</button>
                            <button type="button" onclick="insertEmoji('👍')" class="hover:scale-125 transition-transform p-1">👍</button>
                            <button type="button" onclick="insertEmoji('👎')" class="hover:scale-125 transition-transform p-1">👎</button>
                            <button type="button" onclick="insertEmoji('❤️')" class="hover:scale-125 transition-transform p-1">❤️</button>
                            <button type="button" onclick="insertEmoji('🙏')" class="hover:scale-125 transition-transform p-1">🙏</button>
                            <button type="button" onclick="insertEmoji('🎉')" class="hover:scale-125 transition-transform p-1">🎉</button>
                            <button type="button" onclick="insertEmoji('😮')" class="hover:scale-125 transition-transform p-1">😮</button>
                            <button type="button" onclick="insertEmoji('😢')" class="hover:scale-125 transition-transform p-1">😢</button>
                            <button type="button" onclick="insertEmoji('😡')" class="hover:scale-125 transition-transform p-1">😡</button>
                            <button type="button" onclick="insertEmoji('🥳')" class="hover:scale-125 transition-transform p-1">🥳</button>
                        </div>
                    </div>

                    <!-- Security & View Once Notice Banner -->
                    <div class="px-4 py-3 bg-[#202c33] border-t border-[#e9edef]/[0.08] select-none text-center">
                        <div onclick="toggleWaOptions(true)" class="max-w-2xl mx-auto bg-[#182229] hover:bg-[#1c2830] border border-[#ffd279]/20 hover:border-[#ffd279]/35 rounded-xl px-4 py-2.5 transition-colors duration-150 cursor-pointer text-center">
                            <div class="flex items-center justify-center gap-2 text-[#ffd279] text-xs font-medium leading-tight">
                                <svg class="w-3.5 h-3.5 text-[#ffd279] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                                </svg>
                                <span>The server can read messages. View Once links close on first reveal.</span>
                            </div>

                            <div class="flex flex-wrap items-center justify-center gap-x-2 gap-y-1 mt-1.5 text-xs text-[#8696a0] leading-tight">
                                <span>Timer: <strong id="welcomeExpBadge" class="text-[#ffd279] font-medium">Delete on read (View Once)</strong></span>
                                <span class="text-[#8696a0]/40">•</span>
                                <span>Password: <strong id="welcomePwdBadge" class="text-[#8696a0] font-normal">Off</strong></span>
                                <span class="text-[#8696a0]/40">•</span>
                                <span class="inline-flex items-center gap-1">
                                    <kbd class="px-1.5 py-0.5 rounded bg-[#111b21] border border-[#e9edef]/[0.08] text-[11px] text-[#aebac1] font-mono">Enter</kbd>
                                    <span>line</span>
                                </span>
                                <span class="text-[#8696a0]/40">•</span>
                                <span class="inline-flex items-center gap-1">
                                    <kbd class="px-1.5 py-0.5 rounded bg-[#111b21] border border-[#e9edef]/[0.08] text-[11px] text-[#aebac1] font-mono">Ctrl+Enter</kbd>
                                    <span>send</span>
                                </span>
                                <span class="text-[#8696a0]/40">•</span>
                                <span class="text-[#00a884] font-medium hover:underline inline-flex items-center gap-0.5">
                                    <span>Settings</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                                </span>
                            </div>
                            <span id="welcomeMsgTime" class="hidden"></span>
                        </div>
                    </div>

                    <!-- Active Selected Attachments Tray -->
                    <div id="fileAttachmentBadge" class="hidden bg-[#202c33] px-4 py-3 border-t border-[#e9edef]/[0.08] flex flex-col gap-2 z-20 select-none">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="text-xs font-medium text-[#e9edef] flex items-center gap-2 truncate">
                                    <svg class="w-4 h-4 text-[#00a884] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/></svg>
                                    <span id="attachedSummaryText">1 item selected</span>
                                </span>
                                <span id="attachedTotalSize" class="text-xs text-[#8696a0] font-mono tabular-nums flex-shrink-0"></span>
                            </div>

                            <div class="flex items-center gap-1 flex-shrink-0">
                                <button type="button" onclick="pickGallery(true)" class="w-7 h-7 rounded-lg flex items-center justify-center text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] transition-colors duration-150 cursor-pointer" title="Add more photos">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                </button>
                                <button type="button" onclick="clearFileAttachment()" class="w-7 h-7 rounded-lg flex items-center justify-center text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] transition-colors duration-150 cursor-pointer" title="Remove all attachments">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>

                        <div id="attachedThumbnailsStrip" class="flex items-center gap-2 overflow-x-auto py-1 wa-input-scroll max-h-24"></div>

                        <div class="hidden">
                            <img id="attachedFileThumbnail" alt="" />
                            <span id="attachedFileSize"></span>
                            <span id="attachedFileName"></span>
                        </div>
                    </div>

                    <!-- Quick Text Formatting Toolbar -->
                    <div id="waFormattingToolbar" class="bg-[#182229] border-t border-[#e9edef]/[0.08] px-4 py-1.5 flex items-center justify-between text-xs select-none">
                        <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar">
                            <span class="text-xs text-[#8696a0] mr-1 hidden sm:inline">Format</span>
                            <button type="button" onclick="formatSelection('*', '*')"
                                    class="w-7 h-7 rounded-md bg-[#202c33] hover:bg-[#2a3942] border border-[#e9edef]/[0.06] text-[#e9edef] font-semibold text-xs transition-colors duration-150 flex items-center justify-center cursor-pointer"
                                    title="Bold (*text*)">
                                <span>B</span>
                            </button>
                            <button type="button" onclick="formatSelection('_', '_')"
                                    class="w-7 h-7 rounded-md bg-[#202c33] hover:bg-[#2a3942] border border-[#e9edef]/[0.06] text-[#e9edef] text-xs transition-colors duration-150 flex items-center justify-center cursor-pointer font-mono"
                                    title="Italic (_text_)">
                                <span>I</span>
                            </button>
                            <button type="button" onclick="formatSelection('~', '~')"
                                    class="w-7 h-7 rounded-md bg-[#202c33] hover:bg-[#2a3942] border border-[#e9edef]/[0.06] text-[#e9edef] line-through text-xs transition-colors duration-150 flex items-center justify-center cursor-pointer"
                                    title="Strikethrough (~text~)">
                                <span>S</span>
                            </button>
                            <button type="button" onclick="formatSelection('```\n', '\n```')"
                                    class="h-7 px-2 rounded-md bg-[#202c33] hover:bg-[#2a3942] border border-[#e9edef]/[0.06] text-[#aebac1] hover:text-[#e9edef] font-mono text-xs transition-colors duration-150 flex items-center justify-center cursor-pointer"
                                    title="Code block (```code```)">
                                <span>&lt;/&gt;</span>
                            </button>
                            <button type="button" onclick="formatSelection('`', '`')"
                                    class="h-7 px-2 rounded-md bg-[#202c33] hover:bg-[#2a3942] border border-[#e9edef]/[0.06] text-[#aebac1] hover:text-[#e9edef] font-mono text-xs transition-colors duration-150 flex items-center justify-center cursor-pointer"
                                    title="Inline code (`code`)">
                                <span>`code`</span>
                            </button>
                        </div>

                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button" onclick="insertEmoji('🔒')" class="w-7 h-7 rounded-md hover:bg-[#202c33] text-[#8696a0] hover:text-[#e9edef] transition-colors duration-150 flex items-center justify-center cursor-pointer" title="Insert lock marker">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                                </svg>
                            </button>
                            <button type="button" onclick="toggleMarkdownModal(true)" class="text-xs text-[#00a884] hover:underline font-medium hidden sm:inline cursor-pointer" title="Formatting guide">Guide</button>
                        </div>
                    </div>

                    <!-- WhatsApp Bottom Input Area -->
                    <div class="wa-input-bar bg-[#202c33] border-t border-[#e9edef]/[0.08] p-3 sm:p-4 flex flex-col gap-3 relative rounded-b-2xl">

                        <div class="w-full relative bg-[#2a3942] rounded-xl px-4 py-3 border border-transparent focus-within:border-[#00a884]/60 transition-colors duration-150">
                            <textarea
                                id="content"
                                name="content"
                                rows="4"
                                maxlength="100000"
                                placeholder="Type a secret message"
                                autocomplete="off"
                                class="wa-input-scroll w-full bg-transparent text-[#e9edef] placeholder-[#8696a0] text-[15px] resize-none focus:outline-none min-h-[104px] sm:min-h-[132px] max-h-[55vh] overflow-y-auto leading-relaxed block"
                                oninput="onMessageInput(this)"
                                onkeydown="handleTextareaKeydown(event)"
                            >{{ old('content') }}</textarea>
                        </div>

                        <div class="relative flex items-center justify-between w-full min-h-[44px]">
                            <div class="flex items-center gap-1 sm:gap-2">
                                <div class="relative">
                                    <button type="button" id="waAttachBtn" onclick="toggleAttachMenu()" class="w-10 h-10 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] transition-colors duration-150 flex items-center justify-center flex-shrink-0 relative cursor-pointer" title="Attach photos, use the camera, or share a location">
                                        <svg class="w-5 h-5 -rotate-45" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13"/>
                                        </svg>
                                        <span id="waFileAttachedDot" class="hidden absolute top-2 right-2 w-2 h-2 rounded-full bg-[#00a884] ring-2 ring-[#202c33]"></span>
                                    </button>

                                    <!-- Attachment Popover Menu -->
                                    <div id="waAttachMenu" class="hidden absolute bottom-full mb-2 left-0 z-50 bg-[#233138] border border-[#e9edef]/[0.1] rounded-xl shadow-2xl p-2 flex flex-col gap-1 min-w-[236px] select-none">

                                        <div onclick="pickGallery()" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#182229] transition-colors duration-150 cursor-pointer text-left w-full select-none" role="button" tabindex="0">
                                            <div class="w-8 h-8 rounded-lg bg-[#2a3942] flex items-center justify-center flex-shrink-0 text-[#aebac1]">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                                                </svg>
                                            </div>
                                            <div class="flex items-center justify-between gap-2 flex-1 min-w-0">
                                                <span class="text-sm font-medium text-[#e9edef] whitespace-nowrap">Photos</span>
                                                <button type="button" id="hdQualityToggleBtn" onclick="event.stopPropagation(); toggleHdQuality();" class="hd-drawer-pill px-1.5 py-0.5 rounded text-xs font-mono font-medium border border-[#e9edef]/15 bg-[#111b21] text-[#8696a0] hover:text-[#e9edef] cursor-pointer select-none transition-colors duration-150 whitespace-nowrap flex-shrink-0" title="Photo Quality: Switch between Standard and HD">HD</button>
                                            </div>
                                        </div>

                                        <button type="button" onclick="pickCamera()" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#182229] transition-colors duration-150 cursor-pointer text-left w-full">
                                            <div class="w-8 h-8 rounded-lg bg-[#2a3942] flex items-center justify-center flex-shrink-0 text-[#aebac1]">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z"/>
                                                </svg>
                                            </div>
                                            <span class="text-sm font-medium text-[#e9edef]">Camera</span>
                                        </button>

                                        <button type="button" onclick="openLocationModal()" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#182229] transition-colors duration-150 cursor-pointer text-left w-full">
                                            <div class="w-8 h-8 rounded-lg bg-[#2a3942] flex items-center justify-center flex-shrink-0 text-[#00a884]">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                                                </svg>
                                            </div>
                                            <span class="text-sm font-medium text-[#e9edef]">Location</span>
                                        </button>
                                    </div>
                                </div>

                                <!-- View Once Signature Button -->
                                <button type="button" id="waViewOnceBtn" onclick="toggleWaOptions(true)" class="w-10 h-10 rounded-lg text-[#8696a0] hover:text-[#00a884] hover:bg-[#2a3942] transition-colors duration-150 flex items-center justify-center flex-shrink-0 cursor-pointer" title="View Once mode and note settings">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9" stroke-dasharray="3 3"></circle>
                                        <path d="M12 8v8M10 10l2-2"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Right: Voice Note Mic vs Send Button -->
                            <div class="flex items-center gap-2">
                                <div class="relative flex-shrink-0 w-11 h-11 flex items-center justify-center">
                                    <button type="button" id="waMicBtn" onclick="startVoiceRecording()" class="wa-btn w-11 h-11 rounded-full flex items-center justify-center cursor-pointer" title="Record voice note">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3z"/>
                                            <path d="M17 11c0 2.76-2.24 5-5 5s-5-2.24-5-5H5c0 3.53 2.61 6.43 6 6.92V21h2v-3.08c3.39-.49 6-3.39 6-6.92h-2z"/>
                                        </svg>
                                    </button>

                                    <button type="submit" id="submitBtn" style="display: none !important;" class="hidden wa-send-btn wa-btn w-11 h-11 rounded-full flex items-center justify-center cursor-pointer" title="Create private link">
                                        <svg class="w-5 h-5 translate-x-0.5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Voice Recording Overlay Bar -->
                            <div id="waVoiceRecordingBar" class="hidden absolute inset-0 bg-[#202c33] px-3 py-1 flex items-center justify-between z-30 select-none rounded-xl">
                                <button type="button" onclick="cancelVoiceRecording()" class="w-9 h-9 rounded-lg text-[#e5484d] hover:bg-[#2a3942] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="Cancel recording">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                    </svg>
                                </button>

                                <div class="flex-1 flex items-center gap-3 px-2 min-w-0">
                                    <div class="flex items-center gap-2 flex-shrink-0">
                                        <span class="w-2 h-2 rounded-full bg-[#e5484d]"></span>
                                        <span id="voiceRecordTimer" class="font-mono text-sm text-[#e9edef] font-medium tabular-nums">0:00</span>
                                    </div>
                                    <div id="voiceWaveformBars" class="flex-1 flex items-center justify-center h-7 gap-[2px] overflow-hidden"></div>
                                </div>

                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    <button type="button" onclick="stopAndPreviewVoiceRecording()" class="w-9 h-9 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="Stop and preview">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <rect x="6" y="6" width="12" height="12" rx="2"/>
                                        </svg>
                                    </button>

                                    <button type="button" onclick="finishAndSendVoiceRecording()" class="wa-btn w-10 h-10 rounded-full flex items-center justify-center cursor-pointer" title="Send voice note">
                                        <svg class="w-5 h-5 translate-x-0.5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>

                </form>
            </div>

            <!-- Capabilities Summary -->
            <div class="mt-8 bg-[#111b21] border border-[#e9edef]/[0.08] rounded-2xl overflow-hidden">
                <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-[#e9edef]/[0.08] border-b border-[#e9edef]/[0.08]">
                    <div class="p-4 sm:p-5">
                        <span class="text-xs text-[#8696a0] block mb-1">Cipher</span>
                        <span class="text-lg font-medium text-[#e9edef] font-mono tabular-nums">AES-256-CBC</span>
                    </div>
                    <div class="p-4 sm:p-5">
                        <span class="text-xs text-[#8696a0] block mb-1">Attachments</span>
                        <span class="text-lg font-medium text-[#e9edef] tabular-nums">Up to 30 files • 16 MB</span>
                    </div>
                    <div class="p-4 sm:p-5">
                        <span class="text-xs text-[#8696a0] block mb-1">Key derivation</span>
                        <span class="text-lg font-medium text-[#00a884] font-mono tabular-nums">100k PBKDF2</span>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 p-4 sm:p-5 text-xs text-[#aebac1]">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-[#8696a0] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                        <span>View Once files are available for 10 minutes after opening</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-[#8696a0] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/></svg>
                        <span>Two-way ephemeral chat room with live delivery ticks</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-[#8696a0] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 0 1-3-3V4.5a3 3 0 1 1 6 0v8.25a3 3 0 0 1-3 3Z"/></svg>
                        <span>Encrypted voice notes and standard or HD media</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-[#8696a0] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                        <span>The server can read messages</span>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="mt-8 text-left">
                <h2 class="text-base font-medium text-[#e9edef] mb-3">Frequently asked questions</h2>
                <div class="bg-[#111b21] border border-[#e9edef]/[0.08] rounded-2xl divide-y divide-[#e9edef]/[0.08]">
                    <div class="p-4 sm:p-5">
                        <button type="button" onclick="toggleFaq(1)" class="w-full flex justify-between items-center text-left font-medium text-[#e9edef] text-sm focus:outline-none cursor-pointer">
                            <span>What is View Once</span>
                            <svg id="faqChevron-1" class="w-4 h-4 text-[#8696a0] transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>
                        <div id="faqContent-1" class="accordion-content text-xs text-[#8696a0] mt-2 leading-relaxed">
                            View Once is a free web service for sending private messages, photos, and voice notes that disappear after they are viewed. The server can read messages. Only use a host you trust.
                        </div>
                    </div>

                    <div class="p-4 sm:p-5">
                        <button type="button" onclick="toggleFaq(2)" class="w-full flex justify-between items-center text-left font-medium text-[#e9edef] text-sm focus:outline-none cursor-pointer">
                            <span>How does a disappearing message link work</span>
                            <svg id="faqChevron-2" class="w-4 h-4 text-[#8696a0] transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>
                        <div id="faqContent-2" class="accordion-content text-xs text-[#8696a0] mt-2 leading-relaxed">
                            Opening a View Once note deletes the message and closes the link. Only the browser session that opened it can download the encrypted attachments for the next 10 minutes.
                        </div>
                    </div>

                    <div class="p-4 sm:p-5">
                        <button type="button" onclick="toggleFaq(3)" class="w-full flex justify-between items-center text-left font-medium text-[#e9edef] text-sm focus:outline-none cursor-pointer">
                            <span>What files and upload limits are supported</span>
                            <svg id="faqChevron-3" class="w-4 h-4 text-[#8696a0] transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>
                        <div id="faqContent-3" class="accordion-content text-xs text-[#8696a0] mt-2 leading-relaxed">
                            Attach up to 30 images or voice notes. Use the microphone to record voice notes. Audio files from your device cannot be selected. Each file can be up to 16 MB. The server also limits the combined upload size. Documents and videos are not supported.
                        </div>
                    </div>

                    <div class="p-4 sm:p-5">
                        <button type="button" onclick="toggleFaq(4)" class="w-full flex justify-between items-center text-left font-medium text-[#e9edef] text-sm focus:outline-none cursor-pointer">
                            <span>Can the recipient reply to my note</span>
                            <svg id="faqChevron-4" class="w-4 h-4 text-[#8696a0] transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>
                        <div id="faqContent-4" class="accordion-content text-xs text-[#8696a0] mt-2 leading-relaxed">
                            Yes, when a timed expiration is chosen. Once your recipient opens the link, both participants can exchange encrypted text, voice notes, attachments, and reactions. Every message in the room shares the same countdown timer.
                        </div>
                    </div>

                    <div class="p-4 sm:p-5">
                        <button type="button" onclick="toggleFaq(5)" class="w-full flex justify-between items-center text-left font-medium text-[#e9edef] text-sm focus:outline-none cursor-pointer">
                            <span>How are uploaded files and messages shredded</span>
                            <svg id="faqChevron-5" class="w-4 h-4 text-[#8696a0] transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>
                        <div id="faqContent-5" class="accordion-content text-xs text-[#8696a0] mt-2 leading-relaxed">
                            Choose Shred to end download access early. Otherwise access ends after 10 minutes. Later visits trigger cleanup of expired files unless another active note or download still needs them.
                        </div>
                    </div>

                    <div class="p-4 sm:p-5">
                        <button type="button" onclick="toggleFaq(6)" class="w-full flex justify-between items-center text-left font-medium text-[#e9edef] text-sm focus:outline-none cursor-pointer">
                            <span>How is my message encrypted</span>
                            <svg id="faqChevron-6" class="w-4 h-4 text-[#8696a0] transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>
                        <div id="faqContent-6" class="accordion-content text-xs text-[#8696a0] mt-2 leading-relaxed">
                            Notes and attachments are encrypted with AES-256-CBC and unique initialization vectors. Optional passwords derive keys via PBKDF2-HMAC-SHA256 with 100,000 iterations, and three failed attempts permanently destroy the note.
                        </div>
                    </div>

                    <div class="p-4 sm:p-5">
                        <button type="button" onclick="toggleFaq(7)" class="w-full flex justify-between items-center text-left font-medium text-[#e9edef] text-sm focus:outline-none cursor-pointer">
                            <span>What self-destruct options are available</span>
                            <svg id="faqChevron-7" class="w-4 h-4 text-[#8696a0] transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>
                        <div id="faqContent-7" class="accordion-content text-xs text-[#8696a0] mt-2 leading-relaxed">
                            Select Delete on read (View Once) to self-destruct immediately upon opening, or pick a timed expiration of 1 minute, 1 hour, 24 hours, 7 days, or 30 days.
                        </div>
                    </div>
                </div>
            </div>
    <!-- Media Lightbox / Attachment Viewer Modal -->
    <div id="mediaViewerModal" class="hidden fixed inset-0 z-50 bg-[#0b141a]/95 flex flex-col select-none">
        <div class="bg-[#202c33] px-4 py-3 flex items-center justify-between border-b border-[#e9edef]/[0.08] z-10 flex-shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-8 h-8 rounded-lg bg-[#2a3942] text-[#00a884] flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/></svg>
                </div>
                <div class="min-w-0 text-left">
                    <div class="flex items-center gap-2">
                        <h3 id="mediaModalTitle" class="text-sm font-medium text-[#e9edef] truncate">Attachment</h3>
                        <span id="mediaModalCounter" class="hidden text-xs font-mono tabular-nums text-[#8696a0] select-none">1 / 4</span>
                    </div>
                    <p id="mediaModalSubtitle" class="text-xs text-[#8696a0] truncate">View attachment</p>
                </div>
            </div>
            <div class="flex items-center gap-1">
                <button type="button" id="mediaModalShareBtn" onclick="shareCurrentMedia()" class="w-9 h-9 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="Share media">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935 2.186 2.25 2.25 0 0 0-3.935-2.186Zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185Z"/></svg>
                </button>
                <a id="mediaModalDownloadBtn" href="#" download="attachment" class="w-9 h-9 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] flex items-center justify-center transition-colors duration-150" title="Download">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                </a>
                <button type="button" onclick="closeMediaModal()" class="w-9 h-9 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="Close">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
        <div class="flex-1 flex items-center justify-center p-4 overflow-hidden relative">
            <button type="button" id="mediaModalPrevBtn" onclick="navigateGallery(-1)" class="hidden absolute left-4 z-20 w-10 h-10 rounded-full bg-[#202c33] hover:bg-[#2a3942] text-[#e9edef] flex items-center justify-center border border-[#e9edef]/[0.08] transition-colors duration-150 cursor-pointer select-none" title="Previous">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
            </button>

            <div id="mediaModalContent" class="w-full h-full max-w-5xl flex items-center justify-center"></div>

            <button type="button" id="mediaModalNextBtn" onclick="navigateGallery(1)" class="hidden absolute right-4 z-20 w-10 h-10 rounded-full bg-[#202c33] hover:bg-[#2a3942] text-[#e9edef] flex items-center justify-center border border-[#e9edef]/[0.08] transition-colors duration-150 cursor-pointer select-none" title="Next">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
            </button>
        </div>
    </div>

    <!-- Photo Quality Modal -->
    <div id="hdQualityModal" class="hidden fixed inset-0 bg-black/75 z-50 flex items-center justify-center p-4 select-none modal-fade-in" onclick="if(event.target===this)closeHdQualityModal()">
        <div class="bg-[#202c33] border border-[#e9edef]/[0.08] rounded-2xl p-5 max-w-sm w-full shadow-2xl space-y-4 modal-scale-up" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-[#e9edef]/[0.08] pb-3">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-[#00a884]/15 border border-[#00a884]/30 text-[#00a884] font-mono font-medium text-xs flex items-center justify-center">
                        HD
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-[#e9edef]">Media quality</h3>
                        <p class="text-xs text-[#8696a0]">Upload resolution</p>
                    </div>
                </div>
                <button type="button" onclick="closeHdQualityModal()" class="w-8 h-8 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="Close">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="space-y-2">
                <div onclick="selectMediaQuality('standard')" id="qualityOptionStandard" class="p-3 rounded-xl bg-[#111b21] border border-[#00a884]/50 flex items-center justify-between cursor-pointer transition-colors duration-150">
                    <div class="space-y-0.5">
                        <div class="text-xs font-medium text-[#e9edef]">Standard quality</div>
                        <div class="text-xs text-[#8696a0]">Faster upload (1600px, 75%)</div>
                    </div>
                    <div id="radioDotStandard" class="w-4 h-4 rounded-full border-2 border-[#00a884] flex items-center justify-center">
                        <div class="w-2 h-2 rounded-full bg-[#00a884]"></div>
                    </div>
                </div>

                <div onclick="selectMediaQuality('hd')" id="qualityOptionHd" class="p-3 rounded-xl bg-[#111b21] border border-transparent hover:border-[#e9edef]/10 flex items-center justify-between cursor-pointer transition-colors duration-150">
                    <div class="space-y-0.5">
                        <div class="text-xs font-medium text-[#e9edef]">HD quality</div>
                        <div class="text-xs text-[#8696a0]">High resolution (up to 4096px, 95%)</div>
                    </div>
                    <div id="radioDotHd" class="w-4 h-4 rounded-full border-2 border-[#8696a0] flex items-center justify-center">
                        <div class="w-2 h-2 rounded-full bg-transparent"></div>
                    </div>
                </div>
            </div>

            <p class="text-xs text-[#8696a0] leading-relaxed">
                Photos sent in HD quality display an HD label in chat.
            </p>

            <div class="flex justify-end pt-1">
                <button type="button" onclick="closeHdQualityModal()" class="wa-btn h-9 px-5 rounded-lg font-medium text-xs cursor-pointer">
                    Done
                </button>
            </div>
        </div>
    </div>
    </main>

    <script>
        function updateCharCount(el) {
            // Text limit counter removed per user preference
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function syncBubbleVisibility() {
            const content = document.getElementById('content');
            const attachment = document.getElementById('attachment');
            const micBtn = document.getElementById('waMicBtn');
            const submitBtn = document.getElementById('submitBtn');

            const hasText = !!(content && content.value && content.value.trim().length > 0);
            const hasFile = (typeof selectedFiles !== 'undefined' && selectedFiles.length > 0) || !!(attachment && attachment.files && attachment.files.length > 0);

            // WhatsApp Voice Mic vs Send Airplane toggle
            if (micBtn && submitBtn) {
                if (hasText || hasFile) {
                    micBtn.style.setProperty('display', 'none', 'important');
                    micBtn.classList.add('hidden');
                    micBtn.classList.remove('flex');

                    submitBtn.style.setProperty('display', 'flex', 'important');
                    submitBtn.classList.remove('hidden');
                    submitBtn.classList.add('flex');
                } else {
                    micBtn.style.setProperty('display', 'flex', 'important');
                    micBtn.classList.remove('hidden');
                    micBtn.classList.add('flex');

                    submitBtn.style.setProperty('display', 'none', 'important');
                    submitBtn.classList.add('hidden');
                    submitBtn.classList.remove('flex');
                }
            }

            if (typeof updateBubblePreview === 'function') {
                updateBubblePreview();
            }
        }

        function formatWaText(text) {
            if (!text || !text.trim()) {
                return '';
            }
            let safe = escapeHtml(text);

            // Code blocks ```code```
            safe = safe.replace(/```([^`]+)```/g, '<code class="bg-black/40 px-1.5 py-0.5 rounded text-amber-300 font-mono text-xs">$1</code>');
            // Inline code `code`
            safe = safe.replace(/`([^`]+)`/g, '<code class="bg-black/40 px-1 py-0.5 rounded text-amber-300 font-mono text-xs">$1</code>');
            // Bold *text*
            safe = safe.replace(/\*([^*\n]+)\*/g, '<strong class="font-bold text-white">$1</strong>');
            // Italic _text_
            safe = safe.replace(/_([^_\n]+)_/g, '<em class="italic text-slate-200">$1</em>');
            // Strikethrough ~text~
            safe = safe.replace(/~([^~\n]+)~/g, '<del class="line-through text-slate-400">$1</del>');
            // Links
            safe = safe.replace(/(https?:\/\/[^\s<>"']+)/gi, (match, url) => {
                let isInternal = false;
                try {
                    const u = new URL(url, window.location.origin);
                    isInternal = (u.origin === window.location.origin);
                } catch(e) {}
                return isInternal
                    ? `<a href="${url}" class="text-[#53bdeb] underline underline-offset-2 hover:text-[#79cbf2]">${url}</a>`
                    : `<a href="${url}" target="_blank" rel="noopener noreferrer" class="text-[#53bdeb] underline underline-offset-2 hover:text-[#79cbf2]">${url}</a>`;
            });
            // Line breaks
            safe = safe.replace(/\n/g, '<br>');

            return safe;
        }

        // WhatsApp text selection formatting
        function formatSelection(prefix, suffix) {
            const textarea = document.getElementById('content');
            if (!textarea) return;
            textarea.focus();
            const start = textarea.selectionStart || 0;
            const end = textarea.selectionEnd || 0;
            const val = textarea.value;
            const selected = val.substring(start, end);

            if (selected.length > 0) {
                if (selected.startsWith(prefix) && selected.endsWith(suffix) && selected.length >= (prefix.length + suffix.length)) {
                    const unwrapped = selected.substring(prefix.length, selected.length - suffix.length);
                    textarea.value = val.substring(0, start) + unwrapped + val.substring(end);
                    textarea.setSelectionRange(start, start + unwrapped.length);
                } else {
                    const wrapped = prefix + selected + suffix;
                    textarea.value = val.substring(0, start) + wrapped + val.substring(end);
                    textarea.setSelectionRange(start, start + wrapped.length);
                }
            } else {
                const placeholder = prefix.includes('\n') ? 'code here' : (prefix === '`' ? 'code' : 'text');
                textarea.value = val.substring(0, start) + prefix + placeholder + suffix + val.substring(end);
                textarea.setSelectionRange(start + prefix.length, start + prefix.length + placeholder.length);
            }

            onMessageInput(textarea);
        }

        function insertEmoji(emoji) {
            const textarea = document.getElementById('content');
            if (!textarea) return;
            textarea.focus();
            const start = textarea.selectionStart || 0;
            const end = textarea.selectionEnd || 0;
            const val = textarea.value;
            textarea.value = val.substring(0, start) + emoji + val.substring(end);
            textarea.setSelectionRange(start + emoji.length, start + emoji.length);
            onMessageInput(textarea);
        }

        function onMessageInput(el) {
            syncBubbleVisibility();
            updateCharCount(el);
            updateStorageIndicator();
            if (typeof updateBubblePreview === 'function') updateBubblePreview();

            // Auto-resize textarea to allow big multi-paragraph content without constraint
            el.style.height = 'auto';
            const minHeight = window.innerWidth < 640 ? 100 : 130;
            const maxHeight = Math.max(340, Math.floor(window.innerHeight * 0.55));
            const newHeight = Math.max(minHeight, Math.min(el.scrollHeight, maxHeight));
            el.style.height = newHeight + 'px';

            // Sync to chat bubble
            const bubbleDisplay = document.getElementById('bubbleTextDisplay');
            if (bubbleDisplay) {
                bubbleDisplay.innerHTML = formatWaText(el.value);
            }

            // Scroll chat canvas to bottom smoothly
            const canvas = document.getElementById('waChatCanvas');
            if (canvas) {
                canvas.scrollTop = canvas.scrollHeight;
            }
        }
        window.onMessageInput = onMessageInput;

        function updateStorageIndicator() {
            const content = document.getElementById('content');
            const storageUsedText = document.getElementById('storageUsedText');
            const storageBar = document.getElementById('storageBar');

            let textBytes = 0;
            if (content && content.value) {
                textBytes = new Blob([content.value]).size;
            }

            let fileBytes = 0;
            if (typeof selectedFiles !== 'undefined' && selectedFiles.length > 0) {
                fileBytes = selectedFiles.reduce((acc, curr) => acc + (curr.file ? curr.file.size : 0), 0);
            } else {
                const attachment = document.getElementById('attachment');
                if (attachment && attachment.files && attachment.files[0]) {
                    fileBytes = attachment.files[0].size;
                }
            }

            const totalBytes = textBytes + fileBytes;
            const maxBytes = 16777216; // 16 MB per file
            const totalKb = (totalBytes / 1024).toFixed(1);

            if (storageUsedText) {
                if (totalBytes > 1048576) {
                    storageUsedText.textContent = `${(totalBytes / 1048576).toFixed(2)} MB / 16.0 MB`;
                } else {
                    storageUsedText.textContent = `${totalKb} KB / 16.0 MB`;
                }
            }

            if (storageBar) {
                const percent = Math.min(100, Math.max(2, (totalBytes / maxBytes) * 100));
                storageBar.style.width = percent + '%';
                if (percent > 85) {
                    storageBar.className = 'h-full bg-red-500 rounded-full transition-all duration-300';
                } else if (percent > 60) {
                    storageBar.className = 'h-full bg-amber-500 rounded-full transition-all duration-300';
                } else {
                    storageBar.className = 'h-full bg-[#00a884] rounded-full transition-all duration-300';
                }
            }
        }

        function focusMainInput() {
            const input = document.getElementById('content');
            if (input) {
                input.focus();
                input.setSelectionRange(input.value.length, input.value.length);
            }
        }

        function handleTextareaKeydown(e) {
            if (e.key === 'Enter') {
                // Ctrl+Enter or Cmd+Enter: Submit and generate private note link
                if (e.ctrlKey || e.metaKey) {
                    e.preventDefault();
                    triggerNoteSubmit();
                    return;
                }
                // Alt+Enter fallback helper
                if (e.altKey) {
                    e.preventDefault();
                    const textarea = e.target;
                    let inserted = false;
                    try {
                        inserted = document.execCommand('insertText', false, "\n");
                    } catch(ex) {}
                    if (!inserted) {
                        const start = textarea.selectionStart || 0;
                        const end = textarea.selectionEnd || 0;
                        const val = textarea.value;
                        textarea.value = val.substring(0, start) + "\n" + val.substring(end);
                        textarea.selectionStart = textarea.selectionEnd = start + 1;
                    }
                    onMessageInput(textarea);
                    if (typeof updateBubblePreview === 'function') updateBubblePreview();
                    return;
                }
                // Plain Enter and Shift+Enter: Natural new line for multi-line drafting (no submit)
                // Browser default naturally inserts \n and triggers input event.
            }
        }
        window.handleTextareaKeydown = handleTextareaKeydown;

        function triggerNoteSubmit() {
            const form = document.getElementById('noteForm');
            if (form) {
                form.requestSubmit ? form.requestSubmit() : form.submit();
            }
        }

        function toggleWaOptions(force, focusSender) {
            const drawer = document.getElementById('waOptionsDrawer');
            const backdrop = document.getElementById('waDrawerBackdrop');
            const panel = document.getElementById('waDrawerPanel');
            const btn = document.getElementById('waOptionsBtn');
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

                // Smoothly scroll up to the chat window and reset drawer scroll
                const chatCard = document.getElementById('noteForm') || document.querySelector('.wa-window');
                if (chatCard) {
                    chatCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
                try {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } catch(e) {}
                const drawerBody = panel.querySelector('.overflow-y-auto');
                if (drawerBody) {
                    drawerBody.scrollTop = 0;
                }

                if (focusSender) {
                    setTimeout(() => {
                        const input = document.getElementById('sender_name');
                        if (input) {
                            input.focus();
                            input.select();
                        }
                    }, 200);
                }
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
                updateOptionsPills();
            }
        }

        function handleSenderNameInput(val) {
            const name = (val || '').trim();
            const titleEl = document.getElementById('chatHeaderTitle');
            const iconEl = document.getElementById('chatHeaderAvatarIcon');
            const initialEl = document.getElementById('chatHeaderAvatarInitial');
            if (name) {
                if (titleEl) titleEl.textContent = name;
                if (iconEl) iconEl.classList.add('hidden');
                if (initialEl) {
                    initialEl.textContent = name.charAt(0).toUpperCase();
                    initialEl.classList.remove('hidden');
                }
            } else {
                if (titleEl) titleEl.textContent = 'Secret Recipient';
                if (iconEl) iconEl.classList.remove('hidden');
                if (initialEl) initialEl.classList.add('hidden');
            }
        }

        function updateOptionsPills() {
            const exp = document.getElementById('expiration');
            const pwd = document.getElementById('password');
            const email = document.getElementById('notify_email');
            const skip = document.getElementById('skip_confirm');
            const sender = document.getElementById('sender_name');
            const pillExp = document.getElementById('pillExpiration');
            const pillPwd = document.getElementById('pillPassword');
            const badge = document.getElementById('waOptionsBadge');
            const customBadge = document.getElementById('waCustomBadge');
            const waExpValue = document.getElementById('waExpValue');
            const welcomeExpBadge = document.getElementById('welcomeExpBadge');
            const welcomePwdBadge = document.getElementById('welcomePwdBadge');

            if (exp && pillExp) {
                const map = {
                    'read': 'Destroys after reading',
                    '1m': 'Destroys in 1 minute',
                    '1h': 'Destroys in 1 hour',
                    '24h': 'Destroys in 24 hours',
                    '7d': 'Destroys in 7 days',
                    '30d': 'Destroys in 30 days'
                };
                pillExp.textContent = map[exp.value] || 'Destroys after reading';
            }

            if (exp && welcomeExpBadge) {
                const welcomeMap = {
                    'read': 'Delete on read (View Once)',
                    '1m': '1 minute',
                    '1h': '1 hour',
                    '24h': '24 hours',
                    '7d': '7 days',
                    '30d': '30 days'
                };
                welcomeExpBadge.textContent = welcomeMap[exp.value] || 'Delete on read (View Once)';
            }

            if (exp && waExpValue) {
                const shortMap = {
                    'read': 'View Once',
                    '1m': '1 Minute',
                    '1h': '1 Hour',
                    '24h': '24 Hours',
                    '7d': '7 Days',
                    '30d': '30 Days'
                };
                waExpValue.textContent = shortMap[exp.value] || 'View Once';
            }

            let hasCustom = false;
            if (pwd && pillPwd) {
                if (pwd.value.trim().length > 0) {
                    pillPwd.textContent = '• Password set';
                    pillPwd.classList.remove('hidden');
                    pillPwd.classList.add('text-[#00a884]');
                    hasCustom = true;
                } else {
                    pillPwd.textContent = '';
                    pillPwd.classList.add('hidden');
                }
            }

            if (pwd && welcomePwdBadge) {
                if (pwd.value.trim().length > 0) {
                    welcomePwdBadge.textContent = 'Active';
                    welcomePwdBadge.className = 'text-[#00a884] font-medium';
                } else {
                    welcomePwdBadge.textContent = 'Off';
                    welcomePwdBadge.className = 'text-[#8696a0] font-normal';
                }
            }

            if (email && email.value.trim().length > 0) hasCustom = true;
            if (skip && skip.checked) hasCustom = true;
            if (exp && exp.value !== 'read') hasCustom = true;
            if (sender && sender.value.trim().length > 0) hasCustom = true;

            if (badge) {
                if (hasCustom) badge.classList.remove('hidden');
                else badge.classList.add('hidden');
            }
            if (customBadge) {
                if (hasCustom) customBadge.classList.remove('hidden');
                else customBadge.classList.add('hidden');
            }

            const bubbleViewOnce = document.getElementById('waBubbleViewOnceBadge');
            if (bubbleViewOnce && exp) {
                if (exp.value === 'read') {
                    bubbleViewOnce.classList.remove('hidden');
                } else {
                    bubbleViewOnce.classList.add('hidden');
                }
            }
        }

        function triggerFilePicker() {
            const fileInput = document.getElementById('attachment');
            if (fileInput) fileInput.click();
        }

        function updateWaTime() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            const timeEl = document.getElementById('waCurrentTime');
            if (timeEl) timeEl.textContent = timeStr;
            const welcomeTimeEl = document.getElementById('welcomeMsgTime');
            if (welcomeTimeEl) welcomeTimeEl.textContent = timeStr;
        }

        function toggleAccordion() {
            toggleWaOptions();
        }

        function togglePasswordVisibility(id) {
            const input = document.getElementById(id);
            if (input) {
                input.type = input.type === 'password' ? 'text' : 'password';
            }
        }

        let isCompressing = false;
        let currentObjectUrl = null;
        let selectedFiles = [];
        let currentMediaQuality = 'standard';
        try {
            currentMediaQuality = localStorage.getItem('vo_media_quality') || 'standard';
        } catch(e) {}

        function showToast(message) {
            let toast = document.getElementById('waToast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'waToast';
                toast.className = 'fixed bottom-20 left-1/2 -translate-x-1/2 z-50 bg-[#182229] border border-white/10 text-white text-xs px-4 py-2 rounded-full shadow-2xl flex items-center gap-2 pointer-events-none transition-all duration-300 opacity-0 transform translate-y-3';
                document.body.appendChild(toast);
            }
            toast.innerHTML = `
                <svg class="w-4 h-4 text-[#00a884] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
                <span>${message}</span>
            `;
            toast.classList.remove('opacity-0', 'translate-y-3');
            toast.classList.add('opacity-100', 'translate-y-0');
            setTimeout(() => {
                toast.classList.remove('opacity-100', 'translate-y-0');
                toast.classList.add('opacity-0', 'translate-y-3');
            }, 2600);
        }

        // WhatsApp Photo Quality Settings (Standard vs HD)
        function updateHdQualityUI() {
            const badge = document.getElementById('hdBadgeIcon');
            const label = document.getElementById('hdBadgeLabel');
            const radioStd = document.getElementById('radioDotStandard');
            const radioHd = document.getElementById('radioDotHd');
            const optStd = document.getElementById('qualityOptionStandard');
            const optHd = document.getElementById('qualityOptionHd');

            const isHd = currentMediaQuality === 'hd';
            if (badge) {
                if (isHd) {
                    badge.className = 'w-4 h-3.5 rounded bg-[#00a884] text-[#0b141a] border border-[#00a884] text-[10px] font-medium flex items-center justify-center';
                } else {
                    badge.className = 'w-4 h-3.5 rounded bg-[#2a3942] text-[#aebac1] border border-[#e9edef]/15 text-[10px] font-medium flex items-center justify-center';
                }
            }
            if (label) {
                label.textContent = isHd ? 'HD' : 'Standard';
                label.className = isHd ? 'text-xs font-medium text-[#00a884]' : 'text-xs font-medium text-[#aebac1]';
            }

            document.querySelectorAll('.hd-drawer-pill').forEach(pill => {
                pill.textContent = 'HD';
                if (isHd) {
                    pill.className = 'hd-drawer-pill px-1.5 py-0.5 rounded text-xs font-mono font-medium border border-[#00a884] bg-[#00a884] text-[#0b141a] cursor-pointer select-none transition-colors duration-150';
                    pill.title = 'HD quality active (click to switch to Standard)';
                } else {
                    pill.className = 'hd-drawer-pill px-1.5 py-0.5 rounded text-xs font-mono font-medium border border-[#e9edef]/15 bg-[#111b21] text-[#8696a0] hover:text-[#e9edef] cursor-pointer select-none transition-colors duration-150';
                    pill.title = 'HD quality off (click to enable HD)';
                }
            });

            if (radioStd && radioHd) {
                if (isHd) {
                    radioStd.innerHTML = '<div class="w-2 h-2 rounded-full bg-transparent"></div>';
                    radioStd.className = 'w-4 h-4 rounded-full border-2 border-[#8696a0] flex items-center justify-center';
                    if (optStd) optStd.className = 'p-3 rounded-xl bg-[#111b21] border border-transparent hover:border-white/10 flex items-center justify-between cursor-pointer transition-colors';

                    radioHd.innerHTML = '<div class="w-2 h-2 rounded-full bg-[#00a884]"></div>';
                    radioHd.className = 'w-4 h-4 rounded-full border-2 border-[#00a884] flex items-center justify-center';
                    if (optHd) optHd.className = 'p-3 rounded-xl bg-[#111b21] border border-[#00a884]/60 flex items-center justify-between cursor-pointer transition-colors';
                } else {
                    radioStd.innerHTML = '<div class="w-2 h-2 rounded-full bg-[#00a884]"></div>';
                    radioStd.className = 'w-4 h-4 rounded-full border-2 border-[#00a884] flex items-center justify-center';
                    if (optStd) optStd.className = 'p-3 rounded-xl bg-[#111b21] border border-[#00a884]/60 flex items-center justify-between cursor-pointer transition-colors';

                    radioHd.innerHTML = '<div class="w-2 h-2 rounded-full bg-transparent"></div>';
                    radioHd.className = 'w-4 h-4 rounded-full border-2 border-[#8696a0] flex items-center justify-center';
                    if (optHd) optHd.className = 'p-3 rounded-xl bg-[#111b21] border border-transparent hover:border-white/10 flex items-center justify-between cursor-pointer transition-colors';
                }
            }
        }

        function selectMediaQuality(q) {
            currentMediaQuality = q;
            try { localStorage.setItem('vo_media_quality', q); } catch(e) {}
            updateHdQualityUI();
            if (typeof renderAttachmentTray === 'function') renderAttachmentTray();
            if (typeof updateBubblePreview === 'function') updateBubblePreview();
            showToast(q === 'hd' ? 'HD Quality enabled' : 'Standard Quality enabled');
        }

        function toggleHdQuality() {
            const nextQuality = currentMediaQuality === 'hd' ? 'standard' : 'hd';
            selectMediaQuality(nextQuality);
        }

        function toggleHdQualityModal() {
            const modal = document.getElementById('hdQualityModal');
            if (modal) {
                modal.classList.toggle('hidden');
                updateHdQualityUI();
            }
        }

        function closeHdQualityModal() {
            const modal = document.getElementById('hdQualityModal');
            if (modal) modal.classList.add('hidden');
        }

        // Image compression & quality processing (Standard vs HD)
        async function processMediaFile(file) {
            if (!file) return null;

            // HEIC / HEIF conversion
            if (file.name.toLowerCase().endsWith('.heic') || file.name.toLowerCase().endsWith('.heif')) {
                try {
                    const qualityRatio = currentMediaQuality === 'hd' ? 0.95 : 0.78;
                    if (typeof heic2any !== 'undefined') {
                        const blob = await heic2any({ blob: file, toType: 'image/jpeg', quality: qualityRatio });
                        const singleBlob = Array.isArray(blob) ? blob[0] : blob;
                        file = new File([singleBlob], file.name.replace(/\.[^/.]+$/, ".jpg"), { type: 'image/jpeg' });
                    }
                } catch (e) {
                    console.error('HEIC conversion failed:', e);
                }
            }

            // Image canvas compression for Standard vs HD
            if (file.type && file.type.startsWith('image/') && file.type !== 'image/gif') {
                const isHd = currentMediaQuality === 'hd';
                const maxDim = isHd ? 3840 : 1600;
                const qualityRatio = isHd ? 0.85 : 0.78;

                try {
                    const processed = await new Promise((resolve) => {
                        const img = new Image();
                        const objUrl = URL.createObjectURL(file);
                        img.onload = () => {
                            try { URL.revokeObjectURL(objUrl); } catch (e) {}
                            let w = img.naturalWidth || img.width;
                            let h = img.naturalHeight || img.height;

                            if (!w || !h) {
                                resolve(file);
                                return;
                            }

                            // Skip redundant re-encode if already compact JPEG within target resolution
                            if (file.type === 'image/jpeg' && w <= maxDim && h <= maxDim && file.size <= 2 * 1024 * 1024) {
                                file.is_hd = isHd;
                                resolve(file);
                                return;
                            }

                            if (w > maxDim || h > maxDim) {
                                if (w > h) {
                                    h = Math.max(1, Math.round((h * maxDim) / w));
                                    w = maxDim;
                                } else {
                                    w = Math.max(1, Math.round((w * maxDim) / h));
                                    h = maxDim;
                                }
                            }

                            try {
                                const canvas = document.createElement('canvas');
                                canvas.width = w;
                                canvas.height = h;
                                const ctx = canvas.getContext('2d');
                                ctx.drawImage(img, 0, 0, w, h);

                                canvas.toBlob((blob) => {
                                    // Release canvas backing memory promptly
                                    canvas.width = 0;
                                    canvas.height = 0;
                                    if (!blob) {
                                        resolve(file);
                                        return;
                                    }
                                    const nameBase = file.name.replace(/\.[^/.]+$/, "");
                                    const finalName = isHd ? `${nameBase}_HD.jpg` : `${nameBase}.jpg`;
                                    const resFile = new File([blob], finalName, { type: 'image/jpeg' });
                                    resFile.is_hd = isHd;
                                    if (file.type === 'image/jpeg' && resFile.size > file.size && file.size > 0) {
                                        file.is_hd = isHd;
                                        resolve(file);
                                        return;
                                    }
                                    resolve(resFile);
                                }, 'image/jpeg', qualityRatio);
                            } catch (canvasErr) {
                                resolve(file);
                            }
                        };
                        img.onerror = () => {
                            try { URL.revokeObjectURL(objUrl); } catch (e) {}
                            resolve(file);
                        };
                        img.src = objUrl;
                    });
                    file = processed;
                } catch (e) {
                    console.warn('Image processing fallback:', e);
                }
            }

            if (currentMediaQuality === 'hd') {
                file.is_hd = true;
            }

            return file;
        }

        function toggleEmojiPicker(forceState) {
            const panel = document.getElementById('emojiPickerPanel');
            if (!panel) return;
            const isHidden = forceState !== undefined ? !forceState : !panel.classList.contains('hidden');
            if (isHidden) {
                panel.classList.add('hidden');
            } else {
                panel.classList.remove('hidden');
                toggleAttachMenu(false);
            }
        }
        window.toggleEmojiPicker = toggleEmojiPicker;

        let globalBatchSeq = 0;

        async function addFileToQueue(rawFile, batchId = null) {
            if (!rawFile) return;

            const MAX_FILES = 30;
            const MAX_MEDIA_BYTES = 16 * 1024 * 1024; // 16MB for images and voice notes

            if (selectedFiles.length >= MAX_FILES) {
                alert('You can select up to 30 attachments at once.');
                return;
            }

            const kind = attachmentKind(rawFile);
            if (!kind) { alert('Choose an image or use the microphone to record a voice note.'); return; }
            const isAudio = kind === 'audio';
            const processed = isAudio ? rawFile : await processMediaFile(rawFile);
            if (processed.size > MAX_MEDIA_BYTES) {
                alert('Images and voice notes must be 16 MB or smaller.');
                return;
            }
            if (!batchId) {
                globalBatchSeq++;
                batchId = 'batch_' + Date.now() + '_' + globalBatchSeq;
            }

            const previewUrl = URL.createObjectURL(processed);
            selectedFiles.push({
                file: processed,
                previewUrl: previewUrl,
                is_hd: !isAudio && (currentMediaQuality === 'hd' || !!processed.is_hd),
                is_document: false,
                is_audio: !!isAudio,
                batchId: batchId
            });

            renderAttachmentTray();
            updateBubblePreview();
            syncBubbleVisibility();
            updateOptionsPills();
            updateStorageIndicator();
            updateHdQualityUI();
        }

        function removeFileFromQueue(index) {
            if (index >= 0 && index < selectedFiles.length) {
                try { URL.revokeObjectURL(selectedFiles[index].previewUrl); } catch(e) {}
                selectedFiles.splice(index, 1);
            }
            renderAttachmentTray();
            updateBubblePreview();
            syncBubbleVisibility();
            updateOptionsPills();
            updateStorageIndicator();
        }

        function clearFileAttachment() {
            stopAllWaVoiceAudios();
            selectedFiles.forEach(item => {
                try { URL.revokeObjectURL(item.previewUrl); } catch(e) {}
            });
            selectedFiles = [];
            const input = document.getElementById('attachment');
            if (input) input.value = '';
            const camInput = document.getElementById('cameraAttachment');
            if (camInput) camInput.value = '';
            const loaderOverlay = document.getElementById('waBubbleLoaderOverlay');
            if (loaderOverlay) loaderOverlay.classList.add('hidden');

            renderAttachmentTray();
            updateBubblePreview();
            syncBubbleVisibility();
            updateOptionsPills();
            updateStorageIndicator();
        }

        function clearAttachment() {
            clearFileAttachment();
        }

        function renderAttachmentTray() {
            const badge = document.getElementById('fileAttachmentBadge');
            const strip = document.getElementById('attachedThumbnailsStrip');
            const summaryText = document.getElementById('attachedSummaryText');
            const totalSizeEl = document.getElementById('attachedTotalSize');
            const waFileAttachedDot = document.getElementById('waFileAttachedDot');

            if (!badge || !strip) return;

            if (selectedFiles.length === 0) {
                badge.classList.add('hidden');
                strip.innerHTML = '';
                if (waFileAttachedDot) waFileAttachedDot.classList.add('hidden');
                return;
            }

            badge.classList.remove('hidden');
            if (waFileAttachedDot) waFileAttachedDot.classList.remove('hidden');
            strip.innerHTML = '';

            let totalBytes = 0;
            selectedFiles.forEach((item, idx) => {
                const f = item.file;
                totalBytes += (f.size || 0);
                const isDoc = item.is_document;
                const isImg = !isDoc && f.type && f.type.startsWith('image/');
                const isVid = !isDoc && f.type && (f.type.startsWith('video/') || (f.name && (f.name.endsWith('.mp4') || f.name.endsWith('.mov') || f.name.endsWith('.mkv'))));

                const card = document.createElement('div');
                card.className = 'relative flex-shrink-0 w-16 h-16 rounded-xl overflow-hidden bg-[#111b21] border border-white/15 group shadow-md';

                if (isImg) {
                    card.innerHTML = `
                        <img src="${item.previewUrl}" class="w-full h-full object-cover select-none" />
                        <button type="button" onclick="removeFileFromQueue(${idx})" class="absolute top-1 right-1 w-4 h-4 rounded-full bg-black/80 hover:bg-red-500 text-white flex items-center justify-center text-[10px] shadow cursor-pointer transition-colors" title="Remove">✕</button>
                    `;
                } else if (isVid) {
                    card.innerHTML = `
                        <video src="${item.previewUrl}" class="w-full h-full object-cover"></video>
                        <div class="absolute inset-0 bg-black/30 flex items-center justify-center pointer-events-none">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                        <button type="button" onclick="removeFileFromQueue(${idx})" class="absolute top-1 right-1 w-4 h-4 rounded-full bg-black/80 hover:bg-red-500 text-white flex items-center justify-center text-[10px] shadow cursor-pointer transition-colors" title="Remove">✕</button>
                    `;
                } else {
                    const ext = (f.name.split('.').pop() || 'FILE').toUpperCase();
                    card.innerHTML = `
                        <div class="w-full h-full flex flex-col items-center justify-center p-1 text-center bg-[#182229]">
                            <span class="text-[9px] font-bold text-[#00a884] px-1 py-0.5 rounded bg-[#00a884]/15 mb-0.5">${ext}</span>
                            <span class="text-[9px] text-[#e9edef] truncate max-w-[50px] leading-tight">${f.name}</span>
                        </div>
                        <button type="button" onclick="removeFileFromQueue(${idx})" class="absolute top-1 right-1 w-4 h-4 rounded-full bg-black/80 hover:bg-red-500 text-white flex items-center justify-center text-[10px] shadow cursor-pointer transition-colors" title="Remove">✕</button>
                    `;
                }
                strip.appendChild(card);
            });

            if (summaryText) {
                summaryText.textContent = selectedFiles.length === 1 ? '1 item selected' : `${selectedFiles.length} items selected`;
            }
            if (totalSizeEl) {
                if (totalBytes > 1048576) {
                    totalSizeEl.textContent = `• ${(totalBytes / 1048576).toFixed(1)} MB`;
                } else {
                    totalSizeEl.textContent = `• ${(totalBytes / 1024).toFixed(0)} KB`;
                }
            }
        }

        function formatBytes(bytes) {
            if (!bytes || bytes === 0) return '0 B';
            const k = 1024;
            const sizes = ['B', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return (bytes / Math.pow(k, i)).toFixed(i > 1 ? 1 : 0) + ' ' + sizes[i];
        }

        function getPdfBlobUrl(base64OrUrl) {
            if (!base64OrUrl) return '';
            if (base64OrUrl.startsWith('blob:') || base64OrUrl.startsWith('http')) {
                return base64OrUrl;
            }
            try {
                const cleanB64 = base64OrUrl.includes('base64,') ? base64OrUrl.split('base64,')[1] : base64OrUrl;
                const byteCharacters = atob(cleanB64);
                const byteNumbers = new Array(byteCharacters.length);
                for (let i = 0; i < byteCharacters.length; i++) {
                    byteNumbers[i] = byteCharacters.charCodeAt(i);
                }
                const byteArray = new Uint8Array(byteNumbers);
                const blob = new Blob([byteArray], { type: 'application/pdf' });
                return URL.createObjectURL(blob);
            } catch (e) {
                return base64OrUrl;
            }
        }

        // Media Gallery Lightbox & Navigation State
        window._mediaGalleries = window._mediaGalleries || {};
        let currentGalleryItems = [];
        let currentGalleryIndex = 0;

        function openGalleryModal(items, startIndex = 0) {
            if (!items || items.length === 0) return;
            currentGalleryItems = items;
            currentGalleryIndex = Math.max(0, Math.min(startIndex, items.length - 1));
            renderGalleryCurrentItem();
            const modal = document.getElementById('mediaViewerModal');
            if (modal) modal.classList.remove('hidden');
        }

        function renderGalleryCurrentItem() {
            if (!currentGalleryItems || currentGalleryItems.length === 0) return;
            const item = currentGalleryItems[currentGalleryIndex];
            const isVid = item.is_video;
            const title = item.name || (isVid ? 'Video' : 'Photo');
            const subtitle = item.size ? formatBytes(item.size) : '';

            const titleEl = document.getElementById('mediaModalTitle');
            const subEl = document.getElementById('mediaModalSubtitle');
            const dlBtn = document.getElementById('mediaModalDownloadBtn');
            const counterEl = document.getElementById('mediaModalCounter');
            const prevBtn = document.getElementById('mediaModalPrevBtn');
            const nextBtn = document.getElementById('mediaModalNextBtn');
            const contentEl = document.getElementById('mediaModalContent');

            if (titleEl) titleEl.textContent = title;
            if (subEl) subEl.textContent = subtitle;
            if (dlBtn) {
                dlBtn.href = item.url || '#';
                dlBtn.download = item.name || (isVid ? 'video.mp4' : 'photo.jpg');
            }

            if (counterEl) {
                if (currentGalleryItems.length > 1) {
                    counterEl.textContent = `${currentGalleryIndex + 1} / ${currentGalleryItems.length}`;
                    counterEl.classList.remove('hidden');
                } else {
                    counterEl.classList.add('hidden');
                }
            }

            if (prevBtn) {
                if (currentGalleryItems.length > 1) {
                    prevBtn.classList.remove('hidden');
                } else {
                    prevBtn.classList.add('hidden');
                }
            }
            if (nextBtn) {
                if (currentGalleryItems.length > 1) {
                    nextBtn.classList.remove('hidden');
                } else {
                    nextBtn.classList.add('hidden');
                }
            }

            if (contentEl) {
                if (isVid) {
                    contentEl.innerHTML = `<video src="${item.url}" controls autoplay playsinline class="max-h-[85vh] max-w-full rounded-lg shadow-2xl object-contain"></video>`;
                } else {
                    contentEl.innerHTML = `<img src="${item.url}" class="max-h-[85vh] max-w-full rounded-lg shadow-2xl object-contain select-none" />`;
                }
            }
        }

        function navigateGallery(direction) {
            if (!currentGalleryItems || currentGalleryItems.length <= 1) return;
            currentGalleryIndex = (currentGalleryIndex + direction + currentGalleryItems.length) % currentGalleryItems.length;
            renderGalleryCurrentItem();
        }

        function shareCurrentMedia() {
            if (currentGalleryItems && currentGalleryItems.length > 0) {
                const item = currentGalleryItems[currentGalleryIndex];
                shareAttachmentFile(item.name || 'Media', item.url, item.mime || (item.is_video ? 'video/mp4' : 'image/jpeg'));
            } else {
                const dlBtn = document.getElementById('mediaModalDownloadBtn');
                const title = document.getElementById('mediaModalTitle')?.textContent || 'Attachment';
                shareAttachmentFile(title, dlBtn?.href || '', '');
            }
        }

        async function shareAttachmentFile(name, url, mime) {
            if (!url) return;
            try {
                if (navigator.share) {
                    if (navigator.canShare && url.startsWith('data:')) {
                        const parts = url.split(',');
                        const mimeMatch = parts[0].match(/:(.*?);/);
                        const actualMime = mime || (mimeMatch ? mimeMatch[1] : 'application/octet-stream');
                        const b64Data = parts[1];
                        const byteCharacters = atob(b64Data);
                        const byteArrays = [];
                        for (let offset = 0; offset < byteCharacters.length; offset += 512) {
                            const slice = byteCharacters.slice(offset, offset + 512);
                            const byteNumbers = new Array(slice.length);
                            for (let i = 0; i < slice.length; i++) {
                                byteNumbers[i] = slice.charCodeAt(i);
                            }
                            byteArrays.push(new Uint8Array(byteNumbers));
                        }
                        const blob = new Blob(byteArrays, { type: actualMime });
                        const file = new File([blob], name || 'attachment', { type: actualMime });
                        if (navigator.canShare({ files: [file] })) {
                            await navigator.share({
                                files: [file],
                                title: name || 'Shared attachment',
                            });
                            return;
                        }
                    }
                    await navigator.share({
                        title: name || 'Shared attachment',
                        text: `Attachment: ${name || 'file'}`,
                        url: window.location.href
                    });
                    return;
                }
            } catch (e) {
                if (e.name === 'AbortError') return;
            }
            if (url.startsWith('data:')) {
                showToast('Use download button to save & share this file');
            } else {
                safeCopyToClipboard(url, null, 'Link copied to clipboard!');
            }
        }

        // Backwards-compatible single item media modal
        function openMediaModal(title, subtitle, downloadUrl, contentHtml) {
            currentGalleryItems = [{ url: downloadUrl, name: title, size: 0, is_video: false, mime: '' }];
            currentGalleryIndex = 0;
            const titleEl = document.getElementById('mediaModalTitle');
            const subEl = document.getElementById('mediaModalSubtitle');
            const downloadBtn = document.getElementById('mediaModalDownloadBtn');
            const counterEl = document.getElementById('mediaModalCounter');
            const prevBtn = document.getElementById('mediaModalPrevBtn');
            const nextBtn = document.getElementById('mediaModalNextBtn');
            const contentEl = document.getElementById('mediaModalContent');

            if (titleEl) titleEl.textContent = title || 'Attachment';
            if (subEl) subEl.textContent = subtitle || '';
            if (downloadBtn) {
                downloadBtn.href = downloadUrl || '#';
                downloadBtn.download = title || 'attachment';
            }
            if (counterEl) counterEl.classList.add('hidden');
            if (prevBtn) prevBtn.classList.add('hidden');
            if (nextBtn) nextBtn.classList.add('hidden');
            if (contentEl) contentEl.innerHTML = contentHtml;
            const modal = document.getElementById('mediaViewerModal');
            if (modal) modal.classList.remove('hidden');
        }

        function closeMediaModal() {
            const modal = document.getElementById('mediaViewerModal');
            if (modal) modal.classList.add('hidden');
            const content = document.getElementById('mediaModalContent');
            if (content) content.innerHTML = '';
            currentGalleryItems = [];
            currentGalleryIndex = 0;
        }

        document.addEventListener('keydown', function(e) {
            const modal = document.getElementById('mediaViewerModal');
            if (!modal || modal.classList.contains('hidden')) return;
            if (e.key === 'Escape') {
                closeMediaModal();
            } else if (e.key === 'ArrowLeft') {
                navigateGallery(-1);
            } else if (e.key === 'ArrowRight') {
                navigateGallery(1);
            }
        });

        function openPdfModal(title, subtitle, pdfUrl) {
            const blobUrl = getPdfBlobUrl(pdfUrl);
            const contentHtml = `
                <div class="w-full h-full flex flex-col items-center justify-center">
                    <iframe src="${blobUrl}#toolbar=1" class="w-full h-[82vh] rounded-xl border border-white/10 shadow-2xl bg-white" title="${escapeHtml(title)}"></iframe>
                </div>
            `;
            openMediaModal(title || 'Document.pdf', subtitle || 'PDF Document', blobUrl, contentHtml);
        }

        // WhatsApp Grouped Media Grid (1 item or 2, 3, 4, 5+ Album Layout with Gallery Lightbox)
        function renderWhatsAppMediaGrid(mediaItems, isMe = true, timeOverlay = null, hasCaption = false) {
            if (!mediaItems || mediaItems.length === 0) return '';
            const total = mediaItems.length;
            const galleryId = 'gal_' + Math.random().toString(36).substr(2, 9);
            window._mediaGalleries = window._mediaGalleries || {};
            window._mediaGalleries[galleryId] = mediaItems;

            const mediaRadiusClass = hasCaption
                ? (isMe ? 'rounded-t-[14px] rounded-tr-none' : 'rounded-t-[14px] rounded-tl-none')
                : (isMe ? 'rounded-[14px] rounded-tr-none' : 'rounded-[14px] rounded-tl-none');

            const overlayTimeBadge = timeOverlay ? `
                <div class="absolute inset-x-0 bottom-0 h-9 bg-gradient-to-t from-black/60 to-transparent pointer-events-none z-10 ${hasCaption ? '' : 'rounded-b-[14px]'}"></div>
                <div class="absolute bottom-1.5 right-1.5 z-20 inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-black/55 backdrop-blur-[2px] text-[11px] text-white font-medium select-none shadow leading-none pointer-events-none">
                    ${timeOverlay.viewOnce || ''}
                    <span>${timeOverlay.time || ''}</span>
                    ${timeOverlay.ticks || ''}
                </div>
            ` : '';

            if (total === 1) {
                const item = mediaItems[0];
                const isVid = item.is_video;
                const clickAction = isVid ? '' : `openGalleryModal(window._mediaGalleries['${galleryId}'], 0)`;
                return `
                    <div class="relative w-full max-h-80 overflow-hidden ${mediaRadiusClass} bg-black/40 flex items-center justify-center ${isVid ? '' : 'cursor-pointer group/img'}" onclick="${clickAction}">
                        ${isVid ? `
                            <video src="${item.url}" controls playsinline preload="metadata" class="w-full max-h-80 object-contain ${mediaRadiusClass}"></video>
                        ` : `
                            <img src="${item.url}" class="w-full max-h-80 object-contain ${mediaRadiusClass} select-none" />
                        `}
                        ${item.is_hd ? `
                            <span class="absolute top-2 left-2 px-1.5 py-0.5 rounded bg-black/75 border border-[#e9edef]/20 text-xs font-mono font-medium text-[#e9edef] flex items-center gap-1 select-none pointer-events-none z-10">
                                <span>HD</span>
                            </span>
                        ` : ''}
                        ${overlayTimeBadge}
                    </div>
                `;
            }

            function renderGridCell(item, idx, extraClass = '', overlayHtml = '') {
                const isVid = item.is_video;
                return `
                    <div class="relative w-full h-full cursor-pointer overflow-hidden bg-black/40 group/cell ${extraClass}" onclick="openGalleryModal(window._mediaGalleries['${galleryId}'], ${idx})">
                        ${isVid ? `
                            <video src="${item.url}" preload="metadata" playsinline class="w-full h-full object-cover"></video>
                            <div class="absolute inset-0 bg-black/20 flex items-center justify-center pointer-events-none group-hover/cell:bg-black/30 transition-colors duration-150">
                                <div class="w-9 h-9 rounded-full bg-black/60 text-white flex items-center justify-center">
                                    <svg class="w-4 h-4 translate-x-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                            </div>
                        ` : `
                            <img src="${item.url}" class="w-full h-full object-cover select-none" />
                        `}
                        ${item.is_hd ? '<span class="absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded bg-black/75 text-[#00a884] font-mono font-medium text-[10px] border border-[#00a884]/40 select-none z-10">HD</span>' : ''}
                        ${overlayHtml}
                    </div>
                `;
            }

            if (total === 2) {
                return `
                    <div class="relative w-full overflow-hidden ${mediaRadiusClass}">
                        <div class="grid grid-cols-2 gap-1 w-full overflow-hidden aspect-[4/3] sm:aspect-[16/10] bg-black/30" style="max-height: 280px;">
                            ${renderGridCell(mediaItems[0], 0)}
                            ${renderGridCell(mediaItems[1], 1)}
                        </div>
                        ${overlayTimeBadge}
                    </div>
                `;
            }

            if (total === 3) {
                return `
                    <div class="relative w-full overflow-hidden ${mediaRadiusClass}">
                        <div class="grid grid-cols-2 grid-rows-2 gap-1 w-full overflow-hidden aspect-[4/3] sm:aspect-[16/10] bg-black/30" style="max-height: 300px;">
                            ${renderGridCell(mediaItems[0], 0, 'row-span-2 col-span-1')}
                            ${renderGridCell(mediaItems[1], 1, 'row-span-1 col-span-1')}
                            ${renderGridCell(mediaItems[2], 2, 'row-span-1 col-span-1')}
                        </div>
                        ${overlayTimeBadge}
                    </div>
                `;
            }

            if (total === 4) {
                return `
                    <div class="relative w-full overflow-hidden ${mediaRadiusClass}">
                        <div class="grid grid-cols-2 grid-rows-2 gap-1 w-full overflow-hidden aspect-square sm:aspect-[4/3] bg-black/30" style="max-height: 300px;">
                            ${renderGridCell(mediaItems[0], 0)}
                            ${renderGridCell(mediaItems[1], 1)}
                            ${renderGridCell(mediaItems[2], 2)}
                            ${renderGridCell(mediaItems[3], 3)}
                        </div>
                        ${overlayTimeBadge}
                    </div>
                `;
            }

            const remainingCount = total - 3;
            const overlay = `
                <div class="absolute inset-0 bg-black/65 flex items-center justify-center text-[#e9edef] text-2xl font-medium tabular-nums select-none group-hover/cell:bg-black/75 transition-colors duration-150 z-10">
                    +${remainingCount}
                </div>
            `;

            return `
                <div class="relative w-full overflow-hidden ${mediaRadiusClass}">
                    <div class="grid grid-cols-2 grid-rows-2 gap-1 w-full overflow-hidden aspect-square sm:aspect-[4/3] bg-black/30" style="max-height: 300px;">
                        ${renderGridCell(mediaItems[0], 0)}
                        ${renderGridCell(mediaItems[1], 1)}
                        ${renderGridCell(mediaItems[2], 2)}
                        ${renderGridCell(mediaItems[3], 3, '', overlay)}
                    </div>
                    ${overlayTimeBadge}
                </div>
            `;
        }

        // WhatsApp Document File Card (No image preview, with in-app PDF preview & Share button)
        function renderWhatsAppDocumentCard(doc, isUploading = false) {
            const ext = (doc.name.split('.').pop() || 'FILE').toUpperCase();
            const isPdf = (doc.mime && doc.mime.includes('pdf')) || doc.name.toLowerCase().endsWith('.pdf');
            const isImg = (doc.mime && doc.mime.startsWith('image/')) || ['jpg','jpeg','png','webp','gif'].includes(ext.toLowerCase());
            const isVid = (doc.mime && doc.mime.startsWith('video/')) || ['mp4','mov','webm','mkv'].includes(ext.toLowerCase());

            let badgeBg = 'bg-[#00a884]/20 text-[#00a884] border-[#00a884]/30';
            if (isPdf) badgeBg = 'bg-red-500/20 text-red-400 border-red-500/30';
            else if (['DOC', 'DOCX'].includes(ext)) badgeBg = 'bg-blue-500/20 text-blue-400 border-blue-500/30';
            else if (['ZIP', 'RAR', '7Z', 'TAR'].includes(ext)) badgeBg = 'bg-amber-500/20 text-amber-400 border-amber-500/30';
            else if (['TXT', 'MD', 'CSV'].includes(ext)) badgeBg = 'bg-slate-500/20 text-slate-300 border-slate-500/30';
            else if (isImg || isVid) badgeBg = 'bg-purple-500/20 text-purple-400 border-purple-500/30';

            const clickAction = isPdf ? `openPdfModal('${escapeHtml(doc.name)}', '${formatBytes(doc.size)}', '${doc.url}')` : '';

            return `
                <div class="relative mb-1.5 p-2.5 rounded-xl bg-black/20 border border-[#e9edef]/[0.08] flex items-center justify-between gap-3 text-xs select-none">
                    <div class="flex items-center gap-2.5 min-w-0 flex-1 ${isPdf ? 'cursor-pointer hover:opacity-90 transition-opacity' : ''}" onclick="${clickAction}">
                        <div class="w-9 h-9 rounded-lg ${badgeBg} border flex flex-col items-center justify-center flex-shrink-0 font-mono font-medium">
                            <span class="text-[10px]">${ext.substring(0, 4)}</span>
                        </div>
                        <div class="min-w-0 text-left flex-1">
                            <div class="text-[#e9edef] font-medium truncate max-w-[170px] sm:max-w-[240px] leading-tight">${escapeHtml(doc.name)}</div>
                            <div class="text-[#8696a0] text-xs font-mono tabular-nums mt-0.5 flex items-center gap-2">
                                <span>${formatBytes(doc.size)}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5 flex-shrink-0">
                        ${isPdf ? `
                            <button type="button" onclick="openPdfModal('${escapeHtml(doc.name)}', '${formatBytes(doc.size)}', '${doc.url}')" class="p-1.5 rounded-md text-[#8696a0] hover:text-[#00a884] hover:bg-white/10 transition-colors cursor-pointer" title="Preview ${escapeHtml(doc.name)}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        ` : ''}
                        ${isUploading ? `
                            <div class="w-8 h-8 rounded-full flex items-center justify-center bg-black/30 text-[#00a884] flex-shrink-0 select-none shadow-sm" title="Uploading">
                                <svg class="w-4 h-4 animate-spin text-[#00a884]" viewBox="0 0 24 24" fill="none">
                                    <circle class="opacity-25" cx="12" cy="12" r="9" stroke="white" stroke-width="2.5"></circle>
                                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" stroke-dasharray="40" stroke-dashoffset="30" stroke-linecap="round"></circle>
                                </svg>
                            </div>
                        ` : `
                            <button type="button" onclick="event.stopPropagation(); shareAttachmentFile('${escapeHtml(doc.name)}', '${doc.url}', '${doc.mime || ''}')" class="p-1.5 rounded-md text-[#8696a0] hover:text-white hover:bg-white/10 transition-colors cursor-pointer" title="Share ${escapeHtml(doc.name)}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                            </button>
                            <a href="${doc.url}" download="${escapeHtml(doc.name)}" onclick="event.stopPropagation()" class="p-1.5 rounded-md text-[#8696a0] hover:text-white hover:bg-white/10 transition-colors cursor-pointer" title="Download ${escapeHtml(doc.name)}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            </a>
                        `}
                    </div>
                </div>
            `;
        }

        function updateBubblePreview() {
            renderOutgoingBubbles(false);
        }

        function renderOutgoingBubbles(isUploading = false) {
            const container = document.getElementById('outgoingBubblesContainer');
            const content = document.getElementById('content');
            const captionText = content ? content.value.trim() : '';
            const hasText = captionText.length > 0;
            const hasFiles = typeof selectedFiles !== 'undefined' && selectedFiles.length > 0;

            // Also keep legacy elements updated for tests
            const waBubbleMediaGrid = document.getElementById('waBubbleMediaGrid');
            const waBubbleDocContainer = document.getElementById('waBubbleDocContainer');
            const bubbleDisplay = document.getElementById('bubbleTextDisplay');
            if (bubbleDisplay) bubbleDisplay.textContent = captionText;

            if (!container) return;

            if (!hasText && !hasFiles) {
                container.innerHTML = '';
                container.classList.add('hidden');
                if (waBubbleMediaGrid) { waBubbleMediaGrid.innerHTML = ''; waBubbleMediaGrid.classList.add('hidden'); }
                if (waBubbleDocContainer) { waBubbleDocContainer.innerHTML = ''; waBubbleDocContainer.classList.add('hidden'); }
                return;
            }

            container.classList.remove('hidden');

            const mediaItems = [];
            const docItems = [];
            const audioItems = [];

            selectedFiles.forEach((item, idx) => {
                const f = item.file;
                const isDoc = !!item.is_document;
                const isAudio = !isDoc && !!item.is_audio;
                const isImg = !isDoc && !isAudio && f.type && f.type.startsWith('image/');
                const isVid = !isDoc && !isAudio && f.type && (f.type.startsWith('video/') || (f.name && (f.name.endsWith('.mp4') || f.name.endsWith('.mov') || f.name.endsWith('.mkv'))));

                if (isImg || isVid) {
                    mediaItems.push({
                        idx: idx,
                        name: f.name,
                        size: f.size,
                        mime: f.type,
                        url: item.previewUrl,
                        is_video: isVid,
                        is_hd: !!item.is_hd,
                        batchId: item.batchId || ('batch_' + idx)
                    });
                } else if (isAudio) {
                    audioItems.push(item);
                } else {
                    docItems.push({
                        idx: idx,
                        name: f.name,
                        size: f.size,
                        mime: f.type,
                        url: item.previewUrl,
                        is_document: true,
                        batchId: item.batchId || ('batch_' + idx)
                    });
                }
            });

            // Update legacy elements for test assertions
            if (waBubbleMediaGrid) {
                if (mediaItems.length > 0) {
                    waBubbleMediaGrid.innerHTML = renderWhatsAppMediaGrid(mediaItems, true);
                    waBubbleMediaGrid.classList.remove('hidden');
                } else {
                    waBubbleMediaGrid.innerHTML = '';
                    waBubbleMediaGrid.classList.add('hidden');
                }
            }
            if (waBubbleDocContainer) {
                if (docItems.length > 0) {
                    waBubbleDocContainer.innerHTML = docItems.map(d => renderWhatsAppDocumentCard(d, isUploading)).join('');
                    waBubbleDocContainer.classList.remove('hidden');
                } else {
                    waBubbleDocContainer.innerHTML = '';
                    waBubbleDocContainer.classList.add('hidden');
                }
            }

            const currentTimeStr = document.getElementById('waCurrentTime')?.textContent || new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            const viewOnceExpiration = document.querySelector('input[name="expiration"]:checked')?.value || 'read';
            const isViewOnce = viewOnceExpiration === 'read';
            const viewOnceBadgeHtml = isViewOnce ? `
                <span class="inline-flex items-center gap-0.5 text-[#00a884] font-semibold text-[11px]" title="View Once enabled: note destroys after reading">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" stroke-dasharray="3 3"></circle>
                        <path d="M12 8v8M10 10l2-2"></path>
                    </svg>
                    <span>1</span>
                </span>
            ` : '';
            const ticksHtml = isUploading ? `
                <svg class="w-3.5 h-3.5 text-[#8696a0] animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
            ` : `
                <svg class="w-4 h-3 text-[#53bdeb]" viewBox="0 0 16 11" fill="currentColor">
                    <path d="M11.15 1.08a.75.75 0 0 0-1.06 0L5.75 5.42 4.41 4.08a.75.75 0 1 0-1.06 1.06l1.86 1.86a.75.75 0 0 0 1.06 0l4.88-4.86a.75.75 0 0 0 0-1.06zm4 0a.75.75 0 0 0-1.06 0L9.75 5.42l-.29-.29a.75.75 0 1 0-1.06 1.06l.82.82a.75.75 0 0 0 1.06 0l4.87-4.87a.75.75 0 0 0 0-1.06z"/>
                </svg>
            `;

            let html = '';
            let captionUsed = false;

            // 1. Photos bubbles (Separate bubble for each batch attached; items attached later get their own bubble)
            const mediaBatches = [];
            const mediaBatchMap = new Map();

            mediaItems.forEach(item => {
                const bId = item.batchId || ('batch_' + item.idx);
                if (!mediaBatchMap.has(bId)) {
                    const batchList = [];
                    mediaBatchMap.set(bId, batchList);
                    mediaBatches.push(batchList);
                }
                mediaBatchMap.get(bId).push(item);
            });

            mediaBatches.forEach((batchItems, bIdx) => {
                const galleryId = 'gal_' + Math.random().toString(36).substr(2, 9);
                window._mediaGalleries = window._mediaGalleries || {};
                window._mediaGalleries[galleryId] = batchItems;

                const isLastBatch = (bIdx === mediaBatches.length - 1 && docItems.length === 0 && audioItems.length === 0);
                const captionForThis = (!captionUsed && hasText && isLastBatch) ? captionText : '';
                if (captionForThis) captionUsed = true;

                const timeOverlay = !captionForThis ? {
                    time: currentTimeStr,
                    isMe: true,
                    ticks: ticksHtml,
                    viewOnce: viewOnceBadgeHtml
                } : null;

                const mediaRounded = captionForThis ? 'rounded-t-[14px] rounded-tr-none' : 'rounded-[14px] rounded-tr-none';

                let mediaContentHtml = `
                    <div class="relative w-full ${mediaRounded} overflow-hidden">
                        ${renderWhatsAppMediaGrid(batchItems, true, timeOverlay, !!captionForThis)}
                        ${isUploading ? `
                            <div class="absolute inset-0 bg-black/60 backdrop-blur-[2px] ${mediaRounded} flex items-center justify-center z-30 select-none">
                                <div class="relative w-11 h-11 flex items-center justify-center text-[#00a884]">
                                    <svg class="w-11 h-11 animate-spin" viewBox="0 0 48 48" fill="none">
                                        <circle class="opacity-25" cx="24" cy="24" r="18" stroke="white" stroke-width="3"></circle>
                                        <circle cx="24" cy="24" r="18" stroke="currentColor" stroke-width="3" stroke-dasharray="80" stroke-dashoffset="60" stroke-linecap="round"></circle>
                                    </svg>
                                </div>
                            </div>
                        ` : ''}
                    </div>
                `;

                html += `
                    <div class="flex items-start justify-end msg-bubble-group">
                        <div class="wa-bubble-glow relative max-w-[90%] sm:max-w-[80%] bg-[#005c4b] rounded-2xl rounded-tr-none ${captionForThis ? 'pt-[1px] px-[1px] pb-1' : 'p-[1px]'} shadow-md text-[#e9edef] text-[14.2px] leading-relaxed transition-all">
                            <svg class="absolute -top-[0px] -right-[7px] text-[#005c4b] pointer-events-none z-10" width="8" height="13" viewBox="0 0 8 13">
                                <path fill="currentColor" d="M5.188 1H0v11.193l6.467-8.625C7.526 2.156 6.958 1 5.188 1z"/>
                            </svg>
                            ${mediaContentHtml}
                            ${captionForThis ? `
                                <div class="flow-root px-2.5 pt-1.5 pb-0.5 text-[14.2px] leading-[19px] text-[#e9edef] break-words">
                                    <span class="note-content inline cursor-text select-text">${formatWaText(captionForThis)}</span>
                                    <span class="inline-flex items-center gap-1 float-right ml-2.5 mt-1 text-[11px] text-white/70 select-none align-bottom pointer-events-none leading-none">
                                        ${viewOnceBadgeHtml}
                                        <span>${currentTimeStr}</span>
                                        ${ticksHtml}
                                    </span>
                                </div>
                            ` : ''}
                        </div>
                    </div>
                `;
            });

            // 2. Document bubbles: ALWAYS SEPARATE BUBBLE for each document with SEPARATE LOADER WITH SIZE
            docItems.forEach((docItem, dIdx) => {
                const doc = {
                    name: docItem.name,
                    size: docItem.size,
                    mime: docItem.mime,
                    url: docItem.url
                };
                const captionForThis = (!captionUsed && hasText) ? captionText : '';
                if (captionForThis) captionUsed = true;

                html += `
                    <div class="flex items-start justify-end msg-bubble-group">
                        <div class="wa-bubble-glow relative max-w-[90%] sm:max-w-[80%] bg-[#005c4b] rounded-2xl rounded-tr-none p-2.5 sm:p-3 shadow-md text-[#e9edef] text-[14.2px] leading-relaxed transition-all">
                            <svg class="absolute -top-[0px] -right-[7px] text-[#005c4b] pointer-events-none z-10" width="8" height="13" viewBox="0 0 8 13">
                                <path fill="currentColor" d="M5.188 1H0v11.193l6.467-8.625C7.526 2.156 6.958 1 5.188 1z"/>
                            </svg>
                            ${renderWhatsAppDocumentCard(doc, isUploading)}
                            ${captionForThis ? `
                                <div class="flow-root text-left text-[14.2px] leading-[19px] text-[#e9edef] break-words mt-1">
                                    <span class="note-content inline cursor-text select-text">${formatWaText(captionForThis)}</span>
                                    <span class="inline-flex items-center gap-1 float-right ml-2.5 mt-1 text-[11px] text-white/70 select-none align-bottom pointer-events-none leading-none">
                                        ${viewOnceBadgeHtml}
                                        <span>${currentTimeStr}</span>
                                        ${ticksHtml}
                                    </span>
                                </div>
                            ` : `
                                <div class="flex items-center justify-end gap-1.5 mt-1 px-1 text-[11px] text-white/70 select-none">
                                    ${viewOnceBadgeHtml}
                                    <span>${currentTimeStr}</span>
                                    ${ticksHtml}
                                </div>
                            `}
                        </div>
                    </div>
                `;
            });

            // 3. Audio / Voice Note bubble
            audioItems.forEach((audioItem) => {
                const captionForThis = (!captionUsed && hasText) ? captionText : '';
                if (captionForThis) captionUsed = true;
                const audioPlayerId = 'create_audio_' + Math.random().toString(36).substr(2, 6);

                html += `
                    <div class="flex items-start justify-end msg-bubble-group">
                        <div class="wa-bubble-glow relative max-w-[90%] sm:max-w-[80%] bg-[#005c4b] rounded-2xl rounded-tr-none p-2.5 sm:p-3 shadow-md text-[#e9edef] text-[14.2px] leading-relaxed transition-all">
                            <svg class="absolute -top-[0px] -right-[7px] text-[#005c4b] pointer-events-none z-10" width="8" height="13" viewBox="0 0 8 13">
                                <path fill="currentColor" d="M5.188 1H0v11.193l6.467-8.625C7.526 2.156 6.958 1 5.188 1z"/>
                            </svg>
                            <div class="p-2 bg-black/25 rounded-lg border border-white/10 mb-1">
                                <div class="flex items-center justify-between mb-1 text-[11px] text-[#00a884] font-medium px-1">
                                    <span class="flex items-center gap-1.5">
                                        <span>🎙</span>
                                        <span>Voice Note</span>
                                    </span>
                                </div>
                                <div id="${audioPlayerId}"></div>
                            </div>
                            ${isUploading ? `
                                <div class="flex items-center justify-end px-2 py-1 select-none">
                                    <div class="w-7 h-7 rounded-full flex items-center justify-center bg-black/30 text-[#00a884]">
                                        <svg class="w-4 h-4 animate-spin text-[#00a884]" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="9" stroke="white" stroke-width="2.5"></circle><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" stroke-dasharray="42" stroke-dashoffset="20" stroke-linecap="round"></circle></svg>
                                    </div>
                                </div>
                            ` : ''}
                            ${captionForThis ? `
                                <div class="flow-root text-left text-[14.2px] leading-[19px] text-[#e9edef] break-words mt-1">
                                    <span class="note-content inline cursor-text select-text">${formatWaText(captionForThis)}</span>
                                    <span class="inline-flex items-center gap-1 float-right ml-2.5 mt-1 text-[11px] text-white/70 select-none align-bottom pointer-events-none leading-none">
                                        ${viewOnceBadgeHtml}
                                        <span>${currentTimeStr}</span>
                                        ${ticksHtml}
                                    </span>
                                </div>
                            ` : `
                                <div class="flex items-center justify-end gap-1.5 mt-1 px-1 text-[11px] text-white/70 select-none">
                                    ${viewOnceBadgeHtml}
                                    <span>${currentTimeStr}</span>
                                    ${ticksHtml}
                                </div>
                            `}
                        </div>
                    </div>
                `;

                setTimeout(() => {
                    const el = document.getElementById(audioPlayerId);
                    if (el && typeof renderWaVoiceBubble === 'function') {
                        renderWaVoiceBubble(audioItem.previewUrl, audioItem.file.name, audioPlayerId, true, el);
                    }
                }, 30);
            });

            // 4. Standalone text bubble (if caption not used in any attachment bubble)
            if (!captionUsed && hasText) {
                html += `
                    <div class="flex items-start justify-end msg-bubble-group">
                        <div class="wa-bubble-glow relative max-w-[90%] sm:max-w-[80%] bg-[#005c4b] rounded-2xl rounded-tr-none px-3.5 pt-2 pb-1.5 shadow-md text-[#e9edef] text-[14.2px] leading-relaxed transition-all">
                            <svg class="absolute -top-[0px] -right-[7px] text-[#005c4b] pointer-events-none z-10" width="8" height="13" viewBox="0 0 8 13">
                                <path fill="currentColor" d="M5.188 1H0v11.193l6.467-8.625C7.526 2.156 6.958 1 5.188 1z"/>
                            </svg>
                            <div class="flow-root text-left text-[14.2px] leading-[19px] text-[#e9edef] break-words">
                                <span onclick="focusMainInput()" class="note-content inline cursor-text whitespace-pre-wrap break-words min-h-[19px] select-text">${formatWaText(captionText)}</span>
                                <span class="inline-flex items-center gap-1 float-right ml-2.5 mt-1 text-[11px] text-white/70 select-none align-bottom pointer-events-none leading-none">
                                    ${viewOnceBadgeHtml}
                                    <span>${currentTimeStr}</span>
                                    ${ticksHtml}
                                </span>
                            </div>
                        </div>
                    </div>
                `;
            }

            container.innerHTML = html;

            const canvas = document.getElementById('waChatCanvas');
            if (canvas) canvas.scrollTop = canvas.scrollHeight;
        }

        async function handleMultipleFileInput(input) {
            if (input.files && input.files.length > 0) {
                isCompressing = true;
                try {
                    globalBatchSeq++;
                    const batchId = 'batch_' + Date.now() + '_' + globalBatchSeq;
                    for (let i = 0; i < input.files.length; i++) {
                        await addFileToQueue(input.files[i], batchId);
                    }
                } finally {
                    isCompressing = false;
                    input.value = '';
                }
            }
        }

        let isFormSubmitted = false;

        function showFullScreenLoader(title, subtitle, progressText) {
            const loader = document.getElementById('fullScreenLoader');
            if (!loader) return;
            const titleEl = document.getElementById('fsLoaderTitle');
            const subEl = document.getElementById('fsLoaderSubtitle');
            const progEl = document.getElementById('fsLoaderProgress');
            if (titleEl && title) titleEl.textContent = title;
            if (subEl && subtitle) subEl.textContent = subtitle;
            if (progEl && progressText) progEl.textContent = progressText;
            loader.classList.remove('hidden');
            loader.classList.add('flex');
        }

        function updateFullScreenLoader(title, subtitle, progressText) {
            const titleEl = document.getElementById('fsLoaderTitle');
            const subEl = document.getElementById('fsLoaderSubtitle');
            const progEl = document.getElementById('fsLoaderProgress');
            if (titleEl && title) titleEl.textContent = title;
            if (subEl && subtitle) subEl.textContent = subtitle;
            if (progEl && progressText) progEl.textContent = progressText;
        }

        function hideFullScreenLoader() {
            const loader = document.getElementById('fullScreenLoader');
            if (!loader) return;
            loader.classList.add('hidden');
            loader.classList.remove('flex');
        }

        function resetCreateForm() {
            // Dismiss full screen loader if open
            hideFullScreenLoader();
            isFormSubmitted = false;

            // 1. Clear files queue & revoke object URLs
            if (typeof stopAllWaVoiceAudios === 'function') {
                try { stopAllWaVoiceAudios(); } catch(e) {}
            }
            if (typeof cancelVoiceRecording === 'function') {
                try { cancelVoiceRecording(); } catch(e) {}
            }
            if (typeof selectedFiles !== 'undefined' && selectedFiles.length > 0) {
                selectedFiles.forEach(item => {
                    try { if (item.previewUrl) URL.revokeObjectURL(item.previewUrl); } catch(e) {}
                });
                selectedFiles = [];
            }
            isCompressing = false;

            // 2. Clear inputs
            const form = document.getElementById('noteForm');
            const content = document.getElementById('content');
            if (content) {
                content.value = '';
                content.style.height = 'auto';
            }
            const pwd = document.getElementById('password');
            if (pwd) pwd.value = '';
            const sender = document.getElementById('sender_name');
            if (sender) {
                sender.value = '';
                if (typeof handleSenderNameInput === 'function') handleSenderNameInput('');
            }
            const notify = document.getElementById('notify_email');
            if (notify) notify.value = '';
            const skipConfirm = document.getElementById('skip_confirm');
            if (skipConfirm) skipConfirm.checked = false;
            const exp = document.getElementById('expiration');
            if (exp) exp.selectedIndex = 0;
            const locInput = document.getElementById('locationPlaceInput');
            if (locInput) locInput.value = '';

            const attachment = document.getElementById('attachment');
            if (attachment) attachment.value = '';
            const camInput = document.getElementById('cameraAttachment');
            if (camInput) camInput.value = '';
            if (form) {


            }

            // 3. Clear outgoing bubbles container and legacy preview containers
            const container = document.getElementById('outgoingBubblesContainer');
            if (container) {
                container.innerHTML = '';
                container.classList.add('hidden');
            }
            const waBubbleMediaGrid = document.getElementById('waBubbleMediaGrid');
            if (waBubbleMediaGrid) { waBubbleMediaGrid.innerHTML = ''; waBubbleMediaGrid.classList.add('hidden'); }
            const waBubbleDocContainer = document.getElementById('waBubbleDocContainer');
            if (waBubbleDocContainer) { waBubbleDocContainer.innerHTML = ''; waBubbleDocContainer.classList.add('hidden'); }
            const waBubbleAttachment = document.getElementById('waBubbleAttachment');
            if (waBubbleAttachment) waBubbleAttachment.classList.add('hidden');
            const waBubbleVoiceWrapper = document.getElementById('waBubbleVoiceWrapper');
            if (waBubbleVoiceWrapper) waBubbleVoiceWrapper.classList.add('hidden');
            const waBubbleVoiceContainer = document.getElementById('waBubbleVoiceContainer');
            if (waBubbleVoiceContainer) waBubbleVoiceContainer.innerHTML = '';
            const bubbleDisplay = document.getElementById('bubbleTextDisplay');
            if (bubbleDisplay) bubbleDisplay.textContent = '';
            const loaderOverlay = document.getElementById('waBubbleLoaderOverlay');
            if (loaderOverlay) loaderOverlay.classList.add('hidden');

            // 4. Reset submit button & mic button
            const btn = document.getElementById('submitBtn');
            const mic = document.getElementById('waMicBtn');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = `<svg class="w-5 h-5 transform translate-x-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>`;
                btn.style.setProperty('display', 'none', 'important');
                btn.classList.add('hidden');
                btn.classList.remove('flex');
            }
            if (mic) {
                mic.style.setProperty('display', 'flex', 'important');
                mic.classList.remove('hidden');
                mic.classList.add('flex');
            }

            // 5. Hide attachments tray & badges
            const badge = document.getElementById('fileAttachmentBadge');
            if (badge) badge.classList.add('hidden');
            const dot = document.getElementById('waFileAttachedDot');
            if (dot) dot.classList.add('hidden');
            const strip = document.getElementById('attachedThumbnailsStrip');
            if (strip) strip.innerHTML = '';
            const totalSizeEl = document.getElementById('attachedTotalSize');
            if (totalSizeEl) totalSizeEl.textContent = '';

            // 6. Close menus/drawers/recording if open
            const attachMenu = document.getElementById('waAttachMenu');
            if (attachMenu) attachMenu.classList.add('hidden');
            const emojiPicker = document.getElementById('waEmojiPicker');
            if (emojiPicker) emojiPicker.classList.add('hidden');
            const voiceBar = document.getElementById('waVoiceRecordingBar');
            if (voiceBar) voiceBar.classList.add('hidden');

            // 7. Clear progress text
            document.querySelectorAll('.upload-progress-percent').forEach(el => el.textContent = '');

            // 8. Sync UI state
            if (typeof syncBubbleVisibility === 'function') syncBubbleVisibility();
            if (typeof updateOptionsPills === 'function') updateOptionsPills();
            if (typeof updateStorageIndicator === 'function') updateStorageIndicator();
            if (typeof updateCharCount === 'function' && content) updateCharCount(content);
        }

        function isBackForwardNav(event) {
            if (event && event.persisted) return true;
            try {
                const nav = performance.getEntriesByType('navigation')[0];
                if (nav && nav.type === 'back_forward') return true;
                if (window.performance && window.performance.navigation && window.performance.navigation.type === 2) return true;
            } catch(e) {}
            return false;
        }

        window.addEventListener('pageshow', function(event) {
            hideFullScreenLoader();
            const hasErrors = {{ $errors->any() ? 'true' : 'false' }};
            if (!hasErrors && (isBackForwardNav(event) || isFormSubmitted || sessionStorage.getItem('vo_form_submitted') === '1')) {
                try { sessionStorage.removeItem('vo_form_submitted'); } catch(e) {}
                isFormSubmitted = false;
                resetCreateForm();
            }
        });

        window.addEventListener('popstate', function() {
            hideFullScreenLoader();
            resetCreateForm();
        });

        async function updateFileName(input) {
            await handleMultipleFileInput(input);
        }

        @include('notes.upload-check')

        async function submitNoteWithProgress(e) {
            if (e && e.preventDefault) e.preventDefault();

            const form = document.getElementById('noteForm');
            const content = document.getElementById('content');
            const attachment = document.getElementById('attachment');
            const hasContent = content && content.value.trim().length > 0;
            const hasFiles = (typeof selectedFiles !== 'undefined' && selectedFiles.length > 0) || (attachment && attachment.files && attachment.files.length > 0);

            if (!hasContent && !hasFiles) {
                alert('Please enter a secret message or attach an image or file.');
                content?.focus();
                return;
            }

            if (isCompressing) {
                alert('Please wait for file processing to finish.');
                return;
            }

            if (isFormSubmitted) return;
            const files = selectedFiles.length ? selectedFiles.map(item => item.file) : Array.from(attachment?.files || []);
            const error = uploadError(files);
            if (error) return alert(error);
            isFormSubmitted = true;

            // 1. Show active upload loaders on all outgoing bubbles in canvas!
            renderOutgoingBubbles(true);

            const btn = document.getElementById('submitBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = `<svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>`;
            }

            // 2. Show full screen loader immediately (0ms lag!)
            showFullScreenLoader(
                'Encrypting & Securing Note',
                hasFiles ? 'Uploading media for server encryption...' : 'Preparing the note...',
                hasFiles ? 'Uploading 0%' : 'Encrypting...'
            );

            // Sync DataTransfer to native file input for standard fallback
            if (selectedFiles && selectedFiles.length > 0 && attachment) {
                try {
                    const dt = new DataTransfer();
                    selectedFiles.forEach(item => dt.items.add(item.file));
                    attachment.files = dt.files;
                } catch (dtErr) {
                    console.warn('DataTransfer sync warning:', dtErr);
                }
            }

            // Use XMLHttpRequest with upload progress for live percentage and seamless redirect
            const formData = new FormData(form);
            if (selectedFiles && selectedFiles.length > 0) {
                formData.delete('attachments[]');
                formData.delete('attachment');
                selectedFiles.forEach(item => {
                    formData.append('attachments[]', item.file, item.file.name);
                });
            }
            if (files.length) formData.set('attachment_count', files.length);

            try {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', form.action, true);
                xhr.timeout = 240000; // 4 minutes for 16 MB uploads
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.setRequestHeader('Accept', 'application/json');

                const restoreSubmitButton = () => {
                    hideFullScreenLoader();
                    isFormSubmitted = false;
                    renderOutgoingBubbles(false);
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = `<svg class="w-4 h-4 transform translate-x-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>`;
                    }
                };

                xhr.upload.onprogress = (evt) => {
                    if (evt.lengthComputable) {
                        const percent = Math.round((evt.loaded / evt.total) * 100);
                        document.querySelectorAll('.upload-progress-percent').forEach(el => {
                            el.textContent = `(${percent}%)`;
                        });
                        if (percent < 100) {
                            updateFullScreenLoader('Encrypting & Securing Note', 'Uploading encrypted media...', `Uploading ${percent}%`);
                        } else {
                            updateFullScreenLoader('Securing Note', 'Encrypting payload & generating private link...', 'Finalizing 100%');
                        }
                    }
                };

                xhr.onload = () => {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        updateFullScreenLoader('Note Secured!', 'Redirecting to your private link...', 'Done');
                        try { sessionStorage.setItem('vo_form_submitted', '1'); } catch(e) {}
                        isFormSubmitted = true;
                        try {
                            const res = JSON.parse(xhr.responseText);
                            if (res.redirect_url) {
                                window.location.href = res.redirect_url;
                                return;
                            }
                        } catch (parseErr) {}
                        window.location.reload();
                    } else if (xhr.status === 413) {
                        restoreSubmitButton();
                        let limitMsg = 'The uploaded file exceeds the server upload limit.';
                        try {
                            const errData = JSON.parse(xhr.responseText);
                            if (errData.message) limitMsg = errData.message;
                        } catch(e) {}
                        alert(limitMsg);
                    } else if (xhr.status >= 500) {
                        restoreSubmitButton();
                        let srvMsg = 'Server error while encrypting or saving the upload. Please try a smaller file or verify PHP upload/memory limits.';
                        try {
                            const errData = JSON.parse(xhr.responseText);
                            if (errData.message) srvMsg = errData.message;
                        } catch(e) {}
                        alert(srvMsg);
                    } else {
                        restoreSubmitButton();
                        let errMsg = 'Failed to create secret note. Please check inputs and try again.';
                        try {
                            const errData = JSON.parse(xhr.responseText);
                            if (errData.errors) {
                                const allMsgs = [];
                                Object.entries(errData.errors).forEach(([k, msgs]) => {
                                    (Array.isArray(msgs) ? msgs : [msgs]).forEach(m => {
                                        allMsgs.push(m.replace(/attachments?\.\d+/gi, 'Attachment'));
                                    });
                                });
                                errMsg = allMsgs.join('\n');
                            } else if (errData.message) {
                                errMsg = errData.message.replace(/attachments?\.\d+/gi, 'Attachment');
                            }
                        } catch (e) {}
                        alert(errMsg);
                    }
                };

                xhr.ontimeout = () => {
                    restoreSubmitButton();
                    alert('The upload timed out before completing. Please check your connection and try again.');
                };

                xhr.onerror = () => {
                    restoreSubmitButton();
                    alert('Network or server error interrupted the upload. Please check your connection and file size (max 16 MB).');
                };

                xhr.send(formData);
            } catch (err) {
                console.warn('XHR submit fallback:', err);
                hideFullScreenLoader();
                isFormSubmitted = false;
                renderOutgoingBubbles(false);
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = `<svg class="w-4 h-4 transform translate-x-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>`;
                }
                alert('Failed to start upload. Please try again.');
            }
        }

        document.getElementById('noteForm').addEventListener('submit', submitNoteWithProgress);

        // Helper: compress and convert almost any image format to standard universal JPEG
        function compressImage(file, maxBytes) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                const reader = new FileReader();
                reader.onload = e => {
                    img.onload = () => {
                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');
                        const maxDim = 1280; // "WhatsApp" crisp max dimension
                        let { width, height } = img;
                        if (width > height && width > maxDim) {
                            height = Math.round((height * maxDim) / width);
                            width = maxDim;
                        } else if (height > maxDim) {
                            width = Math.round((width * maxDim) / height);
                            height = maxDim;
                        }
                        canvas.width = width;
                        canvas.height = height;

                        // Solid white background for transparent images (PNG/SVG/WebP) to avoid black canvas artifacts
                        ctx.fillStyle = '#ffffff';
                        ctx.fillRect(0, 0, width, height);
                        ctx.drawImage(img, 0, 0, width, height);

                        let quality = 0.85;
                        const exportType = 'image/jpeg';
                        let exportName = file.name;
                        const lastDot = exportName.lastIndexOf('.');
                        if (lastDot !== -1) {
                            exportName = exportName.substring(0, lastDot) + '.jpg';
                        } else {
                            exportName = exportName + '.jpg';
                        }

                        (function attempt() {
                            canvas.toBlob(blob => {
                                if (!blob) { reject(new Error('Canvas toBlob failed')); return; }
                                if (blob.size <= maxBytes || quality <= 0.2) {
                                    const compressedFile = new File([blob], exportName, { type: exportType });
                                    resolve(compressedFile);
                                } else {
                                    quality -= 0.1;
                                    attempt();
                                }
                            }, exportType, quality);
                        })();
                    };
                    img.onerror = err => reject(err);
                    img.src = e.target.result;
                };
                reader.onerror = err => reject(err);
                reader.readAsDataURL(file);
            });
        }

        function handleExpirationChange() {
            updateOptionsPills();
        }

        function setupClipboardAndDrop() {
            // Clipboard Paste (Ctrl+V) for images / files
            window.addEventListener('paste', async (e) => {
                if (!e.clipboardData || !e.clipboardData.items) return;
                const files = [];
                for (let i = 0; i < e.clipboardData.items.length; i++) {
                    const item = e.clipboardData.items[i];
                    if (item.type.indexOf('image') !== -1) {
                        const blob = item.getAsFile();
                        if (blob) {
                            e.preventDefault();
                            const ext = item.type.split('/')[1] || 'png';
                            const file = new File([blob], `pasted-${Date.now()}.${ext}`, { type: item.type });
                            files.push(file);
                        }
                    }
                }
                if (files.length > 0) {
                    globalBatchSeq++;
                    const batchId = 'batch_' + Date.now() + '_' + globalBatchSeq;
                    for (const f of files) {
                        await addFileToQueue(f, batchId);
                    }
                }
            });

            // Drag and Drop files onto chat canvas / container
            const dropZone = document.getElementById('noteCard') || document.getElementById('waChatCanvas');
            if (dropZone) {
                ['dragenter', 'dragover'].forEach(eventName => {
                    dropZone.addEventListener(eventName, (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                    });
                });

                dropZone.addEventListener('drop', async (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                        const files = Array.from(e.dataTransfer.files);
                        globalBatchSeq++;
                        const batchId = 'batch_' + Date.now() + '_' + globalBatchSeq;
                        for (let file of files) {
                            await addFileToQueue(file, batchId);
                        }
                    }
                });
            }
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function() {
            const textarea = document.getElementById('content');
            if (textarea && textarea.value) {
                onMessageInput(textarea);
            } else {
                syncBubbleVisibility();
            }
            const senderInput = document.getElementById('sender_name');
            if (senderInput && senderInput.value) {
                handleSenderNameInput(senderInput.value);
            }
            updateWaTime();
            setInterval(updateWaTime, 30000);
            updateOptionsPills();
            updateStorageIndicator();
            updateHdQualityUI();
            setupClipboardAndDrop();
        });

        // WhatsApp Attachment Popover & Actions
        function toggleAttachMenu(force) {
            const menu = document.getElementById('waAttachMenu');
            const btn = document.getElementById('waAttachBtn');
            if (!menu) return;
            const willOpen = force !== undefined ? force : menu.classList.contains('hidden');
            if (willOpen) {
                menu.classList.remove('hidden');
                if (btn) btn.classList.add('text-[#00a884]', 'bg-white/10');
            } else {
                menu.classList.add('hidden');
                if (btn) btn.classList.remove('text-[#00a884]', 'bg-white/10');
            }
        }
        window.toggleAttachMenu = toggleAttachMenu;

        function pickGallery() {
            toggleAttachMenu(false);
            const attachment = document.getElementById('attachment');
            if (attachment) {
                attachment.accept = 'image/jpeg,image/png,image/webp,image/gif,image/bmp,image/avif,.heic,.heif';
                attachment.click();
            }
        }

        function pickCamera() {
            toggleAttachMenu(false);
            const cam = document.getElementById('cameraAttachment');
            if (cam) cam.click();
        }

        async function handleCameraCapture(input) {
            if (input.files && input.files[0]) {
                globalBatchSeq++;
                const batchId = 'batch_' + Date.now() + '_' + globalBatchSeq;
                await addFileToQueue(input.files[0], batchId);
                input.value = '';
            }
        }

        function insertTextIntoNote(textToInsert) {
            const textarea = document.getElementById('content');
            if (!textarea) return;
            const start = textarea.selectionStart || 0;
            const end = textarea.selectionEnd || 0;
            const val = textarea.value;
            const prefix = (start > 0 && !val.substring(0, start).endsWith("\n")) ? "\n\n" : "";
            const suffix = (end < val.length && !val.substring(end).startsWith("\n")) ? "\n" : "";
            textarea.value = val.substring(0, start) + prefix + textToInsert + suffix + val.substring(end);
            textarea.selectionStart = textarea.selectionEnd = start + prefix.length + textToInsert.length;
            onMessageInput(textarea);
            textarea.focus();
        }

        function toggleLocationModal(show) {
            const modal = document.getElementById('waLocationModal');
            if (!modal) return;
            const willOpen = show !== undefined ? show : modal.classList.contains('hidden');
            if (willOpen) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                setTimeout(() => document.getElementById('locationPlaceInput')?.focus(), 100);
            } else {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        function openLocationModal() {
            toggleAttachMenu(false);
            toggleLocationModal(true);
        }

        function attachCurrentGpsLocation() {
            const statusText = document.getElementById('gpsStatusText');
            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser.');
                return;
            }
            if (statusText) statusText.textContent = 'Detecting current coordinates...';
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const lat = pos.coords.latitude.toFixed(6);
                    const lng = pos.coords.longitude.toFixed(6);
                    const locText = `📍 **Location** (${lat}, ${lng})\nhttps://maps.google.com/?q=${lat},${lng}`;
                    insertTextIntoNote(locText);
                    if (statusText) statusText.textContent = 'Location added!';
                    toggleLocationModal(false);
                },
                (err) => {
                    console.warn('Geolocation error:', err);
                    if (statusText) statusText.textContent = 'Unable to get GPS location. Try entering a place name below.';
                    alert('Could not access GPS location (' + err.message + '). Please enter location manually.');
                },
                { timeout: 10000, enableHighAccuracy: true }
            );
        }

        function attachManualLocation() {
            const input = document.getElementById('locationPlaceInput');
            const place = input ? input.value.trim() : '';
            if (!place) {
                alert('Please enter a location name, landmark, or address.');
                input?.focus();
                return;
            }
            const encoded = encodeURIComponent(place);
            const locText = `📍 **Location**: ${place}\nhttps://maps.google.com/?q=${encoded}`;
            insertTextIntoNote(locText);
            input.value = '';
            toggleLocationModal(false);
        }

        // Click outside to close attachment menu & emoji picker
        document.addEventListener('click', function(e) {
            const attachMenu = document.getElementById('waAttachMenu');
            const attachBtn = document.getElementById('waAttachBtn');
            if (attachMenu && !attachMenu.classList.contains('hidden')) {
                if (!attachMenu.contains(e.target) && !attachBtn?.contains(e.target)) {
                    toggleAttachMenu(false);
                }
            }
        });


        function toggleMarkdownModal(show) {
            const modal = document.getElementById('markdownModal');
            if (!modal) return;
            const willOpen = show !== undefined ? show : modal.classList.contains('hidden');
            if (willOpen) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } else {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        function toggleFaq(id) {
            const content = document.getElementById(`faqContent-${id}`);
            const chevron = document.getElementById(`faqChevron-${id}`);
            if (content && chevron) {
                content.classList.toggle('open');
                chevron.style.transform = content.classList.contains('open') ? 'rotate(180deg)' : '';
            }
        }

        // -------------------------------------------------------------
        // WhatsApp Voice Note Recording & Playback System
        // -------------------------------------------------------------
        let waMediaRecorder = null;
        let waAudioStream = null;
        let waAudioChunks = [];
        let waRecordStartTime = 0;
        let waRecordTimerInterval = null;
        let waAudioContext = null;
        let waAnalyser = null;
        let waAnimFrame = null;
        const waActiveAudios = {};

        const WA_WAVEFORM_BARS = [6, 14, 22, 12, 18, 24, 16, 20, 26, 18, 12, 18, 24, 22, 16, 10, 14, 20, 24, 18, 12, 16, 22, 18, 12, 6];

        async function startVoiceRecording() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                alert('Voice recording is not supported on this browser or requires a secure (HTTPS / localhost) connection.');
                return;
            }

            try {
                waAudioStream = await navigator.mediaDevices.getUserMedia({ audio: true });
            } catch (err) {
                console.error('Microphone access denied:', err);
                alert('Microphone permission is required to record voice notes. Please allow microphone access in your browser settings.');
                return;
            }

            try {
                waAudioContext = new (window.AudioContext || window.webkitAudioContext)();
                waAnalyser = waAudioContext.createAnalyser();
                waAnalyser.fftSize = 64;
                const source = waAudioContext.createMediaStreamSource(waAudioStream);
                source.connect(waAnalyser);
            } catch (e) {
                console.warn('AudioContext failed:', e);
            }

            let mimeType = 'audio/webm;codecs=opus';
            if (!MediaRecorder.isTypeSupported(mimeType)) {
                if (MediaRecorder.isTypeSupported('audio/webm')) mimeType = 'audio/webm';
                else if (MediaRecorder.isTypeSupported('audio/mp4')) mimeType = 'audio/mp4';
                else if (MediaRecorder.isTypeSupported('audio/ogg;codecs=opus')) mimeType = 'audio/ogg;codecs=opus';
                else mimeType = '';
            }

            try {
                waMediaRecorder = mimeType ? new MediaRecorder(waAudioStream, { mimeType }) : new MediaRecorder(waAudioStream);
            } catch (e) {
                waMediaRecorder = new MediaRecorder(waAudioStream);
            }

            waAudioChunks = [];
            waMediaRecorder.ondataavailable = (e) => {
                if (e.data && e.data.size > 0) {
                    waAudioChunks.push(e.data);
                }
            };

            waMediaRecorder.start(100);

            // Show recording overlay bar
            const bar = document.getElementById('waVoiceRecordingBar');
            if (bar) {
                bar.classList.remove('hidden');
                bar.classList.add('flex');
            }

            // Init Waveform Bars
            const waveformContainer = document.getElementById('voiceWaveformBars');
            if (waveformContainer) {
                waveformContainer.innerHTML = '';
                for (let i = 0; i < 24; i++) {
                    const barEl = document.createElement('div');
                    barEl.className = 'w-[2.5px] rounded-full bg-[#00a884] transition-all duration-75 flex-shrink-0';
                    barEl.style.height = '4px';
                    waveformContainer.appendChild(barEl);
                }
            }

            // Animate waveform bars with microphone volume
            function animateWaveform() {
                if (!waAnalyser) return;
                const data = new Uint8Array(waAnalyser.frequencyBinCount);
                waAnalyser.getByteFrequencyData(data);

                if (waveformContainer) {
                    const bars = waveformContainer.children;
                    for (let i = 0; i < bars.length; i++) {
                        const val = data[i % data.length] || 0;
                        const height = Math.max(3, Math.min(26, Math.floor((val / 255) * 26) + Math.floor(Math.sin(Date.now() / 150 + i) * 3 + 4)));
                        bars[i].style.height = `${height}px`;
                    }
                }
                waAnimFrame = requestAnimationFrame(animateWaveform);
            }
            animateWaveform();

            // Timer
            waRecordStartTime = Date.now();
            const timerEl = document.getElementById('voiceRecordTimer');
            if (timerEl) timerEl.textContent = '0:00';
            clearInterval(waRecordTimerInterval);
            waRecordTimerInterval = setInterval(() => {
                const elapsedSecs = Math.floor((Date.now() - waRecordStartTime) / 1000);
                if (timerEl) timerEl.textContent = formatWaAudioTime(elapsedSecs);
            }, 1000);
        }

        function cancelVoiceRecording() {
            cleanupVoiceRecordingState();
            waAudioChunks = [];
        }

        function cleanupVoiceRecordingState() {
            clearInterval(waRecordTimerInterval);
            if (waAnimFrame) cancelAnimationFrame(waAnimFrame);
            if (waMediaRecorder && waMediaRecorder.state !== 'inactive') {
                try { waMediaRecorder.stop(); } catch (e) {}
            }
            if (waAudioStream) {
                waAudioStream.getTracks().forEach(t => t.stop());
                waAudioStream = null;
            }
            if (waAudioContext && waAudioContext.state !== 'closed') {
                try { waAudioContext.close(); } catch (e) {}
                waAudioContext = null;
            }
            const bar = document.getElementById('waVoiceRecordingBar');
            if (bar) {
                bar.classList.add('hidden');
                bar.classList.remove('flex');
            }
        }

        function stopVoiceRecordingBlob() {
            return new Promise((resolve) => {
                if (!waMediaRecorder || waMediaRecorder.state === 'inactive') {
                    cleanupVoiceRecordingState();
                    resolve(null);
                    return;
                }
                waMediaRecorder.onstop = () => {
                    const mime = waMediaRecorder.mimeType || 'audio/webm';
                    const blob = new Blob(waAudioChunks, { type: mime });
                    const ext = (mime.includes('mp4')) ? 'm4a' : ((mime.includes('ogg')) ? 'ogg' : 'webm');
                    const file = new File([blob], `Voice-Note-${Date.now()}.${ext}`, { type: mime });
                    voiceRecordings.add(file);
                    cleanupVoiceRecordingState();
                    resolve({ blob, file });
                };
                waMediaRecorder.stop();
            });
        }

        async function stopAndPreviewVoiceRecording() {
            const res = await stopVoiceRecordingBlob();
            if (!res || !res.file) return;
            await addFileToQueue(res.file);
            syncBubbleVisibility();
        }

        async function finishAndSendVoiceRecording() {
            const res = await stopVoiceRecordingBlob();
            if (!res || !res.file) return;
            await addFileToQueue(res.file);
            submitNoteWithProgress();
        }

        function stopAllWaVoiceAudios() {
            Object.keys(waActiveAudios).forEach(id => {
                const item = waActiveAudios[id];
                if (item && item.audio) {
                    item.audio.pause();
                    item.audio.currentTime = 0;
                    item.isPlaying = false;
                    updateWaVoiceUi(id, 0, item.audio.duration || 0, false);
                }
            });
        }

        function toggleWaVoicePlay(id, audioSrc) {
            let item = waActiveAudios[id];
            if (!item) {
                const audio = new Audio(audioSrc);
                item = { audio, isPlaying: false, speed: 1 };
                waActiveAudios[id] = item;

                audio.addEventListener('loadedmetadata', () => {
                    const timer = document.getElementById('wa_timer_' + id);
                    if (timer) timer.textContent = formatWaAudioTime(audio.duration);
                });

                audio.addEventListener('timeupdate', () => {
                    updateWaVoiceUi(id, audio.currentTime, audio.duration || 1, true);
                });

                audio.addEventListener('ended', () => {
                    item.isPlaying = false;
                    updateWaVoiceUi(id, 0, audio.duration || 1, false);
                });
            }

            if (item.isPlaying) {
                item.audio.pause();
                item.isPlaying = false;
                updateWaVoicePlayButton(id, false);
            } else {
                // Pause other playing audios
                Object.keys(waActiveAudios).forEach(otherId => {
                    if (otherId !== id && waActiveAudios[otherId].isPlaying) {
                        waActiveAudios[otherId].audio.pause();
                        waActiveAudios[otherId].isPlaying = false;
                        updateWaVoicePlayButton(otherId, false);
                    }
                });

                item.audio.playbackRate = item.speed;
                item.audio.play().then(() => {
                    item.isPlaying = true;
                    updateWaVoicePlayButton(id, true);
                }).catch(err => {
                    console.error('Audio play error:', err);
                });
            }
        }

        function updateWaVoicePlayButton(id, isPlaying) {
            const playIcon = document.getElementById('wa_play_' + id);
            const pauseIcon = document.getElementById('wa_pause_' + id);
            if (playIcon && pauseIcon) {
                if (isPlaying) {
                    playIcon.classList.add('hidden');
                    pauseIcon.classList.remove('hidden');
                } else {
                    playIcon.classList.remove('hidden');
                    pauseIcon.classList.add('hidden');
                }
            }
        }

        function updateWaVoiceUi(id, currentTime, duration, isPlaying) {
            updateWaVoicePlayButton(id, isPlaying);
            const timer = document.getElementById('wa_timer_' + id);
            if (timer) {
                timer.textContent = formatWaAudioTime(currentTime);
            }

            const wave = document.getElementById('wa_wave_' + id);
            if (wave && wave.children) {
                const fraction = duration > 0 ? (currentTime / duration) : 0;
                const totalBars = wave.children.length;
                const activeBarIndex = Math.floor(fraction * totalBars);
                for (let i = 0; i < totalBars; i++) {
                    const bar = wave.children[i];
                    if (i <= activeBarIndex && currentTime > 0) {
                        bar.style.backgroundColor = '#53bdeb';
                    } else {
                        bar.style.backgroundColor = '#8696a0';
                    }
                }
            }
        }

        function seekWaVoice(id, event) {
            const item = waActiveAudios[id];
            const wave = document.getElementById('wa_wave_' + id);
            if (!wave) return;
            const rect = wave.getBoundingClientRect();
            const clickX = event.clientX - rect.left;
            const fraction = Math.max(0, Math.min(1, clickX / rect.width));

            if (item && item.audio && item.audio.duration) {
                item.audio.currentTime = fraction * item.audio.duration;
                updateWaVoiceUi(id, item.audio.currentTime, item.audio.duration, item.isPlaying);
            }
        }

        function cycleWaVoiceSpeed(id, event) {
            if (event) event.stopPropagation();
            let item = waActiveAudios[id];
            if (!item) {
                item = { audio: null, isPlaying: false, speed: 1 };
                waActiveAudios[id] = item;
            }
            const speeds = [1, 1.5, 2];
            const currentIndex = speeds.indexOf(item.speed);
            const nextSpeed = speeds[(currentIndex + 1) % speeds.length];
            item.speed = nextSpeed;
            if (item.audio) item.audio.playbackRate = nextSpeed;

            const btn = document.getElementById('wa_speed_' + id);
            if (btn) btn.textContent = nextSpeed + 'x';
        }

        function formatWaAudioTime(secs) {
            if (isNaN(secs) || !isFinite(secs) || secs < 0) return '0:00';
            const m = Math.floor(secs / 60);
            const s = Math.floor(secs % 60);
            return m + ':' + (s < 10 ? '0' : '') + s;
        }

        function renderWaVoiceBubble(audioSrc, fileName, id, isOutgoing, container) {
            if (!container) return;
            const barsHtml = WA_WAVEFORM_BARS.map(h => `<div class="wa-bar flex-shrink-0 transition-colors duration-150" style="width: 2.5px; height: ${h}px; border-radius: 9999px; background-color: #8696a0;"></div>`).join('');

            container.innerHTML = `
                <div class="wa-voice-bubble flex items-center gap-3 py-1 px-1 rounded-xl select-none w-full max-w-[320px]" id="wa_player_${id}">
                    <div class="relative w-10 h-10 rounded-full ${isOutgoing ? 'bg-[#005c4b]' : 'bg-[#2a3942]'} flex items-center justify-center flex-shrink-0 text-[#e9edef]">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3z"/>
                            <path d="M17 11c0 2.76-2.24 5-5 5s-5-2.24-5-5H5c0 3.53 2.61 6.43 6 6.92V21h2v-3.08c3.39-.49 6-3.39 6-6.92h-2z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="toggleWaVoicePlay('${id}', '${audioSrc}')" id="wa_btn_${id}" class="wa-btn w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 cursor-pointer" title="Play voice note">
                                <svg id="wa_play_${id}" class="w-3.5 h-3.5 translate-x-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                <svg id="wa_pause_${id}" class="hidden w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                            </button>
                            <div class="wa-waveform flex-1 h-7 flex items-center gap-[2.5px] cursor-pointer py-1" id="wa_wave_${id}" onclick="seekWaVoice('${id}', event)" title="Click to seek">
                                ${barsHtml}
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-xs text-[#8696a0] mt-1 px-0.5 tabular-nums">
                            <span id="wa_timer_${id}" class="font-mono">0:00</span>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="cycleWaVoiceSpeed('${id}', event)" id="wa_speed_${id}" class="px-1.5 py-0.5 rounded bg-[#2a3942] hover:bg-[#364752] text-xs font-mono text-[#e9edef] transition-colors duration-150 cursor-pointer" title="Playback speed">1x</button>
                                <a href="${audioSrc}" download="${fileName || 'voice-note.webm'}" onclick="event.stopPropagation()" class="text-[#8696a0] hover:text-[#e9edef] transition-colors duration-150" title="Download audio">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        document.addEventListener('DOMContentLoaded', () => {
            hideFullScreenLoader();
            const hasErrors = {{ $errors->any() ? 'true' : 'false' }};
            if (!hasErrors && (isBackForwardNav() || sessionStorage.getItem('vo_form_submitted') === '1')) {
                try { sessionStorage.removeItem('vo_form_submitted'); } catch(e) {}
                resetCreateForm();
            } else {
                syncBubbleVisibility();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                toggleAttachMenu(false);
                toggleLocationModal(false);
                toggleWaOptions(false);
                toggleMarkdownModal(false);
                closeHdQualityModal();
                cancelVoiceRecording();
            }
        });
    </script>

    <!-- Formatting Guide Modal -->
    <div id="markdownModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/75 transition-opacity" onclick="toggleMarkdownModal(false)"></div>

        <div class="wa-window relative z-10 w-full max-w-md rounded-2xl overflow-hidden shadow-2xl text-left flex flex-col">
            <div class="flex items-center justify-between px-5 py-4 bg-[#202c33] border-b border-[#e9edef]/[0.08] select-none flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-[#2a3942] flex items-center justify-center text-[#00a884]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-[#e9edef] leading-tight">Formatting guide</h3>
                        <p class="text-xs text-[#8696a0] mt-0.5">Chat and Markdown syntax</p>
                    </div>
                </div>
                <button type="button" onclick="toggleMarkdownModal(false)" class="w-8 h-8 rounded-lg flex items-center justify-center text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] transition-colors duration-150 cursor-pointer" title="Close">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-5 space-y-4">
                <p class="text-xs text-[#8696a0]">Format your note using standard chat syntax:</p>

                <div class="bg-[#182229] border border-[#e9edef]/[0.08] rounded-xl p-4 space-y-2.5 text-xs">
                    <div class="grid grid-cols-2 gap-2 border-b border-[#e9edef]/[0.08] pb-2 text-xs text-[#8696a0] font-medium">
                        <span>Syntax</span>
                        <span>Preview</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 py-1 items-center border-b border-[#e9edef]/[0.06]">
                        <code class="text-[#00a884] bg-[#2a3942] px-2 py-0.5 rounded font-mono text-xs w-fit">*bold*</code>
                        <strong class="font-semibold text-[#e9edef]">bold</strong>
                    </div>

                    <div class="grid grid-cols-2 gap-2 py-1 items-center border-b border-[#e9edef]/[0.06]">
                        <code class="text-[#00a884] bg-[#2a3942] px-2 py-0.5 rounded font-mono text-xs w-fit">_italic_</code>
                        <span class="text-[#aebac1]">italic</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 py-1 items-center border-b border-[#e9edef]/[0.06]">
                        <code class="text-[#00a884] bg-[#2a3942] px-2 py-0.5 rounded font-mono text-xs w-fit">~strikethrough~</code>
                        <del class="line-through text-[#8696a0]">strikethrough</del>
                    </div>

                    <div class="grid grid-cols-2 gap-2 py-1 items-center border-b border-[#e9edef]/[0.06]">
                        <code class="text-[#00a884] bg-[#2a3942] px-2 py-0.5 rounded font-mono text-xs w-fit">```code```</code>
                        <code class="text-[#ffd279] font-mono bg-[#111b21] px-2 py-0.5 rounded text-xs w-fit">code</code>
                    </div>

                    <div class="grid grid-cols-2 gap-2 py-1 items-center">
                        <code class="text-[#00a884] bg-[#2a3942] px-2 py-0.5 rounded font-mono text-xs w-fit">https://...</code>
                        <span class="text-[#53bdeb] underline underline-offset-2">Link</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end px-5 py-3 bg-[#202c33] border-t border-[#e9edef]/[0.08] select-none">
                <button type="button" onclick="toggleMarkdownModal(false)" class="wa-send-btn wa-btn h-9 px-5 font-medium text-xs rounded-lg cursor-pointer">
                    Done
                </button>
            </div>
        </div>
    </div>

    <!-- Location Modal -->
    <div id="waLocationModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/75 transition-opacity" onclick="toggleLocationModal(false)"></div>

        <div class="wa-window relative z-10 w-full max-w-md rounded-2xl overflow-hidden shadow-2xl text-left flex flex-col">
            <div class="flex items-center justify-between px-5 py-4 bg-[#202c33] border-b border-[#e9edef]/[0.08] select-none flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-[#2a3942] flex items-center justify-center text-[#00a884]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-[#e9edef] leading-tight">Share location</h3>
                        <p class="text-xs text-[#8696a0] mt-0.5">Encrypted map link</p>
                    </div>
                </div>
                <button type="button" onclick="toggleLocationModal(false)" class="w-8 h-8 rounded-lg flex items-center justify-center text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] transition-colors duration-150 cursor-pointer" title="Close">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-5 space-y-4">
                <button type="button" onclick="attachCurrentGpsLocation()" id="gpsBtn" class="w-full flex items-center gap-3 p-3 rounded-xl bg-[#182229] hover:bg-[#202c33] border border-[#00a884]/30 hover:border-[#00a884]/60 transition-colors duration-150 text-left cursor-pointer">
                    <div class="w-10 h-10 rounded-lg bg-[#00a884]/15 flex items-center justify-center flex-shrink-0 text-[#00a884]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v3m0 14v3M2 12h3m14 0h3"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-[#e9edef]">Send current GPS location</div>
                        <p id="gpsStatusText" class="text-xs text-[#8696a0] mt-0.5 truncate">Detects device coordinates</p>
                    </div>
                </button>

                <div class="flex items-center gap-3 text-xs text-[#8696a0]">
                    <div class="flex-1 h-px bg-[#e9edef]/[0.08]"></div>
                    <span>or enter a place</span>
                    <div class="flex-1 h-px bg-[#e9edef]/[0.08]"></div>
                </div>

                <div class="space-y-2 text-xs">
                    <label for="locationPlaceInput" class="block font-medium text-[#aebac1]">Place or address</label>
                    <input type="text" id="locationPlaceInput" placeholder="Central Park, NY" class="wa-input w-full rounded-lg h-10 px-3 text-sm placeholder-[#8696a0]/60" onkeydown="if(event.key==='Enter'){event.preventDefault();attachManualLocation();}">
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 px-5 py-3 bg-[#202c33] border-t border-[#e9edef]/[0.08] select-none">
                <button type="button" onclick="toggleLocationModal(false)" class="h-9 px-4 text-xs text-[#8696a0] hover:text-[#e9edef] transition-colors duration-150 cursor-pointer">
                    Cancel
                </button>
                <button type="button" onclick="attachManualLocation()" class="wa-send-btn wa-btn h-9 px-4 font-medium text-xs rounded-lg cursor-pointer">
                    Insert location
                </button>
            </div>
        </div>
    </div>

    <!-- Full Screen Loader Overlay -->
    <div id="fullScreenLoader" class="fixed inset-0 z-[99999] hidden bg-[#0b141a]/90 flex flex-col items-center justify-center select-none transition-opacity duration-150">
        <div class="relative w-16 h-16 mb-5 flex items-center justify-center">
            <div class="absolute inset-0 rounded-full border-2 border-[#00a884]/20 border-t-[#00a884] animate-spin"></div>
            <div class="w-10 h-10 rounded-full bg-[#111b21] flex items-center justify-center border border-[#e9edef]/[0.08]">
                <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                </svg>
            </div>
        </div>

        <h3 id="fsLoaderTitle" class="text-[#e9edef] font-medium text-base text-center px-4">Encrypting note</h3>
        <p id="fsLoaderSubtitle" class="text-xs text-[#8696a0] mt-1.5 text-center px-4 max-w-sm">Encrypting payload with AES-256</p>

        <div id="fsLoaderProgressWrapper" class="mt-4 flex items-center gap-2 px-3 py-1 bg-[#111b21] rounded-lg border border-[#e9edef]/[0.08]">
            <span class="inline-block w-1.5 h-1.5 rounded-full bg-[#00a884]"></span>
            <span id="fsLoaderProgress" class="text-xs font-mono tabular-nums text-[#00a884]">Securing</span>
        </div>

        <div class="mt-6 flex items-center gap-1.5 text-xs text-[#8696a0]">
            <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
            </svg>
            <span>Server-Encrypted (AES-256) • Self-Destructing</span>
        </div>
    </div>

    <!-- PWA Service Worker & Install Handler -->
    <script src="/pwa.js?v=3"></script>
</body>
</html>
