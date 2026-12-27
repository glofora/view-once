<!DOCTYPE html>
<html lang="en" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="no-referrer">

    <!-- Primary SEO & Social Link Preview -->
    <title>🔒 You have a private message</title>
    <meta name="description" content="Click here to read your secret message before it disappears.">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="bingbot" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="theme-color" content="#111b21">
    <!-- Open Graph (Curiosity-driven preview without image or branding) -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="🔒 You have a private message">
    <meta property="og:description" content="Click here to read your secret message before it disappears.">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="🔒 You have a private message">
    <meta name="twitter:description" content="Click here to read your secret message before it disappears.">

    <!-- PWA & Mobile Web App Meta -->
    <link rel="manifest" href="/manifest.json">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="View Once">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <link rel="stylesheet" href="/build/community.css">
    <script src="/build/purify.min.js"></script>
    <script src="/build/marked.umd.js"></script>
    @include('partials.wa-theme')
    <style>
        .note-content pre {
            margin: 8px 0;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between relative selection:bg-[#00a884] selection:text-[#0b141a]">

    <!-- WhatsApp Desktop Top Green Accent Bar -->
    <div class="wa-top-bar hidden sm:block"></div>

    @php
        $hasTimeExpiry = isset($note) && $note->expires_at !== null && !$note->destroy_on_read;
        $initialSeconds = $hasTimeExpiry ? max(0, now()->diffInSeconds($note->expires_at, false)) : 0;
        $formattedInitialTime = (function($totalSeconds) {
            $totalSeconds = max(0, (int)$totalSeconds);
            if ($totalSeconds <= 0) return '0s';
            $days = (int) floor($totalSeconds / 86400);
            $hours = (int) floor(($totalSeconds % 86400) / 3600);
            $minutes = (int) floor(($totalSeconds % 3600) / 60);
            $seconds = $totalSeconds % 60;
            if ($days > 0) return "{$days}d {$hours}h {$minutes}m " . str_pad((string)$seconds, 2, '0', STR_PAD_LEFT) . 's';
            if ($hours > 0) return "{$hours}h {$minutes}m " . str_pad((string)$seconds, 2, '0', STR_PAD_LEFT) . 's';
            if ($minutes > 0) return "{$minutes}m " . str_pad((string)$seconds, 2, '0', STR_PAD_LEFT) . 's';
            return "{$seconds}s";
        })($initialSeconds);
    @endphp

    <!-- Header Navigation -->
    <header class="hidden sm:flex relative z-10 w-full max-w-4xl mx-auto pt-4 pb-2 px-4 items-center justify-between select-none">
        <a href="{{ route('notes.create') }}" class="flex items-center gap-3 text-[#0b141a] group" title="View Once — Server-Encrypted Private Messages">
            <div class="w-10 h-10 rounded-full bg-[#111b21] border border-[#e9edef]/[0.08] flex items-center justify-center">
                <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                </svg>
            </div>
            <div>
                <span class="font-semibold text-base text-[#0b141a] block leading-tight">View Once</span>
                <span class="text-xs text-[#0b141a]/80 block">Secret message waiting</span>
            </div>
        </a>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-2 h-8 px-3 rounded-lg text-xs font-medium bg-[#111b21] text-[#e9edef] border border-[#e9edef]/[0.08]" title="AES-256 Encrypted">
                <span class="w-1.5 h-1.5 rounded-full bg-[#00a884]"></span>
                <span>AES-256</span>
            </span>
            <a href="{{ route('notes.create') }}" class="inline-flex items-center gap-1.5 h-8 px-3 rounded-lg bg-[#111b21] hover:bg-[#182229] text-[#e9edef] text-xs font-medium border border-[#e9edef]/[0.08] transition-colors duration-150" title="Write your own private note">
                <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                <span>Create note</span>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="relative z-10 flex-1 flex items-start justify-center px-2 sm:px-4 py-2 sm:py-3 w-full max-w-3xl mx-auto">
        <div id="noteCard" class="wa-window w-full rounded-2xl overflow-hidden flex flex-col relative">

            <!-- Chat Window Header -->
            <div class="wa-header px-4 py-3 flex items-center justify-between select-none">
                <div class="flex items-center gap-3 min-w-0 cursor-pointer group" onclick="toggleWaInfo()" title="View message info">
                    <div class="relative w-10 h-10 rounded-full bg-[#005c4b] border border-[#e9edef]/[0.08] flex items-center justify-center text-[#e9edef] font-medium text-base flex-shrink-0">
                        @if(!empty($senderName))
                            <span>{{ strtoupper(mb_substr($senderName, 0, 1)) }}</span>
                        @else
                            <svg class="w-4 h-4 text-[#e9edef]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                            </svg>
                        @endif
                        <span id="waAvatarStatusDot" class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-[#00a884] border-2 border-[#202c33] rounded-full"></span>
                    </div>
                    <div class="min-w-0 text-left">
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm sm:text-base font-medium text-[#e9edef] leading-tight truncate">{{ !empty($senderName) ? $senderName : 'Secret Recipient' }}</h2>
                        </div>
                        <p id="waHeaderStatus" class="text-xs text-[#8696a0] flex items-center gap-1.5 mt-0.5 truncate">
                            @if($hasTimeExpiry)
                                <span>Expires in <strong id="warningHeaderCountdown" class="text-[#00a884] font-medium tabular-nums">{{ $formattedInitialTime }}</strong></span>
                            @else
                                <span id="warningHeaderStatusText">online • Server-Encrypted</span>
                            @endif
                            <span class="text-[#8696a0]/50">•</span>
                            <span class="text-[#00a884] group-hover:underline font-medium">Info</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-1 flex-shrink-0">
                    <span id="waProtectedBadge" class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-[#111b21] border border-[#e9edef]/[0.08] text-xs text-[#8696a0]">
                        <svg class="w-3.5 h-3.5 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                        </svg>
                        <span>Protected</span>
                    </span>

                    <button id="privacyShieldBtn" onclick="togglePrivacyShield()" title="Conceal message against snooping"
                            class="hidden h-8 px-2.5 rounded-lg bg-[#111b21] hover:bg-[#2a3942] border border-[#e9edef]/[0.08] text-[#aebac1] hover:text-[#e9edef] text-xs flex items-center gap-1.5 transition-colors duration-150 cursor-pointer">
                        <svg class="w-4 h-4 text-[#8696a0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        </svg>
                        <span class="hidden sm:inline">Shield</span>
                    </button>

                    <button id="headerShredBtn" onclick="burnAndLeave()" title="Shred immediately and exit"
                            class="hidden h-8 px-2.5 rounded-lg bg-[#e5484d]/10 hover:bg-[#e5484d]/20 border border-[#e5484d]/25 text-[#e5484d] text-xs font-medium flex items-center gap-1.5 transition-colors duration-150 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                        <span>Shred</span>
                    </button>

                    <button type="button" id="waInfoBtn" onclick="toggleWaInfo()" class="w-9 h-9 rounded-lg hover:bg-[#2a3942] hover:text-[#e9edef] text-[#aebac1] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="Message info">
                        <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="5" r="1.75"/>
                            <circle cx="12" cy="12" r="1.75"/>
                            <circle cx="12" cy="19" r="1.75"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Reading Burn Countdown Bar -->
            <div id="burnCountdownBar" class="hidden bg-[#182229] border-b border-[#e9edef]/[0.08] px-4 py-2 flex items-center justify-between text-xs select-none">
                <div class="flex items-center gap-2 min-w-0">
                    <span id="burnPulseDot" class="w-2 h-2 rounded-full bg-[#e5484d] flex-shrink-0"></span>
                    <span class="text-[#e9edef] font-medium text-xs truncate">
                        <span id="burnBarLabel">Reading burn:</span> <span id="burnTimerText" class="text-[#ffd279] font-medium font-mono tabular-nums">60s</span>
                    </span>
                    <span id="burnBarSubtitle" class="text-[#8696a0] text-xs hidden sm:inline">• Shreds memory on exit</span>
                </div>

                <div class="flex-1 mx-4 max-w-xs bg-[#202c33] h-1 rounded-full overflow-hidden hidden sm:block">
                    <div id="burnProgressBar" class="h-full bg-[#00a884] rounded-full transition-[width] duration-1000 ease-linear" style="width: 100%;"></div>
                </div>

                <div class="flex items-center gap-1.5 flex-shrink-0">
                    <button id="burnExtendBtn" type="button" onclick="extendBurnTimer(30)" class="h-7 px-2 rounded bg-[#202c33] hover:bg-[#2a3942] border border-[#e9edef]/[0.08] text-xs font-mono text-[#00a884] font-medium transition-colors duration-150 cursor-pointer" title="Add 30 seconds">
                        +30s
                    </button>
                    <button type="button" onclick="burnAndLeave()" class="h-7 px-2.5 rounded bg-[#e5484d]/15 hover:bg-[#e5484d]/25 border border-[#e5484d]/25 text-xs text-[#e5484d] font-medium transition-colors duration-150 cursor-pointer" title="Shred immediately">
                        Shred now
                    </button>
                </div>
            </div>

            <!-- Privacy Shield Full Overlay -->
            <div id="privacyShieldOverlay" class="hidden fixed inset-0 z-50 bg-[#0b141a]/95 flex flex-col items-center justify-center p-6 text-center cursor-pointer transition-opacity duration-150 select-none" onclick="deactivatePrivacyShield()">
                <div class="w-14 h-14 rounded-full bg-[#202c33] border border-[#e9edef]/[0.08] flex items-center justify-center text-[#00a884] mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                    </svg>
                </div>
                <h3 class="text-base font-medium text-[#e9edef]">Privacy shield active</h3>
                <p class="text-xs text-[#8696a0] max-w-xs mt-1.5 mb-5 leading-relaxed">Note content is concealed to prevent over-the-shoulder snooping. Click anywhere to resume.</p>
                <button type="button" onclick="deactivatePrivacyShield()" class="wa-btn h-10 px-5 rounded-lg text-xs font-medium cursor-pointer">
                    Disable privacy shield
                </button>
            </div>

            <!-- Message Info Side Drawer -->
            <div id="waInfoDrawer" class="absolute inset-0 z-40 pointer-events-none">
                <div id="waInfoBackdrop" onclick="toggleWaInfo(false)"
                     class="absolute inset-0 bg-black/55 opacity-0 transition-opacity duration-200 pointer-events-none"></div>

                <div id="waInfoPanel"
                     class="absolute top-0 right-0 h-full w-full sm:w-[360px] max-w-full bg-[#111b21] border-l border-[#e9edef]/[0.08] shadow-2xl flex flex-col translate-x-full transition-transform duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] pointer-events-auto">

                    <div class="h-14 bg-[#202c33] px-4 flex items-center justify-between border-b border-[#e9edef]/[0.08] flex-shrink-0 select-none">
                        <div class="flex items-center gap-3">
                            <button type="button" onclick="toggleWaInfo(false)" class="w-8 h-8 rounded-lg flex items-center justify-center text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] transition-colors duration-150 cursor-pointer" title="Back">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
                                </svg>
                            </button>
                            <div>
                                <h3 class="text-sm font-medium text-[#e9edef] leading-tight">Message info</h3>
                                <p class="text-xs text-[#8696a0]">Security and retention</p>
                            </div>
                        </div>
                        <button type="button" onclick="toggleWaInfo(false)" class="wa-btn h-8 px-3 rounded-lg text-xs font-medium cursor-pointer">
                            Done
                        </button>
                    </div>

                    <div class="flex-1 overflow-y-auto wa-input-scroll bg-[#111b21] text-left text-xs divide-y divide-[#e9edef]/[0.06]">
                        <div class="bg-[#111b21]">
                            <div class="px-4 pt-4 pb-2 text-xs font-medium text-[#00a884] select-none">
                                Security and server status
                            </div>

                            <div class="px-4 py-3 hover:bg-[#182229] transition-colors duration-150">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-[#202c33] text-[#aebac1] flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-medium text-[#e9edef]">Server retention</span>
                                            <span class="text-xs text-[#00a884] font-medium">Pending read</span>
                                        </div>
                                        <p class="text-xs text-[#8696a0] mt-1 leading-relaxed">
                                            The link closes on reveal. Download attachments within 10 minutes.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="px-4 py-3 hover:bg-[#182229] transition-colors duration-150">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-[#202c33] text-[#aebac1] flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-medium text-[#e9edef]">private</span>
                                            <span class="text-xs text-[#00a884] font-medium">Verified</span>
                                        </div>
                                        <p class="text-xs text-[#8696a0] mt-1 leading-relaxed">
                                            Copies may remain in backups or on recipient devices.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-[#111b21] p-4 space-y-2">
                            <form method="POST" action="{{ route('notes.reveal', $token) }}" class="w-full">
                                @csrf
                                <button type="submit" class="wa-btn w-full h-10 px-3 rounded-lg text-xs font-medium flex items-center justify-center gap-2 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                    </svg>
                                    <span>Reveal message now</span>
                                </button>
                            </form>
                            <a href="{{ route('notes.create') }}" class="w-full h-9 px-3 rounded-lg bg-[#202c33] hover:bg-[#2a3942] border border-[#e9edef]/[0.08] text-[#e9edef] text-xs font-medium flex items-center justify-center gap-2 transition-colors duration-150">
                                <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                                <span>Write new secret note</span>
                            </a>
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
                        <span>View Once security</span>
                        <button type="button" onclick="toggleWaInfo(false)" class="wa-btn h-8 px-4 font-medium text-xs rounded-lg cursor-pointer">
                            Done
                        </button>
                    </div>
                </div>
            </div>

            <!-- Chat Canvas with Received View-Once Bubble -->
            <div class="wa-chat-canvas p-4 sm:p-6 flex flex-col gap-4 overflow-y-auto" style="min-height: 380px; max-height: 600px;">

                <!-- E2EE Notice -->
                <div class="mx-auto max-w-md w-full bg-[#182229] border border-[#ffd279]/20 rounded-xl px-4 py-2 text-center">
                    <div class="flex items-center justify-center gap-1.5 text-[#ffd279] text-xs font-medium mb-0.5">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                        </svg>
                        <span>Server-Encrypted Message Waiting</span>
                    </div>
                    <p class="text-xs text-[#8696a0] leading-snug">
                        Messages are server-side encrypted. Only use a server you trust.
                    </p>
                </div>

                <!-- Date Divider -->
                <div class="flex items-center justify-center">
                    <span class="bg-[#182229] text-[#8696a0] text-xs font-medium px-3 py-1 rounded-md border border-[#e9edef]/[0.06]">
                        Today
                    </span>
                </div>

                <!-- Received View-Once Message Bubble -->
                <div class="flex justify-start">
                    <div id="warningMsgBubble" class="group relative max-w-[92%] sm:max-w-[76%] md:max-w-[65%] w-fit min-w-[272px] sm:min-w-[320px] bg-[#202c33] text-[#e9edef] rounded-2xl rounded-tl-none px-4 pt-3 pb-2.5 shadow-md border border-[#e9edef]/[0.06] select-text">
                        <span class="absolute top-0 -left-[7px] text-[#202c33] pointer-events-none">
                            <svg width="8" height="13" viewBox="0 0 8 13">
                                <path fill="currentColor" d="M2.812 1H8v11.193L1.533 3.568C.474 2.156 1.042 1 .474 2.156 1z"/>
                            </svg>
                        </span>

                        <div class="flex items-center justify-between gap-3 text-xs mb-2 select-none">
                            <div class="flex items-center gap-1.5 font-medium text-[#00a884] leading-none">
                                <span class="w-3.5 h-3.5 rounded-full border border-[#00a884] inline-flex items-center justify-center text-[9px] font-medium">①</span>
                                <span>View Once Secret Note</span>
                                @if(!empty($senderName))
                                    <span class="text-[#8696a0] font-normal">• from {{ $senderName }}</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-1 flex-shrink-0">
                                <button type="button" id="inPlaceCopyBtn" onclick="copyDecryptedNote()" title="Copy note"
                                        class="hidden w-6 h-6 rounded hover:bg-black/20 text-[#8696a0] hover:text-[#00a884] flex items-center justify-center transition-colors duration-150 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75"/>
                                    </svg>
                                </button>

                                <button type="button"
                                        id="warningMenuBtn"
                                        onclick="toggleWarningMenu(event)"
                                        class="w-6 h-6 rounded-full flex items-center justify-center text-[#aebac1] hover:text-[#e9edef] hover:bg-black/20 transition-opacity duration-150 cursor-pointer opacity-90 sm:opacity-0 group-hover:opacity-100"
                                        title="Options">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- View Once Interstitial Content -->
                        <div id="warningMediaCard">
                            <p class="text-sm leading-relaxed text-[#e9edef] select-text">
                                @if(isset($attachmentCount) && $attachmentCount > 0)
                                    You received a server-side encrypted secret message with <strong class="text-[#00a884] font-medium">{{ $attachmentCount }} {{ Str::plural('attachment', $attachmentCount) }}</strong>. Opening closes the link. You have 10 minutes to download files in this browser session.
                                @else
                                    You received a server-side encrypted secret message. Once you open it, it will be deleted from the server immediately.
                                @endif
                            </p>

                            <form id="revealForm" method="POST" action="{{ route('notes.reveal', $token) }}" class="w-full mt-3 select-none">
                                @csrf
                                <button type="submit" id="viewBtn"
                                        class="wa-btn w-full h-10 px-4 rounded-lg font-medium text-xs sm:text-sm flex items-center justify-center gap-2 cursor-pointer">
                                    <span class="w-4 h-4 rounded-full border border-current flex items-center justify-center text-[10px] font-medium flex-shrink-0">①</span>
                                    <span>Open Secret Message @if(isset($attachmentCount) && $attachmentCount > 1) ({{ $attachmentCount }} files) @endif</span>
                                </button>
                            </form>
                        </div>

                        <!-- Decrypted Content Container -->
                        <div id="decryptedViewContainer" class="hidden">
                            <div id="onceMedia"></div>
                            <div id="decryptedMediaAlbumContainer" class="hidden mb-2"></div>
                            <div id="decryptedAudioListContainer" class="hidden mb-2 space-y-2"></div>
                            <div id="decryptedDocListContainer" class="hidden mb-2 space-y-1.5"></div>

                            <div id="decryptedImageWrapper" class="hidden mb-2 rounded-lg overflow-hidden bg-black/40 border border-[#e9edef]/[0.08] max-h-72 flex items-center justify-center cursor-pointer" onclick="openDecryptedMediaModal()">
                                <img id="decryptedImage" src="" class="w-full max-h-72 object-contain select-none" />
                            </div>

                            <div id="decryptedVideoWrapper" class="hidden mb-2 rounded-lg overflow-hidden bg-black/40 border border-[#e9edef]/[0.08] max-h-72 flex items-center justify-center">
                                <video id="decryptedVideo" controls class="w-full max-h-72 rounded-lg"></video>
                            </div>

                            <div id="decryptedAudioWrapper" class="hidden mb-2"></div>

                            <div id="decryptedDocWrapper" class="hidden mb-2 p-2.5 rounded-lg bg-black/20 border border-[#e9edef]/[0.08] flex items-center justify-between gap-3 text-xs cursor-pointer hover:bg-black/30 transition-colors duration-150" onclick="openDecryptedMediaModal()">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-[#00a884]/15 text-[#00a884] flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
                                    </div>
                                    <div class="min-w-0 text-left">
                                        <div id="decryptedDocName" class="text-[#e9edef] font-medium truncate max-w-[170px]"></div>
                                        <div id="decryptedDocSize" class="text-[#8696a0] text-xs font-mono tabular-nums"></div>
                                    </div>
                                </div>
                                <a id="decryptedDocDownload" href="#" download="attachment" onclick="event.stopPropagation()" class="h-7 px-2.5 rounded bg-[#00a884]/15 hover:bg-[#00a884]/25 text-[#00a884] text-xs font-medium inline-flex items-center transition-colors duration-150 flex-shrink-0">
                                    Download
                                </a>
                            </div>

                            <div id="decryptedFileDock" class="hidden">
                                <span id="decryptedFileName"></span>
                                <span id="decryptedFileSize"></span>
                                <pre id="decryptedTextDoc" class="hidden"></pre>
                            </div>

                            <div id="decryptedTextWrapper" class="flow-root text-sm leading-relaxed text-[#e9edef] break-words pr-2">
                                <div id="decryptedNoteContent" class="note-content inline max-h-96 overflow-y-auto pr-1 break-words select-text"></div>
                                <span class="inline-flex items-center gap-1 float-right ml-2 mt-1 text-xs text-[#8696a0] font-mono tabular-nums select-none whitespace-nowrap leading-none">
                                    <span id="decryptedTimestamp">{{ now()->format('H:i') }}</span>
                                    <span class="w-3.5 h-3.5 rounded-full border border-[#00a884] text-[#00a884] inline-flex items-center justify-center text-[8px] font-medium" title="View Once">①</span>
                                </span>
                            </div>

                            <div id="decryptedTimeOnlyWrapper" class="hidden flow-root text-xs text-[#8696a0] select-none pr-1">
                                <span class="inline-flex items-center gap-1 float-right ml-2 mt-1 text-xs text-[#8696a0] font-mono tabular-nums select-none whitespace-nowrap leading-none">
                                    <span>{{ now()->format('H:i') }}</span>
                                    <span class="w-3.5 h-3.5 rounded-full border border-[#00a884] text-[#00a884] inline-flex items-center justify-center text-[8px] font-medium" title="View Once">①</span>
                                </span>
                            </div>

                            @if($hasTimeExpiry)
                            <div class="mt-4 pt-3 border-t border-[#e9edef]/[0.08] flex flex-col gap-2">
                                <a href="{{ route('notes.show', $token) }}" id="enterChatBtn" class="wa-btn w-full h-10 px-4 rounded-lg font-medium text-xs sm:text-sm flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/></svg>
                                    <span>Open chat room</span>
                                </a>
                            </div>
                            @endif
                        </div>

                        <!-- Caution Warning Note & Timestamp -->
                        <div id="warningCautionNote" class="mt-2 pt-2 border-t border-[#e9edef]/[0.06] flex items-center justify-between text-xs text-[#8696a0] select-none">
                            <div class="flex items-center gap-1.5 text-[#ffd279]">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                                </svg>
                                <span>Can only be viewed once</span>
                            </div>
                            <span class="text-[#8696a0] font-mono tabular-nums">{{ now()->format('H:i') }}</span>
                        </div>

                        <!-- Context Menu Dropdown -->
                        <div id="warningContextMenu"
                             class="hidden absolute right-1 top-8 z-30 w-52 bg-[#233138] rounded-xl shadow-2xl border border-[#e9edef]/[0.1] py-1 text-[#d1d7db] text-xs divide-y divide-[#e9edef]/[0.06] select-none">
                            <div class="py-1">
                                <button type="button"
                                        onclick="document.getElementById('viewBtn').click(); closeWarningMenu();"
                                        class="w-full text-left px-3 py-2 hover:bg-[#182229] flex items-center gap-2.5 transition-colors duration-150 cursor-pointer font-medium text-[#00a884]">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                    </svg>
                                    <span>Open Secret Message</span>
                                </button>
                                <button type="button"
                                        onclick="toggleWaInfo(true); closeWarningMenu();"
                                        class="w-full text-left px-3 py-2 hover:bg-[#182229] hover:text-[#e9edef] flex items-center gap-2.5 transition-colors duration-150 cursor-pointer">
                                    <svg class="w-4 h-4 text-[#8696a0] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                                    </svg>
                                    <span>Message info</span>
                                </button>
                                <button type="button"
                                        onclick="togglePrivacyShield(); closeWarningMenu();"
                                        class="w-full text-left px-3 py-2 hover:bg-[#182229] hover:text-[#e9edef] flex items-center gap-2.5 transition-colors duration-150 cursor-pointer">
                                    <svg class="w-4 h-4 text-[#8696a0] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/>
                                    </svg>
                                    <span>Privacy shield</span>
                                </button>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('notes.create') }}"
                                   onclick="closeWarningMenu()"
                                   class="w-full px-3 py-2 hover:bg-[#182229] text-[#00a884] flex items-center gap-2.5 transition-colors duration-150 cursor-pointer">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/>
                                    </svg>
                                    <span>Write new secret note</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Create Own Note Link -->
                <div class="text-center pt-1">
                    <a href="{{ route('notes.create') }}" class="text-xs text-[#00a884] hover:underline font-medium inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        <span>Send your own disappearing note</span>
                    </a>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="bg-[#202c33] px-4 py-2.5 border-t border-[#e9edef]/[0.08] flex items-center justify-between text-xs text-[#8696a0] select-none">
                <span>View Once</span>
                <span>Link closes on read</span>
            </div>
        </div>
    </main>

    @include('notes.download-window')
    <script>
        let hasDownloadWindow = false;
        let decryptedRawText = '';
        const revealForm = document.getElementById('revealForm');

        // WhatsApp Voice Note Playback State for Warning Page
        const WA_WAVEFORM_BARS = [6, 14, 22, 12, 18, 24, 16, 20, 26, 18, 12, 18, 24, 22, 16, 10, 14, 20, 24, 18, 12, 16, 22, 18, 12, 6];
        let waActiveAudios = {};

        function toggleWaVoicePlay(id, audioSrc) {
            let item = waActiveAudios[id];
            if (!item?.audio) {
                const audio = new Audio(audioSrc);
                item = { audio, isPlaying: false, speed: item?.speed ?? 1 };
                if (id.startsWith('once_')) {
                    document.getElementById('wa_player_' + id).append(audio);
                    audio.addEventListener('error', () => {
                        const timer = document.getElementById('wa_timer_' + id);
                        if (timer) timer.textContent = 'Unavailable';
                    });
                }
                waActiveAudios[id] = item;

                audio.addEventListener('timeupdate', () => {
                    updateWaVoiceUi(id, audio.currentTime, audio.duration, item.isPlaying);
                });
                audio.addEventListener('ended', () => {
                    item.isPlaying = false;
                    updateWaVoiceUi(id, 0, audio.duration, false);
                });
                audio.addEventListener('loadedmetadata', () => {
                    updateWaVoiceUi(id, 0, audio.duration, false);
                });
            }

            // Pause all other playing audios
            Object.keys(waActiveAudios).forEach(otherId => {
                if (otherId !== id && waActiveAudios[otherId].isPlaying) {
                    waActiveAudios[otherId].audio.pause();
                    waActiveAudios[otherId].isPlaying = false;
                    updateWaVoiceUi(otherId, waActiveAudios[otherId].audio.currentTime, waActiveAudios[otherId].audio.duration, false);
                }
            });

            if (item.isPlaying) {
                item.audio.pause();
                item.isPlaying = false;
                updateWaVoiceUi(id, item.audio.currentTime, item.audio.duration, false);
            } else {
                item.audio.playbackRate = item.speed;
                item.audio.play().then(() => {
                    item.isPlaying = true;
                    updateWaVoiceUi(id, item.audio.currentTime, item.audio.duration, true);
                }).catch(err => console.error(err));
            }
        }

        function updateWaVoiceUi(id, currentTime, duration, isPlaying) {
            const playSvg = document.getElementById('wa_play_' + id);
            const pauseSvg = document.getElementById('wa_pause_' + id);
            const timer = document.getElementById('wa_timer_' + id);
            const wave = document.getElementById('wa_wave_' + id);

            if (playSvg && pauseSvg) {
                if (isPlaying) {
                    playSvg.classList.add('hidden');
                    pauseSvg.classList.remove('hidden');
                } else {
                    playSvg.classList.remove('hidden');
                    pauseSvg.classList.add('hidden');
                }
            }

            if (timer) {
                const displaySecs = isPlaying ? currentTime : (duration && isFinite(duration) ? duration : currentTime);
                timer.textContent = formatWaAudioTime(displaySecs);
            }

            if (wave && duration && duration > 0) {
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

            if (Number.isFinite(item?.audio?.duration) && item.audio.duration > 0) {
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

        function createWaVoicePlayerHtml(audioSrc, fileName, id) {
            const barsHtml = WA_WAVEFORM_BARS.map(h => `<div class="wa-bar flex-shrink-0 transition-colors duration-150" style="width: 2.5px; height: ${h}px; border-radius: 9999px; background-color: #8696a0;"></div>`).join('');

            return `
                <div class="wa-voice-bubble mb-1.5 p-2 rounded-xl bg-black/25 border border-[#e9edef]/[0.08] select-none w-full max-w-[320px]" id="wa_player_${id}">
                    <div class="flex items-center gap-2.5">
                        <div class="relative w-9 h-9 rounded-full bg-[#2a3942] flex items-center justify-center flex-shrink-0 text-[#e9edef]">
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
                </div>
            `;
        }

        if (revealForm) {
            revealForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const btn = document.getElementById('viewBtn');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = `
                        <svg class="w-4 h-4 animate-spin text-white inline mr-2" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span>Opening Secret Message...</span>
                    `;
                }

                try {
                    const formData = new FormData(revealForm);
                    const res = await fetch(revealForm.action || window.location.href, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    if (res.ok) {
                        const data = await res.json();
                        if (data && data.success) {
                            displayDecryptedNoteInPlace(data);
                            return;
                        }
                    }
                    // Fallback to normal form submit if JSON failed or note already destroyed
                    revealForm.submit();
                } catch (err) {
                    revealForm.submit();
                }
            });
        }

        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        let currentDecryptedFile = null;
        let currentWarningGalleryItems = [];
        let currentWarningGalleryIndex = 0;
        window._warningGalleryItems = [];

        function renderWarningMediaGrid(mediaItems) {
            if (!mediaItems || mediaItems.length === 0) return '';
            const total = mediaItems.length;

            function renderCell(item, idx, extraClass = '', overlayHtml = '') {
                const isVid = item.is_video;
                return `
                    <div class="relative w-full h-full cursor-pointer overflow-hidden bg-black/40 group/cell ${extraClass}" onclick="openWarningGallery(${idx})">
                        ${isVid ? `
                            <video src="${item.url}" preload="metadata" playsinline class="w-full h-full object-cover pointer-events-none"></video>
                            <div class="absolute inset-0 bg-black/25 flex items-center justify-center pointer-events-none group-hover/cell:bg-black/40 transition-colors">
                                <div class="w-9 h-9 rounded-full bg-[#202c33] text-[#e9edef] flex items-center justify-center">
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

            if (total === 1) {
                const item = mediaItems[0];
                const isVid = item.is_video;
                return `
                    <div class="relative w-full max-h-80 overflow-hidden rounded-xl bg-black/40 flex items-center justify-center ${isVid ? '' : 'cursor-pointer'}" onclick="${isVid ? '' : 'openWarningGallery(0)'}">
                        ${isVid ? `
                            <video src="${item.url}" controls playsinline preload="metadata" class="w-full max-h-80 object-contain rounded-xl"></video>
                        ` : `
                            <img src="${item.url}" class="w-full max-h-80 object-contain rounded-xl select-none" />
                        `}
                        ${item.is_hd ? `
                            <span class="absolute top-2 left-2 px-1.5 py-0.5 rounded bg-black/75 border border-[#e9edef]/20 text-xs font-mono font-medium text-[#e9edef] select-none pointer-events-none z-10">
                                HD
                            </span>
                        ` : ''}
                    </div>
                `;
            }

            if (total === 2) {
                return `
                    <div class="relative w-full overflow-hidden rounded-xl">
                        <div class="grid grid-cols-2 gap-1 w-full overflow-hidden aspect-[4/3] sm:aspect-[16/10] bg-black/30" style="max-height: 280px;">
                            ${renderCell(mediaItems[0], 0)}
                            ${renderCell(mediaItems[1], 1)}
                        </div>
                    </div>
                `;
            }

            if (total === 3) {
                return `
                    <div class="relative w-full overflow-hidden rounded-xl">
                        <div class="grid grid-cols-2 grid-rows-2 gap-1 w-full overflow-hidden aspect-[4/3] sm:aspect-[16/10] bg-black/30" style="max-height: 300px;">
                            ${renderCell(mediaItems[0], 0, 'row-span-2 col-span-1')}
                            ${renderCell(mediaItems[1], 1, 'row-span-1 col-span-1')}
                            ${renderCell(mediaItems[2], 2, 'row-span-1 col-span-1')}
                        </div>
                    </div>
                `;
            }

            if (total === 4) {
                return `
                    <div class="relative w-full overflow-hidden rounded-xl">
                        <div class="grid grid-cols-2 grid-rows-2 gap-1 w-full overflow-hidden aspect-square sm:aspect-[4/3] bg-black/30" style="max-height: 300px;">
                            ${renderCell(mediaItems[0], 0)}
                            ${renderCell(mediaItems[1], 1)}
                            ${renderCell(mediaItems[2], 2)}
                            ${renderCell(mediaItems[3], 3)}
                        </div>
                    </div>
                `;
            }

            // 5+ items (WhatsApp album layout with +N count badge on 4th cell)
            const remainingCount = total - 3;
            const overlay = `
                <div class="absolute inset-0 bg-black/65 flex items-center justify-center text-[#e9edef] text-2xl font-medium tabular-nums select-none group-hover/cell:bg-black/75 transition-colors duration-150 z-10">
                    +${remainingCount}
                </div>
            `;

            return `
                <div class="relative w-full overflow-hidden rounded-xl">
                    <div class="grid grid-cols-2 grid-rows-2 gap-1 w-full overflow-hidden aspect-square sm:aspect-[4/3] bg-black/30" style="max-height: 300px;">
                        ${renderCell(mediaItems[0], 0)}
                        ${renderCell(mediaItems[1], 1)}
                        ${renderCell(mediaItems[2], 2)}
                        ${renderCell(mediaItems[3], 3, '', overlay)}
                    </div>
                </div>
            `;
        }

        function openWarningGallery(startIndex = 0) {
            if (!window._warningGalleryItems || window._warningGalleryItems.length === 0) return;
            currentWarningGalleryItems = window._warningGalleryItems;
            currentWarningGalleryIndex = Math.max(0, Math.min(startIndex, currentWarningGalleryItems.length - 1));
            renderWarningGalleryModal();
            const modal = document.getElementById('mediaViewerModal');
            if (modal) modal.classList.remove('hidden');
        }
        window.openWarningGallery = openWarningGallery;

        function renderWarningGalleryModal() {
            if (!currentWarningGalleryItems || currentWarningGalleryItems.length === 0) return;
            const item = currentWarningGalleryItems[currentWarningGalleryIndex];
            const isVid = item.is_video;
            const title = item.name || (isVid ? 'Video' : 'Photo');
            const subtitle = item.size ? `${(item.size / 1024).toFixed(1)} KB` : '';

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
                if (currentWarningGalleryItems.length > 1) {
                    counterEl.textContent = `${currentWarningGalleryIndex + 1} / ${currentWarningGalleryItems.length}`;
                    counterEl.classList.remove('hidden');
                } else {
                    counterEl.classList.add('hidden');
                }
            }

            if (prevBtn) {
                if (currentWarningGalleryItems.length > 1) {
                    prevBtn.classList.remove('hidden');
                } else {
                    prevBtn.classList.add('hidden');
                }
            }
            if (nextBtn) {
                if (currentWarningGalleryItems.length > 1) {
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

        function navigateWarningGallery(direction) {
            if (!currentWarningGalleryItems || currentWarningGalleryItems.length <= 1) return;
            currentWarningGalleryIndex = (currentWarningGalleryIndex + direction + currentWarningGalleryItems.length) % currentWarningGalleryItems.length;
            renderWarningGalleryModal();
        }
        window.navigateWarningGallery = navigateWarningGallery;

        function displayDecryptedNoteInPlace(data) {
            decryptedRawText = data.content || '';
            const attachments = (data.files && Array.isArray(data.files) && data.files.length > 0)
                ? data.files
                : (data.file ? [data.file] : []);
            if (data.download_expires_at) renderOnceMedia(attachments);
            const allFiles = data.download_expires_at ? [] : attachments;
            currentDecryptedFile = allFiles[0] || null;

            // Hide warning media card & caution note, show decrypted view
            const warningCard = document.getElementById('warningMediaCard');
            const cautionNote = document.getElementById('warningCautionNote');
            const bubble = document.getElementById('warningMsgBubble');
            const decryptedView = document.getElementById('decryptedViewContainer');
            const noteEl = document.getElementById('decryptedNoteContent');
            const textWrapper = document.getElementById('decryptedTextWrapper');
            const timeOnlyWrapper = document.getElementById('decryptedTimeOnlyWrapper');

            if (warningCard) warningCard.classList.add('hidden');
            if (cautionNote) cautionNote.classList.add('hidden');
            if (bubble) {
                bubble.classList.remove('min-w-[280px]', 'p-3', 'sm:p-3.5');
                bubble.classList.add('px-3', 'pt-2', 'pb-1.5', 'rounded-2xl', 'rounded-tl-none');
            }
            if (decryptedView) decryptedView.classList.remove('hidden');

            const hasText = decryptedRawText && decryptedRawText.trim().length > 0;
            const hasFiles = attachments.length > 0;

            // Render Markdown or plaintext
            if (noteEl) {
                if (typeof marked !== 'undefined' && typeof DOMPurify !== 'undefined') {
                    marked.use({
                        gfm: true,
                        breaks: true,
                        renderer: {
                            link(first, title, text) {
                                let href = first;
                                let linkText = text;
                                if (typeof first === 'object' && first !== null) {
                                    href = first.href;
                                    title = first.title;
                                    linkText = first.text;
                                }
                                let isInternal = false;
                                try {
                                    const u = new URL(href, window.location.origin);
                                    isInternal = (u.origin === window.location.origin);
                                } catch(e) {}
                                return isInternal
                                    ? `<a href="${href}">${linkText}</a>`
                                    : `<a href="${href}" target="_blank" rel="noopener noreferrer">${linkText}</a>`;
                            }
                        }
                    });
                    noteEl.innerHTML = DOMPurify.sanitize(marked.parse(escapeHtml(decryptedRawText)), {ALLOWED_TAGS: ['a','p','br','strong','em','del','pre','code','ul','ol','li','blockquote'], ALLOWED_ATTR: ['href','title']}).trim();
                } else {
                    const safe = escapeHtml(decryptedRawText);
                    noteEl.innerHTML = safe.replace(/(https?:\/\/[^\s<>"'&]+)/i, (match, url) => {
                        let isInternal = false;
                        try {
                            const u = new URL(url, window.location.origin);
                            isInternal = (u.origin === window.location.origin);
                        } catch(e) {}
                        return isInternal
                            ? `<a href="${url}">${url}</a>`
                            : `<a href="${url}" target="_blank" rel="noopener noreferrer">${url}</a>`;
                    }).replace(/\n/g, '<br>');
                }
            }

            if (hasText) {
                if (textWrapper) textWrapper.classList.remove('hidden');
                if (timeOnlyWrapper) timeOnlyWrapper.classList.add('hidden');
            } else if (hasFiles) {
                if (textWrapper) textWrapper.classList.add('hidden');
                if (timeOnlyWrapper) timeOnlyWrapper.classList.remove('hidden');
            } else {
                if (textWrapper) textWrapper.classList.remove('hidden');
                if (timeOnlyWrapper) timeOnlyWrapper.classList.add('hidden');
            }

            // Categorize attachments
            const mediaFiles = [];
            const audioFiles = [];
            const docFiles = [];

            allFiles.forEach((f, idx) => {
                const mime = f.mime || '';
                const name = f.name || '';
                const isDoc = !!f.is_document;
                const isAudio = !isDoc && (mime.startsWith('audio/') || /\.(webm|ogg|wav|mp3|m4a|aac)$/i.test(name));
                const isVideo = !isDoc && (mime.startsWith('video/') || /\.(mp4|mov|webm|mkv|avi)$/i.test(name));
                const isImage = !isDoc && (mime.startsWith('image/') || /\.(jpg|jpeg|png|webp|gif|bmp|svg)$/i.test(name));

                const item = {
                    index: idx,
                    name: name,
                    mime: mime,
                    size: f.size || 0,
                    data: f.data || '',
                    url: f.url || ((f.data && (f.data.startsWith('data:') || f.data.startsWith('blob:')))
                        ? f.data
                        : ('data:' + (mime || 'application/octet-stream') + ';base64,' + (f.data || ''))),
                    is_video: isVideo,
                    is_audio: isAudio,
                    is_document: isDoc || (!isImage && !isVideo && !isAudio),
                    is_hd: !!f.is_hd
                };

                if (isAudio) {
                    audioFiles.push(item);
                } else if (isImage || isVideo) {
                    mediaFiles.push(item);
                } else {
                    docFiles.push(item);
                }
            });

            // 1. Render WhatsApp Media Album Grid (Photos & Videos)
            window._warningGalleryItems = mediaFiles;
            const mediaAlbumContainer = document.getElementById('decryptedMediaAlbumContainer');
            if (mediaAlbumContainer) {
                if (mediaFiles.length > 0) {
                    mediaAlbumContainer.innerHTML = renderWarningMediaGrid(mediaFiles);
                    mediaAlbumContainer.classList.remove('hidden');
                } else {
                    mediaAlbumContainer.innerHTML = '';
                    mediaAlbumContainer.classList.add('hidden');
                }
            }

            // 2. Render WhatsApp Audio Voice Notes List
            const audioContainer = document.getElementById('decryptedAudioListContainer');
            if (audioContainer) {
                if (audioFiles.length > 0) {
                    audioContainer.innerHTML = audioFiles.map((a, i) => {
                        return createWaVoicePlayerHtml(a.url, a.name, 'warn_audio_' + i);
                    }).join('');
                    audioContainer.classList.remove('hidden');
                } else {
                    audioContainer.innerHTML = '';
                    audioContainer.classList.add('hidden');
                }
            }

            // 3. Render WhatsApp Documents List
            const docContainer = document.getElementById('decryptedDocListContainer');
            if (docContainer) {
                if (docFiles.length > 0) {
                    docContainer.innerHTML = docFiles.map((doc) => {
                        const ext = (doc.name.split('.').pop() || 'FILE').toUpperCase();
                        const isPdf = (doc.mime && doc.mime.includes('pdf')) || doc.name.toLowerCase().endsWith('.pdf');
                        let badgeBg = 'bg-[#00a884]/20 text-[#00a884] border-[#00a884]/30';
                        if (isPdf) badgeBg = 'bg-red-500/20 text-red-400 border-red-500/30';
                        else if (['DOC', 'DOCX'].includes(ext)) badgeBg = 'bg-blue-500/20 text-blue-400 border-blue-500/30';
                        const formattedSize = doc.size ? `${(doc.size / 1024).toFixed(1)} KB` : '';

                        return `
                            <div class="p-2.5 rounded-xl bg-black/25 border border-[#e9edef]/[0.08] flex items-center justify-between gap-3 text-xs hover:bg-black/35 transition-colors duration-150">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-9 h-9 rounded-lg flex items-center justify-center font-mono font-medium text-[10px] border flex-shrink-0 ${badgeBg}">
                                        ${escapeHtml(ext.substring(0, 4))}
                                    </div>
                                    <div class="min-w-0 text-left">
                                        <div class="text-[#e9edef] font-medium truncate max-w-[180px] sm:max-w-xs" title="${escapeHtml(doc.name)}">${escapeHtml(doc.name)}</div>
                                        <div class="text-[#8696a0] text-xs font-mono tabular-nums mt-0.5">${formattedSize}</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    <a href="${doc.url}" download="${escapeHtml(doc.name || 'document')}" class="h-8 px-2.5 rounded-lg bg-[#00a884]/15 hover:bg-[#00a884]/25 text-[#00a884] text-xs font-medium transition-colors duration-150 flex items-center gap-1.5" title="Download">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                        <span>Download</span>
                                    </a>
                                </div>
                            </div>
                        `;
                    }).join('');
                    docContainer.classList.remove('hidden');
                } else {
                    docContainer.innerHTML = '';
                    docContainer.classList.add('hidden');
                }
            }

            // Populate backward-compatible elements for automated tests
            if (allFiles.length > 0) {
                const f0 = allFiles[0];
                const dock = document.getElementById('decryptedFileDock');
                const nameEl = document.getElementById('decryptedFileName');
                const sizeEl = document.getElementById('decryptedFileSize');
                if (nameEl) nameEl.textContent = f0.name;
                if (sizeEl) sizeEl.textContent = `${(f0.size / 1024).toFixed(1)} KB • ${f0.mime}`;

                const mime = f0.mime || '';
                const name = f0.name || '';
                const isDoc = !!f0.is_document;
                const isAudio = !isDoc && (mime.startsWith('audio/') || /\.(webm|ogg|wav|mp3|m4a|aac)$/i.test(name));
                const isVideo = !isDoc && (mime.startsWith('video/') || /\.(mp4|mov|webm|mkv|avi)$/i.test(name));
                const isImage = !isDoc && (mime.startsWith('image/') || /\.(jpg|jpeg|png|webp|gif|bmp|svg)$/i.test(name));
                const f0Url = f0.url || ((f0.data && (f0.data.startsWith('data:') || f0.data.startsWith('blob:'))) ? f0.data : ('data:' + (mime || 'application/octet-stream') + ';base64,' + (f0.data || '')));

                if (isImage) {
                    const img = document.getElementById('decryptedImage');
                    if (img) img.src = f0Url;
                } else if (isVideo) {
                    const video = document.getElementById('decryptedVideo');
                    if (video) video.src = f0Url;
                } else if (isAudio) {
                    const audioWrapper = document.getElementById('decryptedAudioWrapper');
                    if (audioWrapper) audioWrapper.innerHTML = createWaVoicePlayerHtml(f0Url, name, 'warn_audio_legacy');
                } else {
                    const docName = document.getElementById('decryptedDocName');
                    const docSize = document.getElementById('decryptedDocSize');
                    const docDl = document.getElementById('decryptedDocDownload');
                    if (docName) docName.textContent = name;
                    if (docSize) docSize.textContent = `${(f0.size / 1024).toFixed(1)} KB`;
                    if (docDl) {
                        docDl.href = f0Url;
                        docDl.download = name || 'file';
                    }
                }
            }

            // Configure timer based on note expiry settings
            const hasServerExpiry = data.expires_at !== null && data.remaining_seconds !== null && data.remaining_seconds > 0;
            if (hasServerExpiry) {
                burnRemainingSeconds = Math.max(0, parseInt(data.remaining_seconds, 10));
                burnTotalSeconds = burnRemainingSeconds;
                const barLabel = document.getElementById('burnBarLabel');
                const barSub = document.getElementById('burnBarSubtitle');
                const dot = document.getElementById('burnPulseDot');
                const extendBtn = document.getElementById('burnExtendBtn');
                if (barLabel) barLabel.textContent = 'Expires in:';
                if (barSub) barSub.textContent = '• Auto-deletes from server';
                if (dot) {
                    dot.classList.remove('bg-[#ef4444]');
                    dot.classList.add('bg-[#00a884]');
                }
                if (extendBtn) extendBtn.classList.add('hidden');

                const headerStatus = document.getElementById('waHeaderStatus');
                if (headerStatus) {
                    headerStatus.innerHTML = `<span>Expires in <strong id="warningHeaderCountdown" class="text-[#00a884]">${formatCountdownTime(burnRemainingSeconds)}</strong></span><span class="text-[#8696a0]/60">•</span><span class="text-[#00a884] group-hover:underline font-medium">info</span>`;
                }

                // Show Reading Burn Countdown Bar & Start Timer ONLY if note has server expiry
                const burnBar = document.getElementById('burnCountdownBar');
                if (burnBar) {
                    burnBar.classList.remove('hidden');
                    startBurnCountdown();
                }
            } else {
                burnRemainingSeconds = 0;
                burnTotalSeconds = 0;
                const headerStatus = document.getElementById('waHeaderStatus');
                if (headerStatus) {
                    headerStatus.innerHTML = `<span class="text-red-400 font-medium">Deleted from server</span><span class="text-[#8696a0]/60">•</span><span class="text-[#00a884] group-hover:underline font-medium">info</span>`;
                }
                const burnBar = document.getElementById('burnCountdownBar');
                if (burnBar) {
                    burnBar.classList.add('hidden');
                }
            }

            if (data.download_expires_at) {
                hasDownloadWindow = true;
                startDownloadWindow(data.download_expires_at, document.getElementById('waHeaderStatus'));
            }

            // Show in-place action buttons
            const copyBtn = document.getElementById('inPlaceCopyBtn');
            const shieldBtn = document.getElementById('privacyShieldBtn');
            const shredBtn = document.getElementById('headerShredBtn');
            const protectedBadge = document.getElementById('waProtectedBadge');
            if (copyBtn && decryptedRawText.trim() !== '') copyBtn.classList.remove('hidden');
            if (shieldBtn) shieldBtn.classList.remove('hidden');
            if (shredBtn) shredBtn.classList.remove('hidden');
            if (protectedBadge) protectedBadge.classList.add('hidden');

            const encryptionLabel = document.getElementById('waEncryptionLabel');
            if (encryptionLabel) encryptionLabel.textContent = 'Decrypted by server';
        }

        // ==========================================
        // Live Reading Burn Countdown Timer
        // ==========================================
        let burnTotalSeconds = {{ (int) $initialSeconds }};
        let burnRemainingSeconds = {{ (int) $initialSeconds }};
        let burnInterval = null;

        function formatCountdownTime(totalSeconds) {
            totalSeconds = Math.max(0, Math.floor(totalSeconds));
            if (totalSeconds <= 0) return '0s';

            const days = Math.floor(totalSeconds / 86400);
            const hours = Math.floor((totalSeconds % 86400) / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;

            if (days > 0) {
                return `${days}d ${hours}h ${minutes}m ${seconds.toString().padStart(2, '0')}s`;
            }
            if (hours > 0) {
                return `${hours}h ${minutes.toString().padStart(2, '0')}m ${seconds.toString().padStart(2, '0')}s`;
            }
            if (minutes > 0) {
                return `${minutes}m ${seconds.toString().padStart(2, '0')}s`;
            }
            return `${seconds}s`;
        }

        function updateWarningTimerDisplay() {
            const timerText = document.getElementById('burnTimerText');
            const headerTimer = document.getElementById('warningHeaderCountdown');
            const progressBar = document.getElementById('burnProgressBar');
            const formatted = formatCountdownTime(burnRemainingSeconds);

            if (timerText) timerText.textContent = formatted;
            if (headerTimer) headerTimer.textContent = formatted;
            if (progressBar && burnTotalSeconds > 0) {
                const pct = Math.max(0, Math.min(100, (burnRemainingSeconds / burnTotalSeconds) * 100));
                progressBar.style.width = pct + '%';
            }
        }

        function startBurnCountdown() {
            if (burnInterval) clearInterval(burnInterval);
            if (burnRemainingSeconds <= 0) return;
            updateWarningTimerDisplay();

            burnInterval = setInterval(() => {
                burnRemainingSeconds--;
                if (burnRemainingSeconds <= 0) {
                    clearInterval(burnInterval);
                    const timerText = document.getElementById('burnTimerText');
                    const headerTimer = document.getElementById('warningHeaderCountdown');
                    const progressBar = document.getElementById('burnProgressBar');
                    if (timerText) timerText.textContent = '0s';
                    if (headerTimer) headerTimer.textContent = 'Expired';
                    if (progressBar) progressBar.style.width = '0%';
                    burnAndLeave();
                    return;
                }

                updateWarningTimerDisplay();
            }, 1000);
        }

        function extendBurnTimer(extraSeconds) {
            burnRemainingSeconds = Math.min(300, burnRemainingSeconds + extraSeconds);
            burnTotalSeconds = Math.max(burnTotalSeconds, burnRemainingSeconds);
            updateWarningTimerDisplay();
        }

        // Live header countdown if note has time expiry even before clicking reveal
        @if($hasTimeExpiry)
        document.addEventListener('DOMContentLoaded', () => {
            const headerTimer = document.getElementById('warningHeaderCountdown');
            if (headerTimer) {
                setInterval(() => {
                    const burnBar = document.getElementById('burnCountdownBar');
                    if (burnBar && burnBar.classList.contains('hidden')) {
                        burnRemainingSeconds = Math.max(0, burnRemainingSeconds - 1);
                        headerTimer.textContent = formatCountdownTime(burnRemainingSeconds);
                        if (burnRemainingSeconds <= 0) {
                            headerTimer.textContent = 'Expired';
                            window.location.reload();
                        }
                    }
                }, 1000);
            }
        });
        @endif

        async function burnAndLeave() {
            if (hasDownloadWindow) {
                try {
                    const response = await fetch(@js(route('notes.destroy', $token)), {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' }
                    });
                    if (!response.ok) throw new Error();
                } catch {
                    alert('Could not shred the files. Please try again.');
                    return;
                }
            }
            if (burnInterval) clearInterval(burnInterval);
            const card = document.getElementById('noteCard');
            const noteEl = document.getElementById('decryptedNoteContent');
            if (noteEl) noteEl.innerHTML = '<span class="text-red-400 italic font-mono">Message closed.</span>';
            card.classList.add('shredding');
            setTimeout(() => {
                window.location.href = "{{ route('notes.create') }}";
            }, 950);
        }

        function copyDecryptedNote() {
            if (!decryptedRawText) return;
            const textEl = document.getElementById('inPlaceCopyText');

            const showSuccess = () => {
                if (textEl) textEl.textContent = 'Copied!';
                setTimeout(() => {
                    if (textEl) textEl.textContent = 'Copy';
                }, 2000);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(decryptedRawText).then(showSuccess).catch(() => {
                    fallbackCopy(decryptedRawText, showSuccess);
                });
            } else {
                fallbackCopy(decryptedRawText, showSuccess);
            }
        }

        function fallbackCopy(text, cb) {
            const ta = document.createElement("textarea");
            ta.value = text;
            ta.style.position = "fixed";
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            if (cb) cb();
        }

        // ==========================================
        // Privacy Shield / Anti-Snooping Screen
        // ==========================================
        let isPrivacyShieldActive = false;
        function togglePrivacyShield(force) {
            const overlay = document.getElementById('privacyShieldOverlay');
            const btn = document.getElementById('privacyShieldBtn');
            if (!overlay) return;

            isPrivacyShieldActive = force !== undefined ? force : !isPrivacyShieldActive;

            if (isPrivacyShieldActive) {
                overlay.classList.remove('hidden');
                if (btn) btn.classList.add('text-[#00a884]', 'bg-white/10');
            } else {
                overlay.classList.add('hidden');
                if (btn) btn.classList.remove('text-[#00a884]', 'bg-white/10');
            }
        }

        function deactivatePrivacyShield() {
            togglePrivacyShield(false);
        }

        // Auto Privacy Shield on tab change (visibilitychange)
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                togglePrivacyShield(true);
            }
        });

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

        function openDecryptedMediaModal() {
            if (window._warningGalleryItems && window._warningGalleryItems.length > 0) {
                openWarningGallery(0);
                return;
            }
            if (!currentDecryptedFile) return;
            const f = currentDecryptedFile;
            const isImage = f.mime && f.mime.startsWith('image/');
            const title = f.name || (isImage ? 'Image' : 'Attachment');
            const subtitle = `${(f.size / 1024).toFixed(1)} KB`;
            const downloadUrl = (f.data && (f.data.startsWith('data:') || f.data.startsWith('blob:'))) ? f.data : (`data:${f.mime};base64,${f.data}`);
            const contentHtml = isImage
                ? `<img src="${downloadUrl}" class="max-h-[85vh] max-w-full rounded-lg shadow-2xl object-contain" />`
                : `<div class="p-8 bg-[#202c33] rounded-2xl border border-white/10 flex flex-col items-center gap-4 text-center"><div class="text-white font-semibold text-base mb-1">${escapeHtml(f.name || 'Attachment')}</div><div class="text-[#8696a0] text-xs">${subtitle}</div></div>`;
            openMediaModal(title, subtitle, downloadUrl, contentHtml);
        }

        function openMediaModal(title, subtitle, downloadUrl, contentHtml) {
            const modalTitle = document.getElementById('mediaModalTitle');
            const modalSubtitle = document.getElementById('mediaModalSubtitle');
            const modalDownload = document.getElementById('mediaModalDownloadBtn');
            const modalContent = document.getElementById('mediaModalContent');
            const counterEl = document.getElementById('mediaModalCounter');
            const prevBtn = document.getElementById('mediaModalPrevBtn');
            const nextBtn = document.getElementById('mediaModalNextBtn');
            const modal = document.getElementById('mediaViewerModal');

            if (modalTitle) modalTitle.textContent = title || 'Attachment';
            if (modalSubtitle) modalSubtitle.textContent = subtitle || '';
            if (modalDownload) {
                modalDownload.href = downloadUrl || '#';
                modalDownload.download = title || 'attachment';
            }
            if (counterEl) counterEl.classList.add('hidden');
            if (prevBtn) prevBtn.classList.add('hidden');
            if (nextBtn) nextBtn.classList.add('hidden');
            if (modalContent) modalContent.innerHTML = contentHtml || '';
            if (modal) modal.classList.remove('hidden');
        }

        function closeMediaModal() {
            const modal = document.getElementById('mediaViewerModal');
            if (modal) modal.classList.add('hidden');
            const content = document.getElementById('mediaModalContent');
            if (content) content.innerHTML = '';
        }

        // WhatsApp Warning Bubble Dropdown Menu Toggle & Click-and-Hold
        let warningHoldTimer = null;
        let isHoldingWarningBubble = false;

        function toggleWarningMenu(e) {
            if (e) {
                e.stopPropagation();
                e.preventDefault();
            }
            const menu = document.getElementById('warningContextMenu');
            if (!menu) return;
            if (menu.classList.contains('hidden')) {
                openWarningMenu();
            } else {
                closeWarningMenu();
            }
        }

        function openWarningMenu() {
            const menu = document.getElementById('warningContextMenu');
            if (menu) menu.classList.remove('hidden');
        }

        function closeWarningMenu() {
            const menu = document.getElementById('warningContextMenu');
            if (menu) menu.classList.add('hidden');
        }

        function setupWarningBubbleHoldAndMenu() {
            const bubble = document.getElementById('warningMsgBubble');
            if (!bubble) return;

            // Right-click / context menu on desktop
            bubble.addEventListener('contextmenu', function(e) {
                e.preventDefault();
                openWarningMenu();
            });

            // Touch & Pointer Long Press (Click & Hold)
            const startHold = (e) => {
                if (e.target.closest('#viewBtn') || e.target.closest('#warningMenuBtn') || e.target.closest('#warningContextMenu') || e.target.closest('#inPlaceCopyBtn')) {
                    return;
                }
                isHoldingWarningBubble = true;
                warningHoldTimer = setTimeout(() => {
                    if (isHoldingWarningBubble) {
                        openWarningMenu();
                        if (navigator.vibrate) navigator.vibrate(35);
                    }
                }, 450);
            };

            const cancelHold = () => {
                isHoldingWarningBubble = false;
                if (warningHoldTimer) {
                    clearTimeout(warningHoldTimer);
                    warningHoldTimer = null;
                }
            };

            bubble.addEventListener('pointerdown', startHold);
            bubble.addEventListener('pointerup', cancelHold);
            bubble.addEventListener('pointerleave', cancelHold);
            bubble.addEventListener('pointercancel', cancelHold);

            // Close menu when clicking outside
            document.addEventListener('click', function(e) {
                const menu = document.getElementById('warningContextMenu');
                const btn = document.getElementById('warningMenuBtn');
                if (menu && !menu.classList.contains('hidden')) {
                    if (!menu.contains(e.target) && (!btn || !btn.contains(e.target))) {
                        closeWarningMenu();
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', setupWarningBubbleHoldAndMenu);

        // Close on Escape & Arrow keys navigation for gallery
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMediaModal();
                closeWarningMenu();
                toggleWaInfo(false);
            } else if (e.key === 'ArrowLeft') {
                const modal = document.getElementById('mediaViewerModal');
                if (modal && !modal.classList.contains('hidden')) {
                    navigateWarningGallery(-1);
                }
            } else if (e.key === 'ArrowRight') {
                const modal = document.getElementById('mediaViewerModal');
                if (modal && !modal.classList.contains('hidden')) {
                    navigateWarningGallery(1);
                }
            }
        });
    </script>

    <!-- Media Lightbox / Attachment Viewer Modal -->
    <div id="mediaViewerModal" class="hidden fixed inset-0 z-50 bg-[#0b141a]/95 backdrop-blur-md flex flex-col select-none">
        <div class="bg-[#202c33] px-4 py-3 flex items-center justify-between border-b border-white/10 z-10 flex-shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-8 h-8 rounded-full bg-[#00a884]/20 text-[#00a884] flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div class="min-w-0 text-left">
                    <div class="flex items-center gap-2">
                        <h3 id="mediaModalTitle" class="text-sm font-semibold text-[#e9edef] truncate">Attachment</h3>
                        <span id="mediaModalCounter" class="hidden text-[11px] font-mono font-medium text-[#8696a0] px-2 py-0.5 rounded-full bg-white/5 border border-white/5 select-none">1 / 5</span>
                    </div>
                    <p id="mediaModalSubtitle" class="text-xs text-[#8696a0] truncate">View attachment</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a id="mediaModalDownloadBtn" href="#" download="attachment" class="p-2 rounded-full text-[#8696a0] hover:text-white hover:bg-white/10 transition-colors" title="Download">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                </a>
                <button type="button" onclick="closeMediaModal()" class="p-2 rounded-full text-[#8696a0] hover:text-white hover:bg-white/10 transition-colors cursor-pointer" title="Close (Esc)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
        <div class="flex-1 flex items-center justify-center p-4 sm:p-8 overflow-auto relative">
            <!-- Left Arrow Button -->
            <button type="button" id="mediaModalPrevBtn" onclick="navigateWarningGallery(-1)" class="hidden absolute left-2 sm:left-4 z-20 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/60 hover:bg-black/90 text-white flex items-center justify-center backdrop-blur-sm border border-white/10 shadow-2xl transition-all cursor-pointer select-none active:scale-95" title="Previous (Left Arrow)">
                <svg class="w-6 h-6 -translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </button>

            <div id="mediaModalContent" class="max-w-4xl max-h-full flex items-center justify-center"></div>

            <!-- Right Arrow Button -->
            <button type="button" id="mediaModalNextBtn" onclick="navigateWarningGallery(1)" class="hidden absolute right-2 sm:right-4 z-20 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/60 hover:bg-black/90 text-white flex items-center justify-center backdrop-blur-sm border border-white/10 shadow-2xl transition-all cursor-pointer select-none active:scale-95" title="Next (Right Arrow)">
                <svg class="w-6 h-6 translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>
    <!-- PWA Service Worker & Install Handler -->
    <script src="/pwa.js?v=3"></script>
</body>
</html>
