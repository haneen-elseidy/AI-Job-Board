<style>
    .chatbot-btn {
        position: fixed;
        bottom: 30px;
        left: 30px;
        width: 60px;
        height: 60px;
        background: var(--accent-primary);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        box-shadow: var(--shadow-lg);
        cursor: pointer;
        z-index: 1000;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .chatbot-btn:hover { transform: scale(1.08); }
    
    .chatbot-window {
        position: fixed;
        bottom: 100px;
        left: 30px;
        width: 350px;
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        z-index: 1000;
        display: none;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid var(--border-color);
    }
    .chatbot-header {
        background: var(--accent-primary);
        color: white;
        padding: 16px 20px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 15px;
    }
    .chatbot-header i { font-size: 24px; }
    .chatbot-close { margin-inline-start: auto; cursor: pointer; font-size: 22px; transition: 0.2s;}
    .chatbot-close:hover { opacity: 0.8; }
    
    .chatbot-messages {
        padding: 20px;
        height: 320px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 16px;
        background: #F9FAFB;
    }
    .chat-msg {
        max-width: 85%;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 14px;
        line-height: 1.6;
    }
    .chat-bot {
        background: white;
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        border-bottom-right-radius: 4px;
        align-self: flex-start;
        box-shadow: var(--shadow-sm);
    }
    .chat-user {
        background: var(--accent-primary);
        color: white;
        border-bottom-left-radius: 4px;
        align-self: flex-end;
        box-shadow: var(--shadow-sm);
    }
    
    .chatbot-options {
        padding: 16px;
        background: white;
        border-top: 1px solid var(--border-color);
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .chat-option-btn {
        background: var(--accent-light);
        color: var(--accent-primary);
        border: 1px solid transparent;
        padding: 10px 16px;
        border-radius: var(--radius-sm);
        font-size: 13px;
        font-weight: 700;
        text-align: right;
        cursor: pointer;
        transition: 0.2s;
        font-family: inherit;
    }
    .chat-option-btn:hover { background: #E0E7FF; transform: translateX(-4px); }
    .typing-indicator { display: none; font-size: 12px; color: var(--text-tertiary); padding: 0 5px; margin-top: -8px;}
</style>

<div class="chatbot-btn" onclick="toggleChat()">
    <i class='bx bx-bot'></i>
</div>

<div class="chatbot-window" id="chatbotWindow">
    <div class="chatbot-header">
        <i class='bx bx-bot'></i>
        المساعد الذكي (AI)
        <i class='bx bx-x chatbot-close' onclick="toggleChat()"></i>
    </div>
    <div class="chatbot-messages" id="chatMessages">
        <div class="chat-msg chat-bot">
            مرحباً بك يا {{ explode(' ', Auth::user()->name)[0] }}! أنا المساعد الذكي الخاص بك. اختر سؤالاً من القائمة وسأجيبك فوراً.
        </div>
        <div class="typing-indicator" id="typingIndicator">يقوم بالكتابة...</div>
    </div>
    <div class="chatbot-options">
        @if(Auth::user()->role === 'admin')
            <button class="chat-option-btn" onclick="askQuestion('candidates_count', 'كم عدد المرشحين المسجلين؟')">كم عدد المرشحين المسجلين؟</button>
            <button class="chat-option-btn" onclick="askQuestion('most_applied_job', 'ما هي الوظيفة الأكثر طلباً؟')">ما هي الوظيفة الأكثر طلباً؟</button>
            <button class="chat-option-btn" onclick="askQuestion('list_jobs', 'عرض جميع الوظائف المتاحة')">عرض جميع الوظائف المتاحة</button>
            <button class="chat-option-btn" onclick="askQuestion('category_jobs', 'معلومات الأقسام والوظائف')">معلومات الأقسام والوظائف</button>
        @else
            <button class="chat-option-btn" onclick="askQuestion('best_jobs', 'ما هي أفضل الوظائف لي؟')">ما هي أفضل الوظائف لي؟</button>
            <button class="chat-option-btn" onclick="askQuestion('match_skills', 'أي الوظائف تطابق مهاراتي؟')">أي الوظائف تطابق مهاراتي؟</button>
            <button class="chat-option-btn" onclick="askQuestion('learn_skills', 'ما المهارات التي يجب أن أتعلمها؟')">ما المهارات التي يجب أن أتعلمها؟</button>
        @endif
    </div>
</div>

<script>
    function toggleChat() {
        const win = document.getElementById('chatbotWindow');
        win.style.display = win.style.display === 'flex' ? 'none' : 'flex';
    }

    function appendMessage(text, type) {
        const msgs = document.getElementById('chatMessages');
        const indicator = document.getElementById('typingIndicator');
        
        const msgDiv = document.createElement('div');
        msgDiv.className = `chat-msg ${type === 'user' ? 'chat-user' : 'chat-bot'}`;
        msgDiv.innerHTML = text;
        
        msgs.insertBefore(msgDiv, indicator);
        msgs.scrollTop = msgs.scrollHeight;
    }

    function askQuestion(key, text) {
        appendMessage(text, 'user');
        
        const indicator = document.getElementById('typingIndicator');
        indicator.style.display = 'block';
        
        const msgs = document.getElementById('chatMessages');
        msgs.scrollTop = msgs.scrollHeight;

        fetch('{{ route("chatbot.ask") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ question: key })
        })
        .then(res => res.json())
        .then(data => {
            // Simulate typing delay for realistic feel
            setTimeout(() => {
                indicator.style.display = 'none';
                appendMessage(data.answer, 'bot');
            }, 600);
        })
        .catch(err => {
            indicator.style.display = 'none';
            appendMessage("عذراً، حدث خطأ في الاتصال بالمساعد الذكي.", 'bot');
        });
    }
</script>
