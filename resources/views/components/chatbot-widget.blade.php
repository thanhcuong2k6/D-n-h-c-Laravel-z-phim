<div x-data="chatbotWidget()" class="fixed bottom-6 right-6 z-50 font-sans">
    <!-- Chat Button -->
    <button 
        @click="toggleChat" 
        class="bg-blue-600 hover:bg-blue-500 text-white rounded-full p-4 shadow-lg shadow-blue-500/30 transition-all duration-300 transform hover:scale-110 flex items-center justify-center relative group"
        :class="{ 'rotate-90': isOpen }"
    >
        <svg x-show="!isOpen" xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 transition-opacity" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
        <svg x-show="isOpen" xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 transition-opacity" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
        <span class="absolute -top-2 -right-2 flex h-4 w-4" x-show="!isOpen && unreadCount > 0">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 text-[10px] items-center justify-center text-white" x-text="unreadCount"></span>
        </span>
    </button>

    <!-- Chat Window -->
    <div 
        x-show="isOpen" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-10 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-10 scale-95"
        class="absolute bottom-20 right-0 w-80 sm:w-96 bg-gray-900 border border-gray-700/50 rounded-2xl shadow-2xl overflow-hidden flex flex-col backdrop-blur-xl bg-opacity-95"
        style="height: 500px; display: none;"
    >
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-700 to-indigo-800 p-4 flex items-center justify-between shadow-md">
            <div class="flex items-center space-x-3">
                <div class="relative">
                    <div class="h-10 w-10 rounded-full bg-white flex items-center justify-center text-blue-700 text-xl overflow-hidden">
                        🤖
                    </div>
                    <div class="absolute bottom-0 right-0 h-3 w-3 rounded-full bg-green-500 border-2 border-blue-800"></div>
                </div>
                <div>
                    <h3 class="text-white font-bold text-lg leading-tight">CineBot</h3>
                    <p class="text-blue-200 text-xs flex items-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-400 mr-1.5 animate-pulse"></span>
                        Online
                    </p>
                </div>
            </div>
            <button @click="toggleChat" class="text-blue-200 hover:text-white transition-colors p-1 rounded-md hover:bg-white/10">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <!-- Messages Area -->
        <div id="chatbot-messages" class="flex-1 p-4 overflow-y-auto bg-gray-900/50 space-y-4 scroll-smooth custom-scrollbar">
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <!-- AI Avatar for bot messages -->
                    <div x-show="msg.role === 'bot'" class="h-8 w-8 rounded-full bg-blue-900/50 border border-blue-700/50 flex items-center justify-center mr-2 flex-shrink-0 mt-1">
                        <span class="text-xs">🤖</span>
                    </div>
                    
                    <div :class="msg.role === 'user' ? 'bg-blue-600 text-white rounded-l-2xl rounded-tr-2xl' : 'bg-gray-800 border border-gray-700 text-gray-200 rounded-r-2xl rounded-tl-2xl'"
                         class="px-4 py-2.5 max-w-[80%] shadow-sm text-sm whitespace-pre-line leading-relaxed">
                        <span x-html="formatMessage(msg.content)"></span>
                    </div>
                </div>
            </template>
            
            <!-- Typing Indicator -->
            <div x-show="isTyping" class="flex justify-start">
                <div class="h-8 w-8 rounded-full bg-blue-900/50 border border-blue-700/50 flex items-center justify-center mr-2 flex-shrink-0 mt-1">
                    <span class="text-xs">🤖</span>
                </div>
                <div class="bg-gray-800 border border-gray-700 rounded-r-2xl rounded-tl-2xl px-4 py-3 shadow-sm flex space-x-1.5 items-center">
                    <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0s"></div>
                    <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                    <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="p-3 bg-gray-800 border-t border-gray-700">
            <form @submit.prevent="sendMessage" class="relative flex items-center">
                <input 
                    x-model="newMessage" 
                    type="text" 
                    placeholder="Hỏi về phim, suất chiếu, đặt vé..." 
                    class="w-full bg-gray-900 text-white placeholder-gray-400 border border-gray-700 rounded-full py-3 pl-4 pr-12 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all shadow-inner text-sm"
                    :disabled="isTyping"
                >
                <button 
                    type="submit" 
                    class="absolute right-2 p-2 bg-blue-600 hover:bg-blue-500 text-white rounded-full transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="newMessage.trim() === '' || isTyping"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform rotate-90" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                    </svg>
                </button>
            </form>
            <div class="text-center mt-2">
                <span class="text-[10px] text-gray-500">Powered by Gemini AI ✦</span>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #4B5563;
        border-radius: 10px;
    }
</style>

<!-- Add AlpineJS if not already present. Checking for x-data -->
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('chatbotWidget', () => ({
            isOpen: false,
            isTyping: false,
            newMessage: '',
            unreadCount: 1,
            messages: [
                { role: 'bot', content: 'Xin chào! 👋 Tôi là CineBot. Tôi có thể giúp gì cho bạn về thông tin phim hoặc đặt vé hôm nay?' }
            ],
            
            toggleChat() {
                this.isOpen = !this.isOpen;
                if (this.isOpen) {
                    this.unreadCount = 0;
                    this.$nextTick(() => {
                        this.scrollToBottom();
                    });
                }
            },
            
            formatMessage(text) {
                // Simple formatting: convert **bold** to <strong>bold</strong>
                return text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
            },

            scrollToBottom() {
                const container = document.getElementById('chatbot-messages');
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            },

            async sendMessage() {
                if (this.newMessage.trim() === '') return;
                
                const messageText = this.newMessage;
                this.messages.push({ role: 'user', content: messageText });
                this.newMessage = '';
                this.isTyping = true;
                
                this.$nextTick(() => {
                    this.scrollToBottom();
                });

                try {
                    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    
                    const response = await fetch('/chat', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token || '',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ message: messageText })
                    });
                    
                    const data = await response.json();
                    
                    if (response.ok) {
                        this.messages.push({ role: 'bot', content: data.reply });
                    } else {
                        this.messages.push({ role: 'bot', content: 'Xin lỗi, tôi vừa gặp sự cố kỹ thuật. Vui lòng thử lại sau.' });
                    }
                } catch (error) {
                    console.error('Chat error:', error);
                    this.messages.push({ role: 'bot', content: 'Lỗi kết nối mạng. Vui lòng kiểm tra lại đường truyền của bạn.' });
                } finally {
                    this.isTyping = false;
                    this.$nextTick(() => {
                        this.scrollToBottom();
                    });
                    
                    if (!this.isOpen) {
                        this.unreadCount++;
                    }
                }
            }
        }));
    });
</script>
