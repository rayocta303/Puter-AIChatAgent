<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CS Agent - Customer Service 24/7</title>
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
        .message-enter { opacity: 0; transform: translateY(20px); }
        .pulse-ring {
            animation: pulseRing 2s ease-out infinite;
        }
        @keyframes pulseRing {
            0% { transform: scale(0.95); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.7; }
            100% { transform: scale(0.95); opacity: 1; }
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
                        <h1 class="text-lg sm:text-xl font-bold">CS Agent</h1>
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
                <div id="welcomeMessage" class="flex justify-start">
                    <div class="max-w-[85%] sm:max-w-[75%]">
                        <div class="flex items-end space-x-2">
                            <div class="w-8 h-8 rounded-full gradient-bg flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            </div>
                            <div class="bg-white rounded-2xl rounded-bl-md px-4 py-3 shadow-sm border border-slate-100">
                                <p class="text-slate-700 text-sm sm:text-base">Halo! Selamat datang di layanan Customer Service kami. Saya adalah asisten virtual yang siap membantu Anda 24/7. Ada yang bisa saya bantu hari ini?</p>
                                <p class="text-xs text-slate-400 mt-2">Baru saja</p>
                            </div>
                        </div>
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
            Powered by AI - Customer Service 24/7
        </footer>
    </div>

    <script>
        const chatContainer = document.getElementById('chatContainer');
        const chatForm = document.getElementById('chatForm');
        const userInput = document.getElementById('userInput');
        const sendButton = document.getElementById('sendButton');
        const typingIndicator = document.getElementById('typingIndicator');
        
        let faqContext = '';
        let isProcessing = false;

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
                const response = await fetch('/api.php?action=get_context&limit=200');
                const data = await response.json();
                if (data.success) {
                    faqContext = data.context;
                    console.log(`Loaded ${data.count} FAQs for context`);
                }
            } catch (error) {
                console.error('Error loading FAQ context:', error);
            }
        }

        function createMessageBubble(content, isUser = false) {
            const wrapper = document.createElement('div');
            wrapper.className = `flex ${isUser ? 'justify-end' : 'justify-start'} message-enter`;
            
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
            gsap.fromTo(element, 
                { opacity: 0, y: 20, scale: 0.95 },
                { opacity: 1, y: 0, scale: 1, duration: 0.4, ease: "back.out(1.2)" }
            );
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

            const userBubble = createMessageBubble(message, true);
            chatContainer.appendChild(userBubble);
            animateMessage(userBubble);
            scrollToBottom();

            userInput.value = '';
            userInput.style.height = 'auto';

            showTypingIndicator();

            try {
                const systemPrompt = `Kamu adalah asisten customer service yang ramah dan profesional. Kamu membantu menjawab pertanyaan pelanggan berdasarkan FAQ yang tersedia.

PENTING:
- Jawab dengan bahasa Indonesia yang sopan dan ramah
- Berikan jawaban yang jelas dan to the point
- Jika pertanyaan tidak ada di FAQ, berikan jawaban umum yang membantu
- Gunakan emoticon sesekali untuk kesan ramah
- Jangan menyebutkan bahwa kamu adalah AI, cukup jawab sebagai customer service

Berikut adalah database FAQ yang tersedia:

${faqContext}

Berdasarkan FAQ di atas, jawab pertanyaan pelanggan dengan ramah dan informatif.`;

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
                    model: 'gpt-4.1-nano',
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
                    'Maaf, terjadi kesalahan. Silakan coba lagi dalam beberapa saat.';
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

        gsap.from('#welcomeMessage', {
            opacity: 0,
            y: 30,
            duration: 0.6,
            delay: 0.3,
            ease: "back.out(1.2)"
        });

        loadFAQContext();
    </script>
</body>
</html>
