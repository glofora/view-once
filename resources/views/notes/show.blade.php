<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="referrer" content="no-referrer">

    <!-- Primary SEO -->
    <title>View Once — Secure Chat</title>
    <meta name="description" content="server-side encrypted ephemeral chat. Decrypted messages exist only in browser memory and permanently disappear after viewing.">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="bingbot" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="theme-color" content="#111b21">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- Favicons & PWA -->
    <link rel="manifest" href="/manifest.json">
    <meta name="apple-mobile-web-app-title" content="View Once">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <link rel="stylesheet" href="/build/community.css">
    <script src="/build/purify.min.js"></script>
    <script src="/build/marked.umd.js"></script>
    <script src="/build/heic2any.min.js"></script>
    @include('partials.wa-theme')

    <style>
        html, body {
            height: 100%;
            height: 100dvh;
            max-height: 100dvh;
            width: 100%;
            overflow: hidden;
            position: fixed;
            inset: 0;
            margin: 0;
            padding: 0;
            overscroll-behavior: none;
            touch-action: manipulation;
        }

        .btn-send-morph {
            transition: transform 150ms var(--wa-ease), background-color 150ms var(--wa-ease), opacity 150ms var(--wa-ease);
        }

        .msg-bubble-wrapper:hover .msg-chevron,
        .msg-bubble-wrapper:focus-within .msg-chevron,
        .msg-bubble-wrapper:hover .msg-react-btn,
        .msg-bubble-wrapper:focus-within .msg-react-btn {
            opacity: 1;
            pointer-events: auto;
        }

        .reaction-bar-anim {
            animation: reactionPop 160ms var(--wa-ease);
        }
        @keyframes reactionPop {
            from { transform: scale(0.92) translateY(4px); opacity: 0; }
            to { transform: scale(1) translateY(0); opacity: 1; }
        }

        @media print {
            body, html { display: none !important; }
        }
    </style>
