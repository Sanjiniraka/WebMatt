<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | Silverstar Co.</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;500;700&display=swap" rel="stylesheet">
    
    <style>
        body, html {
            background-color: #0f172a !important;
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        /* --- INTRO OVERLAY --- */
        #intro-overlay {
            position: fixed;
            inset: 0;
            background: #000;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            clip-path: inset(0 0 0 0);
            transition: clip-path 3s cubic-bezier(0.7, 0, 0.3, 1), opacity 2.5s ease;
        }

        #intro-overlay.submerge {
            clip-path: inset(0 0 100% 0);
            opacity: 0;
        }

        #skip-hint {
            position: absolute;
            bottom: 40px;
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.4);
            letter-spacing: 0.4em;
            text-transform: uppercase;
        }

        #dialogue-text {
            font-size: 1.5rem;
            color: #f8fafc;
            font-weight: 300;
            letter-spacing: 0.15em;
            text-align: center;
            min-height: 2.5rem;
        }

        /* --- MAIN CONTENT --- */
        #main-content {
            position: fixed;
            inset: 0;
            opacity: 0;
            background: linear-gradient(180deg, #0f172a 0%, #1e3a8a 50%, #172554 100%);
            display: flex;
            flex-direction: column;
            z-index: 1;
            backface-visibility: hidden;
        }

        #main-content.visible { 
            opacity: 1; 
            transition: opacity 2s ease-in;
            overflow-y: auto; 
        }

        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
        }

        .floating-text {
            position: fixed;
            white-space: nowrap;
            color: #64748b; 
            font-weight: 300;
            animation: drift linear infinite;
            text-shadow: 0 0 12px rgba(2, 6, 23, 0.9);
            filter: blur(0.5px);
        }

        @keyframes drift {
            0% { transform: translateX(-110%); opacity: 0; }
            15% { opacity: var(--target-opacity); }
            85% { opacity: var(--target-opacity); }
            100% { transform: translateX(110vw); opacity: 0; }
        }

        .float { animation: floating 6s ease-in-out infinite; }
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        .bubble {
            position: absolute;
            bottom: -50px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            pointer-events: none;
            z-index: 10000;
            animation: rise var(--speed) ease-out forwards;
        }

        @keyframes rise {
            0% { transform: translateY(0) scale(0.3); opacity: 0; }
            10% { opacity: 0.5; }
            100% { transform: translateY(-120vh) translateX(var(--drift)); opacity: 0; scale(1); }
        }

        /* ===================== */
        /* --- CHAT ELEMENTS --- */
        /* ===================== */

        /* Floatable page elements */
        #page-nav,
        #about-card,
        #chat-trigger,
        #profile-card {
            transition: transform 0.9s cubic-bezier(0.25, 0.46, 0.45, 0.94),
                        opacity 0.7s ease;
        }

        /* Float up state */
        .float-up {
            transform: translateY(-130vh) !important;
            opacity: 0 !important;
        }

        /* Staggered delays */
        #page-nav.float-up    { transition-delay: 0s; }
        #profile-card.float-up { transition-delay: 0.1s; }
        #about-card.float-up  { transition-delay: 0.2s; }
        #chat-trigger.float-up { transition-delay: 0.3s; }

        /* Sink back down */
        .sink-down {
            transform: translateY(0) !important;
            opacity: 1 !important;
        }

        #page-nav.sink-down    { transition-delay: 0.3s; }
        #profile-card.sink-down { transition-delay: 0.2s; }
        #about-card.sink-down  { transition-delay: 0.1s; }
        #chat-trigger.sink-down { transition-delay: 0s; }

        /* --- PFP during chat mode --- */
        #pfp-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            height: 180px;
            opacity: 0;
            pointer-events: none;
            transform: translateX(-40px);
            transition: transform 0.8s cubic-bezier(0.34, 1.56, 0.64, 1),
                        opacity 0.6s ease;
        }

        #pfp-wrapper.chat-visible {
            opacity: 1;
            transform: translateX(0);
        }

        #pfp-wrapper img {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            border: 2px solid rgba(34, 211, 238, 0.4);
            object-fit: cover;
        }

        #pfp-name {
            text-align: center;
            color: #22d3ee;
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            margin-top: 10px;
        }

        /* --- DIALOGUE BOX --- */
        #chat-dialogue-box {
            position: fixed;
            bottom: 52px;
            left: 50%;
            transform: translateX(-50%) translateY(200px);
            width: min(960px, calc(100vw - 48px));
            z-index: 200;
            opacity: 0;
            pointer-events: none;
            transition: transform 0.7s cubic-bezier(0.34, 1.2, 0.64, 1),
                        opacity 0.5s ease;
            display: flex;
            flex-direction: row;
            align-items: stretch;
            gap: 20px;
        }

        #chat-dialogue-box.chat-visible {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
            pointer-events: all;
        }

        .dialogue-inner {
            flex: 1;
            background: rgba(15, 23, 42, 0.88);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(34, 211, 238, 0.25);
            border-radius: 20px;
            padding: 20px 28px 20px 28px;
            height: 180px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        #dialogue-lines {
            flex: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 6px;
            scrollbar-width: thin;
            scrollbar-color: rgba(34, 211, 238, 0.2) transparent;
        }

        .dialogue-speaker {
            font-size: 0.7rem;
            letter-spacing: 0.35em;
            color: #22d3ee;
            text-transform: uppercase;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .dialogue-line {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            color: #e2e8f0;
            font-size: 0.95rem;
            font-weight: 300;
            line-height: 1.7;
            animation: fadeSlideIn 0.4s ease forwards;
        }

        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .dialogue-bullet {
            color: #22d3ee;
            opacity: 0.5;
            font-size: 0.6rem;
            margin-top: 7px;
            flex-shrink: 0;
        }

        /* --- CHOICES --- */
        #choices-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 201;
            pointer-events: none;
            opacity: 0;
        }

        #choices-container.choices-visible {
            pointer-events: all;
            opacity: 1;
        }

        .choice-btn {
            position: absolute;
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(34, 211, 238, 0.3);
            border-radius: 40px;
            padding: 13px 30px;
            color: #e2e8f0;
            font-size: 0.88rem;
            letter-spacing: 0.15em;
            cursor: pointer;
            transition: background 0.2s, border-color 0.2s;
            white-space: nowrap;
            transform-origin: center center;
            animation: choiceFloat var(--float-dur, 3s) ease-in-out infinite;
            animation-delay: var(--float-delay, 0s);
        }

        .choice-btn:hover {
            background: rgba(34, 211, 238, 0.15);
            border-color: rgba(34, 211, 238, 0.7);
        }

        @keyframes choiceFloat {
            0%, 100% { transform: translate(0px, 0px) rotate(var(--tilt, 0deg)); }
            25%       { transform: translate(var(--roam-x1, 6px), var(--bob, -8px)) rotate(var(--tilt, 0deg)); }
            50%       { transform: translate(var(--roam-x2, -4px), calc(var(--bob, -8px) * 0.5)) rotate(calc(var(--tilt, 0deg) * -0.6)); }
            75%       { transform: translate(var(--roam-x1, 6px), calc(var(--bob, -8px) * 0.8)) rotate(var(--tilt, 0deg)); }
        }

        /* choice entry animation */
        .choice-btn {
            opacity: 0;
        }

        .choice-btn.choice-enter {
            animation: choiceEnter 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) forwards,
                       choiceFloat var(--float-dur, 3s) ease-in-out infinite;
            animation-delay: var(--enter-delay, 0s), calc(var(--enter-delay, 0s) + 0.5s);
        }

        @keyframes choiceEnter {
            from { opacity: 0; transform: scale(0.7); }
            to   { opacity: 1; transform: translate(0, 0) rotate(var(--tilt, 0deg)); }
        }

        /* choice exit: float away */
        .choice-btn.choice-exit {
            animation: choiceExit 0.6s ease forwards !important;
        }

        @keyframes choiceExit {
            to { opacity: 0; transform: translateY(-80px) scale(0.7); }
        }

        /* chosen: pop into bubbles (we'll handle with JS) */
        .choice-btn.choice-pop {
            animation: choicePop 0.35s ease forwards !important;
        }

        @keyframes choicePop {
            0%   { transform: scale(1); opacity: 1; }
            50%  { transform: scale(1.25); opacity: 0.6; }
            100% { transform: scale(0); opacity: 0; }
        }

        /* --- WIP Toast --- */
        #wip-toast {
            position: fixed;
            bottom: 80px;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            background: rgba(15, 23, 42, 0.92);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(34, 211, 238, 0.3);
            border-radius: 40px;
            padding: 12px 28px;
            color: #e2e8f0;
            font-size: 0.8rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            z-index: 999;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.35s ease, transform 0.35s cubic-bezier(0.34, 1.4, 0.64, 1);
        }
        #wip-toast.wip-show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
    </style>
