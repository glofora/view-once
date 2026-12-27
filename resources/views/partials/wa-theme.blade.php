<style>
    :root {
        --wa-backdrop: #0c1317;
        --wa-canvas: #0b141a;
        --wa-surface: #111b21;
        --wa-surface-alt: #182229;
        --wa-chrome: #202c33;
        --wa-raised: #2a3942;
        --wa-hairline: rgba(233, 237, 239, 0.08);
        --wa-text-primary: #e9edef;
        --wa-text-secondary: #aebac1;
        --wa-text-muted: #8696a0;
        --wa-accent: #00a884;
        --wa-accent-hover: #06b58f;
        --wa-accent-ink: #0b141a;
        --wa-bubble-out: #005c4b;
        --wa-notice: #ffd279;
        --wa-read: #53bdeb;
        --wa-ease: cubic-bezier(0.22, 1, 0.36, 1);
    }

    * {
        font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
        -webkit-tap-highlight-color: transparent;
        box-sizing: border-box;
    }

    code, pre, kbd, .font-mono {
        font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        font-variant-numeric: tabular-nums;
    }

    .tabular-nums {
        font-variant-numeric: tabular-nums;
    }

    body {
        background-color: var(--wa-backdrop);
        color: var(--wa-text-primary);
        min-height: 100vh;
    }

    .wa-top-bar {
        height: 128px;
        width: 100%;
        background-color: var(--wa-accent);
        position: absolute;
        top: 0;
        left: 0;
        z-index: 0;
    }

    .wa-window {
        background: var(--wa-surface);
        border: 1px solid var(--wa-hairline);
        box-shadow: 0 20px 48px -12px rgba(0, 0, 0, 0.65);
    }

    .wa-header {
        background: var(--wa-chrome);
        border-bottom: 1px solid var(--wa-hairline);
    }

    .wa-chat-canvas {
        background-color: var(--wa-canvas);
        background-image: url("data:image/svg+xml,%3Csvg width='120' height='120' viewBox='0 0 120 120' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.04' fill-rule='evenodd'%3E%3Cpath d='M16 28c0-5.5 4.5-10 10-10h10c5.5 0 10 4.5 10 10s-4.5 10-10 10h-2l-5 4v-4h-3c-5.5 0-10-4.5-10-10zm60-8v-3a4 4 0 0 0-8 0v3h-2v8h12v-8h-2zm-6-3a2 2 0 0 1 4 0v3h-4v-3zm20 50a7 7 0 1 0 0-14 7 7 0 0 0 0 14zm-3-8a1 1 0 1 1 0-2 1 1 0 0 1 0 2zm6 0a1 1 0 1 1 0-2 1 1 0 0 1 0 2zm-5 4c1 1 2 1 3 0m-62 25l-2.5-1.5-2.5 1.5.8-3-2.5-2.3 3.1-.2 1.1-2.9 1.1 2.9 3.1.2-2.5 2.3.8 3zm52-2a6 6 0 1 0 0-12 6 6 0 0 0 0 12zm0-8v2.5h2.5M30 85c-2-2.5-5.5-2.5-7.5 0-2 2.5 0 5 3.5 7.5 3.5-2.5 5.5-5 3.5-7.5z'/%3E%3C/g%3E%3C/svg%3E");
        background-repeat: repeat;
    }

    .wa-chat-canvas::-webkit-scrollbar {
        width: 6px;
    }
    .wa-chat-canvas::-webkit-scrollbar-track {
        background: rgba(11, 20, 26, 0.45);
    }
    .wa-chat-canvas::-webkit-scrollbar-thumb {
        background: rgba(233, 237, 239, 0.14);
        border-radius: 4px;
    }
    .wa-chat-canvas::-webkit-scrollbar-thumb:hover {
        background: rgba(233, 237, 239, 0.24);
    }

    .wa-input-scroll::-webkit-scrollbar {
        width: 4px;
    }
    .wa-input-scroll::-webkit-scrollbar-thumb {
        background: rgba(233, 237, 239, 0.12);
        border-radius: 2px;
    }

    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .wa-btn {
        background-color: var(--wa-accent);
        color: var(--wa-accent-ink);
        transition: background-color 150ms var(--wa-ease), transform 150ms var(--wa-ease);
    }
    .wa-btn:hover {
        background-color: var(--wa-accent-hover);
    }
    .wa-btn:active {
        transform: scale(0.98);
    }

    .wa-input {
        background: var(--wa-raised);
        border: 1px solid var(--wa-hairline);
        color: var(--wa-text-primary);
        transition: border-color 150ms var(--wa-ease);
    }
    .wa-input:focus {
        outline: none;
        border-color: rgba(0, 168, 132, 0.7);
    }

    select {
        color: var(--wa-text-primary);
        background: var(--wa-chrome);
        border: 1px solid var(--wa-hairline);
        transition: border-color 150ms var(--wa-ease);
    }
    select option {
        background: var(--wa-surface);
        color: var(--wa-text-primary);
    }

    .note-content {
        text-align: left;
        word-break: break-word;
        overflow-wrap: break-word;
    }
    .note-content p {
        display: inline;
        margin: 0;
        padding: 0;
    }
    .note-content p + p::before {
        content: "\A\A";
        white-space: pre;
    }
    .note-content pre {
        background: var(--wa-surface);
        padding: 12px;
        border-radius: 8px;
        border: 1px solid var(--wa-hairline);
        font-family: 'JetBrains Mono', monospace;
        font-size: 12px;
        overflow-x: auto;
        margin: 8px 0;
    }
    .note-content code {
        font-family: 'JetBrains Mono', monospace;
        background: rgba(233, 237, 239, 0.08);
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 12px;
    }
    .note-content a {
        color: var(--wa-read);
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .accordion-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 240ms var(--wa-ease);
    }
    .accordion-content.open {
        max-height: 1200px;
    }

    /* Shred / Dissolve Animation */
    .shredding {
        animation: shredAnimation 700ms var(--wa-ease) forwards;
        pointer-events: none;
    }
    @keyframes shredAnimation {
        0% { transform: translateY(0) scale(1); opacity: 1; }
        100% { transform: translateY(-24px) scale(0.96); opacity: 0; }
    }

    /* Entrances & Modal Transitions */
    .fade-in {
        animation: fadeIn 320ms var(--wa-ease) forwards;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes modalFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes modalScaleUp {
        from { transform: translateY(6px) scale(0.98); opacity: 0; }
        to { transform: translateY(0) scale(1); opacity: 1; }
    }
    .modal-fade-in { animation: modalFadeIn 150ms var(--wa-ease) forwards; }
    .modal-scale-up { animation: modalScaleUp 180ms var(--wa-ease) forwards; }

    /* PWA Splash Screen */
    @keyframes pwaProgressBeam {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(250%); }
    }
    .pwa-progress-beam {
        animation: pwaProgressBeam 1.2s infinite var(--wa-ease);
    }
    @keyframes pwaSplashAutoFade {
        0%, 65% { opacity: 1; pointer-events: auto; visibility: visible; }
        100% { opacity: 0; pointer-events: none; visibility: hidden; }
    }
    #pwaSplashScreen {
        animation: pwaSplashAutoFade 380ms var(--wa-ease) 480ms forwards;
    }
    .pwa-splash-fade-out {
        opacity: 0 !important;
        pointer-events: none !important;
        transition: opacity 240ms var(--wa-ease) !important;
    }
</style>