</head>
<body class="selection:bg-[#00a884] selection:text-[#0b141a]">

    @include('partials.pwa-splash')

    <!-- WhatsApp Desktop Top Green Accent Bar -->
    <div class="wa-top-bar hidden md:block"></div>

    @php
        $isDestroyed = $isDestroyed ?? (!isset($note) || !$note->exists || $note->destroy_on_read);
        $hasTimeExpiry = isset($note) && $note->exists && $note->expires_at !== null && !$note->destroy_on_read;
        $initialSeconds = $hasTimeExpiry ? max(0, now()->diffInSeconds($note->expires_at, false)) : 0;
        $formattedInitialTime = (function($totalSeconds) {
            $totalSeconds = max(0, (int)$totalSeconds);
            if ($totalSeconds <= 0) return '0s';
            $days = (int) floor($totalSeconds / 86400);
            $hours = (int) floor(($totalSeconds % 86400) / 3600);
            $minutes = (int) floor(($totalSeconds % 3600) / 60);
            $seconds = $totalSeconds % 60;
            if ($days > 0) return "{$days}d {$hours}h {$minutes}m {$seconds}s";
            if ($hours > 0) return "{$hours}h {$minutes}m {$seconds}s";
            if ($minutes > 0) return "{$minutes}m {$seconds}s";
            return "{$seconds}s";
        })($initialSeconds);
    @endphp

    <!-- Root App Shell: 100dvh Zero-Scroll Native Layout -->
    <div id="chat-app-root" class="fixed inset-0 h-[100dvh] max-h-[100dvh] w-full overflow-hidden flex flex-col z-10 md:p-3 lg:p-4 md:items-center md:justify-center">

        <!-- WhatsApp Web Window Container -->
        <div id="noteCard" class="w-full h-full md:max-w-3xl md:h-[calc(100dvh-28px)] md:rounded-2xl bg-[#111b21] md:border md:border-[#e9edef]/[0.08] md:shadow-2xl flex flex-col overflow-hidden relative">

            <!-- Privacy Shield Overlay -->
            <div id="privacyShieldOverlay" onclick="togglePrivacyShield(false)" class="hidden fixed inset-0 bg-[#0b141a]/95 z-50 flex flex-col items-center justify-center text-center p-6 cursor-pointer select-none transition-opacity duration-150">
                <div class="w-14 h-14 rounded-full bg-[#202c33] border border-[#e9edef]/[0.08] flex items-center justify-center text-[#00a884] mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                </div>
                <h3 class="text-base font-medium text-[#e9edef]">Privacy shield active</h3>
                <p class="text-xs text-[#8696a0] max-w-xs mt-1.5 mb-5 leading-relaxed">Chat is blurred to prevent shoulder surfing. Click anywhere to resume.</p>
                <button type="button" onclick="togglePrivacyShield(false)" class="wa-btn h-10 px-5 rounded-lg text-xs font-medium cursor-pointer">Disable privacy shield</button>
            </div>

            <!-- Drag & Drop File Upload Overlay -->
            <div id="dragDropOverlay" class="hidden absolute inset-0 bg-[#111b21]/95 border-2 border-dashed border-[#00a884] z-45 flex flex-col items-center justify-center text-center p-6 pointer-events-none">
                <div class="w-14 h-14 rounded-full bg-[#00a884]/15 text-[#00a884] flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/></svg>
                </div>
                <p class="text-sm font-medium text-[#e9edef]">Drop file to attach</p>
                <p class="text-xs text-[#8696a0] mt-1">Images and voice notes up to 16 MB</p>
            </div>

            <!-- 1. Header Component -->
            <header class="bg-[#202c33] px-4 py-3 flex items-center justify-between border-b border-[#e9edef]/[0.08] select-none z-20 flex-shrink-0">
                <div class="flex items-center gap-3 min-w-0 cursor-pointer group" onclick="toggleWaInfo()" title="View chat info">
                    <div class="relative flex-shrink-0">
                        <div id="chatHeaderAvatarContainer" class="w-10 h-10 rounded-full bg-[#005c4b] border border-[#e9edef]/[0.08] text-[#e9edef] flex items-center justify-center font-medium text-base">
                            @if(!empty($senderName))
                                <span id="chatHeaderAvatarInitial"><span>{{ strtoupper(mb_substr($senderName, 0, 1)) }}</span></span>
                            @else
                                <span id="chatHeaderAvatarInitial">
                                    <svg class="w-4 h-4 text-[#e9edef]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                                    </svg>
                                </span>
                            @endif
                        </div>
                        <span id="waAvatarStatusDot" class="absolute bottom-0 right-0 w-2.5 h-2.5 {{ $isDestroyed ? 'bg-[#e5484d]' : 'bg-[#00a884]' }} border-2 border-[#202c33] rounded-full"></span>
                    </div>
                    <div class="min-w-0 text-left">
                        <div class="flex items-center gap-1.5 leading-tight">
                            <h1 id="chatHeaderContactName" class="text-sm sm:text-base font-medium text-[#e9edef] truncate">{{ !empty($senderName) ? $senderName : 'Secret Sender' }}</h1>
                        </div>
                        <p class="text-xs text-[#8696a0] flex items-center gap-1.5 mt-0.5 truncate leading-none">
                            <span id="chatHeaderStatusNormal" class="flex items-center gap-1.5">
                                @if($isDestroyed)
                                    <span class="text-[#e5484d] font-medium">{{ !empty($downloadExpires) ? 'Downloads available' : 'Deleted from server' }}</span>
                                @elseif($hasTimeExpiry)
                                    <span>Expires in <strong id="countdownTimer" class="text-[#00a884] font-medium tabular-nums">{{ $formattedInitialTime }}</strong></span>
                                @else
                                    <span class="text-[#00a884] font-medium">online</span>
                                @endif
                                <span class="text-[#8696a0]/50">•</span>
                                <span class="text-[#00a884] group-hover:underline">Info</span>
                            </span>
                            <span id="chatHeaderStatusTyping" class="hidden text-[#00a884] font-medium flex items-center gap-1">
                                <span>typing...</span>
                            </span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-1 flex-shrink-0 text-[#aebac1]">
                    <button type="button" onclick="toggleSearch()" class="w-9 h-9 rounded-lg hover:bg-[#2a3942] hover:text-[#e9edef] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="Search messages">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                        </svg>
                    </button>

                    <div class="relative">
                        <button type="button" id="menuToggleBtn" onclick="toggleDropdownMenu(event)" class="w-9 h-9 rounded-lg hover:bg-[#2a3942] hover:text-[#e9edef] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="Menu">
                            <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="5" r="1.75"/>
                                <circle cx="12" cy="12" r="1.75"/>
                                <circle cx="12" cy="19" r="1.75"/>
                            </svg>
                        </button>

                        <div id="headerDropdownMenu" class="hidden absolute right-0 top-11 w-56 bg-[#233138] border border-[#e9edef]/[0.1] rounded-xl shadow-2xl py-1 z-50 text-xs text-[#d1d7db] select-none">
                            <button type="button" onclick="openNicknameModal(); closeDropdownMenu();" class="w-full text-left px-4 py-2 hover:bg-[#182229] flex items-center gap-3 transition-colors duration-150 cursor-pointer">
                                <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                                <span>Change my nickname</span>
                            </button>
                            <button type="button" onclick="toggleSearch(true); closeDropdownMenu();" class="w-full text-left px-4 py-2 hover:bg-[#182229] flex items-center gap-3 transition-colors duration-150 cursor-pointer">
                                <svg class="w-4 h-4 text-[#8696a0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                                <span>Search messages</span>
                            </button>
                            <button type="button" onclick="togglePrivacyShield(); closeDropdownMenu();" class="w-full text-left px-4 py-2 hover:bg-[#182229] flex items-center gap-3 transition-colors duration-150 cursor-pointer">
                                <svg class="w-4 h-4 text-[#8696a0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                <span id="shieldMenuLabel">Privacy shield</span>
                            </button>
                            <button type="button" onclick="toggleSound(); closeDropdownMenu();" class="w-full text-left px-4 py-2 hover:bg-[#182229] flex items-center gap-3 transition-colors duration-150 cursor-pointer">
                                <svg class="w-4 h-4 text-[#8696a0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 0 1 0 12.728M16.463 8.288a5.25 5.25 0 0 1 0 7.424M6.75 8.25l4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z"/></svg>
                                <span id="soundMenuLabel">Sound alerts: On</span>
                            </button>
                            <button type="button" onclick="toggleWaInfo(); closeDropdownMenu();" class="w-full text-left px-4 py-2 hover:bg-[#182229] flex items-center gap-3 transition-colors duration-150 cursor-pointer">
                                <svg class="w-4 h-4 text-[#8696a0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/></svg>
                                <span>Note info</span>
                            </button>
                            <button type="button" onclick="copyNote(); closeDropdownMenu();" class="w-full text-left px-4 py-2 hover:bg-[#182229] flex items-center gap-3 transition-colors duration-150 cursor-pointer">
                                <svg class="w-4 h-4 text-[#8696a0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75"/></svg>
                                <span>Copy message</span>
                            </button>
                            <a href="{{ route('notes.create') }}" class="w-full text-left px-4 py-2 hover:bg-[#182229] flex items-center gap-3 transition-colors duration-150">
                                <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                <span>Create new note</span>
                            </a>
                            <div class="h-px bg-[#e9edef]/[0.08] my-1"></div>
                            @if(!empty($isDestroyed) || (isset($participantId) && $participantId === $creatorId))
                            <button type="button" onclick="openBurnModal(); closeDropdownMenu();" class="w-full text-left px-4 py-2 hover:bg-[#e5484d]/10 text-[#e5484d] flex items-center gap-3 transition-colors duration-150 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                <span class="font-medium">Burn chat now</span>
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </header>

            <!-- Search Overlay Bar -->
            <div id="inChatSearchBar" class="hidden bg-[#202c33] px-4 py-2 border-b border-[#e9edef]/[0.08] items-center gap-2 select-none z-20" style="display: none;">
                <svg class="w-4 h-4 text-[#8696a0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                </svg>
                <input type="text" id="chatSearchInput" oninput="filterChatMessages()" onkeydown="handleSearchKeyDown(event)" placeholder="Search" class="flex-1 bg-transparent text-sm text-[#e9edef] placeholder-[#8696a0] focus:outline-none">
                <span id="searchResultCount" class="text-xs text-[#8696a0] font-mono tabular-nums whitespace-nowrap"></span>
                <button type="button" onclick="jumpSearchMatch(-1)" class="w-7 h-7 rounded flex items-center justify-center text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] cursor-pointer" title="Previous match">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5"/></svg>
                </button>
                <button type="button" onclick="jumpSearchMatch(1)" class="w-7 h-7 rounded flex items-center justify-center text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] cursor-pointer" title="Next match">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                </button>
                <button type="button" onclick="toggleSearch(false)" class="w-7 h-7 rounded flex items-center justify-center text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] cursor-pointer" title="Close search">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- 2. Chat Canvas -->
            <div id="chat-messages-container" class="wa-chat-canvas flex-1 overflow-y-auto overscroll-contain px-4 sm:px-5 py-4 space-y-3 relative select-text">

                <div class="flex justify-center select-none my-1">
                    <span class="px-3 py-1 rounded-md bg-[#182229] text-[#8696a0] text-xs font-medium border border-[#e9edef]/[0.06]">
                        Today
                    </span>
                </div>

                <div class="flex justify-center select-none mb-3">
                    <div class="max-w-md bg-[#182229] border border-[#ffd279]/20 text-[#ffd279] rounded-xl px-4 py-2 text-center flex items-center justify-center gap-2 text-xs leading-snug">
                        <svg class="w-3.5 h-3.5 text-[#ffd279] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                        </svg>
                        <span>Messages are server-side encrypted. The server can read messages.</span>
                    </div>
                </div>

                <!-- Dynamic Chat Messages List -->
                <div id="chatMessagesList" class="space-y-2.5">
                    @if(!empty($content) || isset($file) || (isset($files) && count($files) > 0))
                    @php
                        $allFiles = isset($files) && is_array($files) && count($files) > 0 ? $files : (isset($file) && $file ? [$file] : []);
                        $mediaFiles = [];
                        $docFiles = [];
                        $audioFiles = [];

                        foreach ($allFiles as $fItem) {
                            if (!empty($downloadExpires)) continue;
                            $isDocItem = !empty($fItem['is_document']);
                            $isAudioItem = !$isDocItem && (str_starts_with($fItem['mime'] ?? '', 'audio/') ||
                                           str_ends_with($fItem['name'] ?? '', '.webm') ||
                                           str_ends_with($fItem['name'] ?? '', '.ogg') ||
                                           str_ends_with($fItem['name'] ?? '', '.wav') ||
                                           str_ends_with($fItem['name'] ?? '', '.mp3') ||
                                           str_ends_with($fItem['name'] ?? '', '.m4a'));
                            $isVideoItem = !$isDocItem && (str_starts_with($fItem['mime'] ?? '', 'video/') ||
                                           str_ends_with($fItem['name'] ?? '', '.mp4') ||
                                           str_ends_with($fItem['name'] ?? '', '.mov') ||
                                           str_ends_with($fItem['name'] ?? '', '.mkv'));
                            $isImageItem = !$isDocItem && str_starts_with($fItem['mime'] ?? '', 'image/');

                            if ($isAudioItem) {
                                $audioFiles[] = $fItem;
                            } elseif ($isImageItem || $isVideoItem) {
                                $mediaFiles[] = array_merge($fItem, ['is_video' => $isVideoItem]);
                            } else {
                                $docFiles[] = $fItem;
                            }
                        }

                        $hasMedia = count($mediaFiles) > 0;
                        $hasCaption = !empty(trim($content));
                        $bubblePadding = $hasMedia ? ($hasCaption ? 'pt-[1px] px-[1px] pb-1' : 'p-[1px]') : 'px-3.5 pt-2 pb-1.5';
                    @endphp
                    <div id="msg_init_{{ !empty($note->id) ? $note->id : 'note' }}" oncontextmenu="handleBubbleContextMenu(event, 'msg_init_{{ !empty($note->id) ? $note->id : 'note' }}');" class="msg-bubble-wrapper flex justify-start items-center gap-1.5 group select-text my-1">
                        <div class="msg-bubble-group relative max-w-[85%] sm:max-w-[75%] md:max-w-[65%] w-fit min-w-[90px] bg-[#202c33] text-[#e9edef] rounded-2xl rounded-tl-none {{ $bubblePadding }} shadow-sm border border-white/5 select-text">
                            <!-- Curved Incoming Tail -->
                            <span class="absolute top-0 -left-[7px] text-[#202c33] pointer-events-none z-10">
                                <svg width="8" height="13" viewBox="0 0 8 13">
                                    <path fill="currentColor" d="M2.812 1H8v11.193L1.533 3.568C.474 2.156 1.042 1 2.812 1z"/>
                                </svg>
                            </span>

                            <!-- Top Right Down Arrow (Mobile visible, desktop hover) for menu trigger -->
                            <button type="button"
                                    onclick="openMsgMenu(event, 'msg_init_{{ !empty($note->id) ? $note->id : 'note' }}')"
                                    class="msg-chevron absolute top-1 right-1 w-5 h-5 rounded-full bg-black/15 hover:bg-black/30 active:scale-90 text-white/75 hover:text-white flex items-center justify-center transition-all cursor-pointer z-20 opacity-90 sm:opacity-0 group-hover:opacity-100 select-none"
                                    title="Options">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                            </button>

                            @if(!$hasMedia || $hasCaption)
                            <div class="text-[11px] font-semibold text-[#00a884] mb-0.5 leading-none {{ $hasMedia ? 'px-2.5 pt-2' : '' }}">{{ !empty($senderName) ? $senderName : 'Secret Recipient' }}</div>
                            @endif

                            @if(count($mediaFiles) === 1)
                                @php $singleMedia = $mediaFiles[0]; @endphp
                                @if(!($singleMedia['is_video'] ?? false))
                                    <div class="relative w-full max-h-80 overflow-hidden bg-black/40 flex items-center justify-center cursor-pointer group/img {{ $hasCaption ? 'rounded-t-[14px] rounded-tl-none' : 'rounded-[14px] rounded-tl-none' }}" onclick="openInitialGallery(0)">
                                        <img src="data:{{ $singleMedia['mime'] }};base64,{{ $singleMedia['data'] }}" class="w-full max-h-80 object-contain {{ $hasCaption ? 'rounded-t-[14px] rounded-tl-none' : 'rounded-[14px] rounded-tl-none' }} select-none group-hover/img:scale-[1.01] transition-transform" />
                                        @if(!$hasCaption)
                                        <div class="absolute inset-x-0 bottom-0 h-9 bg-gradient-to-t from-black/60 to-transparent pointer-events-none z-10 rounded-b-[14px]"></div>
                                        <div class="absolute bottom-1.5 right-1.5 z-20 inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-black/55 backdrop-blur-[2px] text-[11px] text-white select-none pointer-events-none shadow leading-none">
                                            <span>{{ now()->format('H:i') }}</span>
                                            @if($isDestroyed || (isset($note) && $note->destroy_on_read))
                                            <span class="w-3 h-3 rounded-full border border-[#00a884] text-[#00a884] inline-flex items-center justify-center text-[8px] font-bold" title="View Once">①</span>
                                            @endif
                                        </div>
                                        @endif
                                    </div>
                                @else
                                    <div class="relative w-full max-h-80 overflow-hidden bg-black/40 flex items-center justify-center {{ $hasCaption ? 'rounded-t-[14px] rounded-tl-none' : 'rounded-[14px] rounded-tl-none' }}">
                                        <video controls class="w-full max-h-80 {{ $hasCaption ? 'rounded-t-[14px] rounded-tl-none' : 'rounded-[14px] rounded-tl-none' }}" src="data:{{ $singleMedia['mime'] }};base64,{{ $singleMedia['data'] }}"></video>
                                        @if(!$hasCaption)
                                        <div class="absolute inset-x-0 bottom-0 h-9 bg-gradient-to-t from-black/60 to-transparent pointer-events-none z-10 rounded-b-[14px]"></div>
                                        <div class="absolute bottom-1.5 right-1.5 z-20 inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-black/55 backdrop-blur-[2px] text-[11px] text-white select-none pointer-events-none shadow leading-none">
                                            <span>{{ now()->format('H:i') }}</span>
                                            @if($isDestroyed || (isset($note) && $note->destroy_on_read))
                                            <span class="w-3 h-3 rounded-full border border-[#00a884] text-[#00a884] inline-flex items-center justify-center text-[8px] font-bold" title="View Once">①</span>
                                            @endif
                                        </div>
                                        @endif
                                    </div>
                                @endif
                            @elseif(count($mediaFiles) === 2)
                                <div class="relative w-full overflow-hidden {{ $hasCaption ? 'rounded-t-[14px] rounded-tl-none' : 'rounded-[14px] rounded-tl-none' }}">
                                    <div class="grid grid-cols-2 gap-1 w-full overflow-hidden aspect-[4/3] sm:aspect-[16/10] bg-black/30" style="max-height: 280px;">
                                        @foreach($mediaFiles as $idx => $mItem)
                                            <div class="relative w-full h-full cursor-pointer overflow-hidden bg-black/40 group/cell" onclick="openInitialGallery({{ $idx }})">
                                                @if($mItem['is_video'] ?? false)
                                                    <video src="data:{{ $mItem['mime'] }};base64,{{ $mItem['data'] }}" preload="metadata" playsinline class="w-full h-full object-cover"></video>
                                                    <div class="absolute inset-0 bg-black/20 flex items-center justify-center pointer-events-none group-hover/cell:bg-black/30 transition-colors">
                                                        <div class="w-9 h-9 rounded-full bg-black/60 text-white flex items-center justify-center shadow"><svg class="w-4 h-4 translate-x-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div>
                                                    </div>
                                                @else
                                                    <img src="data:{{ $mItem['mime'] }};base64,{{ $mItem['data'] }}" class="w-full h-full object-cover select-none group-hover/cell:scale-105 transition-transform duration-200" />
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                    @if(!$hasCaption)
                                    <div class="absolute inset-x-0 bottom-0 h-9 bg-gradient-to-t from-black/60 to-transparent pointer-events-none z-10 rounded-b-[14px]"></div>
                                    <div class="absolute bottom-1.5 right-1.5 z-20 inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-black/55 backdrop-blur-[2px] text-[11px] text-white select-none pointer-events-none shadow leading-none">
                                        <span>{{ now()->format('H:i') }}</span>
                                        @if($isDestroyed || (isset($note) && $note->destroy_on_read))
                                        <span class="w-3 h-3 rounded-full border border-[#00a884] text-[#00a884] inline-flex items-center justify-center text-[8px] font-bold" title="View Once">①</span>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                            @elseif(count($mediaFiles) === 3)
                                <div class="relative w-full overflow-hidden {{ $hasCaption ? 'rounded-t-[14px] rounded-tl-none' : 'rounded-[14px] rounded-tl-none' }}">
                                    <div class="grid grid-cols-2 grid-rows-2 gap-1 w-full overflow-hidden aspect-[4/3] sm:aspect-[16/10] bg-black/30" style="max-height: 300px;">
                                        <div class="relative w-full h-full cursor-pointer overflow-hidden bg-black/40 group/cell row-span-2 col-span-1" onclick="openInitialGallery(0)">
                                            @if($mediaFiles[0]['is_video'] ?? false)
                                                <video src="data:{{ $mediaFiles[0]['mime'] }};base64,{{ $mediaFiles[0]['data'] }}" preload="metadata" playsinline class="w-full h-full object-cover"></video>
                                                <div class="absolute inset-0 bg-black/20 flex items-center justify-center pointer-events-none group-hover/cell:bg-black/30 transition-colors">
                                                    <div class="w-9 h-9 rounded-full bg-black/60 text-white flex items-center justify-center shadow"><svg class="w-4 h-4 translate-x-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div>
                                                </div>
                                            @else
                                                <img src="data:{{ $mediaFiles[0]['mime'] }};base64,{{ $mediaFiles[0]['data'] }}" class="w-full h-full object-cover select-none group-hover/cell:scale-105 transition-transform duration-200" />
                                            @endif
                                        </div>
                                        <div class="relative w-full h-full cursor-pointer overflow-hidden bg-black/40 group/cell row-span-1 col-span-1" onclick="openInitialGallery(1)">
                                            @if($mediaFiles[1]['is_video'] ?? false)
                                                <video src="data:{{ $mediaFiles[1]['mime'] }};base64,{{ $mediaFiles[1]['data'] }}" preload="metadata" playsinline class="w-full h-full object-cover"></video>
                                                <div class="absolute inset-0 bg-black/20 flex items-center justify-center pointer-events-none group-hover/cell:bg-black/30 transition-colors">
                                                    <div class="w-9 h-9 rounded-full bg-black/60 text-white flex items-center justify-center shadow"><svg class="w-4 h-4 translate-x-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div>
                                                </div>
                                            @else
                                                <img src="data:{{ $mediaFiles[1]['mime'] }};base64,{{ $mediaFiles[1]['data'] }}" class="w-full h-full object-cover select-none group-hover/cell:scale-105 transition-transform duration-200" />
                                            @endif
                                        </div>
                                        <div class="relative w-full h-full cursor-pointer overflow-hidden bg-black/40 group/cell row-span-1 col-span-1" onclick="openInitialGallery(2)">
                                            @if($mediaFiles[2]['is_video'] ?? false)
                                                <video src="data:{{ $mediaFiles[2]['mime'] }};base64,{{ $mediaFiles[2]['data'] }}" preload="metadata" playsinline class="w-full h-full object-cover"></video>
                                                <div class="absolute inset-0 bg-black/20 flex items-center justify-center pointer-events-none group-hover/cell:bg-black/30 transition-colors">
                                                    <div class="w-9 h-9 rounded-full bg-black/60 text-white flex items-center justify-center shadow"><svg class="w-4 h-4 translate-x-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div>
                                                </div>
                                            @else
                                                <img src="data:{{ $mediaFiles[2]['mime'] }};base64,{{ $mediaFiles[2]['data'] }}" class="w-full h-full object-cover select-none group-hover/cell:scale-105 transition-transform duration-200" />
                                            @endif
                                        </div>
                                    </div>
                                    @if(!$hasCaption)
                                    <div class="absolute inset-x-0 bottom-0 h-9 bg-gradient-to-t from-black/60 to-transparent pointer-events-none z-10 rounded-b-[14px]"></div>
                                    <div class="absolute bottom-1.5 right-1.5 z-20 inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-black/55 backdrop-blur-[2px] text-[11px] text-white select-none pointer-events-none shadow leading-none">
                                        <span>{{ now()->format('H:i') }}</span>
                                        @if($isDestroyed || (isset($note) && $note->destroy_on_read))
                                        <span class="w-3 h-3 rounded-full border border-[#00a884] text-[#00a884] inline-flex items-center justify-center text-[8px] font-bold" title="View Once">①</span>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                            @elseif(count($mediaFiles) >= 4)
                                <div class="relative w-full overflow-hidden {{ $hasCaption ? 'rounded-t-[14px] rounded-tl-none' : 'rounded-[14px] rounded-tl-none' }}">
                                    <div class="grid grid-cols-2 grid-rows-2 gap-1 w-full overflow-hidden aspect-square sm:aspect-[4/3] bg-black/30" style="max-height: 300px;">
                                        @foreach(array_slice($mediaFiles, 0, 4) as $idx => $mItem)
                                            <div class="relative w-full h-full cursor-pointer overflow-hidden bg-black/40 group/cell" onclick="openInitialGallery({{ $idx }})">
                                                @if($mItem['is_video'] ?? false)
                                                    <video src="data:{{ $mItem['mime'] }};base64,{{ $mItem['data'] }}" preload="metadata" playsinline class="w-full h-full object-cover"></video>
                                                    <div class="absolute inset-0 bg-black/20 flex items-center justify-center pointer-events-none group-hover/cell:bg-black/30 transition-colors">
                                                        <div class="w-9 h-9 rounded-full bg-black/60 text-white flex items-center justify-center shadow"><svg class="w-4 h-4 translate-x-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div>
                                                    </div>
                                                @else
                                                    <img src="data:{{ $mItem['mime'] }};base64,{{ $mItem['data'] }}" class="w-full h-full object-cover select-none group-hover/cell:scale-105 transition-transform duration-200" />
                                                @endif
                                                @if($idx === 3 && count($mediaFiles) > 4)
                                                    <div class="absolute inset-0 bg-black/65 backdrop-blur-[2px] flex items-center justify-center text-white text-2xl font-bold select-none group-hover/cell:bg-black/75 transition-colors z-10">
                                                        +{{ count($mediaFiles) - 3 }}
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                    @if(!$hasCaption)
                                    <div class="absolute inset-x-0 bottom-0 h-9 bg-gradient-to-t from-black/60 to-transparent pointer-events-none z-10 rounded-b-[14px]"></div>
                                    <div class="absolute bottom-1.5 right-1.5 z-20 inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-black/55 backdrop-blur-[2px] text-[11px] text-white select-none pointer-events-none shadow leading-none">
                                        <span>{{ now()->format('H:i') }}</span>
                                        @if($isDestroyed || (isset($note) && $note->destroy_on_read))
                                        <span class="w-3 h-3 rounded-full border border-[#00a884] text-[#00a884] inline-flex items-center justify-center text-[8px] font-bold" title="View Once">①</span>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                            @endif

                            @if(!empty($downloadExpires))
                                <div id="onceMedia"></div>
                            @endif
                            @foreach($audioFiles as $aIdx => $aFile)
                                <div id="wa_player_init_audio_{{ $aIdx }}" class="mb-2 p-1.5 rounded-xl bg-black/25 border border-white/10 select-none">
                                    <div class="flex items-center gap-2.5">
                                        <div class="relative w-9 h-9 rounded-full bg-gradient-to-br from-[#202c33] to-[#2a3942] flex items-center justify-center flex-shrink-0 text-white shadow">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3z"/><path d="M17 11c0 2.76-2.24 5-5 5s-5-2.24-5-5H5c0 3.53 2.61 6.43 6 6.92V21h2v-3.08c3.39-.49 6-3.39 6-6.92h-2z"/></svg>
                                            <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-[#00a884] flex items-center justify-center text-[8px] text-white">
                                                <svg class="w-2 h-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3z"/><path d="M17 11c0 2.76-2.24 5-5 5s-5-2.24-5-5H5c0 3.53 2.61 6.43 6 6.92V21h2v-3.08c3.39-.49 6-3.39 6-6.92h-2z"/></svg>
                                            </span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2">
                                                <button type="button" onclick="toggleWaVoicePlay('init_audio_{{ $aIdx }}', 'data:{{ $aFile['mime'] }};base64,{{ $aFile['data'] }}')" id="wa_btn_init_audio_{{ $aIdx }}" class="w-8 h-8 rounded-full bg-[#00a884] hover:bg-[#06cf9c] active:scale-95 text-white flex items-center justify-center flex-shrink-0 shadow transition-transform cursor-pointer" title="Play voice note">
                                                    <svg id="wa_play_init_audio_{{ $aIdx }}" class="w-3.5 h-3.5 translate-x-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                                    <svg id="wa_pause_init_audio_{{ $aIdx }}" class="hidden w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                                                </button>
                                                <div class="wa-waveform flex-1 h-7 flex items-center gap-[2.5px] cursor-pointer py-1" id="wa_wave_init_audio_{{ $aIdx }}" onclick="seekWaVoice('init_audio_{{ $aIdx }}', event)" title="Click to seek">
                                                    @foreach([6, 14, 22, 12, 18, 24, 16, 20, 26, 18, 12, 18, 24, 22, 16, 10, 14, 20, 24, 18, 12, 16, 22, 18, 12, 6] as $h)
                                                        <div class="wa-bar flex-shrink-0 transition-colors duration-150" style="width: 2.5px; height: {{ $h }}px; border-radius: 9999px; background-color: #8696a0;"></div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between text-[10.5px] text-[#8696a0] mt-0.5 px-0.5">
                                                <span id="wa_timer_init_audio_{{ $aIdx }}" class="font-mono">0:00</span>
                                                <div class="flex items-center gap-1.5">
                                                    <button type="button" onclick="cycleWaVoiceSpeed('init_audio_{{ $aIdx }}', event)" id="wa_speed_init_audio_{{ $aIdx }}" class="px-1.5 py-0.5 rounded bg-white/10 hover:bg-white/20 text-[9.5px] font-semibold text-white/90 transition-colors cursor-pointer" title="Playback speed">1x</button>
                                                    <a href="data:{{ $aFile['mime'] }};base64,{{ $aFile['data'] }}" download="{{ $aFile['name'] ?? 'voice-note.webm' }}" class="text-[#8696a0] hover:text-white text-[10px]" title="Download audio">⬇</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            @foreach($docFiles as $dFile)
                                @php
                                    $ext = strtoupper(pathinfo($dFile['name'] ?? 'FILE', PATHINFO_EXTENSION) ?: 'FILE');
                                    $isPdf = empty($dFile['url']) && (str_contains($dFile['mime'] ?? '', 'pdf') || str_ends_with(strtolower($dFile['name'] ?? ''), '.pdf'));
                                @endphp
                                <div class="mb-1.5 p-2.5 rounded-xl bg-black/20 border border-white/10 flex items-center justify-between gap-3 text-xs select-none">
                                    <div class="flex items-center gap-2.5 min-w-0 flex-1 {{ $isPdf ? 'cursor-pointer hover:opacity-90 transition-opacity' : '' }}" onclick="{{ $isPdf ? 'openPdfModal(\'' . e($dFile['name'] ?? 'document.pdf') . '\', \'' . number_format(($dFile['size'] ?? 0) / 1024, 1) . ' KB\', \'data:' . $dFile['mime'] . ';base64,' . $dFile['data'] . '\')' : '' }}">
                                        <div class="w-9 h-9 rounded-lg {{ $isPdf ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 'bg-[#00a884]/20 text-[#00a884] border border-[#00a884]/30' }} flex flex-col items-center justify-center flex-shrink-0 font-bold">
                                            <span class="text-[9.5px] uppercase tracking-wider">{{ substr($ext, 0, 4) }}</span>
                                        </div>
                                        <div class="min-w-0 text-left flex-1">
                                            <div class="text-white font-semibold truncate max-w-[170px] sm:max-w-[240px] leading-tight">{{ $dFile['name'] ?? 'attachment' }}</div>
                                            <div class="text-[#8696a0] text-[10.5px] mt-0.5 flex items-center gap-2">
                                                @isset($dFile['size'])<span>{{ number_format(($dFile['size'] ?? 0) / 1024, 1) }} KB</span>@endisset
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1.5 flex-shrink-0">
                                        @if($isPdf)
                                         <button type="button" onclick="openPdfModal('{{ e($dFile['name'] ?? 'document.pdf') }}', '{{ number_format(($dFile['size'] ?? 0) / 1024, 1) }} KB', 'data:{{ $dFile['mime'] }};base64,{{ $dFile['data'] }}')" class="p-1.5 rounded-md text-[#8696a0] hover:text-[#00a884] hover:bg-white/10 transition-colors cursor-pointer" title="Preview {{ e($dFile['name'] ?? 'document.pdf') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </button>
                                        @endif
                                        <a href="{{ $dFile['url'] ?? ('data:'.$dFile['mime'].';base64,'.$dFile['data']) }}" download="{{ $dFile['name'] ?? 'file' }}" onclick="event.stopPropagation()" class="p-1.5 rounded-md text-[#8696a0] hover:text-white hover:bg-white/10 transition-colors cursor-pointer" title="Download">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        </a>
                                    </div>
                                </div>
                            @endforeach

                            @if(!empty(trim($content)))
                            <div class="flow-root text-[14.2px] leading-[19px] text-[#e9edef] break-words {{ $hasMedia ? 'px-2.5 pt-1.5 pb-0.5' : '' }}">
                                <span class="note-content inline">{{ $content }}</span>
                                <span class="inline-flex items-center gap-1 float-right ml-2.5 mt-1 text-[11px] text-[#8696a0] select-none whitespace-nowrap leading-none align-bottom pointer-events-none">
                                    <span>{{ now()->format('H:i') }}</span>
                                    @if($isDestroyed || (isset($note) && $note->destroy_on_read))
                                    <span class="w-3 h-3 rounded-full border border-[#00a884] text-[#00a884] inline-flex items-center justify-center text-[8px] font-bold" title="View Once">①</span>
                                    @endif
                                </span>
                            </div>
                            @elseif(isset($file) && $file && !$hasMedia)
                            <div class="flex items-center justify-end gap-1.5 mt-1 px-1 text-[11px] text-[#8696a0] select-none whitespace-nowrap leading-none">
                                <span>{{ now()->format('H:i') }}</span>
                                @if($isDestroyed || (isset($note) && $note->destroy_on_read))
                                <span class="w-3 h-3 rounded-full border border-[#00a884] text-[#00a884] inline-flex items-center justify-center text-[8px] font-bold" title="View Once">①</span>
                                @endif
                            </div>
                            @endif
                        </div>

                        <!-- Desktop Hover Quick React -->
                        <div class="hidden sm:flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity flex-shrink-0 self-center ml-1">
                            <button type="button" onclick="openMsgReact(event, 'msg_init_{{ !empty($note->id) ? $note->id : 'note' }}')" class="msg-react-btn w-6 h-6 rounded-full bg-[#202c33] hover:bg-[#2a3942] text-[#8696a0] hover:text-[#e9edef] flex items-center justify-center transition-colors duration-150 cursor-pointer select-none" title="React">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 0 1-6.364 0M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z"/></svg>
                            </button>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Live Typing Bubble Indicator -->
                <div id="waTypingBubble" class="hidden flex justify-start select-none">
                    <div class="bg-[#202c33] text-[#8696a0] rounded-xl rounded-tl-none px-3.5 py-2 text-xs flex items-center gap-2 border border-[#e9edef]/[0.06]">
                        <span class="text-[#e9edef] font-medium">Typing</span>
                    </div>
                </div>
            </div>

            <!-- Scroll to Bottom Button -->
            <button type="button" id="scrollToBottomBtn" onclick="scrollToBottom(true)" class="hidden absolute bottom-20 right-4 sm:right-6 w-9 h-9 rounded-full bg-[#202c33] hover:bg-[#2a3942] text-[#8696a0] hover:text-[#00a884] border border-[#e9edef]/[0.08] shadow-lg flex items-center justify-center transition-colors duration-150 z-30 cursor-pointer" title="Scroll to bottom">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3"/></svg>
            </button>

            <!-- 3. Reply Preview Bar -->
            <div id="replyPreviewBar" class="hidden bg-[#202c33] px-4 py-2 border-t border-[#e9edef]/[0.08] flex items-center justify-between gap-3 select-none z-20 flex-shrink-0">
                <div class="flex items-center gap-2.5 min-w-0 border-l-4 border-[#00a884] pl-3 bg-[#111b21] py-1.5 px-2 rounded-r-md flex-1">
                    <div class="min-w-0">
                        <div id="replyPreviewSender" class="text-xs font-medium text-[#00a884] leading-tight truncate">Reply</div>
                        <div id="replyPreviewText" class="text-xs text-[#aebac1] truncate leading-tight mt-0.5">Snippet</div>
                    </div>
                </div>
                <button type="button" onclick="cancelReply()" class="w-7 h-7 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="Cancel reply">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- 4. Attachment Drawer Popup -->
            <div id="attachDrawer" class="hidden absolute bottom-20 left-3 sm:left-4 bg-[#233138] border border-[#e9edef]/[0.1] rounded-xl shadow-2xl p-2 z-40 w-60 space-y-1 select-none">
                <input type="file" id="replyAttachment" class="hidden" multiple accept="image/jpeg,image/png,image/webp,image/gif,image/bmp,image/avif,.heic,.heif" onchange="handleFileSelected(this)">
                <input type="file" id="replyCameraAttachment" class="hidden" accept="image/*" capture="environment" onchange="handleFileSelected(this)">

                <div onclick="pickGallery()" class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-[#182229] transition-colors duration-150 text-left text-xs font-medium text-[#e9edef] cursor-pointer select-none" role="button" tabindex="0">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-[#2a3942] flex items-center justify-center text-[#aebac1] flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/></svg>
                        </div>
                        <div class="flex items-center justify-between gap-2 flex-1">
                            <span class="whitespace-nowrap">Photos</span>
                            <button type="button" id="hdQualityToggleBtn" onclick="event.stopPropagation(); toggleHdQuality();" class="hd-drawer-pill px-1.5 py-0.5 rounded text-xs font-mono font-medium border border-[#e9edef]/15 bg-[#111b21] text-[#8696a0] hover:text-[#e9edef] cursor-pointer select-none transition-colors duration-150 whitespace-nowrap flex-shrink-0" title="Photo Quality: Switch between Standard and HD">HD</button>
                        </div>
                    </div>
                </div>
                <button type="button" onclick="pickCamera()" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#182229] transition-colors duration-150 text-left text-xs font-medium text-[#e9edef] cursor-pointer">
                    <div class="w-8 h-8 rounded-lg bg-[#2a3942] flex items-center justify-center text-[#aebac1] flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z"/></svg>
                    </div>
                    <span>Camera</span>
                </button>
                <button type="button" onclick="openLocationModal()" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#182229] transition-colors duration-150 text-left text-xs font-medium text-[#e9edef] cursor-pointer">
                    <div class="w-8 h-8 rounded-lg bg-[#2a3942] flex items-center justify-center text-[#00a884] flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    </div>
                    <span>Location</span>
                </button>
            </div>

            <!-- 5. Hidden Emoji Picker Panel -->
            <div id="emojiPickerPanel" class="hidden" style="display: none !important;"></div>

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
                        <button type="button" onclick="pickGallery(true)" class="w-7 h-7 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="Add more photos">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        </button>
                        <button type="button" onclick="clearFileAttachment()" class="w-7 h-7 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="Remove all attachments">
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

            @if(!empty($isDestroyed) && $isDestroyed)
                <!-- View Once Self-Destructed Banner -->
                <footer class="relative bg-[#182229] px-4 py-3.5 border-t border-[#e9edef]/[0.08] flex items-center justify-center gap-2.5 z-20 flex-shrink-0 select-none text-center">
                    <div class="flex items-center gap-2 text-xs text-[#8696a0]">
                        <span class="w-4 h-4 rounded-full border border-[#00a884] text-[#00a884] inline-flex items-center justify-center text-[10px] font-medium flex-shrink-0">①</span>
                        <span class="font-medium text-[#d1d7db]">{{ !empty($downloadExpires) ? 'Link closed. Download files within 10 minutes.' : 'View Once Note — Link closed on read.' }}</span>
                        <span class="text-[#8696a0] hidden sm:inline">• Replies are disabled.</span>
                    </div>
                </footer>
            @else
            <!-- Quick Text Formatting Toolbar -->
            <div id="waFormattingToolbar" class="bg-[#182229] border-t border-[#e9edef]/[0.08] px-4 py-1.5 flex items-center justify-between text-xs select-none z-20 flex-shrink-0">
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

            <!-- 6. Message Input Footer -->
            <footer class="relative bg-[#202c33] px-3 sm:px-4 py-2.5 border-t border-[#e9edef]/[0.08] flex items-end gap-2 z-20 flex-shrink-0 select-none">
                <button type="button" onclick="toggleAttachDrawer()" class="w-10 h-10 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] flex items-center justify-center transition-colors duration-150 cursor-pointer flex-shrink-0" title="Attach document, photo, camera, or location">
                    <svg class="w-5 h-5 -rotate-45" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13"/>
                    </svg>
                </button>

                <div class="flex-1 bg-[#2a3942] rounded-xl px-4 py-2 flex items-center min-h-[40px] max-h-36 border border-transparent focus-within:border-[#00a884]/60 transition-colors duration-150">
                    <textarea id="messageInput" rows="1" placeholder="Type a message"
                              oninput="handleInputState(this)"
                              onkeyup="handleInputState(this)"
                              onchange="handleInputState(this)"
                              onpaste="setTimeout(() => handleInputState(this), 0)"
                              onkeydown="handleKeyDown(event)"
                              class="w-full bg-transparent text-sm text-[#e9edef] placeholder-[#8696a0] focus:outline-none resize-none leading-snug max-h-32 overflow-y-auto py-0.5"></textarea>
                </div>

                <div class="relative flex-shrink-0 w-10 h-10 flex items-center justify-center">
                    <button type="button" id="micBtn" onclick="startVoiceRecording()" style="display: flex !important;" class="wa-btn w-10 h-10 rounded-full flex items-center justify-center cursor-pointer" title="Voice message">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3z"/>
                            <path d="M17 11c0 2.76-2.24 5-5 5s-5-2.24-5-5H5c0 3.53 2.61 6.43 6 6.92V21h2v-3.08c3.39-.49 6-3.39 6-6.92h-2z"/>
                        </svg>
                    </button>

                    <button type="button" id="sendBtn" onclick="sendChatMessage()" style="display: none !important;" class="hidden wa-btn w-10 h-10 rounded-full flex items-center justify-center cursor-pointer" title="Send">
                        <svg class="w-5 h-5 translate-x-0.5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                        </svg>
                    </button>
                </div>

                <!-- Voice Recording Overlay Bar -->
                <div id="waVoiceRecordingBar" class="hidden absolute inset-0 bg-[#202c33] px-3 py-2 flex items-center justify-between z-30 select-none">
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
            </footer>
            @endif

            <!-- 7. Context Menu -->
            <div id="msgContextMenu" class="hidden absolute bg-[#233138] border border-[#e9edef]/[0.1] rounded-xl shadow-2xl py-1 z-40 text-xs text-[#d1d7db] min-w-[144px] select-none">
                <button type="button" onclick="ctxReply()" class="w-full text-left px-3.5 py-2 hover:bg-[#182229] flex items-center gap-2.5 transition-colors duration-150 cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-[#8696a0] -rotate-180" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a5 5 0 015 5v2m0 0l-3-3m3 3l3-3"/></svg>
                    <span>Reply</span>
                </button>
                <button type="button" onclick="ctxReactOpen()" class="w-full text-left px-3.5 py-2 hover:bg-[#182229] flex items-center gap-2.5 transition-colors duration-150 cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-[#8696a0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 0 1-6.364 0M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z"/></svg>
                    <span>React</span>
                </button>
                <button type="button" onclick="ctxCopy()" class="w-full text-left px-3.5 py-2 hover:bg-[#182229] flex items-center gap-2.5 transition-colors duration-150 cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-[#8696a0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75"/></svg>
                    <span>Copy</span>
                </button>
                <button type="button" id="ctxShareBtn" onclick="ctxShare()" class="w-full text-left px-3.5 py-2 hover:bg-[#182229] flex items-center gap-2.5 transition-colors duration-150 cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-[#8696a0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935 2.186 2.25 2.25 0 0 0-3.935-2.186Zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185Z"/></svg>
                    <span>Share</span>
                </button>
                <div class="h-px bg-[#e9edef]/[0.08] my-1"></div>
                <button type="button" onclick="ctxDelete()" class="w-full text-left px-3.5 py-2 hover:bg-[#e5484d]/10 text-[#e5484d] flex items-center gap-2.5 transition-colors duration-150 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                    <span id="ctxDeleteLabel">Delete</span>
                </button>
            </div>

            <!-- 8. Floating Quick-Reaction Bar -->
            <div id="quickReactionBar" class="hidden absolute bg-[#233138] border border-[#e9edef]/[0.12] rounded-full shadow-2xl px-2 py-1 z-40 flex items-center gap-1 reaction-bar-anim select-none">
                <button type="button" onclick="sendReaction('👍')" class="hover:bg-[#2a3942] rounded-full w-7 h-7 flex items-center justify-center transition-colors duration-150 text-base cursor-pointer" title="Thumbs up">👍</button>
                <button type="button" onclick="sendReaction('❤️')" class="hover:bg-[#2a3942] rounded-full w-7 h-7 flex items-center justify-center transition-colors duration-150 text-base cursor-pointer" title="Love">❤️</button>
                <button type="button" onclick="sendReaction('😂')" class="hover:bg-[#2a3942] rounded-full w-7 h-7 flex items-center justify-center transition-colors duration-150 text-base cursor-pointer" title="Laugh">😂</button>
                <button type="button" onclick="sendReaction('😮')" class="hover:bg-[#2a3942] rounded-full w-7 h-7 flex items-center justify-center transition-colors duration-150 text-base cursor-pointer" title="Surprised">😮</button>
                <button type="button" onclick="sendReaction('😢')" class="hover:bg-[#2a3942] rounded-full w-7 h-7 flex items-center justify-center transition-colors duration-150 text-base cursor-pointer" title="Sad">😢</button>
                <button type="button" onclick="sendReaction('🙏')" class="hover:bg-[#2a3942] rounded-full w-7 h-7 flex items-center justify-center transition-colors duration-150 text-base cursor-pointer" title="Thanks">🙏</button>
                <button type="button" onclick="openReactionModal(event)" class="text-[#8696a0] hover:text-[#e9edef] font-medium text-sm w-7 h-7 rounded-full hover:bg-[#2a3942] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="More reactions">+</button>
            </div>

            <!-- 8b. Full React Modal -->
            <div id="reactionEmojiModal" class="hidden absolute inset-0 bg-black/65 z-50 flex items-center justify-center p-4 select-none modal-fade-in" onclick="if(event.target===this)closeReactionModal()">
                <div class="bg-[#202c33] border border-[#e9edef]/[0.08] rounded-2xl w-full max-w-sm sm:max-w-md shadow-2xl overflow-hidden flex flex-col max-h-[85%] modal-scale-up" onclick="event.stopPropagation()">
                    <div class="px-4 py-3 bg-[#111b21] border-b border-[#e9edef]/[0.08] flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 0 1-6.364 0M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z"/></svg>
                            <span class="text-sm font-medium text-[#e9edef]">React to message</span>
                        </div>
                        <button type="button" onclick="closeReactionModal()" class="w-8 h-8 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="Close">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="px-4 py-2.5 bg-[#202c33] border-b border-[#e9edef]/[0.06]">
                        <div class="flex items-center gap-2 bg-[#111b21] px-3 h-9 rounded-lg border border-[#e9edef]/[0.08] focus-within:border-[#00a884]/70 transition-colors duration-150">
                            <svg class="w-4 h-4 text-[#8696a0]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                            </svg>
                            <input type="text" id="reactionEmojiSearch" oninput="filterReactionEmojis(this.value)" placeholder="Search" class="bg-transparent text-xs text-[#e9edef] placeholder-[#8696a0] focus:outline-none flex-1">
                            <button type="button" onclick="clearReactionSearch()" id="clearReactionSearchBtn" class="hidden text-xs text-[#8696a0] hover:text-[#e9edef] cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="px-3 py-2 bg-[#182229] border-b border-[#e9edef]/[0.06] flex items-center justify-between text-xl select-none">
                        <button type="button" onclick="pickModalReaction('👍')" class="hover:bg-[#2a3942] rounded-lg p-1.5 transition-colors duration-150 cursor-pointer" title="Thumbs up">👍</button>
                        <button type="button" onclick="pickModalReaction('❤️')" class="hover:bg-[#2a3942] rounded-lg p-1.5 transition-colors duration-150 cursor-pointer" title="Heart">❤️</button>
                        <button type="button" onclick="pickModalReaction('😂')" class="hover:bg-[#2a3942] rounded-lg p-1.5 transition-colors duration-150 cursor-pointer" title="Joy">😂</button>
                        <button type="button" onclick="pickModalReaction('😮')" class="hover:bg-[#2a3942] rounded-lg p-1.5 transition-colors duration-150 cursor-pointer" title="Surprise">😮</button>
                        <button type="button" onclick="pickModalReaction('😢')" class="hover:bg-[#2a3942] rounded-lg p-1.5 transition-colors duration-150 cursor-pointer" title="Sad">😢</button>
                        <button type="button" onclick="pickModalReaction('🙏')" class="hover:bg-[#2a3942] rounded-lg p-1.5 transition-colors duration-150 cursor-pointer" title="Thanks">🙏</button>
                        <button type="button" onclick="pickModalReaction('🔥')" class="hover:bg-[#2a3942] rounded-lg p-1.5 transition-colors duration-150 cursor-pointer" title="Fire">🔥</button>
                        <button type="button" onclick="pickModalReaction('🎉')" class="hover:bg-[#2a3942] rounded-lg p-1.5 transition-colors duration-150 cursor-pointer" title="Party">🎉</button>
                    </div>

                    <div id="reactionEmojiList" class="flex-1 overflow-y-auto p-3 wa-input-scroll grid grid-cols-7 sm:grid-cols-8 gap-2 text-2xl text-center select-none min-h-[180px] max-h-[260px]">
                    </div>

                    <div class="px-4 py-2.5 bg-[#111b21] border-t border-[#e9edef]/[0.08] flex items-center justify-between text-xs">
                        <button type="button" id="removeReactionBtn" onclick="removeActiveReaction()" class="text-[#e5484d] hover:text-[#f87171] font-medium hidden transition-colors duration-150 cursor-pointer">
                            Remove reaction
                        </button>
                        <span class="text-xs text-[#8696a0] ml-auto">Select an emoji</span>
                    </div>
                </div>
            </div>

            <!-- 9. Delete Message Modal -->
            <div id="deleteMsgModal" class="hidden absolute inset-0 bg-black/75 z-50 flex items-center justify-center p-4 select-none modal-fade-in" onclick="if(event.target===this)closeDeleteMsgModal()">
                <div class="bg-[#202c33] border border-[#e9edef]/[0.08] rounded-2xl p-5 max-w-sm w-full shadow-2xl space-y-4 modal-scale-up" onclick="event.stopPropagation()">
                    <h3 class="text-base font-medium text-[#e9edef]">Delete message</h3>
                    <p id="deleteMsgModalDesc" class="text-xs text-[#8696a0] leading-relaxed">
                        You can delete this message for everyone or remove it just for yourself.
                    </p>
                    <div class="flex flex-col gap-2 pt-1">
                        <button type="button" id="btnDeleteEveryone" onclick="confirmDeleteEveryone()" class="w-full h-10 px-4 rounded-lg bg-[#e5484d]/15 hover:bg-[#e5484d]/25 border border-[#e5484d]/25 text-[#e5484d] text-xs font-medium transition-colors duration-150 cursor-pointer">
                            Delete for everyone
                        </button>
                        <button type="button" onclick="confirmDeleteForMe()" class="w-full h-10 px-4 rounded-lg bg-[#182229] hover:bg-[#2a3942] border border-[#e9edef]/[0.08] text-[#e9edef] text-xs font-medium transition-colors duration-150 cursor-pointer">
                            Delete for me
                        </button>
                        <button type="button" onclick="closeDeleteMsgModal()" class="w-full h-9 px-4 text-xs font-medium text-[#8696a0] hover:text-[#e9edef] transition-colors duration-150 cursor-pointer">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>

            <!-- Formatting Guide Modal -->
            <div id="markdownModal" class="hidden absolute inset-0 bg-black/75 z-50 flex items-center justify-center p-4 select-none modal-fade-in" onclick="if(event.target===this)toggleMarkdownModal(false)">
                <div class="bg-[#111b21] border border-[#e9edef]/[0.08] rounded-2xl w-full max-w-md shadow-2xl overflow-hidden flex flex-col modal-scale-up" onclick="event.stopPropagation()">
                    <div class="flex items-center justify-between px-5 py-4 bg-[#202c33] border-b border-[#e9edef]/[0.08] select-none flex-shrink-0">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-[#2a3942] flex items-center justify-center text-[#00a884]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-[#e9edef] leading-tight">Formatting guide</h3>
                                <p class="text-xs text-[#8696a0] mt-0.5">Chat text syntax</p>
                            </div>
                        </div>
                        <button type="button" onclick="toggleMarkdownModal(false)" class="w-8 h-8 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] flex items-center justify-center transition-colors duration-150 cursor-pointer" title="Close">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="p-5 space-y-4 text-left">
                        <p class="text-xs text-[#8696a0]">Format your message using standard chat syntax:</p>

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
                                <code class="text-[#00a884] bg-[#2a3942] px-2 py-0.5 rounded font-mono text-xs w-fit">`inline code`</code>
                                <code class="text-[#ffd279] font-mono bg-[#111b21] px-2 py-0.5 rounded text-xs w-fit">inline</code>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end px-5 py-3 bg-[#202c33] border-t border-[#e9edef]/[0.08] select-none">
                        <button type="button" onclick="toggleMarkdownModal(false)" class="wa-btn h-9 px-5 font-medium text-xs rounded-lg cursor-pointer">
                            Done
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 10. Info Drawer -->
    <div id="waInfoDrawer" class="hidden absolute inset-0 bg-[#111b21] z-50 flex flex-col select-none overflow-y-auto">
        <div class="bg-[#202c33] px-4 py-3 border-b border-[#e9edef]/[0.08] flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleWaInfo(false)" class="w-8 h-8 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] flex items-center justify-center transition-colors duration-150 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
                </button>
                <h3 class="text-sm font-medium text-[#e9edef]">Note info and security</h3>
            </div>
            <button type="button" onclick="toggleWaInfo(false)" class="text-xs text-[#00a884] font-medium cursor-pointer">Done</button>
        </div>
        <div class="p-4 space-y-3 text-xs text-[#8696a0] max-w-2xl w-full mx-auto">
            @if($hasTimeExpiry)
            <div class="p-4 rounded-xl bg-[#182229] border border-[#e9edef]/[0.08] space-y-1.5">
                <div class="text-[#e9edef] font-medium flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#00a884]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    <span>Room auto-expiry</span>
                </div>
                <p>This room expires automatically. Remaining time: <strong id="drawerCountdownTimer" class="text-[#00a884] font-mono tabular-nums">{{ $formattedInitialTime }}</strong></p>
            </div>
            @endif
            <div class="p-4 rounded-xl bg-[#182229] border border-[#e9edef]/[0.08] space-y-1.5">
                <div class="text-[#e9edef] font-medium flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#00a884]"></span>
                    <span>View Once confidential channel</span>
                </div>
                <p class="leading-relaxed">Backed by AES-256 server-side encryption. Content is held in device memory while open.</p>
            </div>
            <div class="p-4 rounded-xl bg-[#182229] border border-[#e9edef]/[0.08] space-y-2">
                <div class="text-[#e9edef] font-medium">Security details</div>
                <ul class="list-disc pl-4 space-y-1">
                    <li>Cleanup runs on later visits</li>
                    <li>Anti-crawler headers and privacy blur</li>
                    <li>Live delivery and read receipts</li>
                    <li>Individual message deletion and reactions</li>
                </ul>
            </div>
            <div class="pt-1">
                <a href="{{ route('notes.create') }}" class="wa-btn w-full h-10 rounded-lg font-medium flex items-center justify-center gap-2 text-xs">
                    Write new secret note
                </a>
            </div>
        </div>
    </div>

    <!-- 11. Delete Entire Note Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-black/75 z-50 flex items-center justify-center p-4 select-none">
        <div class="bg-[#202c33] border border-[#e9edef]/[0.08] rounded-2xl p-5 max-w-sm w-full shadow-2xl space-y-3">
            <h3 class="text-base font-medium text-[#e9edef]">Burn note now</h3>
            <p class="text-xs text-[#8696a0] leading-relaxed">
                This closes the chat and requests deletion of messages and attachments.
            </p>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeDeleteModal()" class="h-9 px-4 text-xs text-[#8696a0] hover:text-[#e9edef] cursor-pointer">Cancel</button>
                <form action="{{ route('notes.destroy', $token) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="h-9 px-4 rounded-lg bg-[#e5484d] hover:bg-[#dc2626] text-white text-xs font-medium cursor-pointer">
                        Burn immediately
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Location Modal -->
    <div id="locationModal" class="hidden fixed inset-0 bg-black/75 z-50 flex items-center justify-center p-4 select-none">
        <div class="bg-[#202c33] border border-[#e9edef]/[0.08] rounded-2xl p-5 max-w-sm w-full shadow-2xl space-y-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-[#2a3942] text-[#00a884] flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    </div>
                    <h3 class="text-sm font-medium text-[#e9edef]">Share location</h3>
                </div>
                <button type="button" onclick="closeLocationModal()" class="w-8 h-8 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] flex items-center justify-center cursor-pointer" title="Close">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <button type="button" onclick="shareGpsLocation()" class="wa-btn w-full h-10 px-3 rounded-lg text-xs font-medium flex items-center justify-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                <span>Send current GPS location</span>
            </button>
            <div class="flex items-center gap-3 text-xs text-[#8696a0]">
                <div class="flex-1 h-px bg-[#e9edef]/[0.08]"></div>
                <span>or</span>
                <div class="flex-1 h-px bg-[#e9edef]/[0.08]"></div>
            </div>
            <div class="space-y-1.5">
                <label class="text-xs text-[#aebac1]">Place name or address</label>
                <input type="text" id="manualLocationInput" placeholder="Burj Khalifa, Dubai" class="wa-input w-full rounded-lg h-9 px-3 text-xs placeholder-[#8696a0]">
            </div>
            <div class="flex justify-end gap-2 pt-1">
                <button type="button" onclick="closeLocationModal()" class="h-9 px-3 text-xs text-[#8696a0] hover:text-[#e9edef] cursor-pointer">Cancel</button>
                <button type="button" onclick="sendManualLocation()" class="h-9 px-4 rounded-lg bg-[#182229] hover:bg-[#2a3942] text-[#e9edef] text-xs font-medium border border-[#e9edef]/[0.08] cursor-pointer">Share</button>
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

    <!-- Nickname Customization Modal -->
    <div id="nicknameModal" class="hidden fixed inset-0 bg-black/75 z-50 flex items-center justify-center p-4 select-none">
        <div class="bg-[#202c33] border border-[#e9edef]/[0.08] rounded-2xl p-5 max-w-sm w-full shadow-2xl space-y-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-[#2a3942] text-[#00a884] flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                    </div>
                    <h3 class="text-sm font-medium text-[#e9edef]">Display nickname</h3>
                </div>
                <button type="button" onclick="closeNicknameModal()" class="w-8 h-8 rounded-lg text-[#8696a0] hover:text-[#e9edef] hover:bg-[#2a3942] flex items-center justify-center cursor-pointer" title="Close">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <p class="text-xs text-[#8696a0] leading-relaxed">
                Choose the name shown above your messages in this chat.
            </p>
            <div class="space-y-1.5">
                <label class="text-xs text-[#aebac1]">Display name</label>
                <input type="text" id="nicknameInput" maxlength="50" placeholder="Alex" class="wa-input w-full rounded-lg h-9 px-3 text-xs placeholder-[#8696a0]" onkeydown="if(event.key==='Enter') saveNickname()">
            </div>
            <div class="flex justify-end gap-2 pt-1">
                <button type="button" onclick="closeNicknameModal()" class="h-9 px-3.5 text-xs text-[#8696a0] hover:text-[#e9edef] cursor-pointer">Cancel</button>
                <button type="button" onclick="saveNickname()" class="wa-btn h-9 px-4 rounded-lg font-medium text-xs cursor-pointer">Save</button>
            </div>
        </div>
    </div>

    <!-- Burn Chat Modal -->
    <div id="burnConfirmModal" class="hidden fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4 select-none">
        <div class="bg-[#202c33] border border-[#e5484d]/30 rounded-2xl p-5 max-w-sm w-full shadow-2xl space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-[#e5484d]/15 text-[#e5484d] flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-medium text-[#e9edef]">Burn chat</h3>
                    <p class="text-xs text-[#e5484d] font-medium">Permanent deletion</p>
                </div>
            </div>
            <p class="text-xs text-[#8696a0] leading-relaxed">
                This immediately destroys the note and shreds all messages and files for both participants.
            </p>
            <div class="flex justify-end gap-2 pt-1">
                <button type="button" onclick="closeBurnModal()" class="h-9 px-3.5 text-xs text-[#8696a0] hover:text-[#e9edef] cursor-pointer">Cancel</button>
                <button type="button" onclick="confirmBurnChat()" id="confirmBurnBtn" class="h-9 px-4 rounded-lg bg-[#e5484d] hover:bg-[#dc2626] text-white text-xs font-medium flex items-center gap-1.5 cursor-pointer">
                    <span>Burn everything</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Chat Burned Full Screen Notice -->
    <div id="burnChatOverlay" class="hidden fixed inset-0 z-50 bg-[#0b141a] flex flex-col items-center justify-center p-6 text-center select-none">
        <div class="w-16 h-16 rounded-full bg-[#e5484d]/10 border border-[#e5484d]/25 text-[#e5484d] flex items-center justify-center mb-4">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
        </div>
        <h2 class="text-xl font-medium text-[#e9edef] mb-2">This chat has been burned</h2>
        <p class="text-sm text-[#8696a0] max-w-sm mb-6 leading-relaxed">
            All messages, files, and keys have been shredded and purged.
        </p>
        <a href="{{ route('notes.create') }}" class="wa-btn h-10 px-5 rounded-lg font-medium text-xs inline-flex items-center justify-center">
            Create new note
        </a>
    </div>

    @if(!empty($downloadExpires))
        @include('notes.download-window')

    @endif
    <!-- Embedded Initial Note Payload for Client JS -->
    <script>
        const serverToken = @json($token);
        const serverCreatorId = @json($creatorId ?? 'creator');
        const serverSenderName = @json($senderName ?? '');
        const initialContent = @json($content ?? '');
        const initialFile = @json($file ?? null);
        const initialFiles = @json($files ?? ($file ? [$file] : []));
        const noteId = @json(isset($note) && $note ? (string)$note->id : '');
        @if(!empty($downloadExpires))
        document.addEventListener('DOMContentLoaded', () => {
            renderOnceMedia(initialFiles);
            startDownloadWindow({{ $downloadExpires }}, document.getElementById('chatHeaderStatusNormal'));
        });
        @endif
        const isServerDestroyed = @json($isDestroyed ?? false);
        const csrfToken = '{{ csrf_token() }}';

        // Client Identity in Room
        const myClientId = @json($participantId ?? null);

        // Active State
        let messagesStore = [];
        let renderedMessageIds = new Set();
        let selectedReply = null;
        let selectedFile = null;
        let selectedFiles = [];
        let currentMediaQuality = localStorage.getItem('vo_media_quality') || 'standard';
        let activeCtxMessageId = null;
        let isPrivacyShieldActive = false;
        let pollingTimer = null;

        // Custom Nicknames & Sound Chimes State
        let myChatName = localStorage.getItem('vo_chat_name_' + serverToken) || '';
        let otherParticipantName = serverSenderName || 'Secret Sender';
        let soundAlertsEnabled = localStorage.getItem('vo_sound_enabled') !== 'false';
        let currentStatus = isServerDestroyed ? 'read' : 'delivered';

        // Pure Web Audio API synthesized chimes (zero external assets)
        let audioCtxInstance = null;
        let lastSoundAt = { sent: 0, received: 0 };
        const knownIncomingMessageIds = new Set();
        let hasCompletedInitialPoll = false;
        let isPollingInFlight = false;
        let pollAbortController = null;

        function getAudioContext() {
            if (!audioCtxInstance) {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (AudioCtx) audioCtxInstance = new AudioCtx();
            }
            return audioCtxInstance;
        }

        function unlockAudioContextOnce() {
            const ctx = getAudioContext();
            if (ctx && ctx.state === 'suspended') {
                ctx.resume().catch(() => {});
            }
        }
        document.addEventListener('pointerdown', unlockAudioContextOnce, { passive: true, once: true });
        document.addEventListener('keydown', unlockAudioContextOnce, { passive: true, once: true });

        function playSound(type) {
            if (!soundAlertsEnabled) return;
            if (type === 'received' && document.hidden) return;
            const nowMs = Date.now();
            const minGap = type === 'received' ? 750 : 120;
            if (nowMs - (lastSoundAt[type] || 0) < minGap) return;

            try {
                const ctx = getAudioContext();
                if (!ctx) return;
                if (ctx.state === 'suspended') {
                    // Attempt resume without queuing stale oscillators while suspended
                    ctx.resume().catch(() => {});
                    return;
                }
                lastSoundAt[type] = nowMs;
                const now = ctx.currentTime;

                if (type === 'sent') {
                    // Subtle outgoing pop chime
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(580, now);
                    osc.frequency.exponentialRampToValueAtTime(880, now + 0.08);
                    gain.gain.setValueAtTime(0.12, now);
                    gain.gain.exponentialRampToValueAtTime(0.001, now + 0.09);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.onended = () => {
                        try { osc.disconnect(); gain.disconnect(); } catch (e) {}
                    };
                    osc.start(now);
                    osc.stop(now + 0.095);
                } else if (type === 'received') {
                    // Incoming two-tone message chime
                    [ { freq: 720, start: 0, dur: 0.1 }, { freq: 1080, start: 0.09, dur: 0.14 } ].forEach(tone => {
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = 'sine';
                        osc.frequency.setValueAtTime(tone.freq, now + tone.start);
                        gain.gain.setValueAtTime(0.14, now + tone.start);
                        gain.gain.exponentialRampToValueAtTime(0.001, now + tone.start + tone.dur);
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.onended = () => {
                            try { osc.disconnect(); gain.disconnect(); } catch (e) {}
                        };
                        osc.start(now + tone.start);
                        osc.stop(now + tone.start + tone.dur + 0.01);
                    });
                }
            } catch (e) {
                console.warn('Audio chime notice:', e);
            }
        }

        function toggleSound() {
            soundAlertsEnabled = !soundAlertsEnabled;
            localStorage.setItem('vo_sound_enabled', soundAlertsEnabled ? 'true' : 'false');
            const label = document.getElementById('soundMenuLabel');
            if (label) label.textContent = `Sound Alerts: ${soundAlertsEnabled ? 'On' : 'Off'}`;
            showToast(`Sound alerts ${soundAlertsEnabled ? 'enabled' : 'muted'}`);
        }

        // Nickname modal methods
        function openNicknameModal() {
            const m = document.getElementById('nicknameModal');
            const inp = document.getElementById('nicknameInput');
            if (inp) inp.value = myChatName;
            if (m) m.classList.remove('hidden');
            setTimeout(() => inp && inp.focus(), 80);
        }

        function closeNicknameModal() {
            const m = document.getElementById('nicknameModal');
            if (m) m.classList.add('hidden');
        }

        function saveNickname() {
            const inp = document.getElementById('nicknameInput');
            const val = inp ? inp.value.trim() : '';
            if (val) {
                myChatName = val;
                localStorage.setItem('vo_chat_name_' + serverToken, val);
                showToast(`Nickname set to "${val}"`);
            }
            closeNicknameModal();
            pollMessages();
        }

        // Privacy Shield methods
        function togglePrivacyShield(force) {
            const overlay = document.getElementById('privacyShieldOverlay');
            const container = document.getElementById('chatMessagesList');
            const label = document.getElementById('shieldMenuLabel');

            if (typeof force === 'boolean') {
                isPrivacyShieldActive = force;
            } else {
                isPrivacyShieldActive = !isPrivacyShieldActive;
            }

            if (isPrivacyShieldActive) {
                if (overlay) overlay.classList.remove('hidden');
                if (container) container.style.filter = 'blur(6px)';
                if (label) label.textContent = 'Disable Privacy Shield';
            } else {
                if (overlay) overlay.classList.add('hidden');
                if (container) container.style.filter = 'none';
                if (label) label.textContent = 'Enable Privacy Shield';
            }
        }

        // Burn / Nuke Chat methods
        function openBurnModal() {
            const m = document.getElementById('burnConfirmModal');
            if (m) m.classList.remove('hidden');
        }

        function closeBurnModal() {
            const m = document.getElementById('burnConfirmModal');
            if (m) m.classList.add('hidden');
        }

        async function confirmBurnChat() {
            closeBurnModal();
            const btn = document.getElementById('confirmBurnBtn');
            if (btn) btn.disabled = true;
            try {
                const response = await fetch(@js(route('notes.destroy', $token)), {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                });
                if (!response.ok) throw new Error();
                showBurnOverlay();
            } catch (e) {
                if (btn) btn.disabled = false;
                alert('Could not shred the files. Please try again.');
            }
        }

        function showBurnOverlay() {
            if (pollingTimer) { clearInterval(pollingTimer); pollingTimer = null; }
            if (pollAbortController) { try { pollAbortController.abort(); } catch (e) {} pollAbortController = null; }
            if (typeof stopAllWaVoiceAudios === 'function') { try { stopAllWaVoiceAudios(); } catch (e) {} }
            if (typeof cancelVoiceRecording === 'function') { try { cancelVoiceRecording(); } catch (e) {} }
            const overlay = document.getElementById('burnChatOverlay');
            if (overlay) overlay.classList.remove('hidden');
        }

        let isUserScrolledUp = false;

        function checkIfScrolledUp() {
            const container = document.getElementById('chat-messages-container');
            if (!container) return;
            const distFromBottom = container.scrollHeight - container.scrollTop - container.clientHeight;
            isUserScrolledUp = distFromBottom > 80;
            const scrollBtn = document.getElementById('scrollToBottomBtn');
            if (scrollBtn) {
                if (isUserScrolledUp) {
                    scrollBtn.classList.remove('hidden');
                } else {
                    scrollBtn.classList.add('hidden');
                }
            }
        }

        // Visual Viewport API (prevents mobile virtual keyboard displacement)
        if (window.visualViewport) {
            const updateViewport = () => {
                const vh = window.visualViewport.height;
                document.documentElement.style.height = `${vh}px`;
                document.body.style.height = `${vh}px`;
                const app = document.getElementById('chat-app-root');
                if (app) app.style.height = `${vh}px`;
                const msgInput = document.getElementById('messageInput');
                if (document.activeElement === msgInput || !isUserScrolledUp) {
                    scrollToBottom();
                }
            };
            window.visualViewport.addEventListener('resize', updateViewport);
            window.visualViewport.addEventListener('scroll', () => window.scrollTo(0, 0));
            updateViewport();
        }

        function scrollToBottom(smooth = false) {
            const container = document.getElementById('chat-messages-container');
            if (!container) return;
            isUserScrolledUp = false;
            const scrollBtn = document.getElementById('scrollToBottomBtn');
            if (scrollBtn) scrollBtn.classList.add('hidden');

            if (smooth) {
                container.scrollTo({ top: container.scrollHeight, behavior: 'smooth' });
            } else {
                container.scrollTop = container.scrollHeight;
            }
        }

        function updateSendButtonVisibility(hasContent) {
            const micBtn = document.getElementById('micBtn');
            const sendBtn = document.getElementById('sendBtn');
            if (!micBtn || !sendBtn) return;

            if (hasContent) {
                micBtn.style.setProperty('display', 'none', 'important');
                micBtn.classList.add('hidden');
                micBtn.classList.remove('flex');

                sendBtn.style.setProperty('display', 'flex', 'important');
                sendBtn.classList.remove('hidden');
                sendBtn.classList.add('flex');
            } else {
                micBtn.style.setProperty('display', 'flex', 'important');
                micBtn.classList.remove('hidden');
                micBtn.classList.add('flex');

                sendBtn.style.setProperty('display', 'none', 'important');
                sendBtn.classList.add('hidden');
                sendBtn.classList.remove('flex');
            }
        }

        // Input state (Microphone vs Send Button)
        function handleInputState(el) {
            if (!el) el = document.getElementById('messageInput');
            if (!el) return;
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 120) + 'px';

            const hasText = el.value.trim().length > 0;
            const hasFile = selectedFile !== null;
            const hasContent = hasText || hasFile;

            updateSendButtonVisibility(hasContent);
            broadcastTyping(hasText);
        }

        function handleKeyDown(e) {
            if (e.key === 'Enter') {
                if (e.altKey || e.shiftKey) {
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
                        handleInputState(textarea);
                    }
                    return;
                }
                e.preventDefault();
                sendChatMessage();
            }
        }

        async function safeCopyToClipboard(text) {
            if (!text) return false;
            if (navigator.clipboard && window.isSecureContext) {
                try {
                    await navigator.clipboard.writeText(text);
                    return true;
                } catch (e) {
                    // Fall back
                }
            }
            try {
                const textArea = document.createElement("textarea");
                textArea.value = text;
                textArea.style.position = "fixed";
                textArea.style.left = "-999999px";
                textArea.style.top = "-999999px";
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();
                const successful = document.execCommand('copy');
                textArea.remove();
                return successful;
            } catch (err) {
                console.error('Copy fallback failed: ', err);
                return false;
            }
        }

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
                <span>${escapeHtml(message)}</span>
            `;
            toast.classList.remove('opacity-0', 'translate-y-3');
            toast.classList.add('opacity-100', 'translate-y-0');
            clearTimeout(toast._timer);
            toast._timer = setTimeout(() => {
                toast.classList.remove('opacity-100', 'translate-y-0');
                toast.classList.add('opacity-0', 'translate-y-3');
            }, 2500);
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
                showToast('Voice recording not supported or requires secure HTTPS/localhost.');
                return;
            }

            try {
                waAudioStream = await navigator.mediaDevices.getUserMedia({ audio: true });
            } catch (err) {
                console.error('Microphone access denied:', err);
                showToast('Microphone permission required to record voice notes.');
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

            // Animate waveform bars with volume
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

            selectedFile = res.file;
            const container = document.getElementById('fileAttachmentBadge');
            const nameEl = document.getElementById('attachedFileName');
            if (container) container.classList.remove('hidden');
            if (nameEl) nameEl.textContent = '🎙 ' + res.file.name;
            updateSendButtonVisibility(true);
        }

        async function finishAndSendVoiceRecording() {
            const res = await stopVoiceRecordingBlob();
            if (!res || !res.file) return;

            selectedFile = res.file;
            updateSendButtonVisibility(true);
            sendChatMessage();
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

                audio.addEventListener('loadedmetadata', () => {
                    const timer = document.getElementById('wa_timer_' + id);
                    if (timer) timer.textContent = formatWaAudioTime(audio.duration);
                });

                audio.addEventListener('timeupdate', () => {
                    updateWaVoiceUi(id, audio.currentTime, audio.duration || 1, item.isPlaying);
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
                const safeDuration = (isFinite(duration) && duration > 0) ? duration : Math.max(currentTime || 0, 1);
                const fraction = currentTime > 0 ? Math.min(1, currentTime / safeDuration) : 0;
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

        function createWaVoicePlayerHtml(audioSrc, fileName, id, isMe) {
            const barsHtml = WA_WAVEFORM_BARS.map(h => `<div class="wa-bar flex-shrink-0 transition-colors duration-150" style="width: 2.5px; height: ${h}px; border-radius: 9999px; background-color: #8696a0;"></div>`).join('');

            return `
                <div class="wa-voice-bubble mb-1.5 p-2 rounded-xl bg-black/25 border border-[#e9edef]/[0.08] select-none w-full max-w-[300px]" id="wa_player_${id}">
                    <div class="flex items-center gap-2.5">
                        <div class="relative w-9 h-9 rounded-full ${isMe ? 'bg-[#005c4b]' : 'bg-[#2a3942]'} flex items-center justify-center flex-shrink-0 text-[#e9edef]">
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

        // Emoji Picker
        function toggleEmojiPicker(forceState) {
            const panel = document.getElementById('emojiPickerPanel');
            const isHidden = forceState !== undefined ? !forceState : !panel.classList.contains('hidden');
            if (isHidden) {
                panel.classList.add('hidden');
            } else {
                panel.classList.remove('hidden');
                document.getElementById('attachDrawer').classList.add('hidden');
            }
        }

        function insertEmoji(emoji) {
            const input = document.getElementById('messageInput');
            const start = input.selectionStart || input.value.length;
            const end = input.selectionEnd || input.value.length;
            input.value = input.value.substring(0, start) + emoji + input.value.substring(end);
            input.selectionStart = input.selectionEnd = start + emoji.length;
            input.focus();
            handleInputState(input);
            toggleEmojiPicker(false);
        }

        function formatSelection(prefix, suffix) {
            const textarea = document.getElementById('messageInput');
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

            handleInputState(textarea);
        }

        function toggleMarkdownModal(show) {
            const modal = document.getElementById('markdownModal');
            if (!modal) return;
            const willOpen = show !== undefined ? show : modal.classList.contains('hidden');
            if (willOpen) {
                modal.classList.remove('hidden');
            } else {
                modal.classList.add('hidden');
            }
        }

        // Attachments
        function toggleAttachDrawer(forceState) {
            const drawer = document.getElementById('attachDrawer');
            const isHidden = forceState !== undefined ? !forceState : !drawer.classList.contains('hidden');
            if (isHidden) {
                drawer.classList.add('hidden');
            } else {
                drawer.classList.remove('hidden');
                document.getElementById('emojiPickerPanel').classList.add('hidden');
            }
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
            renderAttachmentTray();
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


        function pickGallery(append = false) {
            toggleAttachDrawer(false);
            const input = document.getElementById('replyAttachment');
            input.accept = 'image/jpeg,image/png,image/webp,image/gif,image/bmp,image/avif,.heic,.heif';
            input.multiple = true;
            input.click();
        }

        function pickCamera() {
            toggleAttachDrawer(false);
            document.getElementById('replyCameraAttachment').click();
        }

        function formatBytes(bytes) {
            if (!bytes || bytes === 0) return '0 B';
            const k = 1024;
            const sizes = ['B', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
        }

        // Image compression & quality processing (Standard vs HD)
        async function processMediaFile(file) {
            if (!file) return null;

            // HEIC / HEIF conversion
            if (file.name.toLowerCase().endsWith('.heic') || file.name.toLowerCase().endsWith('.heif')) {
                try {
                    const qualityRatio = currentMediaQuality === 'hd' ? 0.95 : 0.78;
                    const blob = await heic2any({ blob: file, toType: 'image/jpeg', quality: qualityRatio });
                    file = new File([blob], file.name.replace(/\.[^/.]+$/, ".jpg"), { type: 'image/jpeg' });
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

        async function addFileToQueue(rawFile) {
            if (!rawFile) return;

            const MAX_FILES = 30;
            const MAX_MEDIA_BYTES = 16 * 1024 * 1024; // 16MB for images and voice notes

            if (selectedFiles.length >= MAX_FILES) {
                showToast('You can select up to 30 attachments at once.');
                return;
            }

            const kind = attachmentKind(rawFile);
            if (!kind) { showToast('Choose an image or use the microphone to record a voice note.'); return; }
            const isAudio = kind === 'audio';

            const processed = isAudio ? rawFile : await processMediaFile(rawFile);
            if (processed.size > MAX_MEDIA_BYTES) {
                showToast('Images and voice notes must be 16 MB or smaller.');
                return;
            }
            const previewUrl = URL.createObjectURL(processed);
            selectedFiles.push({
                file: processed,
                previewUrl: previewUrl,
                is_hd: !isAudio && !!processed.is_hd,
                is_document: false
            });
            selectedFile = selectedFiles.length > 0 ? selectedFiles[0].file : null;

            renderAttachmentTray();
            handleInputState(document.getElementById('messageInput'));
            updateSendButtonVisibility(true);
        }

        function removeFileFromQueue(index) {
            if (index >= 0 && index < selectedFiles.length) {
                try { URL.revokeObjectURL(selectedFiles[index].previewUrl); } catch(e) {}
                selectedFiles.splice(index, 1);
            }
            selectedFile = selectedFiles.length > 0 ? selectedFiles[0].file : null;
            renderAttachmentTray();
            handleInputState(document.getElementById('messageInput'));
            if (selectedFiles.length === 0) {
                updateSendButtonVisibility(false);
            }
        }

        function clearFileAttachment() {
            selectedFiles.forEach(item => {
                try { URL.revokeObjectURL(item.previewUrl); } catch(e) {}
            });
            selectedFiles = [];
            selectedFile = null;
            const strip = document.getElementById('attachedThumbnailsStrip');
            if (strip) strip.innerHTML = '';
            const badge = document.getElementById('fileAttachmentBadge');
            if (badge) badge.classList.add('hidden');
            const input = document.getElementById('replyAttachment');
            if (input) input.value = '';
            const camInput = document.getElementById('replyCameraAttachment');
            if (camInput) camInput.value = '';
            handleInputState(document.getElementById('messageInput'));
            updateSendButtonVisibility(false);
        }

        function renderAttachmentTray() {
            const badge = document.getElementById('fileAttachmentBadge');
            const strip = document.getElementById('attachedThumbnailsStrip');
            const summaryText = document.getElementById('attachedSummaryText');
            const totalSizeEl = document.getElementById('attachedTotalSize');
            const hdToggleBtn = document.getElementById('hdQualityToggleBtn');

            if (!badge || !strip) return;

            if (selectedFiles.length === 0) {
                badge.classList.add('hidden');
                strip.innerHTML = '';
                return;
            }

            badge.classList.remove('hidden');
            strip.innerHTML = '';

            let totalBytes = 0;
            let imgCount = 0;
            let vidCount = 0;
            let docCount = 0;
            let hasMedia = false;

            selectedFiles.forEach((item, idx) => {
                const f = item.file;
                totalBytes += (f.size || 0);
                const isDoc = item.is_document;
                const isImg = !isDoc && f.type && f.type.startsWith('image/');
                const isVid = !isDoc && f.type && (f.type.startsWith('video/') || (f.name && (f.name.endsWith('.mp4') || f.name.endsWith('.mov') || f.name.endsWith('.mkv'))));

                if (isImg) {
                    imgCount++;
                    hasMedia = true;
                } else if (isVid) {
                    vidCount++;
                    hasMedia = true;
                } else {
                    docCount++;
                }

                const card = document.createElement('div');
                card.className = 'relative flex-shrink-0 w-16 h-16 rounded-xl overflow-hidden bg-[#111b21] border border-white/15 group shadow-md';

                if (isImg) {
                    card.innerHTML = `
                        <img src="${item.previewUrl}" class="w-full h-full object-cover select-none" />
                        ${item.is_hd ? '<span class="absolute bottom-1 left-1 px-1 py-0.5 rounded bg-black/75 text-[#00a884] font-mono font-medium text-[9px] border border-[#00a884]/40 select-none">HD</span>' : ''}
                        <button type="button" onclick="removeFileFromQueue(${idx})" class="absolute top-1 right-1 w-4 h-4 rounded-full bg-black/80 hover:bg-[#e5484d] text-white flex items-center justify-center text-[10px] cursor-pointer transition-colors duration-150" title="Remove">×</button>
                    `;
                } else if (isVid) {
                    card.innerHTML = `
                        <video src="${item.previewUrl}" class="w-full h-full object-cover"></video>
                        <div class="absolute inset-0 bg-black/30 flex items-center justify-center pointer-events-none">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                        ${item.is_hd ? '<span class="absolute bottom-1 left-1 px-1 py-0.5 rounded bg-black/75 text-[#00a884] font-mono font-medium text-[9px] border border-[#00a884]/40 select-none">HD</span>' : ''}
                        <button type="button" onclick="removeFileFromQueue(${idx})" class="absolute top-1 right-1 w-4 h-4 rounded-full bg-black/80 hover:bg-[#e5484d] text-white flex items-center justify-center text-[10px] cursor-pointer transition-colors duration-150" title="Remove">×</button>
                    `;
                } else {
                    const ext = (f.name.split('.').pop() || 'FILE').toUpperCase();
                    card.innerHTML = `
                        <div class="w-full h-full flex flex-col items-center justify-center p-1 text-center bg-[#182229]">
                            <span class="text-[10px] font-mono font-medium text-[#00a884] px-1 py-0.5 rounded bg-[#00a884]/15 mb-0.5">${ext}</span>
                            <span class="text-[10px] text-[#8696a0] truncate w-14 leading-tight">${escapeHtml(f.name)}</span>
                        </div>
                        <button type="button" onclick="removeFileFromQueue(${idx})" class="absolute top-1 right-1 w-4 h-4 rounded-full bg-black/80 hover:bg-[#e5484d] text-white flex items-center justify-center text-[10px] cursor-pointer transition-colors duration-150" title="Remove">×</button>
                    `;
                }

                strip.appendChild(card);
            });

            let summaryParts = [];
            if (imgCount > 0) summaryParts.push(`${imgCount} photo${imgCount > 1 ? 's' : ''}`);
            if (vidCount > 0) summaryParts.push(`${vidCount} video${vidCount > 1 ? 's' : ''}`);
            if (docCount > 0) summaryParts.push(`${docCount} document${docCount > 1 ? 's' : ''}`);

            if (summaryText) summaryText.textContent = summaryParts.join(', ') || `${selectedFiles.length} item(s)`;
            if (totalSizeEl) totalSizeEl.textContent = `• ${formatBytes(totalBytes)}`;
            updateHdQualityUI();
        }

        function uploadSingleAttachment(file, tempMsgId, captionText, replyData) {
            return new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                const formData = new FormData();
                formData.append('attachment', file);
                formData.append('content', captionText || '');
                formData.append('sender_name', myChatName || 'Secret Recipient');
                if (replyData) {
                    formData.append('reply_to_id', replyData.id);
                    formData.append('reply_to_sender', replyData.sender);
                    formData.append('reply_to_snippet', replyData.snippet);
                }

                xhr.onload = () => {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        try {
                            const res = JSON.parse(xhr.responseText);
                            resolve(res);
                        } catch (err) {
                            reject(err);
                        }
                    } else {
                        let errMsg = 'Upload failed with status ' + xhr.status;
                        try {
                            const errRes = JSON.parse(xhr.responseText);
                            if (errRes.errors) {
                                const all = [];
                                Object.values(errRes.errors).forEach(e => {
                                    (Array.isArray(e) ? e : [e]).forEach(m => all.push(m.replace(/attachments?\.\d+/gi, 'Attachment')));
                                });
                                if (all.length > 0) errMsg = all.join(' ');
                            } else if (errRes.message) {
                                errMsg = errRes.message.replace(/attachments?\.\d+/gi, 'Attachment');
                            }
                        } catch(e) {}
                        reject(new Error(errMsg));
                    }
                };

                xhr.onerror = () => reject(new Error('Network error during upload'));
                xhr.ontimeout = () => reject(new Error('Upload timed out. Check connection or file size (max 16 MB).'));

                xhr.open('POST', `/n/${serverToken}/messages`, true);
                xhr.timeout = 240000;
                xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.send(formData);
            });
        }

        async function sendSelectedAttachmentsDirectly(files) {
            if (!files || files.length === 0) return;
            const MAX_FILES = 30;
            const MAX_MEDIA_BYTES = 16 * 1024 * 1024; // 16MB for images and voice notes

            if (files.length > MAX_FILES) {
                showToast(`You can send up to ${MAX_FILES} attachments at once.`);
                return;
            }

            const filesToInspect = Array.from(files).slice(0, MAX_FILES);
            const validFiles = [];

            for (let i = 0; i < filesToInspect.length; i++) {
                const rawFile = filesToInspect[i];
                const kind = attachmentKind(rawFile);
                if (!kind) { showToast('Choose an image or use the microphone to record a voice note.'); return; }
                const isAudio = kind === 'audio';

                const processedFile = isAudio ? rawFile : await processMediaFile(rawFile);
                if (processedFile.size > MAX_MEDIA_BYTES) {
                    showToast('Images and voice notes must be 16 MB or smaller.');
                    return;
                }
                validFiles.push(processedFile);
            }

            if (validFiles.length === 0) return;

            const input = document.getElementById('messageInput');
            const captionText = input ? input.value.trim() : '';
            if (input) {
                input.value = '';
                handleInputState(input);
            }
            clearFileAttachment();
            const reply = selectedReply ? { id: selectedReply.id, sender: selectedReply.sender, snippet: selectedReply.snippet } : null;
            cancelReply();

            // Create individual optimistic chat bubbles with loaders for each file immediately
            const queuedTasks = [];
            for (let idx = 0; idx < validFiles.length; idx++) {
                const processed = validFiles[idx];

                const previewUrl = URL.createObjectURL(processed);
                const tempId = 'temp_upload_' + Date.now() + '_' + Math.random().toString(36).substr(2, 6);
                const itemCaption = (idx === 0) ? captionText : '';

                const optMsg = {
                    id: tempId,
                    sender_id: myClientId,
                    sender_name: myChatName || 'You',
                    is_read: false,
                    is_pending: true,
                    content: itemCaption,
                    file: {
                        name: processed.name,
                        mime: processed.type,
                        size: processed.size,
                        data: previewUrl,
                        is_document: false,
                        is_uploading: true
                    },
                    reply: (idx === 0 && reply) ? reply : null,
                    created_at: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false })
                };

                messagesStore.push(optMsg);
                queuedTasks.push({ file: processed, previewUrl, tempId, caption: itemCaption, reply: (idx === 0 ? reply : null) });
            }

            renderAllMessages(true);
            scrollToBottom(true);

            // Upload sequentially so large files never contend for memory/locks or hit rate limits
            for (const task of queuedTasks) {
                try {
                    const data = await uploadSingleAttachment(task.file, task.tempId, task.caption, task.reply);
                    if (data.success && (data.message || (data.messages && data.messages.length > 0))) {
                        const serverMsg = data.message || data.messages[0];
                        knownIncomingMessageIds.add(serverMsg.id);
                        const idx = messagesStore.findIndex(m => m.id === task.tempId);
                        if (idx !== -1) {
                            messagesStore[idx] = serverMsg;
                        } else {
                            messagesStore.push(serverMsg);
                        }
                        playSound('sent');
                        lastMessagesSnapshot = buildMessagesSnapshot(messagesStore, true);
                        renderAllMessages(true);
                        scrollToBottom(true);
                    } else {
                        throw new Error(data.message || 'Upload failed');
                    }
                } catch (err) {
                    console.error('Upload failed for', task.file.name, err);
                    const idx = messagesStore.findIndex(m => m.id === task.tempId);
                    if (idx !== -1) {
                        messagesStore.splice(idx, 1);
                        renderAllMessages(true);
                    }
                    showToast(err.message || `Failed to upload "${task.file.name}". Please try again.`);
                } finally {
                    try { if (task.previewUrl) URL.revokeObjectURL(task.previewUrl); } catch (e) {}
                }
            }
        }

        async function handleFileSelected(input) {
            if (!input.files || input.files.length === 0) return;
            const files = Array.from(input.files);
            input.value = '';
            toggleAttachDrawer(false);
            await sendSelectedAttachmentsDirectly(files);
        }

        function setupClipboardAndDrop() {
            // Clipboard Paste (Ctrl+V) for images / files - instant select & send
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
                    showToast('Sending pasted image...');
                    await sendSelectedAttachmentsDirectly(files);
                }
            });

            // Drag and Drop - instant select & send
            const dropZone = document.getElementById('noteCard');
            const overlay = document.getElementById('dragDropOverlay');
            if (dropZone) {
                let dragCounter = 0;
                ['dragenter', 'dragover'].forEach(eventName => {
                    dropZone.addEventListener(eventName, (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                    });
                });

                dropZone.addEventListener('dragenter', (e) => {
                    dragCounter++;
                    if (overlay) overlay.classList.remove('hidden');
                });

                dropZone.addEventListener('dragleave', (e) => {
                    dragCounter--;
                    if (dragCounter <= 0) {
                        dragCounter = 0;
                        if (overlay) overlay.classList.add('hidden');
                    }
                });

                dropZone.addEventListener('drop', async (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dragCounter = 0;
                    if (overlay) overlay.classList.add('hidden');

                    if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                        const files = Array.from(e.dataTransfer.files);
                        showToast(`Sending ${files.length} attached file(s)...`);
                        await sendSelectedAttachmentsDirectly(files);
                    }
                });
            }

            // Auto Privacy Shield on tab change & pause/resume polling cleanly
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    togglePrivacyShield(true);
                } else if (!isServerDestroyed) {
                    pollMessages();
                }
            });
        }

        // Location Modal
        function openLocationModal() {
            toggleAttachDrawer(false);
            const input = document.getElementById('manualLocationInput');
            if (input) input.value = '';
            document.getElementById('locationModal').classList.remove('hidden');
        }
        function closeLocationModal() {
            document.getElementById('locationModal').classList.add('hidden');
        }
        function shareGpsLocation() {
            closeLocationModal();
            if (navigator.geolocation) {
                showToast('Fetching GPS coordinates...');
                navigator.geolocation.getCurrentPosition(pos => {
                    const lat = pos.coords.latitude.toFixed(6);
                    const lng = pos.coords.longitude.toFixed(6);
                    const mapUrl = `https://maps.google.com/?q=${lat},${lng}`;
                    const input = document.getElementById('messageInput');
                    input.value = `📍 Current Location: ${mapUrl}`;
                    handleInputState(input);
                    sendChatMessage();
                }, (err) => {
                    showToast('Could not access GPS. Please type place name.');
                    openLocationModal();
                }, { timeout: 10000 });
            } else {
                showToast('Geolocation is not supported by your browser.');
            }
        }
        function sendManualLocation() {
            const input = document.getElementById('manualLocationInput');
            const val = input ? input.value.trim() : '';
            if (!val) return;
            closeLocationModal();
            const mapUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(val)}`;
            const msgInput = document.getElementById('messageInput');
            msgInput.value = `📍 Location: ${val}\n${mapUrl}`;
            handleInputState(msgInput);
            sendChatMessage();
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

        function openInitialGallery(startIndex = 0) {
            if (window._mediaGalleries && window._mediaGalleries['initial'] && window._mediaGalleries['initial'].length > 0) {
                openGalleryModal(window._mediaGalleries['initial'], startIndex);
            } else if (typeof initialFiles !== 'undefined' && initialFiles && initialFiles.length > 0) {
                const items = initialFiles.map(f => {
                    const isVid = f.mime && (f.mime.startsWith('video/') || (f.name && (f.name.endsWith('.mp4') || f.name.endsWith('.mov') || f.name.endsWith('.mkv'))));
                    const itSrc = (f.data && (f.data.startsWith('blob:') || f.data.startsWith('data:'))) ? f.data : ('data:' + (f.mime || 'application/octet-stream') + ';base64,' + (f.data || ''));
                    return {
                        name: f.name,
                        size: f.size,
                        mime: f.mime,
                        url: itSrc,
                        is_video: !!isVid,
                        is_hd: !!f.is_hd
                    };
                });
                openGalleryModal(items, startIndex);
            } else if (typeof initialFile !== 'undefined' && initialFile) {
                openGalleryModal([{
                    name: initialFile.name,
                    size: initialFile.size,
                    mime: initialFile.mime,
                    url: (initialFile.data && (initialFile.data.startsWith('blob:') || initialFile.data.startsWith('data:'))) ? initialFile.data : ('data:' + (initialFile.mime || 'application/octet-stream') + ';base64,' + (initialFile.data || '')),
                    is_video: !!(initialFile.mime && initialFile.mime.startsWith('video/'))
                }], 0);
            }
        }
        window.openInitialGallery = openInitialGallery;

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

        async function ctxShare() {
            closeContextMenus();
            const msg = findMessageById(activeCtxMessageId);
            if (!msg) return;

            if (msg.file) {
                const fileUrl = msg.file.url || (msg.file.data ? `data:${msg.file.mime};base64,${msg.file.data}` : '');
                shareAttachmentFile(msg.file.name, fileUrl, msg.file.mime);
            } else if (msg.content) {
                if (navigator.share) {
                    try {
                        await navigator.share({
                            title: 'Message',
                            text: msg.content
                        });
                        return;
                    } catch (e) {
                        if (e.name === 'AbortError') return;
                    }
                }
                safeCopyToClipboard(msg.content, null, 'Message copied to clipboard for sharing!');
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

        function getPdfBlobUrl(base64OrUrl) {
            if (!base64OrUrl) return '';
            if (base64OrUrl.startsWith('blob:')) return base64OrUrl;
            try {
                let base64 = base64OrUrl;
                if (base64OrUrl.includes(',')) {
                    base64 = base64OrUrl.split(',')[1];
                }
                const binary = atob(base64);
                const bytes = new Uint8Array(binary.length);
                for (let i = 0; i < binary.length; i++) {
                    bytes[i] = binary.charCodeAt(i);
                }
                const blob = new Blob([bytes], { type: 'application/pdf' });
                return URL.createObjectURL(blob);
            } catch (e) {
                console.error('Error generating PDF blob URL:', e);
                return base64OrUrl;
            }
        }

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
                    <span>${timeOverlay.time || ''}</span>
                    ${timeOverlay.isMe ? (timeOverlay.ticks || '') : ''}
                </div>
            ` : '';

            if (total === 1) {
                const item = mediaItems[0];
                const isVid = item.is_video;
                const isUploading = !!item.is_uploading;
                const clickAction = (isVid || isUploading) ? '' : `openGalleryModal(window._mediaGalleries['${galleryId}'], 0)`;
                return `
                    <div class="relative w-full max-h-80 overflow-hidden ${mediaRadiusClass} bg-black/40 flex items-center justify-center ${(isVid || isUploading) ? '' : 'cursor-pointer group/img'}" onclick="${clickAction}">
                        ${isVid ? `
                            <video src="${item.url}" ${isUploading ? 'muted' : 'controls'} playsinline preload="metadata" class="w-full max-h-80 object-contain ${mediaRadiusClass}"></video>
                        ` : `
                            <img src="${item.url}" class="w-full max-h-80 object-contain ${mediaRadiusClass} select-none" />
                        `}
                        ${item.is_hd ? `
                            <span class="absolute top-2 left-2 px-1.5 py-0.5 rounded bg-black/75 border border-[#e9edef]/20 text-xs font-mono font-medium text-[#e9edef] select-none pointer-events-none z-10">
                                HD
                            </span>
                        ` : ''}
                        ${isUploading ? `
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center select-none pointer-events-none z-20">
                                <div class="w-10 h-10 rounded-full bg-black/70 border border-[#e9edef]/20 flex items-center justify-center text-[#00a884]">
                                    <svg class="w-6 h-6 text-[#00a884] animate-spin" viewBox="0 0 24 24" fill="none">
                                        <circle class="opacity-25" cx="12" cy="12" r="9" stroke="white" stroke-width="2.5"></circle>
                                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" stroke-dasharray="42" stroke-dashoffset="20" stroke-linecap="round"></circle>
                                    </svg>
                                </div>
                            </div>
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
                        ${item.is_uploading ? `
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center select-none pointer-events-none z-20">
                                <div class="w-9 h-9 rounded-full bg-black/70 border border-[#e9edef]/20 flex items-center justify-center text-[#00a884]">
                                    <svg class="w-5 h-5 animate-spin text-[#00a884]" viewBox="0 0 24 24" fill="none">
                                        <circle class="opacity-25" cx="12" cy="12" r="9" stroke="white" stroke-width="2.5"></circle>
                                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" stroke-dasharray="42" stroke-dashoffset="20" stroke-linecap="round"></circle>
                                    </svg>
                                </div>
                            </div>
                        ` : ''}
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

            const clickAction = (isPdf && !isUploading) ? `openPdfModal('${escapeHtml(doc.name)}', '${formatBytes(doc.size)}', '${doc.url}')` : '';

            return `
                <div class="relative mb-1.5 p-2.5 rounded-xl bg-black/20 border border-[#e9edef]/[0.08] flex items-center justify-between gap-3 text-xs select-none">
                    <div class="flex items-center gap-2.5 min-w-0 flex-1 ${(isPdf && !isUploading) ? 'cursor-pointer hover:opacity-90 transition-opacity' : ''}" onclick="${clickAction}">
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
                        ${(isPdf && !isUploading) ? `
                            <button type="button" onclick="openPdfModal('${escapeHtml(doc.name)}', '${formatBytes(doc.size)}', '${doc.url}')" class="p-1.5 rounded-md text-[#8696a0] hover:text-[#00a884] hover:bg-white/10 transition-colors cursor-pointer" title="Preview ${escapeHtml(doc.name)}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        ` : ''}
                        ${!isUploading ? `
                            <button type="button" onclick="event.stopPropagation(); shareAttachmentFile('${escapeHtml(doc.name)}', '${doc.url}', '${doc.mime || ''}')" class="p-1.5 rounded-md text-[#8696a0] hover:text-white hover:bg-white/10 transition-colors cursor-pointer" title="Share ${escapeHtml(doc.name)}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                            </button>
                            <a href="${doc.url}" download="${escapeHtml(doc.name)}" onclick="event.stopPropagation()" class="p-1.5 rounded-md text-[#8696a0] hover:text-white hover:bg-white/10 transition-colors cursor-pointer" title="Download ${escapeHtml(doc.name)}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            </a>
                        ` : `
                            <div class="w-8 h-8 rounded-full flex items-center justify-center bg-black/30 text-[#00a884] flex-shrink-0 select-none shadow-sm" title="Uploading">
                                <svg class="w-4 h-4 animate-spin text-[#00a884]" viewBox="0 0 24 24" fill="none">
                                    <circle class="opacity-20" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5"></circle>
                                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" stroke-dasharray="40" stroke-dashoffset="25" stroke-linecap="round"></circle>
                                </svg>
                            </div>
                        `}
                    </div>
                </div>
            `;
        }

        // Group consecutive media attachments into WhatsApp album layouts
        function groupMessagesForRendering(messages) {
            const result = [];
            let i = 0;
            while (i < messages.length) {
                const msg = messages[i];
                if (msg.is_group && msg.media_items && msg.media_items.length > 0) {
                    result.push(msg);
                    i++;
                    continue;
                }

                if (msg.files && msg.files.length > 1 && (!msg.media_items || msg.media_items.length === 0)) {
                    const mItems = [];
                    msg.files.forEach((f, idx) => {
                        const isDoc = f.is_document || false;
                        const isImg = !isDoc && f.mime && f.mime.startsWith('image/');
                        const isVid = !isDoc && f.mime && (f.mime.startsWith('video/') || (f.name && (f.name.endsWith('.mp4') || f.name.endsWith('.mov') || f.name.endsWith('.mkv') || f.name.endsWith('.m4v'))));
                        if (isImg || isVid) {
                            const itSrc = (f.data && (f.data.startsWith('blob:') || f.data.startsWith('data:'))) ? f.data : ('data:' + (f.mime || 'application/octet-stream') + ';base64,' + (f.data || ''));
                            mItems.push({
                                name: f.name,
                                size: f.size,
                                mime: f.mime,
                                url: itSrc,
                                is_video: !!isVid,
                                is_hd: !!f.is_hd,
                                msg_id: msg.id + '_' + idx
                            });
                        }
                    });
                    if (mItems.length > 1) {
                        msg.is_group = true;
                        msg.media_items = mItems;
                        result.push(msg);
                        i++;
                        continue;
                    }
                }

                if (msg.is_deleted || !msg.file || msg.file.is_document || msg.is_pending || (msg.file && msg.file.is_uploading)) {
                    result.push(msg);
                    i++;
                    continue;
                }

                const f = msg.file;
                const isImg = f.mime && f.mime.startsWith('image/');
                const isVid = f.mime && (f.mime.startsWith('video/') || (f.name && (f.name.endsWith('.mp4') || f.name.endsWith('.mov') || f.name.endsWith('.mkv') || f.name.endsWith('.m4v'))));
                const isAudio = f.mime && (f.mime.startsWith('audio/') || (f.name && (f.name.endsWith('.webm') || f.name.endsWith('.ogg') || f.name.endsWith('.wav') || f.name.endsWith('.mp3') || f.name.endsWith('.m4a'))));

                if (isAudio || (!isImg && !isVid)) {
                    result.push(msg);
                    i++;
                    continue;
                }

                // Look ahead for consecutive media attachments from same sender in the same batch
                const group = [msg];
                let j = i + 1;
                while (j < messages.length) {
                    const next = messages[j];
                    if (next.is_deleted || !next.file || next.file.is_document || next.is_pending || (next.file && next.file.is_uploading)) break;
                    if (next.sender_id !== msg.sender_id) break;

                    // If either has a caption, do not group - each captioned photo gets its own chat bubble
                    if ((msg.content && msg.content.trim()) || (next.content && next.content.trim())) break;

                    // If sent at different times (attached/sent later), do not group into the same bubble
                    if (msg.created_at_raw && next.created_at_raw) {
                        const t1 = new Date(msg.created_at_raw).getTime();
                        const t2 = new Date(next.created_at_raw).getTime();
                        if (Math.abs(t2 - t1) > 2500) break;
                    }

                    const nextF = next.file;
                    const nextIsImg = nextF.mime && nextF.mime.startsWith('image/');
                    const nextIsVid = nextF.mime && (nextF.mime.startsWith('video/') || (nextF.name && (nextF.name.endsWith('.mp4') || nextF.name.endsWith('.mov') || nextF.name.endsWith('.webm') || nextF.name.endsWith('.mkv') || nextF.name.endsWith('.m4v'))));
                    if (!nextIsImg && !nextIsVid) break;

                    group.push(next);
                    j++;
                }

                if (group.length > 1) {
                    const mediaItems = group.map(m => {
                        const itFile = m.file;
                        const itSrc = (itFile.data && (itFile.data.startsWith('blob:') || itFile.data.startsWith('data:')))
                            ? itFile.data
                            : ('data:' + (itFile.mime || 'application/octet-stream') + ';base64,' + (itFile.data || ''));
                        const itVid = itFile.mime && (itFile.mime.startsWith('video/') || (itFile.name && (itFile.name.endsWith('.mp4') || itFile.name.endsWith('.mov') || itFile.name.endsWith('.webm') || itFile.name.endsWith('.mkv') || itFile.name.endsWith('.m4v'))));
                        const itHd = itFile.is_hd || (itFile.name && (itFile.name.includes('_HD.') || itFile.name.includes('_hd.') || itFile.name.includes('[HD]')));
                        return {
                            name: itFile.name,
                            size: itFile.size,
                            mime: itFile.mime,
                            url: itSrc,
                            is_video: !!itVid,
                            is_hd: !!itHd,
                            msg_id: m.id
                        };
                    });

                    const captions = group.map(m => (m.content || '').trim()).filter(Boolean);
                    result.push({
                        is_group: true,
                        group_ids: group.map(m => m.id),
                        id: group[0].id,
                        sender_id: group[0].sender_id,
                        sender_name: group[0].sender_name,
                        is_read: group[group.length - 1].is_read,
                        read_at: group[group.length - 1].read_at,
                        is_pending: group.some(m => m.is_pending),
                        content: captions.join('\n'),
                        media_items: mediaItems,
                        reply: group[0].reply,
                        reaction: group[0].reaction,
                        created_at: group[group.length - 1].created_at
                    });
                    i = j;
                } else {
                    result.push(msg);
                    i++;
                }
            }
            return result;
        }

        // Reply System
        function startReply(msgId, senderName, snippet) {
            selectedReply = { id: msgId, sender: senderName, snippet: snippet };
            document.getElementById('replyPreviewSender').textContent = senderName;
            document.getElementById('replyPreviewText').textContent = snippet;
            document.getElementById('replyPreviewBar').classList.remove('hidden');
            document.getElementById('messageInput').focus();
        }

        function cancelReply() {
            selectedReply = null;
            document.getElementById('replyPreviewBar').classList.add('hidden');
        }

        function findMessageById(id) {
            if (!id) return null;
            return messagesStore.find(m => m.id === id || (id.startsWith('msg_init_') && m.is_initial));
        }

        // Emoji dataset for in-window React Modal
        const REACTION_EMOJIS = [
            { emoji: '👍', name: 'thumbs up like approve yes ok' },
            { emoji: '❤️', name: 'heart love red' },
            { emoji: '😂', name: 'laugh joy tears lol haha' },
            { emoji: '😮', name: 'surprise wow shock open mouth' },
            { emoji: '😢', name: 'sad tear cry unhappy' },
            { emoji: '🙏', name: 'pray please thanks namaste' },
            { emoji: '🔥', name: 'fire lit hot flame' },
            { emoji: '👏', name: 'clap applause bravo hands' },
            { emoji: '🎉', name: 'party celebration congrats celebrate popper' },
            { emoji: '💯', name: '100 hundred perfect score' },
            { emoji: '🚀', name: 'rocket fast space blast' },
            { emoji: '😍', name: 'heart eyes love adore smiling' },
            { emoji: '🥰', name: 'hearts face affection warm' },
            { emoji: '😘', name: 'kiss blow blowing love' },
            { emoji: '🥳', name: 'partying celebration hat yay' },
            { emoji: '✨', name: 'sparkles shiny stars magic' },
            { emoji: '👀', name: 'eyes looking watch see' },
            { emoji: '🤝', name: 'handshake deal agree partner' },
            { emoji: '🙌', name: 'raising hands hooray praise' },
            { emoji: '💔', name: 'broken heart heartbreak sad' },
            { emoji: '😴', name: 'sleep sleepy zzz tired' },
            { emoji: '🤯', name: 'mind blown exploding head shock' },
            { emoji: '💩', name: 'poo poop funny' },
            { emoji: '🤐', name: 'zipper secret quiet silent mouth' },
            { emoji: '🤩', name: 'star eyes starry excited' },
            { emoji: '🤗', name: 'hug hugging care warm' },
            { emoji: '🤫', name: 'shh quiet secret hush' },
            { emoji: '🤔', name: 'thinking hmm wonder ponder' },
            { emoji: '😎', name: 'sunglasses cool awesome chill' },
            { emoji: '😇', name: 'halo angel innocent' },
            { emoji: '🥺', name: 'pleading puppy eyes please beg' },
            { emoji: '😭', name: 'sob crying weep loud' },
            { emoji: '😡', name: 'angry rage mad red' },
            { emoji: '😱', name: 'screaming fear scared terror' },
            { emoji: '💀', name: 'skull dead skeleton laugh' },
            { emoji: '💪', name: 'muscle flex strong power' },
            { emoji: '👌', name: 'ok hand perfect nice' },
            { emoji: '✌️', name: 'peace victory two' },
            { emoji: '🤞', name: 'crossed fingers luck hope wish' },
            { emoji: '🤟', name: 'love you gesture rock' },
            { emoji: '🤙', name: 'call me hand shaka' },
            { emoji: '👋', name: 'wave hello hi bye' },
            { emoji: '💡', name: 'light bulb idea smart' },
            { emoji: '🎯', name: 'bullseye target goal direct' },
            { emoji: '⭐', name: 'star gold favorite rate' },
            { emoji: '👑', name: 'crown king queen royalty win' },
            { emoji: '🏆', name: 'trophy champion winner prize' },
            { emoji: '💎', name: 'diamond gem jewel precious' },
            { emoji: '🍕', name: 'pizza food snack slice' },
            { emoji: '☕', name: 'coffee tea cup warm' },
            { emoji: '🍻', name: 'beer cheers drink mugs' },
            { emoji: '💰', name: 'money cash bag dollar' },
            { emoji: '🔒', name: 'lock locked secure safe' },
            { emoji: '✅', name: 'check tick green mark yes' },
            { emoji: '❌', name: 'cross cancel x red no' },
            { emoji: '⚡', name: 'lightning bolt fast electric power' }
        ];

        function renderReactionEmojis(filter) {
            const list = document.getElementById('reactionEmojiList');
            if (!list) return;

            const q = (filter || '').trim().toLowerCase();
            const matched = q ? REACTION_EMOJIS.filter(e => e.emoji.includes(q) || e.name.includes(q)) : REACTION_EMOJIS;

            if (matched.length === 0) {
                list.innerHTML = `<div class="col-span-full py-6 text-center text-xs text-[#8696a0]">No matching emoji found</div>`;
                return;
            }

            list.innerHTML = matched.map(item => `
                <button type="button" onclick="pickModalReaction('${item.emoji}')" class="hover:bg-[#2a3942] rounded-lg p-1.5 transition-colors duration-150 cursor-pointer leading-none" title="${item.emoji}">
                    ${item.emoji}
                </button>
            `).join('');
        }

        function filterReactionEmojis(val) {
            const clearBtn = document.getElementById('clearReactionSearchBtn');
            if (clearBtn) {
                if (val && val.length > 0) clearBtn.classList.remove('hidden');
                else clearBtn.classList.add('hidden');
            }
            renderReactionEmojis(val);
        }

        function clearReactionSearch() {
            const input = document.getElementById('reactionEmojiSearch');
            if (input) {
                input.value = '';
                input.focus();
            }
            filterReactionEmojis('');
        }

        function openReactionModal(e) {
            if (e && e.stopPropagation) e.stopPropagation();
            closeContextMenus();
            const modal = document.getElementById('reactionEmojiModal');
            if (!modal) return;

            const msg = findMessageById(activeCtxMessageId);
            const removeBtn = document.getElementById('removeReactionBtn');
            if (removeBtn) {
                if (msg && msg.reaction) {
                    removeBtn.classList.remove('hidden');
                    removeBtn.textContent = `Remove reaction (${msg.reaction})`;
                } else {
                    removeBtn.classList.add('hidden');
                }
            }

            const searchInput = document.getElementById('reactionEmojiSearch');
            if (searchInput) searchInput.value = '';
            const clearBtn = document.getElementById('clearReactionSearchBtn');
            if (clearBtn) clearBtn.classList.add('hidden');

            renderReactionEmojis('');
            modal.classList.remove('hidden');
            setTimeout(() => {
                if (searchInput) searchInput.focus();
            }, 60);
        }

        function closeReactionModal() {
            const modal = document.getElementById('reactionEmojiModal');
            if (modal) modal.classList.add('hidden');
        }

        async function pickModalReaction(emoji) {
            closeReactionModal();
            await sendReaction(emoji);
        }

        async function removeActiveReaction() {
            closeReactionModal();
            await sendReaction('');
        }

        // Mobile Touch & Long-Press Handler for Reactions & Options
        function attachLongPressHandler(el, msgId) {
            if (!el) return;
            let touchTimer = null;
            let startX = 0, startY = 0;

            el.addEventListener('touchstart', (e) => {
                if (e.target.closest('button') || e.target.closest('a') || e.target.closest('audio') || e.target.closest('video') || e.target.closest('input')) return;
                const touch = e.touches[0];
                startX = touch.clientX;
                startY = touch.clientY;
                touchTimer = setTimeout(() => {
                    if (navigator.vibrate) try { navigator.vibrate(40); } catch(err) {}
                    openMsgReact(e, msgId);
                }, 350);
            }, { passive: true });

            el.addEventListener('touchmove', (e) => {
                if (!touchTimer) return;
                const touch = e.touches[0];
                if (Math.abs(touch.clientX - startX) > 10 || Math.abs(touch.clientY - startY) > 10) {
                    clearTimeout(touchTimer);
                    touchTimer = null;
                }
            }, { passive: true });

            el.addEventListener('touchend', () => {
                if (touchTimer) {
                    clearTimeout(touchTimer);
                    touchTimer = null;
                }
            });

            el.addEventListener('touchcancel', () => {
                if (touchTimer) {
                    clearTimeout(touchTimer);
                    touchTimer = null;
                }
            });
        }

        // Context Menu & Quick Reactions (Strictly positioned inside message window)
        function openMsgReact(e, msgId) {
            if (e && e.stopPropagation) e.stopPropagation();
            closeContextMenus();
            closeReactionModal();
            activeCtxMessageId = msgId;

            const card = document.getElementById('noteCard');
            const quickBar = document.getElementById('quickReactionBar');
            if (!card || !quickBar) return;

            const cardRect = card.getBoundingClientRect();
            const idToFind = msgId.startsWith('msg_') ? msgId : ('msg_' + msgId);
            let bubble = document.getElementById(idToFind) || document.getElementById(msgId);
            if (!bubble && e && e.target) {
                bubble = e.target.closest('.msg-bubble-group') || e.target.closest('.msg-bubble-wrapper');
            }

            if (bubble) {
                const bubbleGroup = bubble.classList.contains('msg-bubble-group') ? bubble : (bubble.querySelector('.msg-bubble-group') || bubble);
                const bubbleRect = bubbleGroup.getBoundingClientRect();
                const barWidth = 240;
                let left = (bubbleRect.left - cardRect.left) + (bubbleRect.width / 2) - (barWidth / 2);
                let top = (bubbleRect.top - cardRect.top) - 46;

                // Clamp horizontally inside the message window
                left = Math.max(10, Math.min(left, cardRect.width - barWidth - 10));

                // If bubble is too close to top of card, flip below bubble
                if (top < 10) {
                    top = (bubbleRect.bottom - cardRect.top) + 8;
                }

                quickBar.style.left = Math.round(left) + 'px';
                quickBar.style.top = Math.round(top) + 'px';
                quickBar.classList.remove('hidden');
            }
        }

        let lastTouchInteractionTime = 0;
        document.addEventListener('touchstart', () => {
            lastTouchInteractionTime = Date.now();
        }, { passive: true });

        // Touch & Hold opens ONLY the reaction bar. Sub-menu is opened exclusively via drop-down icon.
        function handleBubbleContextMenu(e, msgId) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            const isTouch = (Date.now() - lastTouchInteractionTime < 1500) ||
                            (e && e.pointerType === 'touch') ||
                            (window.matchMedia && window.matchMedia('(pointer: coarse)').matches && !window.matchMedia('(pointer: fine)').matches);

            if (isTouch) {
                // Open quick reaction bar ONLY, never the sub-menu!
                openMsgReact(e, msgId);
                return;
            }

            // Desktop mouse right-click opens the sub-menu
            openMsgMenu(e, msgId);
        }

        function openMsgMenu(e, msgId) {
            if (e && e.stopPropagation) e.stopPropagation();
            closeContextMenus();
            closeReactionModal();
            activeCtxMessageId = msgId;

            const msg = findMessageById(msgId);
            const deleteLabel = document.getElementById('ctxDeleteLabel');
            if (deleteLabel) {
                deleteLabel.textContent = 'Delete';
            }

            const card = document.getElementById('noteCard');
            const menu = document.getElementById('msgContextMenu');
            if (!card || !menu) return;

            const cardRect = card.getBoundingClientRect();
            let clientX = e.clientX || (e.touches && e.touches[0] && e.touches[0].clientX);
            let clientY = e.clientY || (e.touches && e.touches[0] && e.touches[0].clientY);

            if ((!clientX || !clientY) && e && e.target) {
                const targetEl = e.target.closest('button') || e.target;
                const rect = targetEl.getBoundingClientRect();
                clientX = rect.left + rect.width / 2;
                clientY = rect.bottom;
            }
            if (!clientX) clientX = 100;
            if (!clientY) clientY = 200;

            let x = clientX - cardRect.left;
            let y = clientY - cardRect.top;

            // Clamp inside card
            x = Math.max(10, Math.min(x, cardRect.width - 150));
            y = Math.max(10, Math.min(y, cardRect.height - 180));

            menu.style.left = Math.round(x) + 'px';
            menu.style.top = Math.round(y) + 'px';
            menu.classList.remove('hidden');
        }

        function ctxReply() {
            closeContextMenus();
            const msg = findMessageById(activeCtxMessageId);
            if (msg) {
                const isMe = msg.sender_id === myClientId;
                const author = isMe ? 'You' : (serverSenderName || 'Secret Recipient');
                startReply(msg.id, author, (msg.content || (msg.file ? msg.file.name : 'Attachment')).substring(0, 60));
            }
        }

        function ctxReactOpen() {
            closeContextMenus();
            openMsgReact(null, activeCtxMessageId);
        }

        async function ctxCopy() {
            closeContextMenus();
            const msg = findMessageById(activeCtxMessageId);
            if (msg && msg.content) {
                await safeCopyToClipboard(msg.content);
                showToast('Message copied to clipboard!');
            }
        }

        function ctxDelete() {
            closeContextMenus();
            const msg = findMessageById(activeCtxMessageId);
            const btnEveryone = document.getElementById('btnDeleteEveryone');
            const modalDesc = document.getElementById('deleteMsgModalDesc');
            if (modalDesc) {
                modalDesc.textContent = 'You can delete this message for everyone or remove it just for yourself.';
            }
            if (msg && (msg.sender_id === myClientId || serverCreatorId === myClientId)) {
                btnEveryone.style.display = 'block';
                btnEveryone.classList.remove('hidden');
            } else {
                btnEveryone.style.display = 'none';
                btnEveryone.classList.add('hidden');
            }
            document.getElementById('deleteMsgModal').classList.remove('hidden');
        }

        async function confirmDeleteEveryone() {
            const targetId = activeCtxMessageId;
            closeDeleteMsgModal();
            try {
                const res = await fetch(`/n/${serverToken}/messages/${targetId}`, {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({})
                });
                const data = await res.json();
                if (data.success) {
                    const msg = findMessageById(targetId);
                    if (msg) {
                        msg.is_deleted = true;
                        msg.content = 'This message was deleted';
                        msg.file = null;
                    }
                    renderAllMessages();
                } else if (data.error) {
                    alert(data.error);
                }
            } catch (e) {
                console.error(e);
            }
        }

        function confirmDeleteForMe() {
            const targetId = activeCtxMessageId;
            closeDeleteMsgModal();
            let deletedForMe = JSON.parse(localStorage.getItem('deleted_for_me_' + serverToken) || '[]');
            if (!deletedForMe.includes(targetId)) {
                deletedForMe.push(targetId);
            }
            if (targetId && targetId.startsWith('msg_init_')) {
                deletedForMe.push('msg_init_note');
                if (noteId) deletedForMe.push('msg_init_' + noteId);
            }
            localStorage.setItem('deleted_for_me_' + serverToken, JSON.stringify(deletedForMe));
            renderAllMessages();
        }

        function closeDeleteMsgModal() {
            document.getElementById('deleteMsgModal').classList.add('hidden');
        }

        async function sendReaction(emoji, specificTargetId) {
            const targetId = specificTargetId || activeCtxMessageId;
            closeContextMenus();
            closeReactionModal();
            if (!targetId) return;

            // If toggling same reaction, remove it
            const existingMsg = findMessageById(targetId);
            const targetReaction = (existingMsg && existingMsg.reaction === emoji) ? '' : emoji;

            try {
                const res = await fetch(`/n/${serverToken}/messages/${targetId}/react`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({ reaction: targetReaction })
                });
                const data = await res.json();
                if (data.success) {
                    if (existingMsg) {
                        existingMsg.reaction = data.reaction;
                    }
                    renderAllMessages();
                }
            } catch (e) {
                console.error(e);
            }
        }

        function closeContextMenus() {
            const menu = document.getElementById('msgContextMenu');
            if (menu) menu.classList.add('hidden');
            const bar = document.getElementById('quickReactionBar');
            if (bar) bar.classList.add('hidden');
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('#msgContextMenu') && !e.target.closest('#quickReactionBar') && !e.target.closest('.msg-react-btn')) {
                closeContextMenus();
            }
            if (!e.target.closest('#headerDropdownMenu') && !e.target.closest('#menuToggleBtn')) {
                closeDropdownMenu();
            }
            if (!e.target.closest('#attachDrawer') && !e.target.closest('button[onclick*="toggleAttachDrawer"]')) {
                const drawer = document.getElementById('attachDrawer');
                if (drawer && !drawer.classList.contains('hidden')) drawer.classList.add('hidden');
            }
            if (!e.target.closest('#emojiPickerPanel') && !e.target.closest('button[onclick*="toggleEmojiPicker"]')) {
                const picker = document.getElementById('emojiPickerPanel');
                if (picker && !picker.classList.contains('hidden')) picker.classList.add('hidden');
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeContextMenus();
                closeReactionModal();
                closeDeleteMsgModal();
                closeMediaModal();
                closeLocationModal();
                closeDeleteModal();
                closeDropdownMenu();
                toggleWaInfo(false);
                toggleSearch(false);
                const drawer = document.getElementById('attachDrawer');
                if (drawer && !drawer.classList.contains('hidden')) drawer.classList.add('hidden');
                const picker = document.getElementById('emojiPickerPanel');
                if (picker && !picker.classList.contains('hidden')) picker.classList.add('hidden');
                cancelVoiceRecording();
            }
        });

        // Search in chat
        let searchMatches = [];
        let currentSearchIndex = -1;

        function toggleSearch(show) {
            const bar = document.getElementById('inChatSearchBar');
            if (!bar) return;
            const isHidden = (bar.style.display === 'none' || bar.classList.contains('hidden'));
            const willShow = show !== undefined ? show : isHidden;
            if (willShow) {
                bar.style.setProperty('display', 'flex', 'important');
                bar.classList.remove('hidden');
                setTimeout(() => {
                    const input = document.getElementById('chatSearchInput');
                    if (input) input.focus();
                }, 50);
            } else {
                bar.style.setProperty('display', 'none', 'important');
                bar.classList.add('hidden');
                const input = document.getElementById('chatSearchInput');
                if (input) input.value = '';
                clearSearchHighlights();
            }
        }

        function clearSearchHighlights() {
            searchMatches = [];
            currentSearchIndex = -1;
            const countEl = document.getElementById('searchResultCount');
            if (countEl) countEl.textContent = '';
            document.querySelectorAll('#chatMessagesList .msg-bubble-wrapper').forEach(el => {
                el.style.opacity = '1';
                el.classList.remove('ring-2', 'ring-[#00a884]', 'bg-white/5', 'rounded-2xl');
            });
        }

        function filterChatMessages() {
            const input = document.getElementById('chatSearchInput');
            if (!input) return;
            const q = input.value.toLowerCase().trim();
            const countEl = document.getElementById('searchResultCount');
            searchMatches = [];
            currentSearchIndex = -1;

            if (!q) {
                clearSearchHighlights();
                return;
            }

            const bubbles = document.querySelectorAll('#chatMessagesList .msg-bubble-wrapper');
            bubbles.forEach(el => {
                const text = el.textContent.toLowerCase();
                if (text.includes(q)) {
                    el.style.opacity = '1';
                    searchMatches.push(el);
                } else {
                    el.style.opacity = '0.25';
                    el.classList.remove('ring-2', 'ring-[#00a884]', 'bg-white/5', 'rounded-2xl');
                }
            });

            if (searchMatches.length > 0) {
                currentSearchIndex = 0;
                highlightCurrentSearchMatch();
            } else if (countEl) {
                countEl.textContent = '0 found';
            }
        }

        function highlightCurrentSearchMatch() {
            const countEl = document.getElementById('searchResultCount');
            searchMatches.forEach((el, idx) => {
                if (idx === currentSearchIndex) {
                    el.classList.add('ring-2', 'ring-[#00a884]', 'bg-white/5', 'rounded-2xl');
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else {
                    el.classList.remove('ring-2', 'ring-[#00a884]', 'bg-white/5');
                }
            });
            if (countEl && searchMatches.length > 0) {
                countEl.textContent = `${currentSearchIndex + 1} of ${searchMatches.length}`;
            }
        }

        function jumpSearchMatch(direction) {
            if (searchMatches.length === 0) return;
            currentSearchIndex = (currentSearchIndex + direction + searchMatches.length) % searchMatches.length;
            highlightCurrentSearchMatch();
        }

        function handleSearchKeyDown(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                jumpSearchMatch(e.shiftKey ? -1 : 1);
            } else if (e.key === 'Escape') {
                toggleSearch(false);
            }
        }

        function toggleDropdownMenu(e) {
            if (e) e.stopPropagation();
            document.getElementById('headerDropdownMenu').classList.toggle('hidden');
        }
        function closeDropdownMenu() {
            document.getElementById('headerDropdownMenu').classList.add('hidden');
        }

        function toggleWaInfo(show) {
            const drawer = document.getElementById('waInfoDrawer');
            if (show !== undefined) {
                if (show) drawer.classList.remove('hidden'); else drawer.classList.add('hidden');
            } else {
                drawer.classList.toggle('hidden');
            }
        }

        function openDeleteModal() { document.getElementById('deleteModal').classList.remove('hidden'); }
        function closeDeleteModal() { document.getElementById('deleteModal').classList.add('hidden'); }

        async function copyNote() {
            if (initialContent) {
                await safeCopyToClipboard(initialContent);
                showToast('Message copied to clipboard!');
            }
        }

        function burnAndLeave() {
            const card = document.getElementById('noteCard');
            if (card) card.classList.add('shredding');
            try {
                fetch('/n/' + serverToken, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                });
            } catch(e) {}
            setTimeout(() => {
                window.location.href = "{{ route('notes.create') }}";
            }, 800);
        }

        function escapeHtml(text) {
            if (!text) return '';
            const m = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
            return text.toString().replace(/[&<>"']/g, k => m[k]);
        }

        function renderTicks(msg) {
            const tickId = msg && msg.id ? `id="ticks_${escapeHtml(msg.id)}" ` : '';
            if (msg.is_pending) {
                return `<span ${tickId}class="inline-flex items-center"><svg class="w-3.5 h-3.5 text-[#aebac1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></span>`;
            }
            if (msg.is_read) {
                return `<span ${tickId}class="inline-flex items-center">
                    <svg class="w-4 h-3 text-[#53bdeb]" viewBox="0 0 16 11" fill="currentColor">
                        <path d="M11.15 1.08a.75.75 0 0 0-1.06 0L5.75 5.42 4.41 4.08a.75.75 0 1 0-1.06 1.06l1.86 1.86a.75.75 0 0 0 1.06 0l4.88-4.86a.75.75 0 0 0 0-1.06zm4 0a.75.75 0 0 0-1.06 0L9.75 5.42l-.29-.29a.75.75 0 1 0-1.06 1.06l.82.82a.75.75 0 0 0 1.06 0l4.87-4.87a.75.75 0 0 0 0-1.06z"/>
                    </svg>
                </span>`;
            }
            return `<span ${tickId}class="inline-flex items-center">
                <svg class="w-4 h-3 text-white/70" viewBox="0 0 16 11" fill="currentColor">
                    <path d="M11.15 1.08a.75.75 0 0 0-1.06 0L5.75 5.42 4.41 4.08a.75.75 0 1 0-1.06 1.06l1.86 1.86a.75.75 0 0 0 1.06 0l4.88-4.86a.75.75 0 0 0 0-1.06zm4 0a.75.75 0 0 0-1.06 0L9.75 5.42l-.29-.29a.75.75 0 1 0-1.06 1.06l.82.82a.75.75 0 0 0 1.06 0l4.87-4.87a.75.75 0 0 0 0-1.06z"/>
                </svg>
            </span>`;
        }

        // Render Message Bubbles
        function renderAllMessages(forceScroll = false) {
            // Preserve the server-rendered list of session-bound downloads.
            if (isServerDestroyed && initialFile?.url) return;
            const container = document.getElementById('chatMessagesList');
            if (!container) return;
            const chatScrollContainer = document.getElementById('chat-messages-container');
            const prevScrollTop = chatScrollContainer ? chatScrollContainer.scrollTop : 0;
            const prevScrollHeight = chatScrollContainer ? chatScrollContainer.scrollHeight : 0;

            // Prune transient gallery entries to prevent memory growth across renders
            if (window._mediaGalleries) {
                Object.keys(window._mediaGalleries).forEach(k => {
                    if (k.startsWith('gal_')) delete window._mediaGalleries[k];
                });
            }

            // Stop and release audio if its message was deleted
            const deletedIds = new Set(messagesStore.filter(m => m && m.is_deleted).map(m => String(m.id)));
            if (typeof waActiveAudios !== 'undefined') {
                Object.keys(waActiveAudios).forEach(id => {
                    if (deletedIds.has(String(id))) {
                        const entry = waActiveAudios[id];
                        if (entry && entry.audio) {
                            try { entry.audio.pause(); } catch (e) {}
                        }
                        delete waActiveAudios[id];
                    }
                });
            }

            container.innerHTML = '';
            renderedMessageIds.clear();

            let deletedForMe = [];
            try {
                deletedForMe = JSON.parse(localStorage.getItem('deleted_for_me_' + serverToken) || '[]');
            } catch (e) {}
            deletedForMe.forEach(id => knownIncomingMessageIds.add(String(id)));

            const activeMessages = messagesStore.filter(msg => {
                if (deletedForMe.includes(msg.id)) return false;
                if (msg.is_initial && (deletedForMe.includes('msg_init_note') || (noteId && deletedForMe.includes('msg_init_' + noteId)))) return false;
                return true;
            });

            const renderItems = groupMessagesForRendering(activeMessages);
            renderItems.forEach(item => {
                appendMessageBubble(item);
            });

            // Re-sync playing voice note controls after DOM rebuild
            if (typeof waActiveAudios !== 'undefined') {
                Object.keys(waActiveAudios).forEach(id => {
                    const entry = waActiveAudios[id];
                    if (entry && entry.audio) {
                        updateWaVoiceUi(id, entry.audio.currentTime || 0, entry.audio.duration || 1, !!entry.isPlaying);
                        const speedBtn = document.getElementById('wa_speed_' + id);
                        if (speedBtn && entry.speed) speedBtn.textContent = entry.speed + 'x';
                    }
                });
            }

            if (forceScroll || !isUserScrolledUp) {
                scrollToBottom(false);
            } else if (chatScrollContainer) {
                chatScrollContainer.scrollTop = prevScrollTop + (chatScrollContainer.scrollHeight - prevScrollHeight);
            }
        }

        function appendMessageBubble(msg) {
            if (renderedMessageIds.has(msg.id)) return;
            renderedMessageIds.add(msg.id);
            knownIncomingMessageIds.add(msg.id);
            if (Array.isArray(msg.group_ids)) {
                msg.group_ids.forEach(gid => {
                    renderedMessageIds.add(gid);
                    knownIncomingMessageIds.add(gid);
                });
            }

            const container = document.getElementById('chatMessagesList');
            const isMe = msg.sender_id === myClientId;
            const bubbleWrapper = document.createElement('div');
            bubbleWrapper.id = msg.id.startsWith('msg_') ? msg.id : ('msg_' + msg.id);
            bubbleWrapper.className = `msg-bubble-wrapper flex ${isMe ? 'justify-end' : 'justify-start'} group select-text`;
            bubbleWrapper.setAttribute('oncontextmenu', `handleBubbleContextMenu(event, '${msg.id}');`);

            // If message was deleted
            if (msg.is_deleted) {
                bubbleWrapper.innerHTML = `
                    <div class="relative max-w-[85%] sm:max-w-[70%] bg-[${isMe ? '#005c4b' : '#202c33'}] text-[#8696a0] rounded-xl px-3 py-1.5 shadow-sm border border-white/5 text-[13px] italic flex items-center gap-1.5 select-none">
                        <svg class="w-3.5 h-3.5 text-[#8696a0]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                        <span>This message was deleted</span>
                        <span class="text-[10px] text-[#8696a0]/70 ml-2 not-italic">${msg.created_at || ''}</span>
                    </div>
                `;
                container.appendChild(bubbleWrapper);
                return;
            }

            // Text
            const rawContent = (msg.content || '').trim();
            let parsedText = '';
            if (rawContent) {
                const escaped = escapeHtml(rawContent);
                if (typeof marked !== 'undefined' && typeof DOMPurify !== 'undefined') {
                    parsedText = DOMPurify.sanitize(marked.parse(escaped), {ALLOWED_TAGS: ['a','p','br','strong','em','del','pre','code','ul','ol','li','blockquote'], ALLOWED_ATTR: ['href','title']}).trim();
                    if (parsedText.startsWith('<p>') && parsedText.endsWith('</p>') && parsedText.indexOf('<p>', 3) === -1) {
                        parsedText = parsedText.substring(3, parsedText.length - 4);
                    }
                } else {
                    parsedText = escaped.replace(/(https?:\/\/[^\s<>"'&]+)/i, (match, url) => {
                        let isInternal = false;
                        try {
                            const u = new URL(url, window.location.origin);
                            isInternal = (u.origin === window.location.origin);
                        } catch(e) {}
                        return isInternal ? `<a href="${url}" class="text-[#53bdeb] hover:underline">${url}</a>` : `<a href="${url}" target="_blank" rel="noopener noreferrer" class="text-[#53bdeb] hover:underline">${url}</a>`;
                    }).replace(/\n/g, '<br>');
                }
            }

            const hasCaption = !!parsedText;

            // File HTML (Grouped Album, Single Media, Voice Note, or Document Card)
            let isMediaMsg = false;
            let fileHtml = '';
            const timeOverlay = !hasCaption ? { time: msg.created_at || '', isMe: isMe, ticks: renderTicks(msg) } : null;

            if (msg.is_group && msg.media_items && msg.media_items.length > 0) {
                isMediaMsg = true;
                fileHtml = renderWhatsAppMediaGrid(msg.media_items, isMe, timeOverlay, hasCaption);
                if (msg.files && msg.files.length > 0) {
                    msg.files.forEach(f => {
                        if (f.is_document) {
                            const fileSrc = (f.data && (f.data.startsWith('blob:') || f.data.startsWith('data:'))) ? f.data : ('data:' + (f.mime || 'application/octet-stream') + ';base64,' + (f.data || ''));
                            fileHtml += renderWhatsAppDocumentCard({
                                name: f.name,
                                size: f.size,
                                mime: f.mime,
                                url: fileSrc
                            }, false);
                        }
                    });
                }
            } else if (msg.files && msg.files.length > 1 && (!msg.media_items || msg.media_items.length === 0)) {
                msg.files.forEach(f => {
                    const fileSrc = (f.data && (f.data.startsWith('blob:') || f.data.startsWith('data:'))) ? f.data : ('data:' + (f.mime || 'application/octet-stream') + ';base64,' + (f.data || ''));
                    if (f.is_document) {
                        fileHtml += renderWhatsAppDocumentCard({
                            name: f.name,
                            size: f.size,
                            mime: f.mime,
                            url: fileSrc
                        }, false);
                    }
                });
            } else if (msg.file) {
                const f = msg.file;
                const isDoc = f.is_document || false;
                const isImg = !isDoc && f.mime && f.mime.startsWith('image/');
                const isVideo = !isDoc && f.mime && (f.mime.startsWith('video/') || (f.name && (f.name.endsWith('.mp4') || f.name.endsWith('.mov') || f.name.endsWith('.mkv') || f.name.endsWith('.m4v'))));
                const isAudio = !isDoc && f.mime && (f.mime.startsWith('audio/') || (f.name && (f.name.endsWith('.webm') || f.name.endsWith('.ogg') || f.name.endsWith('.wav') || f.name.endsWith('.mp3') || f.name.endsWith('.m4a'))));
                const isHd = f.is_hd || (f.name && (f.name.includes('_HD.') || f.name.includes('_hd.') || f.name.includes('[HD]')));
                const isUploading = msg.is_pending || f.is_uploading;

                const fileSrc = (f.data && (f.data.startsWith('blob:') || f.data.startsWith('data:'))) ? f.data : ('data:' + (f.mime || 'application/octet-stream') + ';base64,' + (f.data || ''));

                if (isAudio) {
                    fileHtml = createWaVoicePlayerHtml(fileSrc, f.name, msg.id, isMe);
                } else if (isDoc) {
                    fileHtml = renderWhatsAppDocumentCard({
                        name: f.name,
                        size: f.size,
                        mime: f.mime,
                        url: fileSrc
                    }, isUploading);
                } else if (isImg || isVideo) {
                    isMediaMsg = true;
                    fileHtml = renderWhatsAppMediaGrid([{
                        name: f.name,
                        size: f.size,
                        mime: f.mime,
                        url: fileSrc,
                        is_video: !!isVideo,
                        is_hd: !!isHd,
                        is_uploading: !!isUploading
                    }], isMe, timeOverlay, hasCaption);
                }
            }

            // Quoted Reply Card
            let replyHtml = '';
            if (msg.reply && msg.reply.snippet) {
                const replyAuthor = msg.reply.sender || 'Message';
                replyHtml = `
                    <div class="bg-black/25 hover:bg-black/35 border-l-[3.5px] border-[#00a884] rounded-md px-2.5 py-1.5 mb-1.5 cursor-pointer text-left select-none">
                        <div class="text-[11px] font-bold text-[#00a884] flex items-center gap-1.5 leading-tight">
                            <span>${escapeHtml(replyAuthor)}</span>
                        </div>
                        <div class="text-[12px] text-white/80 truncate mt-0.5 leading-snug">${escapeHtml(msg.reply.snippet)}</div>
                    </div>
                `;
            }

            // Reaction Badge
            let reactionBadgeHtml = '';
            if (msg.reaction) {
                reactionBadgeHtml = `
                    <button type="button" onclick="openMsgReact(event, '${msg.id}')" class="absolute -bottom-2.5 ${isMe ? 'left-2' : 'right-2'} px-1.5 py-0.5 rounded-full bg-[#202c33] border border-[#e9edef]/15 text-xs hover:bg-[#2a3942] transition-colors duration-150 cursor-pointer select-none" title="Change or remove reaction">
                        <span>${escapeHtml(msg.reaction)}</span>
                    </button>
                `;
            }

            // Speech Bubble Shell
            const bubblePadding = isMediaMsg ? (hasCaption ? 'pt-0.5 px-0.5 pb-1' : 'p-0.5') : 'px-3.5 pt-2 pb-1.5';
            if (isMe) {
                // Outgoing Bubble (#005c4b)
                bubbleWrapper.className = `msg-bubble-wrapper flex justify-end items-center gap-1.5 group select-text my-1`;
                bubbleWrapper.innerHTML = `
                    <!-- Desktop Hover Actions -->
                    <div class="hidden sm:flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity flex-shrink-0 self-center order-first mr-1">
                        <button type="button" onclick="openMsgReact(event, '${msg.id}')" class="msg-react-btn w-6 h-6 rounded-full bg-[#202c33] hover:bg-[#2a3942] text-[#8696a0] hover:text-[#e9edef] flex items-center justify-center transition-colors duration-150 cursor-pointer select-none" title="React">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 0 1-6.364 0M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z"/></svg>
                        </button>
                    </div>

                    <div class="msg-bubble-group relative max-w-[85%] sm:max-w-[75%] md:max-w-[65%] w-fit min-w-[90px] bg-[#005c4b] text-[#e9edef] rounded-2xl rounded-tr-none ${bubblePadding} shadow-sm border border-white/5 select-text">
                        <!-- Curved Outgoing Tail -->
                        <span class="absolute top-0 -right-[7px] text-[#005c4b] pointer-events-none z-10">
                            <svg width="8" height="13" viewBox="0 0 8 13">
                                <path fill="currentColor" d="M5.188 1H0v11.193l6.467-8.625C7.526 2.156 6.958 1 5.188 1z"/>
                            </svg>
                        </span>

                        <!-- Top Right Down Arrow (Mobile visible, desktop hover) for menu trigger -->
                        <button type="button"
                                onclick="openMsgMenu(event, '${msg.id}')"
                                class="msg-chevron absolute top-1 right-1 w-5 h-5 rounded-full bg-black/15 hover:bg-black/30 active:scale-90 text-white/75 hover:text-white flex items-center justify-center transition-all cursor-pointer z-20 opacity-90 sm:opacity-0 group-hover:opacity-100 select-none"
                                title="Options">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        ${replyHtml}
                        ${fileHtml}
                        ${hasCaption ? `
                            <div class="flow-root text-[14.2px] leading-[19px] text-[#e9edef] break-words ${isMediaMsg ? 'px-2.5 pt-1.5 pb-0.5' : ''}">
                                <span class="note-content inline select-text">${parsedText}</span>
                                <span class="inline-flex items-center gap-1 float-right ml-2.5 mt-1 text-[11px] text-white/70 select-none whitespace-nowrap leading-none align-bottom pointer-events-none">
                                    <span>${msg.created_at || ''}</span>
                                    ${renderTicks(msg)}
                                </span>
                            </div>
                        ` : (!isMediaMsg ? `
                            <div class="flex items-center justify-end gap-1.5 mt-1 px-1 text-[11px] text-white/70 select-none whitespace-nowrap leading-none">
                                <span>${msg.created_at || ''}</span>
                                ${renderTicks(msg)}
                            </div>
                        ` : '')}
                        ${reactionBadgeHtml}
                    </div>
                `;
            } else {
                const incomingName = escapeHtml(msg.sender_name || otherParticipantName || serverSenderName || 'Secret Sender');

                // Incoming Bubble (#202c33)
                bubbleWrapper.className = `msg-bubble-wrapper flex justify-start items-center gap-1.5 group select-text my-1`;
                bubbleWrapper.innerHTML = `
                    <div class="msg-bubble-group relative max-w-[85%] sm:max-w-[75%] md:max-w-[65%] w-fit min-w-[90px] bg-[#202c33] text-[#e9edef] rounded-2xl rounded-tl-none ${bubblePadding} shadow-sm border border-white/5 select-text">
                        <!-- Curved Incoming Tail -->
                        <span class="absolute top-0 -left-[7px] text-[#202c33] pointer-events-none z-10">
                            <svg width="8" height="13" viewBox="0 0 8 13">
                                <path fill="currentColor" d="M2.812 1H8v11.193L1.533 3.568C.474 2.156 1.042 1 2.812 1z"/>
                            </svg>
                        </span>

                        <!-- Top Right Down Arrow (Mobile visible, desktop hover) for menu trigger -->
                        <button type="button"
                                onclick="openMsgMenu(event, '${msg.id}')"
                                class="msg-chevron absolute top-1 right-1 w-5 h-5 rounded-full bg-black/15 hover:bg-black/30 active:scale-90 text-white/75 hover:text-white flex items-center justify-center transition-all cursor-pointer z-20 opacity-90 sm:opacity-0 group-hover:opacity-100 select-none"
                                title="Options">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <!-- Sender label for incoming -->
                        <div class="text-[11px] font-semibold text-[#00a884] mb-0.5 leading-none ${isMediaMsg && !hasCaption ? 'px-2.5 pt-2' : ''}">${incomingName}</div>

                        ${replyHtml}
                        ${fileHtml}
                        ${hasCaption ? `
                            <div class="flow-root text-[14.2px] leading-[19px] text-[#e9edef] break-words ${isMediaMsg ? 'px-2.5 pt-1.5 pb-0.5' : ''}">
                                <span class="note-content inline select-text">${parsedText}</span>
                                <span class="inline-flex items-center gap-1 float-right ml-2.5 mt-1 text-[11px] text-[#8696a0] select-none whitespace-nowrap leading-none align-bottom pointer-events-none">
                                    <span>${msg.created_at || ''}</span>
                                </span>
                            </div>
                        ` : (!isMediaMsg ? `
                            <div class="flex items-center justify-end gap-1.5 mt-1 px-1 text-[11px] text-[#8696a0] select-none whitespace-nowrap leading-none">
                                <span>${msg.created_at || ''}</span>
                            </div>
                        ` : '')}
                        ${reactionBadgeHtml}
                    </div>

                    <!-- Desktop Hover Actions -->
                    <div class="hidden sm:flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity flex-shrink-0 self-center ml-1">
                        <button type="button" onclick="openMsgReact(event, '${msg.id}')" class="msg-react-btn w-6 h-6 rounded-full bg-[#202c33] hover:bg-[#2a3942] text-[#8696a0] hover:text-[#e9edef] flex items-center justify-center transition-colors duration-150 cursor-pointer select-none" title="React">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 0 1-6.364 0M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z"/></svg>
                        </button>
                    </div>
                `;
            }

            container.appendChild(bubbleWrapper);
            attachLongPressHandler(bubbleWrapper, msg.id);
        }

        @include('notes.upload-check')

        // Send Chat Message
        async function sendChatMessage() {
            const input = document.getElementById('messageInput');
            const text = input ? input.value.trim() : '';
            if (!text && selectedFiles.length === 0 && !selectedFile) return;
            const files = selectedFiles.length ? selectedFiles.map(item => item.file) : (selectedFile ? [selectedFile] : []);
            const error = uploadError(files);
            if (error) return showToast(error);

            const sendBtn = document.getElementById('sendBtn');
            if (sendBtn) sendBtn.disabled = true;

            const MAX_FILES = 30;
            const MAX_MEDIA_BYTES = 16 * 1024 * 1024;

            if (selectedFiles.length > MAX_FILES) {
                showToast(`You can select up to ${MAX_FILES} attachments at once.`);
                if (sendBtn) sendBtn.disabled = false;
                return;
            }

            for (const item of selectedFiles) {
                const f = item.file;
                if (f.size > MAX_MEDIA_BYTES) {
                    showToast('Images and voice notes must be 16 MB or smaller.');
                    if (sendBtn) sendBtn.disabled = false;
                    return;
                }
            }

            const formData = new FormData();
            formData.append('content', text);
            formData.append('sender_name', myChatName || 'Secret Recipient');
            if (selectedFiles.length > 1) formData.append('attachment_count', selectedFiles.length);

            if (selectedFiles.length === 1) {
                formData.append('attachment', selectedFiles[0].file);
            } else if (selectedFiles.length > 1) {
                for (let i = 0; i < selectedFiles.length; i++) {
                    formData.append('attachments[]', selectedFiles[i].file);
                }
            } else if (selectedFile) {
                formData.append('attachment', selectedFile);
            }

            if (selectedReply) {
                formData.append('reply_to_id', selectedReply.id);
                formData.append('reply_to_sender', selectedReply.sender);
                formData.append('reply_to_snippet', selectedReply.snippet);
            }

            // Optimistic messages for attachments
            const tempBaseId = 'temp_' + Date.now();
            const createdOptIds = [];
            if (selectedFiles.length > 0) {
                const mediaItems = [];
                const docItems = [];
                selectedFiles.forEach((item, idx) => {
                    const f = item.file;
                    const isDoc = item.is_document;
                    const isImg = !isDoc && f.type && f.type.startsWith('image/');
                    const isVid = !isDoc && f.type && (f.type.startsWith('video/') || (f.name && (f.name.endsWith('.mp4') || f.name.endsWith('.mov') || f.name.endsWith('.mkv'))));
                    if (isImg || isVid) {
                        mediaItems.push({
                            name: f.name,
                            size: f.size,
                            mime: f.type,
                            url: item.previewUrl,
                            is_video: !!isVid,
                            is_hd: !isDoc && !!item.is_hd
                        });
                    } else {
                        docItems.push({
                            name: f.name,
                            size: f.size,
                            mime: f.type,
                            url: item.previewUrl,
                            is_document: true
                        });
                    }
                });

                if (mediaItems.length > 0) {
                    const tempId = tempBaseId + '_media';
                    createdOptIds.push(tempId);
                    if (mediaItems.length === 1) {
                        messagesStore.push({
                            id: tempId,
                            sender_id: myClientId,
                            sender_name: myChatName || 'You',
                            is_read: false,
                            is_pending: true,
                            content: text,
                            file: {
                                name: mediaItems[0].name,
                                mime: mediaItems[0].mime,
                                size: mediaItems[0].size,
                                data: mediaItems[0].url,
                                is_document: false,
                                is_uploading: true
                            },
                            reply: selectedReply ? { id: selectedReply.id, sender: selectedReply.sender, snippet: selectedReply.snippet } : null,
                            created_at: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false })
                        });
                    } else {
                        messagesStore.push({
                            is_group: true,
                            group_ids: [tempId],
                            id: tempId,
                            sender_id: myClientId,
                            sender_name: myChatName || 'You',
                            is_read: false,
                            is_pending: true,
                            content: text,
                            media_items: mediaItems,
                            reply: selectedReply ? { id: selectedReply.id, sender: selectedReply.sender, snippet: selectedReply.snippet } : null,
                            created_at: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false })
                        });
                    }
                }

                docItems.forEach((doc, idx) => {
                    const tempId = tempBaseId + '_doc_' + idx;
                    createdOptIds.push(tempId);
                    messagesStore.push({
                        id: tempId,
                        sender_id: myClientId,
                        sender_name: myChatName || 'You',
                        is_read: false,
                        is_pending: true,
                        content: (mediaItems.length === 0 && idx === 0) ? text : '',
                        file: {
                            name: doc.name,
                            mime: doc.mime,
                            size: doc.size,
                            data: doc.url,
                            is_document: true,
                            is_uploading: true
                        },
                        reply: (mediaItems.length === 0 && idx === 0 && selectedReply) ? { id: selectedReply.id, sender: selectedReply.sender, snippet: selectedReply.snippet } : null,
                        created_at: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false })
                    });
                });

                renderAllMessages(true);
                scrollToBottom(true);
            }

            try {
                const res = await fetch(`/n/${serverToken}/messages`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                let data = {};
                try {
                    data = await res.json();
                } catch (parseErr) {
                    data = { success: false, message: `Server returned status ${res.status}. Check file size (max 16 MB) and try again.` };
                }
                if (res.ok && data.success) {
                    playSound('sent');
                    if (input) input.value = '';
                    clearFileAttachment();
                    cancelReply();
                    if (input) handleInputState(input);

                    if (createdOptIds.length > 0) {
                        for (let i = messagesStore.length - 1; i >= 0; i--) {
                            if (createdOptIds.includes(messagesStore[i].id)) {
                                messagesStore.splice(i, 1);
                            }
                        }
                    }

                    if (data.messages && Array.isArray(data.messages)) {
                        data.messages.forEach(m => {
                            knownIncomingMessageIds.add(m.id);
                            messagesStore.push(m);
                        });
                    } else if (data.message) {
                        knownIncomingMessageIds.add(data.message.id);
                        messagesStore.push(data.message);
                    }

                    lastMessagesSnapshot = buildMessagesSnapshot(messagesStore);
                    renderAllMessages(true);
                    scrollToBottom(true);
                } else {
                    if (createdOptIds.length > 0) {
                        for (let i = messagesStore.length - 1; i >= 0; i--) {
                            if (createdOptIds.includes(messagesStore[i].id)) {
                                messagesStore.splice(i, 1);
                            }
                        }
                        renderAllMessages(true);
                    }
                    showToast(data.message || 'Failed to send attachment. Please try again.');
                }
            } catch (e) {
                console.error(e);
                if (createdOptIds.length > 0) {
                    for (let i = messagesStore.length - 1; i >= 0; i--) {
                        if (createdOptIds.includes(messagesStore[i].id)) {
                            messagesStore.splice(i, 1);
                        }
                    }
                    renderAllMessages(true);
                }
                showToast('Failed to send attachment. Please try again.');
            } finally {
                if (sendBtn) sendBtn.disabled = false;
            }
        }

        // Typing broadcast
        let lastTypingTime = 0;
        async function broadcastTyping(isTyping) {
            const now = Date.now();
            if (now - lastTypingTime < 2000 && isTyping) return;
            lastTypingTime = now;
            try {
                await fetch(`/n/${serverToken}/typing`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({ typing: isTyping })
                });
            } catch (e) {}
        }

        let lastMessagesSnapshot = '';

        // Lightweight snapshot excluding multi-MB base64 blobs so diffing is instant
        function buildMessagesSnapshot(msgs, includeReadState = true) {
            return JSON.stringify((msgs || []).map(m => ({
                id: m.id,
                sender_id: m.sender_id,
                sender_name: m.sender_name,
                is_read: includeReadState ? !!m.is_read : null,
                is_pending: !!m.is_pending,
                is_deleted: !!m.is_deleted,
                content: m.content || '',
                reaction: m.reaction || null,
                has_file: !!m.file,
                files_count: Array.isArray(m.files) ? m.files.length : 0,
                reply_id: m.reply_to_id || (m.reply ? m.reply.id : null)
            })));
        }

        // Polling messages & typing (single-flight, visibility-aware, avoids re-downloading already-loaded media blobs)
        async function pollMessages() {
            if (isPollingInFlight || isServerDestroyed) return;
            if (document.hidden && hasCompletedInitialPoll) return;

            isPollingInFlight = true;
            pollAbortController = new AbortController();
            const timeoutHandle = setTimeout(() => {
                try { pollAbortController?.abort(); } catch (e) {}
            }, 15000);

            try {
                // Collect IDs whose attachment blobs we already have locally so server skips re-decrypting/sending 16 MB payloads
                const knownFileIds = messagesStore
                    .filter(m => m && !m.is_pending && !m.is_deleted && m.id && (m.file || (Array.isArray(m.files) && m.files.length > 0)))
                    .map(m => m.id);
                const knownParam = knownFileIds.length > 0 ? `&known_file_ids=${encodeURIComponent(knownFileIds.join(','))}` : '';

                const res = await fetch(
                    `/n/${serverToken}/messages?client_name=${encodeURIComponent(myChatName || '')}${knownParam}`,
                    { signal: pollAbortController.signal }
                );
                if (res.status === 404) {
                    showBurnOverlay();
                    return;
                }
                if (!res.ok) return;

                const data = await res.json();
                if (data.is_destroyed) {
                    showBurnOverlay();
                    return;
                }

                if (data.creator_name) {
                    otherParticipantName = data.creator_name;
                    const contactNameEl = document.getElementById('chatHeaderContactName');
                    const avatarInitialEl = document.getElementById('chatHeaderAvatarInitial');
                    if (contactNameEl) contactNameEl.textContent = otherParticipantName;
                    if (avatarInitialEl && otherParticipantName) {
                        avatarInitialEl.textContent = otherParticipantName.charAt(0).toUpperCase();
                    }
                }

                if (data.messages) {
                    const existingById = new Map();
                    messagesStore.forEach(m => { if (m && m.id) existingById.set(m.id, m); });

                    const initialMsgId = 'msg_init_' + (noteId || 'note');
                    const initBubble = document.getElementById(initialMsgId);
                    if (initBubble) attachLongPressHandler(initBubble, initialMsgId);

                    let initMsg = data.messages.find(m => m.id === initialMsgId || m.is_initial);
                    if (initMsg) {
                        if ((!initMsg.content || initMsg.content.trim() === '') && initialContent && !initMsg.is_deleted) {
                            initMsg.content = initialContent;
                        }
                        if (!initMsg.is_deleted) {
                            if (!initMsg.file && initialFile) initMsg.file = initialFile;
                            if ((!initMsg.files || initMsg.files.length === 0) && typeof initialFiles !== 'undefined' && initialFiles && initialFiles.length > 0) {
                                initMsg.files = initialFiles;
                            }
                        }
                    } else if (initialContent || initialFile || (typeof initialFiles !== 'undefined' && initialFiles && initialFiles.length > 0)) {
                        data.messages.unshift({
                            id: initialMsgId,
                            sender_id: serverCreatorId,
                            is_initial: true,
                            content: initialContent,
                            file: initialFile,
                            files: (typeof initialFiles !== 'undefined' && initialFiles && initialFiles.length > 0) ? initialFiles : (initialFile ? [initialFile] : []),
                            created_at: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false }),
                            reaction: null,
                            is_deleted: false,
                        });
                    }

                    // Preserve previously loaded attachment data when server signals file_unchanged: true
                    data.messages.forEach(m => {
                        if (m.file_unchanged && !m.is_deleted) {
                            const prev = existingById.get(m.id);
                            if (prev) {
                                if (!m.file && prev.file) m.file = prev.file;
                                if ((!m.files || m.files.length === 0) && prev.files) m.files = prev.files;
                            }
                        }
                    });

                    // Preserve in-flight optimistic uploads so poll cycles don't erase upload progress bubbles
                    const pendingUploads = messagesStore.filter(m => m && m.is_pending);
                    const mergedMessages = pendingUploads.length > 0 ? [...data.messages, ...pendingUploads] : data.messages;

                    // Chime ONLY once for genuinely new non-deleted incoming messages received after initial baseline
                    const shouldChime = hasCompletedInitialPoll && mergedMessages.some(m =>
                        m.id &&
                        !m.is_pending &&
                        !m.is_deleted &&
                        !knownIncomingMessageIds.has(m.id) &&
                        m.sender_id !== myClientId &&
                        m.id !== initialMsgId
                    );

                    // Record ALL server IDs before rendering so grouped albums or deleted-for-me messages never re-trigger chimes
                    mergedMessages.forEach(m => {
                        if (m && m.id && !m.is_pending) knownIncomingMessageIds.add(m.id);
                    });
                    hasCompletedInitialPoll = true;

                    if (shouldChime) {
                        playSound('received');
                    }

                    const fullSnap = buildMessagesSnapshot(mergedMessages, true);
                    if (fullSnap !== lastMessagesSnapshot) {
                        const prevStructuralSnap = buildMessagesSnapshot(messagesStore, false);
                        const nextStructuralSnap = buildMessagesSnapshot(mergedMessages, false);
                        lastMessagesSnapshot = fullSnap;
                        messagesStore = mergedMessages;

                        if (prevStructuralSnap === nextStructuralSnap) {
                            // Only read receipts changed: patch tick icons in-place without rebuilding playing media DOM
                            let patchedAll = true;
                            mergedMessages.forEach(m => {
                                const tickEl = document.getElementById('ticks_' + m.id);
                                if (tickEl) {
                                    tickEl.outerHTML = renderTicks(m);
                                } else if (m.sender_id === myClientId && !m.is_deleted) {
                                    patchedAll = false;
                                }
                            });
                            if (!patchedAll) {
                                renderAllMessages(!isUserScrolledUp);
                            }
                        } else {
                            renderAllMessages(!isUserScrolledUp);
                        }
                    }
                }

                // Typing indicator
                const typingEl = document.getElementById('waTypingBubble') || document.getElementById('liveTypingRow');
                const headerTyping = document.getElementById('chatHeaderStatusTyping');
                const headerNormal = document.getElementById('chatHeaderStatusNormal');

                if (data.is_typing) {
                    if (typingEl) typingEl.classList.remove('hidden');
                    if (headerTyping) headerTyping.classList.remove('hidden');
                    if (headerNormal) headerNormal.classList.add('hidden');
                } else {
                    if (typingEl) typingEl.classList.add('hidden');
                    if (headerTyping) headerTyping.classList.add('hidden');
                    if (headerNormal) headerNormal.classList.remove('hidden');
                }
            } catch (e) {
                if (!e || e.name !== 'AbortError') {
                    console.error(e);
                }
            } finally {
                clearTimeout(timeoutHandle);
                pollAbortController = null;
                isPollingInFlight = false;
            }
        }

        @if($hasTimeExpiry)
        // Live Countdown Timer for Auto-Expiring Notes
        const timerInitialSeconds = {{ (int) $initialSeconds }};
        const timerStartTime = Date.now();
        let countdownInterval = null;

        function formatCountdownTime(totalSeconds) {
            totalSeconds = Math.max(0, Math.floor(totalSeconds));
            if (totalSeconds <= 0) return '0s';
            const days = Math.floor(totalSeconds / 86400);
            const hours = Math.floor((totalSeconds % 86400) / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;
            if (days > 0) return `${days}d ${hours}h ${minutes}m ${seconds}s`;
            if (hours > 0) return `${hours}h ${minutes}m ${seconds}s`;
            if (minutes > 0) return `${minutes}m ${seconds}s`;
            return `${seconds}s`;
        }

        function updateCountdown() {
            const elapsed = Math.floor((Date.now() - timerStartTime) / 1000);
            const remaining = Math.max(0, timerInitialSeconds - elapsed);
            const headerTimer = document.getElementById('countdownTimer');
            const drawerTimer = document.getElementById('drawerCountdownTimer');
            const formatted = remaining <= 0 ? 'Expired' : formatCountdownTime(remaining);

            if (headerTimer) headerTimer.textContent = formatted;
            if (drawerTimer) drawerTimer.textContent = formatted;

            if (remaining <= 0) {
                if (countdownInterval) clearInterval(countdownInterval);
                showBurnOverlay();
            }
        }

        function startCountdownTimer() {
            updateCountdown();
            countdownInterval = setInterval(updateCountdown, 1000);
        }
        @endif

        // Initialize chat with initial note
        document.addEventListener('DOMContentLoaded', () => {
            updateHdQualityUI();
            @if($hasTimeExpiry)
            startCountdownTimer();
            @endif

            const initialMsgId = 'msg_init_' + (noteId || 'note');
            const initBubble = document.getElementById(initialMsgId);
            if (initBubble) attachLongPressHandler(initBubble, initialMsgId);
            const allInitFiles = (typeof initialFiles !== 'undefined' && initialFiles && initialFiles.length > 0)
                ? initialFiles
                : (typeof initialFile !== 'undefined' && initialFile ? [initialFile] : []);

            const initMediaItems = [];
            allInitFiles.forEach((f, fIdx) => {
                const isDoc = f.is_document || false;
                const isImg = !isDoc && f.mime && f.mime.startsWith('image/');
                const isVid = !isDoc && f.mime && (f.mime.startsWith('video/') || (f.name && (f.name.endsWith('.mp4') || f.name.endsWith('.mov') || f.name.endsWith('.mkv'))));
                if (isImg || isVid) {
                    const itSrc = (f.data && (f.data.startsWith('blob:') || f.data.startsWith('data:'))) ? f.data : ('data:' + (f.mime || 'application/octet-stream') + ';base64,' + (f.data || ''));
                    initMediaItems.push({
                        name: f.name,
                        size: f.size,
                        mime: f.mime,
                        url: itSrc,
                        is_video: !!isVid,
                        is_hd: !!f.is_hd,
                        msg_id: initialMsgId + '_' + fIdx
                    });
                }
            });
            window._mediaGalleries['initial'] = initMediaItems;

            if (initialContent || allInitFiles.length > 0) {
                if (!messagesStore.some(m => m.id === initialMsgId || m.is_initial)) {
                    messagesStore.push({
                        id: initialMsgId,
                        sender_id: serverCreatorId,
                        is_initial: true,
                        is_group: initMediaItems.length > 1,
                        media_items: initMediaItems,
                        files: allInitFiles,
                        file: allInitFiles[0] || null,
                        content: initialContent,
                        created_at: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false }),
                        reaction: null,
                        is_deleted: false,
                    });
                }
            }
            knownIncomingMessageIds.add(initialMsgId);
            lastMessagesSnapshot = buildMessagesSnapshot(messagesStore, true);

            const chatContainer = document.getElementById('chat-messages-container');
            if (chatContainer) {
                chatContainer.addEventListener('scroll', checkIfScrolledUp, { passive: true });
            }

            const msgInput = document.getElementById('messageInput');
            if (msgInput) {
                handleInputState(msgInput);
                msgInput.addEventListener('focus', () => scrollToBottom(true));
                msgInput.addEventListener('click', () => scrollToBottom(true));
                msgInput.addEventListener('input', () => {
                    if (isUserScrolledUp) scrollToBottom(true);
                });
            }

            // Clipboard Paste & Drag and Drop setup
            setupClipboardAndDrop();

            renderAllMessages(true);
            if (!isServerDestroyed) {
                pollMessages();
                pollingTimer = setInterval(pollMessages, 2500);
            }

            // On link open, scroll to bottom to show last message
            scrollToBottom(false);
            setTimeout(() => scrollToBottom(false), 150);
        });
    </script>
    <!-- PWA Service Worker & Install Handler -->
    <script src="/pwa.js?v=3"></script>
</body>
</html>
