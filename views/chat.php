<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TokoKita - Customer Service 24/7</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://js.puter.com/v2/"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
        html, body { height: 100%; margin: 0; padding: 0; overflow: hidden; }
        
        .chat-wrapper {
            display: flex;
            flex-direction: column;
            height: 100vh;
            height: 100dvh;
            max-width: 56rem;
            margin: 0 auto;
        }
        
        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            padding: 0.75rem;
        }
        @media (min-width: 640px) {
            .chat-main { padding: 1.5rem; }
        }
        
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 1rem;
        }
        
        .scrollbar-thin::-webkit-scrollbar { width: 4px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: transparent; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 2px; }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        .typing-indicator {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 6px 2px;
        }
        .typing-dot {
            width: 8px;
            height: 8px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            animation: typingBounce 1.4s infinite ease-in-out;
        }
        @media (min-width: 640px) {
            .typing-dot { width: 10px; height: 10px; }
        }
        .typing-dot:nth-child(1) { animation-delay: 0s; }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }
        @keyframes typingBounce {
            0%, 60%, 100% { transform: translateY(0) scale(1); opacity: 0.4; }
            30% { transform: translateY(-10px) scale(1.1); opacity: 1; }
        }
        
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .pulse-ring { animation: pulseRing 2s ease-out infinite; }
        @keyframes pulseRing {
            0% { transform: scale(0.95); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.7; }
            100% { transform: scale(0.95); opacity: 1; }
        }
        
        .quick-btn { 
            transition: all 0.2s ease;
            touch-action: manipulation;
        }
        .quick-btn:hover { 
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
        }
        .quick-btn:active { transform: scale(0.97); }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeInUp 0.4s ease-out forwards; }
        
        .message-bubble { 
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        .ai-response { line-height: 1.6; }
        .ai-response p { margin-bottom: 0.5rem; }
        .ai-response p:last-child { margin-bottom: 0; }
        .ai-response ul, .ai-response ol { 
            padding-left: 1.25rem; 
            margin: 0.5rem 0;
        }
        .ai-response li { margin-bottom: 0.25rem; }
        
        .input-area {
            flex-shrink: 0;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 -2px 20px rgba(0,0,0,0.05), 0 4px 15px rgba(0,0,0,0.1);
            border: 1px solid #e2e8f0;
            padding: 0.5rem;
        }
        @media (min-width: 640px) {
            .input-area { padding: 0.75rem; border-radius: 1.25rem; }
        }
        
        .input-textarea {
            width: 100%;
            resize: none;
            border: none;
            outline: none;
            background: #f8fafc;
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            line-height: 1.5;
            max-height: 120px;
            transition: background 0.2s, box-shadow 0.2s;
        }
        @media (min-width: 640px) {
            .input-textarea { font-size: 1rem; padding: 0.875rem 1rem; }
        }
        .input-textarea:focus {
            background: white;
            box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.3);
        }
        
        .send-btn {
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        @media (min-width: 640px) {
            .send-btn { width: 48px; height: 48px; }
        }
        .send-btn:disabled { opacity: 0.5; cursor: not-allowed; }
        .send-btn:not(:disabled):hover { opacity: 0.9; transform: scale(1.05); }
        .send-btn:not(:disabled):active { transform: scale(0.95); }
        
        /* Response Formatting Styles */
        .table-wrapper {
            overflow-x: auto;
            margin: 0.75rem 0;
            border-radius: 0.5rem;
            border: 1px solid #e2e8f0;
        }
        .ai-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.8rem;
            min-width: 280px;
        }
        @media (min-width: 640px) {
            .ai-table { font-size: 0.875rem; }
        }
        .ai-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.5rem 0.75rem;
            text-align: left;
            font-weight: 600;
            white-space: nowrap;
        }
        .ai-table td {
            padding: 0.5rem 0.75rem;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-row-even { background: #f8fafc; }
        .table-row-odd { background: white; }
        .ai-table tr:last-child td { border-bottom: none; }
        
        .response-h2 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin: 1rem 0 0.5rem;
            padding-bottom: 0.25rem;
            border-bottom: 2px solid #667eea;
        }
        .response-h3 {
            font-size: 1rem;
            font-weight: 600;
            color: #334155;
            margin: 0.75rem 0 0.375rem;
        }
        .response-h4 {
            font-size: 0.9rem;
            font-weight: 600;
            color: #475569;
            margin: 0.5rem 0 0.25rem;
        }
        
        .response-ul, .response-ol {
            margin: 0.5rem 0;
            padding-left: 1.25rem;
        }
        .response-ul { list-style-type: disc; }
        .response-ol { list-style-type: decimal; }
        .response-ul li, .response-ol li {
            margin-bottom: 0.25rem;
            line-height: 1.5;
        }
        
        .response-link {
            color: #667eea;
            text-decoration: underline;
            text-underline-offset: 2px;
            transition: color 0.2s;
        }
        .response-link:hover { color: #764ba2; }
        
        .response-quote {
            border-left: 3px solid #667eea;
            background: #f1f5f9;
            padding: 0.5rem 1rem;
            margin: 0.5rem 0;
            border-radius: 0 0.5rem 0.5rem 0;
            font-style: italic;
            color: #475569;
        }
        
        .response-hr {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 0.75rem 0;
        }
        
        .code-block {
            background: #1e293b;
            color: #e2e8f0;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            overflow-x: auto;
            font-family: 'Fira Code', 'Monaco', monospace;
            font-size: 0.8rem;
            margin: 0.5rem 0;
        }
        .inline-code {
            background: #f1f5f9;
            color: #7c3aed;
            padding: 0.125rem 0.375rem;
            border-radius: 0.25rem;
            font-family: 'Fira Code', 'Monaco', monospace;
            font-size: 0.85em;
        }
        
        .price-tag {
            color: #059669;
            font-weight: 600;
            white-space: nowrap;
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }
        @keyframes popIn {
            0% {
                opacity: 0;
                transform: scale(0.8) translateY(20px);
            }
            50% {
                transform: scale(1.02) translateY(-5px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
        .animate-slide-right {
            animation: slideInRight 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }
        .animate-slide-left {
            animation: slideInLeft 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }
        .animate-pop-in {
            animation: popIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }
        .chat-bubble-user {
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        .chat-bubble-user:hover {
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        .chat-bubble-ai {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }
        .chat-bubble-ai:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }
        
        @keyframes textReveal {
            from {
                opacity: 0;
                filter: blur(4px);
            }
            to {
                opacity: 1;
                filter: blur(0);
            }
        }
        .text-loading {
            animation: textReveal 0.3s ease-out forwards;
        }
        
        @keyframes bubbleScale {
            0% {
                transform: scale(0.95);
                opacity: 0.7;
            }
            50% {
                transform: scale(1.01);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
        .bubble-loading {
            animation: bubbleScale 0.4s ease-out forwards;
        }
        
        @keyframes pulseGlow {
            0%, 100% {
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
            }
            50% {
                box-shadow: 0 4px 25px rgba(102, 126, 234, 0.4);
            }
        }
        .bubble-streaming {
            animation: pulseGlow 1.5s ease-in-out infinite;
        }
        .bubble-complete {
            animation: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100">
    <div class="chat-wrapper">
        <header class="gradient-bg text-white p-3 sm:p-4 shadow-lg flex-shrink-0">
            <div class="flex items-center justify-between max-w-4xl mx-auto">
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <div class="relative">
                        <div class="w-9 h-9 sm:w-11 sm:h-11 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <div class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 sm:w-3 sm:h-3 bg-green-400 rounded-full border-2 border-white pulse-ring"></div>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold leading-tight">TokoKita CS</h1>
                        <p class="text-[10px] sm:text-xs text-white/80">Customer Service 24/7</p>
                    </div>
                </div>
                <a href="?page=admin" class="flex items-center space-x-1.5 bg-white/20 hover:bg-white/30 transition-all duration-300 rounded-full px-2.5 py-1.5 sm:px-3 sm:py-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="text-sm font-medium hidden sm:inline">Kelola FAQ</span>
                </a>
            </div>
        </header>

        <main class="chat-main max-w-4xl mx-auto w-full">
            <div id="chatContainer" class="chat-messages scrollbar-thin space-y-3 sm:space-y-4">
                <div id="welcomeMessage" class="flex justify-start animate-fade-in">
                    <div class="max-w-[90%] sm:max-w-[80%]">
                        <div class="flex items-end space-x-2">
                            <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full gradient-bg flex items-center justify-center flex-shrink-0">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            </div>
                            <div class="bg-white rounded-2xl rounded-bl-md px-3 py-2.5 sm:px-4 sm:py-3 shadow-sm border border-slate-100">
                                <p class="text-slate-700 text-[13px] sm:text-sm leading-relaxed">Halo! Selamat datang di <strong>TokoKita</strong>. Saya adalah asisten virtual yang siap membantu Anda 24/7. Silakan pilih topik atau ketik pertanyaan Anda.</p>
                                <p class="text-[10px] sm:text-xs text-slate-400 mt-1.5">Baru saja</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="quickQuestions" class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl sm:rounded-2xl p-3 sm:p-4 border border-purple-100 animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="flex items-center space-x-2 mb-2 sm:mb-3">
                        <div class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-purple-500 flex items-center justify-center">
                            <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-xs sm:text-sm font-semibold text-purple-800">Pertanyaan Populer</p>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5 sm:gap-2">
                        <button onclick="askQuestion('Apa itu TokoKita?')" class="quick-btn bg-white border border-purple-200 text-purple-700 px-2 py-2 sm:px-3 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 flex-shrink-0 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Tentang</span>
                            </span>
                        </button>
                        <button onclick="askQuestion('Produk apa saja yang dijual di TokoKita?')" class="quick-btn bg-white border border-purple-200 text-purple-700 px-2 py-2 sm:px-3 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 flex-shrink-0 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                <span>Produk</span>
                            </span>
                        </button>
                        <button onclick="askQuestion('Bagaimana cara belanja di TokoKita?')" class="quick-btn bg-white border border-purple-200 text-purple-700 px-2 py-2 sm:px-3 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 flex-shrink-0 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <span>Belanja</span>
                            </span>
                        </button>
                        <button onclick="askQuestion('Metode pembayaran apa saja yang tersedia di TokoKita?')" class="quick-btn bg-white border border-purple-200 text-purple-700 px-2 py-2 sm:px-3 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 flex-shrink-0 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <span>Bayar</span>
                            </span>
                        </button>
                        <button onclick="askQuestion('Berapa lama estimasi pengiriman?')" class="quick-btn bg-white border border-purple-200 text-purple-700 px-2 py-2 sm:px-3 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 flex-shrink-0 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                <span>Kirim</span>
                            </span>
                        </button>
                        <button onclick="askQuestion('Apakah ada gratis ongkir di TokoKita?')" class="quick-btn bg-white border border-purple-200 text-purple-700 px-2 py-2 sm:px-3 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 flex-shrink-0 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Ongkir</span>
                            </span>
                        </button>
                        <button onclick="askQuestion('Bagaimana cara klaim garansi di TokoKita?')" class="quick-btn bg-white border border-purple-200 text-purple-700 px-2 py-2 sm:px-3 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 flex-shrink-0 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <span>Garansi</span>
                            </span>
                        </button>
                        <button onclick="askQuestion('Bagaimana cara menghubungi TokoKita?')" class="quick-btn bg-white border border-purple-200 text-purple-700 px-2 py-2 sm:px-3 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-xs font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 flex-shrink-0 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>Kontak</span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <div id="typingIndicator" class="hidden flex justify-start mb-3">
                <div class="flex items-end space-x-2">
                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full gradient-bg flex items-center justify-center flex-shrink-0 shadow-md">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <div class="bg-white rounded-2xl rounded-bl-md px-4 py-3 shadow-md border border-slate-100">
                        <div class="typing-indicator">
                            <div class="typing-dot"></div>
                            <div class="typing-dot"></div>
                            <div class="typing-dot"></div>
                        </div>
                        <p class="text-[10px] sm:text-xs text-slate-400 mt-1">Mengetik...</p>
                    </div>
                </div>
            </div>

            <div class="input-area">
                <form id="chatForm" class="flex items-end space-x-2 sm:space-x-3">
                    <div class="flex-1 relative">
                        <textarea 
                            id="userInput" 
                            rows="1"
                            placeholder="Ketik pertanyaan Anda di sini..." 
                            class="w-full resize-none px-4 py-3 text-sm sm:text-base text-slate-700 bg-slate-50 border-0 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:bg-white transition-all duration-300 max-h-32"
                        ></textarea>
                    </div>
                    <button 
                        type="submit" 
                        id="sendButton"
                        class="gradient-bg text-white p-3 rounded-xl hover:opacity-90 transition-all duration-300 hover:scale-105 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 flex-shrink-0"
                    >
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </button>
                </form>
            </div>
        </main>

        <footer class="text-center py-3 px-4 text-xs text-slate-400">
            TokoKita - Belanja Online Terpercaya | CS 021-1500-888
        </footer>
    </div>

    <script>
        const chatContainer = document.getElementById('chatContainer');
        const chatForm = document.getElementById('chatForm');
        const userInput = document.getElementById('userInput');
        const sendButton = document.getElementById('sendButton');
        const typingIndicator = document.getElementById('typingIndicator');
        const quickQuestions = document.getElementById('quickQuestions');
        
        let isProcessing = false;

        const companyInfo = {
            name: 'TokoKita',
            tagline: 'Belanja Online Terpercaya',
            website: 'www.tokokita.id',
            email: 'cs@tokokita.id',
            phone: '021-1500-888',
            whatsapp: '0812-8888-9999'
        };

        userInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 128) + 'px';
        });

        userInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                if (!isProcessing && this.value.trim()) {
                    chatForm.dispatchEvent(new Event('submit'));
                }
            }
        });

        async function searchRelevantData(query) {
            try {
                const response = await fetch(`/api.php?action=combined_search&q=${encodeURIComponent(query)}&limit=10`);
                const data = await response.json();
                
                if (data.success) {
                    const faqCount = data.faqs?.count || 0;
                    const productCount = data.products?.count || 0;
                    
                    console.log(`Found ${faqCount} FAQs and ${productCount} products for: "${query}"`);
                    
                    return {
                        faqContext: data.faqs?.context || '',
                        productContext: data.products?.context || '',
                        combinedContext: data.combined_context || '',
                        faqCount: faqCount,
                        productCount: productCount,
                        hasProducts: productCount > 0,
                        hasFAQs: faqCount > 0
                    };
                }
                return { faqContext: '', productContext: '', combinedContext: '', faqCount: 0, productCount: 0, hasProducts: false, hasFAQs: false };
            } catch (error) {
                console.error('Error searching data:', error);
                return { faqContext: '', productContext: '', combinedContext: '', faqCount: 0, productCount: 0, hasProducts: false, hasFAQs: false };
            }
        }

        async function searchProducts(query) {
            try {
                const response = await fetch(`/api.php?action=search_products&q=${encodeURIComponent(query)}&limit=10`);
                const data = await response.json();
                if (data.success && data.products && data.products.length > 0) {
                    return {
                        products: data.products,
                        context: data.context,
                        count: data.count
                    };
                }
                return { products: [], context: '', count: 0 };
            } catch (error) {
                console.error('Error searching products:', error);
                return { products: [], context: '', count: 0 };
            }
        }

        function hideQuickQuestions() {
            if (quickQuestions) {
                quickQuestions.style.transition = 'all 0.3s ease';
                quickQuestions.style.opacity = '0';
                quickQuestions.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    quickQuestions.style.display = 'none';
                }, 300);
            }
        }

        function askQuestion(question) {
            if (!isProcessing) {
                userInput.value = question;
                chatForm.dispatchEvent(new Event('submit'));
            }
        }

        function createMessageBubble(content, isUser = false) {
            const wrapper = document.createElement('div');
            wrapper.className = `flex ${isUser ? 'justify-end' : 'justify-start'} mb-4`;
            
            const time = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            
            if (isUser) {
                wrapper.innerHTML = `
                    <div class="max-w-[85%] sm:max-w-[75%] animate-slide-right">
                        <div class="gradient-bg text-white rounded-2xl rounded-br-md px-4 py-3 chat-bubble-user transition-all duration-300">
                            <p class="text-sm sm:text-base leading-relaxed">${escapeHtml(content)}</p>
                            <p class="text-xs text-white/70 mt-2 text-right">${time}</p>
                        </div>
                    </div>
                `;
            } else {
                wrapper.innerHTML = `
                    <div class="max-w-[85%] sm:max-w-[75%] animate-slide-left">
                        <div class="flex items-end space-x-2">
                            <div class="w-8 h-8 rounded-full gradient-bg flex items-center justify-center flex-shrink-0 shadow-md">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            </div>
                            <div class="bg-white rounded-2xl rounded-bl-md px-4 py-3 chat-bubble-ai border border-slate-100 transition-all duration-300">
                                <div class="text-slate-700 text-sm sm:text-base ai-response leading-relaxed"></div>
                                <p class="text-xs text-slate-400 mt-2">${time}</p>
                            </div>
                        </div>
                    </div>
                `;
            }
            
            return wrapper;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function formatResponse(text) {
            let html = text;
            
            // Escape HTML entities first (but preserve our markdown)
            html = html.replace(/</g, '&lt;').replace(/>/g, '&gt;');
            
            // Code blocks (```)
            html = html.replace(/```(\w*)\n([\s\S]*?)```/g, '<pre class="code-block"><code>$2</code></pre>');
            
            // Inline code (`)
            html = html.replace(/`([^`]+)`/g, '<code class="inline-code">$1</code>');
            
            // Tables - detect and format markdown tables
            html = html.replace(/(\|.+\|[\r\n]+\|[-:\s|]+\|[\r\n]+(?:\|.+\|[\r\n]*)+)/g, function(table) {
                const rows = table.trim().split('\n').filter(row => row.trim());
                if (rows.length < 2) return table;
                
                let tableHtml = '<div class="table-wrapper"><table class="ai-table">';
                
                rows.forEach((row, index) => {
                    if (row.includes('---') || row.includes(':--') || row.includes('--:')) return;
                    
                    const cells = row.split('|').filter(cell => cell.trim() !== '');
                    const tag = index === 0 ? 'th' : 'td';
                    const rowClass = index === 0 ? 'table-header' : (index % 2 === 0 ? 'table-row-even' : 'table-row-odd');
                    
                    tableHtml += `<tr class="${rowClass}">`;
                    cells.forEach(cell => {
                        tableHtml += `<${tag}>${cell.trim()}</${tag}>`;
                    });
                    tableHtml += '</tr>';
                });
                
                tableHtml += '</table></div>';
                return tableHtml;
            });
            
            // Headers
            html = html.replace(/^### (.+)$/gm, '<h4 class="response-h4">$1</h4>');
            html = html.replace(/^## (.+)$/gm, '<h3 class="response-h3">$1</h3>');
            html = html.replace(/^# (.+)$/gm, '<h2 class="response-h2">$1</h2>');
            
            // Bold and italic
            html = html.replace(/\*\*\*(.+?)\*\*\*/g, '<strong><em>$1</em></strong>');
            html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
            html = html.replace(/\*(.+?)\*/g, '<em>$1</em>');
            html = html.replace(/__(.+?)__/g, '<strong>$1</strong>');
            html = html.replace(/_(.+?)_/g, '<em>$1</em>');
            
            // Links
            html = html.replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2" target="_blank" class="response-link">$1</a>');
            
            // Auto-link URLs
            html = html.replace(/(https?:\/\/[^\s<]+)/g, '<a href="$1" target="_blank" class="response-link">$1</a>');
            
            // Ordered lists
            html = html.replace(/^(\d+)\. (.+)$/gm, '<li class="list-decimal">$2</li>');
            html = html.replace(/(<li class="list-decimal">.*<\/li>\n?)+/g, '<ol class="response-ol">$&</ol>');
            
            // Unordered lists  
            html = html.replace(/^[-*•] (.+)$/gm, '<li class="list-disc">$1</li>');
            html = html.replace(/(<li class="list-disc">.*<\/li>\n?)+/g, '<ul class="response-ul">$&</ul>');
            
            // Blockquotes
            html = html.replace(/^&gt; (.+)$/gm, '<blockquote class="response-quote">$1</blockquote>');
            
            // Horizontal rule
            html = html.replace(/^---$/gm, '<hr class="response-hr">');
            
            // Price formatting (Rp)
            html = html.replace(/Rp\s?([\d.,]+)/g, '<span class="price-tag">Rp $1</span>');
            
            // Line breaks
            html = html.replace(/\n/g, '<br>');
            
            // Clean up multiple br tags
            html = html.replace(/(<br>){3,}/g, '<br><br>');
            
            return html;
        }

        function animateMessage(element) {
            requestAnimationFrame(() => {
                scrollToBottom();
            });
        }

        function scrollToBottom() {
            chatContainer.scrollTo({
                top: chatContainer.scrollHeight,
                behavior: 'smooth'
            });
        }

        function showTypingIndicator() {
            typingIndicator.classList.remove('hidden');
            typingIndicator.style.opacity = '0';
            typingIndicator.style.transform = 'translateY(10px)';
            requestAnimationFrame(() => {
                typingIndicator.style.transition = 'all 0.3s ease';
                typingIndicator.style.opacity = '1';
                typingIndicator.style.transform = 'translateY(0)';
            });
            scrollToBottom();
        }

        function hideTypingIndicator() {
            typingIndicator.style.transition = 'all 0.2s ease';
            typingIndicator.style.opacity = '0';
            typingIndicator.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                typingIndicator.classList.add('hidden');
            }, 200);
        }

        async function sendMessage(message) {
            if (isProcessing) return;
            isProcessing = true;
            sendButton.disabled = true;
            
            hideQuickQuestions();

            const userBubble = createMessageBubble(message, true);
            chatContainer.appendChild(userBubble);
            animateMessage(userBubble);
            scrollToBottom();

            userInput.value = '';
            userInput.style.height = 'auto';

            showTypingIndicator();

            try {
                const searchResult = await searchRelevantData(message);
                
                console.log(`Using ${searchResult.faqCount} FAQs and ${searchResult.productCount} products for AI context`);

                let dataContext = '';
                
                if (searchResult.hasFAQs) {
                    dataContext += '=== FAQ YANG RELEVAN ===\n' + searchResult.faqContext + '\n';
                }
                
                if (searchResult.hasProducts) {
                    dataContext += '=== PRODUK YANG RELEVAN ===\n' + searchResult.productContext;
                }
                
                if (!dataContext) {
                    dataContext = 'Tidak ditemukan data yang sangat relevan.';
                }

                const systemPrompt = `Kamu adalah Customer Service TokoKita yang ramah, profesional, dan sangat membantu.

=== PROFIL PERUSAHAAN ===
TokoKita - Platform e-commerce terpercaya Indonesia sejak 2018
- Website: www.tokokita.id | Email: cs@tokokita.id
- Telepon: 021-1500-888 (08.00-22.00 WIB) | WhatsApp: 0812-8888-9999
- Melayani 5+ juta pelanggan | 100.000+ seller terverifikasi | Rating 4.8/5

=== PRODUK & LAYANAN ===
Kategori: Elektronik (Smartphone, Laptop, TV, Audio), Fashion Pria & Wanita, Rumah Tangga, Kecantikan, Makanan & Minuman
Layanan: Gratis ongkir (min Rp50.000), COD, Cicilan 0%, PayLater, Same-day delivery, Garansi 7 hari

${dataContext}

=== INSTRUKSI ===
1. Jawab berdasarkan data FAQ dan PRODUK di atas dengan bahasa yang ramah dan informatif
2. Jika ada pertanyaan tentang produk (harga, list produk, spesifikasi), berikan daftar lengkap dari data produk
3. Format harga dengan jelas (contoh: Rp 1.999.000)
4. Jika diminta list produk, tampilkan dalam format yang rapi dengan nama, harga, dan spesifikasi singkat
5. Untuk pertanyaan umum, gunakan data FAQ yang relevan
6. Hanya arahkan ke CS jika pertanyaan sangat spesifik tentang pesanan/akun tertentu
7. Jangan gunakan emoji berlebihan, maksimal 1 emoji jika relevan
8. Jangan menyebut diri sebagai AI/bot`;

                const aiBubble = createMessageBubble('', false);
                chatContainer.appendChild(aiBubble);
                const responseDiv = aiBubble.querySelector('.ai-response');
                
                hideTypingIndicator();
                animateMessage(aiBubble);
                scrollToBottom();

                let fullResponse = '';
                
                const response = await puter.ai.chat([
                    { role: 'system', content: systemPrompt },
                    { role: 'user', content: message }
                ], {
                    model: 'gpt-4o-mini',
                    stream: true
                });

                for await (const part of response) {
                    if (part?.text) {
                        fullResponse += part.text;
                        responseDiv.innerHTML = formatResponse(fullResponse);
                        scrollToBottom();
                    }
                }

            } catch (error) {
                console.error('Error:', error);
                hideTypingIndicator();
                
                const errorBubble = createMessageBubble('', false);
                chatContainer.appendChild(errorBubble);
                errorBubble.querySelector('.ai-response').innerHTML = 
                    'Mohon maaf, terjadi gangguan teknis. Silakan coba lagi atau hubungi CS kami di 021-1500-888.';
                animateMessage(errorBubble);
            }

            isProcessing = false;
            sendButton.disabled = false;
            userInput.focus();
            scrollToBottom();
        }

        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const message = userInput.value.trim();
            if (message && !isProcessing) {
                sendMessage(message);
            }
        });

        console.log('TokoKita CS Agent initialized - using smart search for efficient FAQ retrieval');
    </script>
</body>
</html>
