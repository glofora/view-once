<!DOCTYPE html>
<html lang="en" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="no-referrer">

    <!-- Primary SEO & Social Link Preview -->
    <title>🔒 You have a password-protected message</title>
    <meta name="description" content="Click here to enter password and read your private message before it disappears.">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="bingbot" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="theme-color" content="#111b21">

    <!-- Open Graph (Curiosity-driven preview without image or branding) -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="🔒 You have a password-protected message">
    <meta property="og:description" content="Click here to enter password and read your private message before it disappears.">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="🔒 You have a password-protected message">
    <meta name="twitter:description" content="Click here to enter password and read your private message before it disappears.">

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

    @php
        $hasTimeExpiry = isset($note) && $note->expires_at !== null;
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
                <span class="text-xs text-[#0b141a]/80 block">Locked secret chat</span>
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
    <main class="relative z-10 flex-1 flex items-start justify-center px-2 sm:px-4 py-2 sm:py-3 w-full max-w-xl mx-auto">
        <div class="wa-window w-full rounded-2xl overflow-hidden flex flex-col relative">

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
                        <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-[#00a884] border-2 border-[#202c33] rounded-full"></span>
                    </div>
                    <div class="min-w-0 text-left">
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm sm:text-base font-medium text-[#e9edef] leading-tight truncate">{{ !empty($senderName) ? $senderName : 'Secret Recipient' }}</h2>
                            <span class="px-1.5 py-0.5 rounded text-xs bg-[#ffd279]/10 text-[#ffd279] border border-[#ffd279]/25 font-medium hidden sm:inline-block">Locked</span>
                        </div>
                        <p class="text-xs text-[#8696a0] flex items-center gap-1.5 mt-0.5 truncate">
                            @if($hasTimeExpiry)
                                <span>Expires in <strong id="passwordHeaderCountdown" class="text-[#00a884] font-medium tabular-nums">{{ $formattedInitialTime }}</strong></span>
                            @else
                                <span>online • Server-Encrypted</span>
                            @endif
                            <span class="text-[#8696a0]/50">•</span>
                            <span class="text-[#00a884] group-hover:underline font-medium">Info</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-1 flex-shrink-0">
                    <button type="button" id="waInfoBtn" onclick="toggleWaInfo()" class="w-9 h-9 rounded-lg hover:bg-[#2a3942] hover:text-[#e9edef] text-[#aebac1] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="Message info">
                        <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="5" r="1.75"/>
                            <circle cx="12" cy="12" r="1.75"/>
                            <circle cx="12" cy="19" r="1.75"/>
                        </svg>
                    </button>
                </div>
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
                                Security and cryptography
                            </div>

                            <div class="px-4 py-3 hover:bg-[#182229] transition-colors duration-150">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-[#202c33] text-[#ffd279] flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-medium text-[#e9edef]">Password derived key</span>
                                            <span class="text-xs text-[#ffd279] font-mono tabular-nums">100,000 iter</span>
                                        </div>
                                        <p class="text-xs text-[#8696a0] mt-1 leading-relaxed">
                                            The password derives an encryption key via PBKDF2-SHA256. Three failed attempts destroy the note.
                                        </p>
                                    </div>
                                </div>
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
                                            <span class="text-xs text-[#00a884] font-medium">Auto-destruct</span>
                                        </div>
                                        <p class="text-xs text-[#8696a0] mt-1 leading-relaxed">
                                            The link closes on unlock. Download any attachments within 10 minutes.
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
                                            <span class="text-xs text-[#00a884] font-medium">No account required</span>
                                        </div>
                                        <p class="text-xs text-[#8696a0] mt-1 leading-relaxed">
                                            The server checks your password before opening this note.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-[#111b21] p-4 space-y-2">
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

            <!-- Chat Canvas Area -->
            <div class="wa-chat-canvas p-4 sm:p-6 flex flex-col gap-4">

                <!-- E2EE Notice -->
                <div class="mx-auto max-w-md w-full bg-[#182229] border border-[#ffd279]/20 rounded-xl px-4 py-2.5 text-center">
                    <div class="flex items-center justify-center gap-1.5 text-[#ffd279] text-xs font-medium mb-1">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                        </svg>
                        <span>Protected by password</span>
                    </div>
                    <p class="text-xs text-[#8696a0] leading-relaxed">
                        The sender set a password for this note. Enter it below to decrypt and read the message.
                    </p>
                </div>

                <!-- Password Form Card -->
                <div class="bg-[#111b21] border border-[#e9edef]/[0.08] rounded-xl p-5 sm:p-6 flex flex-col gap-4">
                    @if($errors->has('password'))
                        <div class="p-3 rounded-lg bg-[#e5484d]/10 border border-[#e5484d]/25 text-[#e5484d] text-xs flex items-start gap-2.5">
                            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                            </svg>
                            <div>
                                <span class="font-medium block">Incorrect password</span>
                                <span class="text-xs text-[#f87171]/80">{{ $errors->first('password') }}</span>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('notes.reveal', $token) }}" class="flex flex-col gap-4">
                        @csrf
                        <div>
                            <label for="password" class="block text-xs font-medium text-[#aebac1] mb-2">
                                Chat password
                            </label>
                            <div class="relative">
                                <input type="password" name="password" id="password"
                                       autofocus required
                                       placeholder="Enter password"
                                       class="wa-input w-full rounded-lg h-11 pl-4 pr-11 text-sm placeholder-[#8696a0]">
                                <button type="button" onclick="togglePwd()"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-[#8696a0] hover:text-[#e9edef] p-1 transition-colors duration-150 cursor-pointer"
                                        title="Show or hide password">
                                    <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5 p-3 rounded-lg bg-[#182229] border border-[#e9edef]/[0.06]">
                            <svg class="w-4 h-4 text-[#00a884] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                            </svg>
                            <div class="text-xs text-[#8696a0] leading-relaxed">
                                <p class="text-[#e9edef] font-medium">Permanent deletion upon opening</p>
                                <p class="mt-0.5">Once unlocked with the right key, the note is purged from the server.</p>
                            </div>
                        </div>

                        <button type="submit" id="unlockBtn"
                                class="wa-btn w-full h-11 rounded-lg font-medium text-sm flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5V6.75a4.5 4.5 0 1 1 9 0v3.75M3.75 21.75h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H3.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                            </svg>
                            <span>Unlock and read note</span>
                        </button>
                    </form>
                </div>

                <div class="text-center pt-1">
                    <a href="{{ route('notes.create') }}" class="text-xs text-[#00a884] hover:underline font-medium inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        <span>Send your own secret note</span>
                    </a>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="bg-[#202c33] px-4 py-2.5 border-t border-[#e9edef]/[0.08] flex items-center justify-between text-xs text-[#8696a0]">
                <span>View Once • PBKDF2-SHA256</span>
                <span>Brute-force protected</span>
            </div>
        </div>
    </main>

    <script>
        function togglePwd() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
            }
        }

        document.querySelector('form').addEventListener('submit', function() {
            const btn = document.getElementById('unlockBtn');
            btn.disabled = true;
            btn.innerHTML = `
                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Deriving Key & Unlocking...</span>
            `;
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

        // Close on Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                toggleWaInfo(false);
            }
        });

        @if($hasTimeExpiry)
        let pwdRemainingSeconds = {{ (int) $initialSeconds }};
        function formatCountdownTime(totalSeconds) {
            totalSeconds = Math.max(0, Math.floor(totalSeconds));
            if (totalSeconds <= 0) return '0s';
            const days = Math.floor(totalSeconds / 86400);
            const hours = Math.floor((totalSeconds % 86400) / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;
            if (days > 0) return `${days}d ${hours}h ${minutes}m ${seconds.toString().padStart(2, '0')}s`;
            if (hours > 0) return `${hours}h ${minutes.toString().padStart(2, '0')}m ${seconds.toString().padStart(2, '0')}s`;
            if (minutes > 0) return `${minutes}m ${seconds.toString().padStart(2, '0')}s`;
            return `${seconds}s`;
        }
        document.addEventListener('DOMContentLoaded', () => {
            const headerTimer = document.getElementById('passwordHeaderCountdown');
            if (headerTimer) {
                setInterval(() => {
                    pwdRemainingSeconds = Math.max(0, pwdRemainingSeconds - 1);
                    headerTimer.textContent = formatCountdownTime(pwdRemainingSeconds);
                    if (pwdRemainingSeconds <= 0) {
                        headerTimer.textContent = 'Expired';
                        window.location.reload();
                    }
                }, 1000);
            }
        });
        @endif
    </script>
    <!-- PWA Service Worker & Install Handler -->
    <script src="/pwa.js?v=3"></script>
</body>
</html>
