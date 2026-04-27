<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chat - Heal My Mind</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0D9488;
            --primary-dark: #0F766E;
            --primary-light: #14B8A6;
            --primary-lighter: #CCFBF1;
            --background: #F8FAFC;
            --surface: #FFFFFF;
            --text-primary: #0F172A;
            --text-secondary: #475569;
            --text-light: #94A3B8;
            --border: #E2E8F0;
            --gradient-primary: linear-gradient(135deg, #0D9488 0%, #14B8A6 100%);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--background);
            color: var(--text-primary);
            height: 100vh;
            overflow: hidden;
        }

        /* Navigation */
        .navbar {
            background: white;
            border-bottom: 2px solid var(--border);
            padding: 16px 24px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .back-button {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            background: var(--primary);
            color: white;
        }

        .chat-header {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .chat-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-lighter);
        }

        .chat-info h2 {
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .chat-status {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #10B981;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* Chat Container */
        .chat-container {
            height: calc(100vh - 82px);
            display: flex;
            flex-direction: column;
            max-width: 1200px;
            margin: 0 auto;
            background: white;
        }

        /* Booking Info Banner */
        .booking-info {
            background: var(--primary-lighter);
            padding: 16px 24px;
            border-bottom: 2px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .booking-details {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
        }

        .booking-detail-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--primary-dark);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .booking-detail-item i {
            color: var(--primary);
        }

        /* Messages Area */
        .messages-area {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
            background: #F1F5F9;
        }

        .message {
            display: flex;
            margin-bottom: 20px;
            animation: fadeInUp 0.3s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.sent {
            justify-content: flex-end;
        }

        .message-content {
            max-width: 60%;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .message.sent .message-content {
            align-items: flex-end;
        }

        .message-bubble {
            padding: 14px 18px;
            border-radius: 18px;
            word-wrap: break-word;
            position: relative;
        }

        .message.received .message-bubble {
            background: white;
            color: var(--text-primary);
            border: 2px solid var(--border);
            border-bottom-left-radius: 4px;
        }

        .message.sent .message-bubble {
            background: var(--gradient-primary);
            color: white;
            border-bottom-right-radius: 4px;
        }

        .message-time {
            font-size: 0.75rem;
            color: var(--text-light);
            padding: 0 8px;
        }

        .message-sender {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--primary);
            padding: 0 8px;
        }

        /* Input Area */
        .input-area {
            padding: 20px 24px;
            background: white;
            border-top: 2px solid var(--border);
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .message-input {
            flex: 1;
            padding: 14px 20px;
            border: 2px solid var(--border);
            border-radius: 24px;
            font-size: 1rem;
            font-family: inherit;
            resize: none;
            max-height: 120px;
            transition: all 0.3s ease;
        }

        .message-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-lighter);
        }

        .send-button {
            width: 50px;
            height: 50px;
            background: var(--gradient-primary);
            border: none;
            border-radius: 50%;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .send-button:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 20px rgba(13, 148, 136, 0.4);
        }

        .send-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        /* Typing Indicator */
        .typing-indicator {
            display: none;
            padding: 14px 18px;
            background: white;
            border: 2px solid var(--border);
            border-radius: 18px;
            width: fit-content;
        }

        .typing-indicator.active {
            display: block;
        }

        .typing-dots {
            display: flex;
            gap: 4px;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            background: var(--text-light);
            border-radius: 50%;
            animation: typingBounce 1.4s infinite;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typingBounce {
            0%, 60%, 100% {
                transform: translateY(0);
            }
            30% {
                transform: translateY(-10px);
            }
        }

        /* Scrollbar */
        .messages-area::-webkit-scrollbar {
            width: 8px;
        }

        .messages-area::-webkit-scrollbar-track {
            background: #F1F5F9;
        }

        .messages-area::-webkit-scrollbar-thumb {
            background: var(--primary-light);
            border-radius: 4px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .message-content {
                max-width: 80%;
            }

            .booking-details {
                flex-direction: column;
                gap: 12px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <a href="{{ route('home') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
        <div class="chat-header">
            <img src="{{ $booking->psychologist->avatar ?? 'https://via.placeholder.com/50' }}" 
                 alt="{{ $booking->psychologist->name }}" 
                 class="chat-avatar">
            <div class="chat-info">
                <h2>{{ $booking->psychologist->name }}</h2>
                <div class="chat-status">
                    <span class="status-dot"></span>
                    Online
                </div>
            </div>
        </div>
    </nav>

    <!-- Chat Container -->
    <div class="chat-container">
        <!-- Booking Info -->
        <div class="booking-info">
            <div class="booking-details">
                <div class="booking-detail-item">
                    <i class="fas fa-calendar"></i>
                    <span>{{ \Carbon\Carbon::parse($booking->schedule_date)->format('d M Y') }}</span>
                </div>
                <div class="booking-detail-item">
                    <i class="fas fa-clock"></i>
                    <span>{{ $booking->schedule_time }}</span>
                </div>
                <div class="booking-detail-item">
                    <i class="fas fa-tag"></i>
                    <span>{{ $booking->package }}</span>
                </div>
            </div>
        </div>

        <!-- Messages Area -->
        <div class="messages-area" id="messagesArea">
            <!-- Messages will be loaded here -->
        </div>

        <!-- Input Area -->
        <div class="input-area">
            <textarea 
                id="messageInput" 
                class="message-input" 
                placeholder="Ketik pesan Anda..."
                rows="1"
            ></textarea>
            <button class="send-button" id="sendButton">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <script>
        const bookingId = {{ $booking->id }}; 
        const currentUserId = {{ auth()->id() }};
        const messagesArea = document.getElementById('messagesArea');
        const messageInput = document.getElementById('messageInput');
        const sendButton = document.getElementById('sendButton');

        // Load messages
        function loadMessages() {
            fetch(`/chat/${bookingId}/messages`)
                .then(response => response.json())
                .then(messages => {
                    messagesArea.innerHTML = '';
                    messages.forEach(message => {
                        appendMessage(message);
                    });
                    scrollToBottom();
                });
        }

        // Append message to chat
        function appendMessage(message) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${message.user_id === currentUserId ? 'sent' : 'received'}`;
            
            const time = new Date(message.created_at).toLocaleTimeString('id-ID', { 
                hour: '2-digit', 
                minute: '2-digit' 
            });

            messageDiv.innerHTML = `
                <div class="message-content">
                    ${message.user_id !== currentUserId ? `<div class="message-sender">${message.user.name}</div>` : ''}
                    <div class="message-bubble">${escapeHtml(message.message)}</div>
                    <div class="message-time">${time}</div>
                </div>
            `;

            messagesArea.appendChild(messageDiv);
        }

        // Send message
        function sendMessage() {
            const message = messageInput.value.trim();
            if (!message) return;

            sendButton.disabled = true;

            fetch(`/chat/${bookingId}/send`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ message })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    appendMessage(data.message);
                    messageInput.value = '';
                    messageInput.style.height = 'auto';
                    scrollToBottom();
                }
                sendButton.disabled = false;
                messageInput.focus();
            })
            .catch(error => {
                console.error('Error:', error);
                sendButton.disabled = false;
            });
        }

        // Scroll to bottom
        function scrollToBottom() {
            messagesArea.scrollTop = messagesArea.scrollHeight;
        }

        // Escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Auto-resize textarea
        messageInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });

        // Send on Enter (Shift+Enter for new line)
        messageInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });

        // Send button click
        sendButton.addEventListener('click', sendMessage);

        // Load messages on page load
        loadMessages();

        // Refresh messages every 3 seconds
        setInterval(loadMessages, 3000);
    </script>
</body>
</html>