</head>
<body class="antialiased">

    <div id="intro-overlay">
        <div id="dialogue-text"></div>
        <div id="skip-hint">Press Enter to Skip</div>
    </div>

    <div id="bubble-field" class="fixed inset-0 pointer-events-none overflow-hidden"></div>

    <div id="main-content">
        <!-- Background floating text -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
            @php 
            $phrases = [
                '弾幕はパワーだぜ', '常識に囚われてはいけないのね', '幻想郷の真実', '変だー！', 'ピチューン', '幻想を現実に', 'ああ、もう！', '博麗霊夢', '霧雨魔理沙', 'スペルカード、発動！', '二色蓮花蝶', '恋色マスタースパーク', '月まで届け、不死の煙', '永遠の夜', '六十年目の東方裁判',
                'Probier\'s mal mit Gemütlichkeit', 'Ich bin dein Vater', 'Lass es los', 'Alles, was das Licht berührt', 'Wissen ist Macht', 'Ordnung muss sein', 'Der Ozean ruft', 'Ein wahrer Held', 'Träume werden wahr', 'Über den Wolken', 'Die Geister, die ich rief', 'Glaube an dich selbst', 'Einfach schwimmen', 'Das Unmögliche wagen', 'Zeitgeist',
                'Поехали!', 'Красота спасёт мир', 'Счастье для всех, даром', 'Всё будет хорошо', 'Код — это искусство', 'Звёздная ночь', 'Следуй за белым кроликом', 'Человек звучит гордо', 'Море волнуется раз', 'Тише едешь — дальше будешь', 'Мечты сбываются', 'Сквозь тернии к звёздам', 'Сила в правде', 'Океан памяти', 'Вечный странник' 
            ]; 
            @endphp
            @foreach(range(1, 25) as $i)
                <div class="floating-text" style="top: {{ rand(5, 95) }}%; font-size: {{ rand(10, 18) }}px; animation-duration: {{ rand(40, 80) }}s; animation-delay: -{{ rand(0,60) }}s; --target-opacity: {{ rand(12, 28)/100 }};">
                    {{ $phrases[array_rand($phrases)] }}
                </div>
            @endforeach
        </div>

        <!-- NAV -->
        <nav id="page-nav" class="flex justify-between items-center p-8 px-12 relative z-50">
            <div class="text-2xl font-bold tracking-[0.2em] text-blue-300 uppercase">プロフィール</div>
            <div class="hidden md:flex space-x-12 text-xs uppercase tracking-[0.3em]">
                <a href="#" class="hover:text-cyan-400 transition-colors text-white/70">Portfolio</a>
                <a href="#" class="hover:text-cyan-400 transition-colors text-white/70">Archive</a>
                <a href="#" class="glass px-6 py-2 hover:bg-white/10 transition-all text-white">Connect</a>
            </div>
        </nav>

        <!-- MAIN -->
        <main class="flex-grow flex flex-col items-center justify-center px-6 py-12 relative z-10 space-y-8">
            <!-- Profile card -->
            <div id="profile-card" class="w-full max-w-4xl glass p-10 md:p-16 flex flex-col md:flex-row items-center gap-12 shadow-2xl">
                <div class="w-48 h-48 rounded-full bg-gradient-to-tr from-blue-600 to-cyan-400 p-1 float">
                    <img id="profile-img-main" src="{{ asset('images/profile.png') }}" alt="Mike" class="w-full h-full rounded-full object-cover grayscale hover:grayscale-0 transition duration-1000">
                </div>
                <div class="flex-1 text-center md:text-left text-white">
                    <h1 class="text-6xl font-extralight mb-4 tracking-tight">Mike<span class="text-cyan-400">.</span></h1>
                    <p class="text-cyan-200/60 text-xl font-light tracking-widest uppercase">Silverstar Co. Developer</p>
                </div>
            </div>

            <!-- About card -->
            <div id="about-card" class="w-full max-w-4xl glass p-8 text-center md:text-left shadow-xl text-white">
                <h2 class="text-cyan-400 uppercase tracking-[0.4em] text-xs mb-4 font-bold">About Me</h2>
                <p class="text-slate-300 italic font-light leading-relaxed">
                    A web developer inspired by the tranquility of the deep ocean. I focus on creating smooth, immersive experiences using modern frameworks like Laravel, ensuring every project feels as deep and intentional as the Pacific.
                </p>
            </div>

            <!-- Chat trigger -->
            <div id="chat-trigger" class="w-full max-w-xs">
                <div id="chat-trigger-btn" class="glass group px-8 py-5 flex items-center justify-center gap-5 cursor-pointer hover:bg-white/10 transition-all duration-300">
                    <div class="w-3 h-3 bg-cyan-400 rounded-full animate-pulse relative">
                        <div class="absolute inset-0 w-3 h-3 bg-cyan-400 rounded-full animate-ping opacity-50"></div>
                    </div>
                    <span class="text-sm tracking-[0.2em] uppercase text-cyan-100 group-hover:text-white transition-colors">Chat me here.</span>
                </div>
            </div>
        </main>
        
        <!-- FOOTER (stays fixed, not floated) -->
        <footer class="w-full py-6 text-center relative z-50">
            <p class="text-[10px] text-blue-400/40 uppercase tracking-[0.6em]">© 2026 Silverstar Corporation Co.</p>
        </footer>
    </div>

    <!-- ===================== -->
    <!-- CHAT SYSTEM ELEMENTS  -->
    <!-- ===================== -->

    <!-- Dialogue box with pfp on left -->
    <div id="chat-dialogue-box">
        <!-- Floating pfp (appears on left during chat) -->
        <div id="pfp-wrapper">
            <img src="{{ asset('images/profile.png') }}" alt="Mike">
            <div id="pfp-name">Mike</div>
        </div>

        <div class="dialogue-inner">
            <div class="dialogue-speaker">Mike</div>
            <div id="dialogue-lines"></div>
        </div>
    </div>

    <!-- Choices floating above dialogue -->
    <div id="choices-container"></div>

    <!-- WIP toast -->
    <div id="wip-toast">🚧 Still W.I.P — check back soon :p</div>

    <script>
        /* ============================
           INTRO SEQUENCE
        ============================ */
        const display       = document.getElementById('dialogue-text');
        const overlay       = document.getElementById('intro-overlay');
        const mainContent   = document.getElementById('main-content');
        const bubbleField   = document.getElementById('bubble-field');

        let isSkipped = false;
        let currentLine = 0;

        const dialogues = [
            "...",
            `Oh, good ${new Date().getHours() < 12 ? 'Morning' : (new Date().getHours() < 17 ? 'Afternoon' : 'Evening')}.`,
            "Didn't expect someone to actually come visit here.",
            "In that case...",
            "Welcome to my web."
        ];

        function createBubble() {
            const b = document.createElement('div');
            const size = Math.random() * 15 + 5 + 'px';
            b.className = 'bubble';
            b.style.width = size; b.style.height = size;
            b.style.left = Math.random() * 100 + 'vw';
            b.style.setProperty('--speed', (Math.random() * 1.5 + 1) + 's');
            b.style.setProperty('--drift', (Math.random() * 100 - 50) + 'px');
            bubbleField.appendChild(b);
            setTimeout(() => b.remove(), 2500);
        }

        function typeSentence(text, callback) {
            if (isSkipped) return;
            display.innerHTML = "";
            let i = 0;
            function type() {
                if (isSkipped) return;
                if (i < text.length) {
                    display.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(type, 60);
                } else {
                    setTimeout(callback, 1500);
                }
            }
            type();
        }

        function deleteSentence(callback) {
            if (isSkipped) return;
            let text = display.innerHTML;
            function del() {
                if (isSkipped) return;
                if (text.length > 0) {
                    text = text.substring(0, text.length - 1);
                    display.innerHTML = text;
                    setTimeout(del, 30);
                } else {
                    setTimeout(callback, 400);
                }
            }
            del();
        }

        function startSubmerge() {
            if (isSkipped && overlay.classList.contains('submerge')) return;
            isSkipped = true;
            display.style.opacity = '0';
            let bubbleInterval = setInterval(createBubble, 60);
            mainContent.classList.add('visible');
            overlay.classList.add('submerge');
            setTimeout(() => clearInterval(bubbleInterval), 2500);
            setTimeout(() => {
                if (overlay) overlay.remove();
                document.body.style.overflowY = 'auto';
            }, 4000);
        }

        function processDialogue() {
            if (isSkipped) return;
            if (currentLine < dialogues.length) {
                typeSentence(dialogues[currentLine], () => {
                    if (currentLine === dialogues.length - 1) {
                        display.style.opacity = '0';
                        setTimeout(startSubmerge, 1000);
                    } else {
                        deleteSentence(() => {
                            currentLine++;
                            processDialogue();
                        });
                    }
                });
            }
        }

        window.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !isSkipped) startSubmerge();
        });

        setTimeout(processDialogue, 1000);

        /* ============================
           CHAT SYSTEM
        ============================ */
        const chatTriggerBtn   = document.getElementById('chat-trigger-btn');
        const pageNav          = document.getElementById('page-nav');
        const profileCard      = document.getElementById('profile-card');
        const aboutCard        = document.getElementById('about-card');
        const chatTriggerEl    = document.getElementById('chat-trigger');
        const pfpWrapper       = document.getElementById('pfp-wrapper');
        const chatDialogueBox  = document.getElementById('chat-dialogue-box');
        const dialogueLinesEl  = document.getElementById('dialogue-lines');
        const choicesContainer = document.getElementById('choices-container');

        let chatOpen = false;
        let typingTimer = null;

        /* --- Choices data --- */
        const initialChoices = [
            { id: 'hi',       label: 'Just came to say hi.' },
            { id: 'about',    label: 'Tell me about yourself.' },
            { id: 'web',      label: 'Can you tell me about this web?' },
            { id: 'bye',      label: 'Nevermind.',                     isExit: true }
        ];

        const responses = {
            hi:    ["Hah, fair enough.", "Always nice to have some company around here.", "W.I.P — feel free to explore for now."],
            about: ["Me? Just some dev who spends too long making waves look real.", "I'll have more to say soon.", "W.I.P — check back later!"],
            web:   ["Ah, this place?", "Built it from scratch. Every pixel felt intentional.", "More details coming. W.I.P for now."],
        };

        /* --- Open chat --- */
        chatTriggerBtn.addEventListener('click', () => {
            if (chatOpen) return;
            chatOpen = true;

            // Float everything up with staggered delay
            [pageNav, profileCard, aboutCard, chatTriggerEl].forEach(el => {
                el.classList.remove('sink-down');
                el.classList.add('float-up');
            });

            // Slide dialogue box (with pfp inside) up from bottom
            setTimeout(() => {
                chatDialogueBox.classList.add('chat-visible');
                pfpWrapper.classList.add('chat-visible');
                dialogueLinesEl.innerHTML = '';
                // Type Mike's greeting
                appendDialogueLine("Hey, you called?", () => {
                    setTimeout(() => showChoices(initialChoices), 600);
                });
            }, 500);
        });

        /* --- Close chat --- */
        function closeChat() {
            // Hide choices & dialogue
            hideChoices(() => {
                chatDialogueBox.classList.remove('chat-visible');
                pfpWrapper.classList.remove('chat-visible');

                // Sink elements back down
                setTimeout(() => {
                    [pageNav, profileCard, aboutCard, chatTriggerEl].forEach(el => {
                        el.classList.remove('float-up');
                        el.classList.add('sink-down');
                    });

                    // Clean up after transition
                    setTimeout(() => {
                        [pageNav, profileCard, aboutCard, chatTriggerEl].forEach(el => {
                            el.classList.remove('sink-down');
                        });
                        dialogueLinesEl.innerHTML = '';
                        chatOpen = false;
                    }, 1200);
                }, 300);
            });
        }

        /* --- Append a dialogue line with typewriter effect --- */
        function appendDialogueLine(text, callback) {
            const lineEl = document.createElement('div');
            lineEl.className = 'dialogue-line';

            const bullet = document.createElement('span');
            bullet.className = 'dialogue-bullet';
            bullet.textContent = '▸';

            const textEl = document.createElement('span');
            lineEl.appendChild(bullet);
            lineEl.appendChild(textEl);

            // Append so new lines go below existing ones
            dialogueLinesEl.appendChild(lineEl);

            let i = 0;
            function type() {
                if (i < text.length) {
                    textEl.textContent += text.charAt(i);
                    i++;
                    // Scroll to bottom as text types
                    dialogueLinesEl.scrollTop = dialogueLinesEl.scrollHeight;
                    typingTimer = setTimeout(type, 45);
                } else {
                    if (callback) setTimeout(callback, 300);
                }
            }
            type();
        }

        /* --- Type multiple lines sequentially --- */
        function typeLines(lines, callback) {
            let idx = 0;
            function next() {
                if (idx < lines.length) {
                    appendDialogueLine(lines[idx], () => {
                        idx++;
                        setTimeout(next, 200);
                    });
                } else {
                    if (callback) callback();
                }
            }
            next();
        }

        /* --- Show choices --- */
        function showChoices(choices) {
            choicesContainer.innerHTML = '';
            choicesContainer.classList.add('choices-visible');

            const tilts    = [-2, 1.5, -1, 2.5, -3, 1];
            const bobs     = [-6, -10, -7, -9, -5, -8];
            const durations = [3.2, 2.8, 3.5, 2.6, 3.1, 2.9];

            // Safe scatter zone in pixels
            const btnW = 250, btnH = 52;
            const pad  = 24; // inner cell padding so buttons don't touch edges
            const vw = window.innerWidth, vh = window.innerHeight;
            const navBarH    = 72;
            const dialogueH  = 180 + 52 + 16; // box height + bottom offset + gap

            // Centre band: horizontally 20%–80%, vertically below nav, above dialogue
            const zoneLeft   = vw * 0.20;
            const zoneRight  = vw * 0.80;
            const zoneTop    = navBarH + 20;
            const zoneBottom = vh - dialogueH;
            const zoneW = zoneRight - zoneLeft;
            const zoneH = zoneBottom - zoneTop;

            const n = choices.length;

            // Build a grid that fits n cells inside the zone
            // Try cols from ceil(sqrt(n)) down to 1, pick best fit
            let cols = Math.ceil(Math.sqrt(n));
            let rows = Math.ceil(n / cols);
            // Make sure cells are large enough to hold a button
            while (cols > 1 && (zoneW / cols) < btnW + pad * 2) cols--;
            rows = Math.ceil(n / cols);

            const cellW = zoneW / cols;
            const cellH = zoneH / rows;

            // Shuffle cell indices so buttons land in random cells, not row-by-row
            const cellIndices = Array.from({ length: cols * rows }, (_, i) => i);
            for (let i = cellIndices.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [cellIndices[i], cellIndices[j]] = [cellIndices[j], cellIndices[i]];
            }

            choices.forEach((choice, i) => {
                const btn = document.createElement('button');
                btn.className = 'choice-btn';
                btn.textContent = choice.label;
                btn.dataset.choiceId = choice.id || '';
                btn.dataset.isExit   = choice.isExit || false;

                // Map to a cell
                const cellIdx = cellIndices[i];
                const col = cellIdx % cols;
                const row = Math.floor(cellIdx / cols);

                // Random offset within cell, clamped so button stays inside zone
                const halfBtnW = btnW / 2;
                const halfBtnH = btnH / 2;
                const xRandRange = Math.max(0, cellW - btnW - pad * 2);
                const yRandRange = Math.max(0, cellH - btnH - pad * 2);
                const xOff = pad + Math.random() * xRandRange;
                const yOff = pad + Math.random() * yRandRange;

                const cx = zoneLeft + col * cellW + xOff + halfBtnW;
                const cy = zoneTop  + row * cellH + yOff + halfBtnH;

                btn.style.left = cx + 'px';
                btn.style.top  = cy + 'px';
                btn.style.transform = 'translate(-50%, -50%)';

                // Roam is small — just enough to feel alive, not enough to collide
                const roamX1 = (Math.random() * 8 - 4).toFixed(1);
                const roamX2 = (Math.random() * 8 - 4).toFixed(1);

                btn.style.setProperty('--tilt',        tilts[i % tilts.length] + 'deg');
                btn.style.setProperty('--bob',         bobs[i % bobs.length] + 'px');
                btn.style.setProperty('--roam-x1',     roamX1 + 'px');
                btn.style.setProperty('--roam-x2',     roamX2 + 'px');
                btn.style.setProperty('--float-dur',   durations[i % durations.length] + 's');
                btn.style.setProperty('--float-delay',  (i * 0.3) + 's');
                btn.style.setProperty('--enter-delay',  (i * 0.12) + 's');

                btn.addEventListener('click', () => handleChoice(choice, btn));
                choicesContainer.appendChild(btn);

                requestAnimationFrame(() => {
                    requestAnimationFrame(() => btn.classList.add('choice-enter'));
                });
            });
        }

        /* --- Hide choices with float-away animation --- */
        function hideChoices(callback) {
            const btns = choicesContainer.querySelectorAll('.choice-btn');
            btns.forEach(btn => {
                btn.classList.remove('choice-enter');
                btn.classList.add('choice-exit');
            });
            choicesContainer.classList.remove('choices-visible');
            setTimeout(() => {
                choicesContainer.innerHTML = '';
                if (callback) callback();
            }, 700);
        }

        /* --- Handle a choice click --- */
        function handleChoice(choice, clickedBtn) {
            const allBtns = choicesContainer.querySelectorAll('.choice-btn');

            // Pop the chosen button, float away the rest
            allBtns.forEach(btn => {
                if (btn === clickedBtn) {
                    btn.classList.remove('choice-enter');
                    btn.classList.add('choice-pop');
                    // Spawn small bubbles from the button
                    spawnChoiceBubbles(btn);
                } else {
                    btn.classList.remove('choice-enter');
                    btn.classList.add('choice-exit');
                }
            });

            choicesContainer.classList.remove('choices-visible');

            // Clear dialogue lines to make room for new response
            setTimeout(() => {
                dialogueLinesEl.innerHTML = '';
                choicesContainer.innerHTML = '';

                if (choice.isExit) {
                    // "Nevermind" / goodbye path
                    appendDialogueLine("Alright. Come back anytime.", () => {
                        setTimeout(() => closeChat(), 1800);
                    });
                } else {
                    const lines = responses[choice.id] || ["W.I.P — stay tuned!"];
                    typeLines(lines, () => {
                        // After response, offer a simple "go back" choice
                        setTimeout(() => {
                            showChoices([
                                { id: 'back', label: 'Ask something else.' },
                                { id: 'bye',  label: 'Goodbye.',  isExit: true }
                            ]);
                        }, 600);
                    });
                }
            }, 600);

            // Handle "Ask something else" → re-show initial choices
            if (choice.id === 'back') {
                // overridden above in typeLines callback
            }
        }

        // Override: 'back' choice shows initial choices again
        const originalHandleChoice = handleChoice;
        // (handled inline above via choice.id check — 'back' goes through typeLines → showChoices([initial...]) path by replacing the callback)

        // Actually patch the back handler properly:
        function handleChoice(choice, clickedBtn) {
            const allBtns = choicesContainer.querySelectorAll('.choice-btn');

            allBtns.forEach(btn => {
                if (btn === clickedBtn) {
                    btn.classList.remove('choice-enter');
                    btn.classList.add('choice-pop');
                    spawnChoiceBubbles(btn);
                } else {
                    btn.classList.remove('choice-enter');
                    btn.classList.add('choice-exit');
                }
            });

            choicesContainer.classList.remove('choices-visible');

            setTimeout(() => {
                dialogueLinesEl.innerHTML = '';
                choicesContainer.innerHTML = '';

                if (choice.isExit) {
                    appendDialogueLine("Alright. Come back anytime.", () => {
                        setTimeout(() => closeChat(), 1800);
                    });
                } else if (choice.id === 'back') {
                    appendDialogueLine("Sure, what else is on your mind?", () => {
                        setTimeout(() => showChoices(initialChoices), 600);
                    });
                } else {
                    const lines = responses[choice.id] || ["W.I.P — stay tuned!"];
                    typeLines(lines, () => {
                        setTimeout(() => {
                            showChoices([
                                { id: 'back', label: 'Ask something else.' },
                                { id: 'bye',  label: 'Goodbye.',  isExit: true }
                            ]);
                        }, 600);
                    });
                }
            }, 600);
        }

        /* --- Spawn mini bubbles from chosen button position --- */
        function spawnChoiceBubbles(btn) {
            const rect = btn.getBoundingClientRect();
            const cx = rect.left + rect.width / 2;
            const cy = rect.top + rect.height / 2;

            for (let i = 0; i < 8; i++) {
                const b = document.createElement('div');
                const size = (Math.random() * 10 + 4) + 'px';
                b.style.cssText = `
                    position: fixed;
                    left: ${cx}px;
                    top: ${cy}px;
                    width: ${size};
                    height: ${size};
                    border-radius: 50%;
                    background: rgba(34, 211, 238, 0.4);
                    pointer-events: none;
                    z-index: 9000;
                    transition: transform 0.8s ease, opacity 0.8s ease;
                `;
                document.body.appendChild(b);
                requestAnimationFrame(() => {
                    const angle = (Math.PI * 2 / 8) * i;
                    const dist  = 40 + Math.random() * 40;
                    b.style.transform = `translate(${Math.cos(angle) * dist}px, ${Math.sin(angle) * dist - 60}px) scale(0)`;
                    b.style.opacity   = '0';
                });
                setTimeout(() => b.remove(), 900);
            }
        }

        /* --- WIP Toast: fires when user repeatedly tries to scroll past the bottom --- */
        (function() {
            const toast = document.getElementById('wip-toast');
            let atBottomCount = 0;
            let toastTimer    = null;
            let hideTimer     = null;

            function isAtBottom() {
                const scrollable = document.documentElement;
                return (window.innerHeight + Math.ceil(window.scrollY)) >= scrollable.scrollHeight - 4;
            }

            function showWipToast() {
                clearTimeout(hideTimer);
                toast.classList.add('wip-show');
                hideTimer = setTimeout(() => {
                    toast.classList.remove('wip-show');
                    atBottomCount = 0;
                }, 2800);
            }

            // Wheel: detect downward scroll attempts when already at the bottom
            window.addEventListener('wheel', (e) => {
                if (e.deltaY <= 0) return; // only downward
                if (!isAtBottom()) { atBottomCount = 0; return; }
                atBottomCount++;
                clearTimeout(toastTimer);
                if (atBottomCount >= 2) {
                    showWipToast();
                }
            }, { passive: true });

            // Touch: detect swipe-up (scroll down) when already at the bottom
            let touchStartY = 0;
            window.addEventListener('touchstart', (e) => {
                touchStartY = e.touches[0].clientY;
            }, { passive: true });
            window.addEventListener('touchmove', (e) => {
                const dy = touchStartY - e.touches[0].clientY; // positive = swiping up = scrolling down
                if (dy <= 0) return;
                if (!isAtBottom()) { atBottomCount = 0; return; }
                atBottomCount++;
                clearTimeout(toastTimer);
                if (atBottomCount >= 2) {
                    showWipToast();
                }
            }, { passive: true });
        })();
    </script>
</body>
</html>