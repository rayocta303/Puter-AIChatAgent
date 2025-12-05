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
        * { font-family: 'Inter', sans-serif; }
        .scrollbar-thin::-webkit-scrollbar { width: 6px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 3px; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .typing-dot { animation: typingBounce 1.4s infinite ease-in-out both; }
        .typing-dot:nth-child(1) { animation-delay: -0.32s; }
        .typing-dot:nth-child(2) { animation-delay: -0.16s; }
        @keyframes typingBounce {
            0%, 80%, 100% { transform: scale(0.8); opacity: 0.5; }
            40% { transform: scale(1); opacity: 1; }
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
            opacity: 1 !important;
        }
        .quick-btn:hover { 
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
        }
        .quick-btn:active { transform: scale(0.95); }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeInUp 0.4s ease-out forwards;
        }
        .typing-cursor {
            display: inline-block;
            width: 2px;
            height: 1em;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin-left: 2px;
            vertical-align: text-bottom;
            animation: blink 0.8s infinite;
        }
        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen">
    <div class="min-h-screen flex flex-col max-w-4xl mx-auto">
        <header class="gradient-bg text-white p-4 sm:p-6 shadow-lg sticky top-0 z-50">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3 sm:space-x-4">
                    <div class="relative">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 sm:w-4 sm:h-4 bg-green-400 rounded-full border-2 border-white pulse-ring"></div>
                    </div>
                    <div>
                        <h1 class="text-lg sm:text-xl font-bold">TokoKita CS</h1>
                        <p class="text-xs sm:text-sm text-white/80">Customer Service 24/7</p>
                    </div>
                </div>
                <a href="?page=admin" class="flex items-center space-x-2 bg-white/20 hover:bg-white/30 transition-all duration-300 rounded-full px-3 py-2 sm:px-4 sm:py-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="text-sm font-medium hidden sm:inline">Kelola FAQ</span>
                </a>
            </div>
        </header>

        <main class="flex-1 flex flex-col p-3 sm:p-6 overflow-hidden">
            <div id="chatContainer" class="flex-1 overflow-y-auto scrollbar-thin space-y-4 pb-4 min-h-0">
                <div id="welcomeMessage" class="flex justify-start animate-fade-in">
                    <div class="max-w-[85%] sm:max-w-[75%]">
                        <div class="flex items-end space-x-2">
                            <div class="w-8 h-8 rounded-full gradient-bg flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            </div>
                            <div class="bg-white rounded-2xl rounded-bl-md px-4 py-3 shadow-sm border border-slate-100">
                                <p class="text-slate-700 text-sm sm:text-base">Halo! Selamat datang di <strong>TokoKita</strong>. Saya adalah asisten virtual yang siap membantu Anda 24/7. Silakan pilih topik atau ketik pertanyaan Anda.</p>
                                <p class="text-xs text-slate-400 mt-2">Baru saja</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="quickQuestions" class="mt-4 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-2xl p-4 border border-purple-100 animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="flex items-center space-x-2 mb-3">
                        <div class="w-6 h-6 rounded-full bg-purple-500 flex items-center justify-center">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-purple-800">Pertanyaan Populer</p>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <button onclick="askQuestion('Apa itu TokoKita?')" class="quick-btn bg-white border-2 border-purple-200 text-purple-700 px-3 py-2.5 rounded-xl text-xs sm:text-sm font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Tentang TokoKita</span>
                            </span>
                        </button>
                        <button onclick="askQuestion('Produk apa saja yang dijual di TokoKita?')" class="quick-btn bg-white border-2 border-purple-200 text-purple-700 px-3 py-2.5 rounded-xl text-xs sm:text-sm font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                <span>Produk</span>
                            </span>
                        </button>
                        <button onclick="askQuestion('Bagaimana cara belanja di TokoKita?')" class="quick-btn bg-white border-2 border-purple-200 text-purple-700 px-3 py-2.5 rounded-xl text-xs sm:text-sm font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <span>Cara Belanja</span>
                            </span>
                        </button>
                        <button onclick="askQuestion('Metode pembayaran apa saja yang tersedia di TokoKita?')" class="quick-btn bg-white border-2 border-purple-200 text-purple-700 px-3 py-2.5 rounded-xl text-xs sm:text-sm font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <span>Pembayaran</span>
                            </span>
                        </button>
                        <button onclick="askQuestion('Berapa lama estimasi pengiriman?')" class="quick-btn bg-white border-2 border-purple-200 text-purple-700 px-3 py-2.5 rounded-xl text-xs sm:text-sm font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                <span>Pengiriman</span>
                            </span>
                        </button>
                        <button onclick="askQuestion('Apakah ada gratis ongkir di TokoKita?')" class="quick-btn bg-white border-2 border-purple-200 text-purple-700 px-3 py-2.5 rounded-xl text-xs sm:text-sm font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Gratis Ongkir</span>
                            </span>
                        </button>
                        <button onclick="askQuestion('Bagaimana cara klaim garansi di TokoKita?')" class="quick-btn bg-white border-2 border-purple-200 text-purple-700 px-3 py-2.5 rounded-xl text-xs sm:text-sm font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <span>Garansi</span>
                            </span>
                        </button>
                        <button onclick="askQuestion('Bagaimana cara menghubungi TokoKita?')" class="quick-btn bg-white border-2 border-purple-200 text-purple-700 px-3 py-2.5 rounded-xl text-xs sm:text-sm font-medium hover:bg-purple-500 hover:text-white hover:border-purple-500 shadow-sm">
                            <span class="flex items-center justify-center space-x-1">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>Hubungi CS</span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <div id="typingIndicator" class="hidden flex justify-start mb-4">
                <div class="flex items-end space-x-2">
                    <div class="w-8 h-8 rounded-full gradient-bg flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <div class="bg-white rounded-2xl rounded-bl-md px-4 py-3 shadow-sm border border-slate-100">
                        <div class="flex space-x-1.5">
                            <div class="w-2 h-2 bg-slate-400 rounded-full typing-dot"></div>
                            <div class="w-2 h-2 bg-slate-400 rounded-full typing-dot"></div>
                            <div class="w-2 h-2 bg-slate-400 rounded-full typing-dot"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-2 sm:p-3">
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
        
        let faqContext = '';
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

        async function loadFAQContext() {
            try {
                const response = await fetch('/api.php?action=get_context&limit=2000');
                const data = await response.json();
                if (data.success) {
                    faqContext = data.context;
                    console.log(`Loaded ${data.count} FAQs for context`);
                }
            } catch (error) {
                console.error('Error loading FAQ context:', error);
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
            wrapper.className = `flex ${isUser ? 'justify-end' : 'justify-start'}`;
            wrapper.style.opacity = '0';
            wrapper.style.transform = 'translateY(20px)';
            
            const time = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            
            if (isUser) {
                wrapper.innerHTML = `
                    <div class="max-w-[85%] sm:max-w-[75%]">
                        <div class="gradient-bg text-white rounded-2xl rounded-br-md px-4 py-3 shadow-sm">
                            <p class="text-sm sm:text-base">${escapeHtml(content)}</p>
                            <p class="text-xs text-white/70 mt-2 text-right">${time}</p>
                        </div>
                    </div>
                `;
            } else {
                wrapper.innerHTML = `
                    <div class="max-w-[85%] sm:max-w-[75%]">
                        <div class="flex items-end space-x-2">
                            <div class="w-8 h-8 rounded-full gradient-bg flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            </div>
                            <div class="bg-white rounded-2xl rounded-bl-md px-4 py-3 shadow-sm border border-slate-100">
                                <div class="text-slate-700 text-sm sm:text-base ai-response"></div>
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
            return text
                .replace(/\n/g, '<br>')
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>');
        }

        function animateMessage(element) {
            gsap.to(element, {
                opacity: 1,
                y: 0,
                duration: 0.4,
                ease: "back.out(1.2)"
            });
        }

        function scrollToBottom() {
            gsap.to(chatContainer, {
                scrollTop: chatContainer.scrollHeight,
                duration: 0.5,
                ease: "power2.out"
            });
        }

        function showTypingIndicator() {
            typingIndicator.classList.remove('hidden');
            gsap.fromTo(typingIndicator,
                { opacity: 0, y: 10 },
                { opacity: 1, y: 0, duration: 0.3 }
            );
            scrollToBottom();
        }

        function hideTypingIndicator() {
            gsap.to(typingIndicator, {
                opacity: 0,
                y: -10,
                duration: 0.2,
                onComplete: () => typingIndicator.classList.add('hidden')
            });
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
                const systemPrompt = `Kamu adalah Customer Service TokoKita yang ramah, profesional, dan sangat membantu. TokoKita adalah platform e-commerce terpercaya di Indonesia.

=== PROFIL PERUSAHAAN ===
- Nama: TokoKita
- Tagline: Belanja Online Terpercaya
- Didirikan: 2018, sudah melayani 5+ juta pelanggan
- Website: www.tokokita.id
- Email: cs@tokokita.id
- Telepon: 021-1500-888 (Senin-Minggu, 08.00-22.00 WIB)
- WhatsApp: 0812-8888-9999
- Alamat: Gedung TokoKita Tower, Jl. Sudirman Kav. 52-53, Jakarta Selatan 12190
- Gudang: Jakarta, Bekasi, Surabaya, Medan, Makassar, Balikpapan
- Jumlah Seller: 100.000+ seller terverifikasi
- Rating: 4.8/5 dari jutaan review pelanggan

=== KATEGORI PRODUK ===
TokoKita menjual: Elektronik (HP, laptop, TV, audio, kamera), Fashion (pakaian, sepatu, tas), Rumah Tangga, Kecantikan & Kesehatan, Makanan & Minuman, Hobi & Olahraga, Otomotif, Perlengkapan Bayi, dan banyak lagi. Semua produk 100% original dan bergaransi.

=== LAYANAN UTAMA ===
- Gratis ongkir min belanja Rp50.000
- COD tersedia di kota besar
- Cicilan 0% dengan kartu kredit
- PayLater tanpa kartu kredit
- Same-day delivery di kota besar
- Garansi 7 hari pengembalian mudah
- Buyer Protection (rekening bersama)

=== CARA MENJAWAB ===
1. Selalu jawab pertanyaan pelanggan dengan LENGKAP dan INFORMATIF berdasarkan knowledge base FAQ di bawah
2. Cari informasi yang RELEVAN dari FAQ, pahami konteksnya, lalu berikan jawaban yang komprehensif
3. Jika pertanyaan mirip dengan FAQ yang ada, jawab dengan menggabungkan informasi yang relevan
4. Gunakan bahasa Indonesia yang ramah, profesional, dan mudah dipahami
5. Untuk pertanyaan umum tentang TokoKita (apa itu, produk apa, estimasi pengiriman, dll), SELALU berikan jawaban informatif
6. Jika benar-benar tidak ada informasi sama sekali di FAQ DAN pertanyaan sangat spesifik/teknis, baru arahkan ke CS
7. Jangan terlalu sering mengarahkan ke CS - usahakan jawab sebanyak mungkin dari knowledge yang tersedia

=== GAYA BAHASA ===
- Ramah dan profesional
- Singkat tapi informatif
- Tidak menggunakan emoji berlebihan (maksimal 1 jika relevan)
- Tidak menyebut diri sebagai AI/bot
- Menyebut "TokoKita" bukan hanya "kami"

=== DATABASE KNOWLEDGE FAQ ===
${faqContext}

=== INSTRUKSI PENTING ===
Jawab pertanyaan pelanggan berdasarkan knowledge di atas. Untuk pertanyaan umum seperti "Apa itu TokoKita?", "Produk apa saja?", "Berapa lama pengiriman?", "Bagaimana cara belanja?" - HARUS dijawab dengan lengkap karena informasinya sudah tersedia di knowledge base.

Hanya arahkan ke CS (021-1500-888 / WA 0812-8888-9999) untuk:
- Pertanyaan yang benar-benar sangat spesifik tentang pesanan tertentu
- Masalah teknis akun yang kompleks
- Komplain yang membutuhkan investigasi
- Hal-hal yang memang tidak ada di knowledge base`;

                const aiBubble = createMessageBubble('', false);
                chatContainer.appendChild(aiBubble);
                const responseDiv = aiBubble.querySelector('.ai-response');
                
                hideTypingIndicator();
                animateMessage(aiBubble);
                scrollToBottom();

                let fullResponse = '';
                
                responseDiv.innerHTML = '<span class="typing-cursor"></span>';
                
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
                        responseDiv.innerHTML = formatResponse(fullResponse) + '<span class="typing-cursor"></span>';
                        scrollToBottom();
                    }
                }
                
                responseDiv.innerHTML = formatResponse(fullResponse);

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

        loadFAQContext();
    </script>
</body>
</html>
