<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Konsultasi - Heal My Mind</title>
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
            --secondary: #7C3AED;
            --accent: #F59E0B;
            --success: #10B981;
            --danger: #EF4444;
            --background: #F8FAFC;
            --surface: #FFFFFF;
            --text-primary: #0F172A;
            --text-secondary: #475569;
            --text-light: #94A3B8;
            --border: #E2E8F0;
            --gradient-primary: linear-gradient(135deg, #0D9488 0%, #14B8A6 100%);
            --gradient-secondary: linear-gradient(135deg, #7C3AED 0%, #A78BFA 100%);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--background);
            color: var(--text-primary);
            line-height: 1.6;
            height: 100vh;
            overflow: hidden;
        }

        /* Header */
        .chat-header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .back-btn {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--background);
            border: 2px solid var(--border);
            color: var(--primary);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }

        .back-btn:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            transform: translateX(-3px);
        }

        .therapist-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .therapist-avatar {
            position: relative;
            width: 48px;
            height: 48px;
        }

        .therapist-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-lighter);
        }

        .status-dot {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 12px;
            height: 12px;
            background: var(--success);
            border: 2px solid white;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.7; transform: scale(1.1); }
        }

        .therapist-info h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 2px;
        }

        .therapist-status {
            font-size: 0.85rem;
            color: var(--success);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .header-actions {
            display: flex;
            gap: 8px;
        }

        .header-btn {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--background);
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }

        .header-btn:hover {
            background: var(--primary-lighter);
            color: var(--primary);
            transform: translateY(-2px);
        }

        /* Main Container */
        .chat-container {
            display: flex;
            height: calc(100vh - 80px);
            margin-top: 80px;
        }

        /* Sidebar */
        .sidebar {
            width: 340px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
            padding: 20px;
        }

        .sidebar-card {
            background: var(--background);
            border-radius: 16px;
            padding: 20px;
            border: 1px solid var(--border);
        }

        .card-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-title i {
            color: var(--primary);
            font-size: 1.1rem;
        }

        .session-info-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: white;
            border-radius: 12px;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: var(--primary-lighter);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            flex-shrink: 0;
        }

        .info-text h4 {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-bottom: 4px;
        }

        .info-text p {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .quick-action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 16px;
            background: white;
            border: 2px solid var(--border);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quick-action-btn:hover {
            background: var(--primary-lighter);
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .quick-action-btn i {
            width: 44px;
            height: 44px;
            background: var(--gradient-primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .quick-action-btn span {
            font-size: 0.85rem;
            font-weight: 600;
            text-align: center;
        }

        .template-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .template-chip {
            padding: 8px 16px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .template-chip:hover {
            background: var(--primary-lighter);
            border-color: var(--primary);
            color: var(--primary);
        }

        .resource-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .resource-item {
            padding: 14px;
            background: white;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid var(--border);
        }

        .resource-item:hover {
            background: var(--primary-lighter);
            border-color: var(--primary);
            transform: translateX(5px);
        }

        .resource-item h4 {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .resource-item p {
            font-size: 0.8rem;
            color: var(--text-secondary);
            line-height: 1.4;
        }

        /* Chat Area */
        .chat-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: var(--background);
        }

        .messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .date-divider {
            text-align: center;
            margin: 20px 0;
            position: relative;
        }

        .date-divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--border);
        }

        .date-label {
            display: inline-block;
            padding: 6px 16px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary);
            position: relative;
            z-index: 1;
        }

        .message {
            max-width: 70%;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .message.user {
            align-self: flex-end;
        }

        .message.therapist {
            align-self: flex-start;
        }

        .message.system {
            align-self: center;
            max-width: 80%;
        }

        .message-content {
            padding: 16px 20px;
            border-radius: 18px;
            position: relative;
        }

        .message.user .message-content {
            background: var(--gradient-primary);
            color: white;
            border-bottom-right-radius: 4px;
        }

        .message.therapist .message-content {
            background: white;
            color: var(--text-primary);
            border: 1px solid var(--border);
            border-bottom-left-radius: 4px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .message.system .message-content {
            background: var(--background);
            color: var(--text-secondary);
            border: 1px solid var(--border);
            text-align: center;
            font-size: 0.9rem;
            padding: 12px 20px;
        }

        .therapist-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            background: var(--primary);
            color: white;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .message-text {
            font-size: 0.95rem;
            line-height: 1.6;
            white-space: pre-wrap;
        }

        .message-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 8px;
            font-size: 0.75rem;
            opacity: 0.8;
        }

        .message-time {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .typing-indicator {
            display: flex;
            gap: 4px;
            padding: 16px 20px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            width: fit-content;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            background: var(--text-light);
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }

        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-10px); }
        }

        /* Input Area */
        .input-area {
            padding: 20px 24px;
            background: var(--surface);
            border-top: 1px solid var(--border);
        }

        .input-wrapper {
            display: flex;
            gap: 12px;
            align-items: flex-end;
        }

        .input-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .input-field {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            background: var(--background);
            border: 2px solid var(--border);
            border-radius: 24px;
            transition: all 0.3s ease;
        }

        .input-field:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-lighter);
        }

        .message-input {
            flex: 1;
            border: none;
            background: none;
            outline: none;
            font-size: 0.95rem;
            font-family: inherit;
            resize: none;
            max-height: 120px;
            min-height: 24px;
        }

        .attachment-btns {
            display: flex;
            gap: 6px;
        }

        .attach-btn {
            width: 36px;
            height: 36px;
            border: none;
            background: transparent;
            color: var(--text-secondary);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .attach-btn:hover {
            background: var(--primary-lighter);
            color: var(--primary);
        }

        .input-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 8px;
        }

        .char-count {
            font-size: 0.8rem;
            color: var(--text-light);
        }

        .char-count.warning { color: var(--accent); }
        .char-count.danger { color: var(--danger); }

        .send-btn {
            width: 52px;
            height: 52px;
            border: none;
            background: var(--gradient-primary);
            color: white;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 4px 16px rgba(13, 148, 136, 0.3);
        }

        .send-btn:hover:not(:disabled) {
            transform: scale(1.08);
            box-shadow: 0 6px 20px rgba(13, 148, 136, 0.4);
        }

        .send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .send-btn.sending {
            animation: rotate 1s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 32px;
            border-radius: 20px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: modalSlide 0.3s ease;
        }

        @keyframes modalSlide {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            margin-bottom: 24px;
        }

        .modal-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-lighter);
        }

        .modal-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .btn {
            flex: 1;
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-secondary {
            background: var(--background);
            color: var(--text-primary);
            border: 2px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--border);
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13, 148, 136, 0.3);
        }

        /* Welcome Card */
        .welcome-card {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 20px;
            border: 2px dashed var(--border);
            margin: 20px auto;
            max-width: 500px;
        }

        .welcome-card i {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 16px;
        }

        .welcome-card h3 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 12px;
        }

        .welcome-card p {
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar { width: 300px; }
        }

        @media (max-width: 768px) {
            .sidebar { 
                position: fixed;
                left: -340px;
                top: 80px;
                height: calc(100vh - 80px);
                z-index: 90;
                transition: left 0.3s ease;
            }
            
            .sidebar.active { left: 0; }
            
            .message { max-width: 85%; }
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--background);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--text-light);
        }
    </style>
</head>
<body>
    <!-- Modals -->
    <div class="modal" id="videoCallModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-video"></i> Jadwalkan Video Call</h2>
            </div>
            <div class="form-group">
                <label>Pilih Tanggal</label>
                <input type="date" class="form-control" id="callDate">
            </div>
            <div class="form-group">
                <label>Pilih Waktu</label>
                <select class="form-control" id="callTime">
                    <option>09:00 WIB</option>
                    <option>10:00 WIB</option>
                    <option>11:00 WIB</option>
                    <option>13:00 WIB</option>
                    <option>14:00 WIB</option>
                    <option>15:00 WIB</option>
                    <option>16:00 WIB</option>
                </select>
            </div>
            <div class="modal-actions">
                <button class="btn btn-secondary" onclick="closeModal('videoCallModal')">Batal</button>
                <button class="btn btn-primary" onclick="scheduleVideoCall()">Kirim Permintaan</button>
            </div>
        </div>
    </div>

    <div class="modal" id="noteModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-sticky-note"></i> Tambah Catatan Sesi</h2>
            </div>
            <div class="form-group">
                <label>Catatan Pribadi</label>
                <textarea class="form-control" id="noteContent" rows="6" placeholder="Tulis catatan atau refleksi dari sesi ini..."></textarea>
            </div>
            <div class="modal-actions">
                <button class="btn btn-secondary" onclick="closeModal('noteModal')">Batal</button>
                <button class="btn btn-primary" onclick="saveNote()">Simpan Catatan</button>
            </div>
        </div>
    </div>

    <!-- Header -->
    <div class="chat-header">
        <div class="header-left">
            <button class="back-btn" onclick="window.history.back()">
                <i class="fas fa-arrow-left"></i>
            </button>
            <div class="therapist-profile">
                <div class="therapist-avatar">
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=400" alt="Dr. Sarah">
                    <div class="status-dot"></div>
                </div>
                <div class="therapist-info">
                    <h3>Dr. Sarah Anderson</h3>
                    <div class="therapist-status">
                        <i class="fas fa-circle"></i>
                        <span>Online • Merespon dalam 2-5 menit</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-actions">
            <button class="header-btn" onclick="toggleSidebar()" title="Menu">
                <i class="fas fa-bars"></i>
            </button>
            <button class="header-btn" onclick="openModal('videoCallModal')" title="Video Call">
                <i class="fas fa-video"></i>
            </button>
            <button class="header-btn" title="Info">
                <i class="fas fa-info-circle"></i>
            </button>
        </div>
    </div>

    <!-- Main Container -->
    <div class="chat-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-card">
                <h3 class="card-title">
                    <i class="fas fa-calendar-check"></i>
                    Info Konsultasi
                </h3>
                <div class="session-info-grid">
                    <div class="info-row">
                        <div class="info-icon"><i class="fas fa-clock"></i></div>
                        <div class="info-text">
                            <h4>Jadwal</h4>
                            <p id="scheduleText">Rabu, 15 Nov • 14:30</p>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon"><i class="fas fa-layer-group"></i></div>
                        <div class="info-text">
                            <h4>Paket</h4>
                            <p id="packageText">Paket 3 Sesi</p>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon"><i class="fas fa-hourglass-half"></i></div>
                        <div class="info-text">
                            <h4>Progress</h4>
                            <p id="progressText">Sesi 2/3 • 60 menit</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sidebar-card">
                <h3 class="card-title">
                    <i class="fas fa-bolt"></i>
                    Aksi Cepat
                </h3>
                <div class="quick-actions-grid">
                    <div class="quick-action-btn" onclick="openModal('videoCallModal')">
                        <i class="fas fa-video"></i>
                        <span>Video Call</span>
                    </div>
                    <div class="quick-action-btn" onclick="shareResource()">
                        <i class="fas fa-share-alt"></i>
                        <span>Bagikan</span>
                    </div>
                    <div class="quick-action-btn" onclick="openModal('noteModal')">
                        <i class="fas fa-sticky-note"></i>
                        <span>Catatan</span>
                    </div>
                    <div class="quick-action-btn" onclick="viewProgress()">
                        <i class="fas fa-chart-line"></i>
                        <span>Progress</span>
                    </div>
                </div>
            </div>

            <div class="sidebar-card">
                <h3 class="card-title">
                    <i class="fas fa-comment-dots"></i>
                    Template Pesan
                </h3>
                <div class="template-chips">
                    <div class="template-chip" onclick="useTemplate('cemas')">
                        😰 Cemas
                    </div>
                    <div class="template-chip" onclick="useTemplate('stres')">
                        💼 Stres Kerja
                    </div>
                    <div class="template-chip" onclick="useTemplate('tidur')">
                        😴 Sulit Tidur
                    </div>
                    <div class="template-chip" onclick="useTemplate('sedih')">
                        😢 Sedih
                    </div>
                    <div class="template-chip" onclick="useTemplate('marah')">
                        😠 Marah
                    </div>
                    <div class="template-chip" onclick="useTemplate('motivasi')">
                        😔 Tidak Termotivasi
                    </div>
                </div>
            </div>

            <div class="sidebar-card">
                <h3 class="card-title">
                    <i class="fas fa-book-medical"></i>
                    Materi Terapi
                </h3>
                <div class="resource-list">
                    <div class="resource-item" onclick="requestResource('breathing')">
                        <h4><i class="fas fa-lungs"></i> Teknik Pernapasan</h4>
                        <p>Metode relaksasi melalui pernapasan</p>
                    </div>
                    <div class="resource-item" onclick="requestResource('mindfulness')">
                        <h4><i class="fas fa-spa"></i> Mindfulness</h4>
                        <p>Latihan kesadaran penuh harian</p>
                    </div>
                    <div class="resource-item" onclick="requestResource('sleep')">
                        <h4><i class="fas fa-moon"></i> Sleep Hygiene</h4>
                        <p>Panduan tidur berkualitas</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="chat-area">
            <div class="messages-container" id="messagesContainer">
                <div class="date-divider">
                    <span class="date-label">Hari Ini</span>
                </div>

                <div class="message system">
                    <div class="message-content">
                        💬 Anda terhubung dengan Dr. Sarah Anderson. Psikolog akan merespon dalam 2-5 menit.
                    </div>
                </div>

                <div class="message therapist">
                    <div class="message-content">
                        <div class="therapist-badge">
                            <i class="fas fa-user-md"></i>
                            Dr. Sarah Anderson
                        </div>
                        <div class="message-text">Halo! Saya Dr. Sarah Anderson, spesialis kecemasan dan manajemen stres dengan 10 tahun pengalaman.

Saya sangat senang bisa mendampingi perjalanan kesehatan mental Anda. Ini adalah sesi ke-2 dari 3 sesi yang sudah Anda jadwalkan.

Bagaimana perasaan Anda hari ini? Silakan ceritakan apa yang ingin kita bahas dalam sesi ini. Saya di sini untuk mendengarkan dengan penuh perhatian dan empati. 💙</div>
                        <div class="message-footer">
                            <div class="message-time">
                                <i class="far fa-clock"></i>
                                <span>14:30</span>
                            </div>
                            <div>
                                <i class="fas fa-check-double" style="color: var(--primary);"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="welcome-card">
                    <i class="fas fa-comment-medical"></i>
                    <h3>Mulai Percakapan</h3>
                    <p>Ketik pesan Anda atau gunakan template pesan di sidebar untuk memulai konsultasi dengan psikolog.</p>
                </div>
            </div>

            <div class="input-area">
                <div class="input-wrapper">
                    <div class="input-container">
                        <div class="input-field">
                            <textarea 
                                class="message-input" 
                                id="messageInput" 
                                placeholder="Ketik pesan untuk Dr. Sarah..."
                                rows="1"
                                maxlength="1000"
                            ></textarea>
                            <div class="attachment-btns">
                                <button class="attach-btn" onclick="attachFile()" title="Lampirkan File">
                                    <i class="fas fa-paperclip"></i>
                                </button>
                                <button class="attach-btn" onclick="attachImage()" title="Kirim Gambar">
                                    <i class="fas fa-image"></i>
                                </button>
                                <button class="attach-btn" onclick="insertEmoji()" title="Emoji">
                                    <i class="far fa-smile"></i>
                                </button>
                            </div>
                        </div>
                        <div class="input-meta">
                            <div></div>
                            <span class="char-count" id="charCount">0/1000</span>
                        </div>
                    </div>
                    <button class="send-btn" id="sendBtn" onclick="sendMessage()" disabled>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <input type="file" id="fileInput" style="display: none;">
    <input type="file" id="imageInput" style="display: none;" accept="image/*">

    <script>
        const state = {
            messages: [],
            messageCount: 0,
            session: {
                number: 2,
                total: 3,
                date: "Rabu, 15 Nov 2023 • 14:30 WIB",
                package: "Paket 3 Sesi"
            }
        };

        const templates = {
            cemas: "Halo Dr. Sarah, saya merasa sangat cemas akhir-akhir ini. Jantung sering berdebar dan sulit konsentrasi. Saya tidak tahu bagaimana mengatasinya.",
            stres: "Saya mengalami stres berat dengan pekerjaan. Deadline menumpuk dan saya merasa kewalahan. Bagaimana cara mengelola stres ini?",
            tidur: "Sulit tidur sudah beberapa minggu ini. Sering terbangun tengah malam dan tidak bisa tidur kembali. Apa yang harus saya lakukan?",
            sedih: "Saya merasa sedih terus-menerus tanpa alasan yang jelas. Tidak ada yang membuat saya bersemangat lagi.",
            marah: "Kemarahan saya sering meledak tanpa terkontrol, terutama pada hal-hal kecil. Saya tidak ingin seperti ini terus.",
            motivasi: "Saya kehilangan motivasi untuk melakukan apapun. Semua terasa berat dan tidak berarti. Bagaimana cara bangkit kembali?"
        };

        const resources = {
            breathing: "Bisakah Anda menjelaskan teknik pernapasan yang efektif untuk mengurangi kecemasan?",
            mindfulness: "Saya tertarik mempelajari mindfulness. Bagaimana cara memulainya untuk pemula?",
            sleep: "Boleh minta tips untuk sleep hygiene yang lebih baik? Saya ingin meningkatkan kualitas tidur saya."
        };

        const DOM = {
            messagesContainer: document.getElementById('messagesContainer'),
            messageInput: document.getElementById('messageInput'),
            sendBtn: document.getElementById('sendBtn'),
            charCount: document.getElementById('charCount'),
            sidebar: document.getElementById('sidebar')
        };

        // Initialize
        document.addEventListener('DOMContentLoaded', init);

        function init() {
            setupEventListeners();
            scrollToBottom();
        }

        function setupEventListeners() {
            DOM.messageInput.addEventListener('input', handleInput);
            DOM.messageInput.addEventListener('keydown', handleKeyPress);
            
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeAllModals();
            });
            
            window.addEventListener('click', (e) => {
                if (e.target.classList.contains('modal')) {
                    closeAllModals();
                }
            });
        }

        function handleInput(e) {
            autoResize(e.target);
            updateCharCount();
            updateSendButton();
        }

        function autoResize(textarea) {
            textarea.style.height = 'auto';
            textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';
        }

        function updateCharCount() {
            const length = DOM.messageInput.value.length;
            DOM.charCount.textContent = `${length}/1000`;
            
            DOM.charCount.className = 'char-count';
            if (length > 900) DOM.charCount.classList.add('danger');
            else if (length > 700) DOM.charCount.classList.add('warning');
        }

        function updateSendButton() {
            const text = DOM.messageInput.value.trim();
            DOM.sendBtn.disabled = !text || text.length > 1000;
        }

        function handleKeyPress(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                if (!DOM.sendBtn.disabled) sendMessage();
            }
        }

        function sendMessage() {
            const text = DOM.messageInput.value.trim();
            if (!text || text.length > 1000) return;

            DOM.messageInput.disabled = true;
            DOM.sendBtn.disabled = true;
            DOM.sendBtn.classList.add('sending');

            setTimeout(() => {
                addMessage(text, 'user');
                state.messageCount++;
                
                DOM.messageInput.value = '';
                DOM.messageInput.style.height = 'auto';
                DOM.messageInput.disabled = false;
                DOM.sendBtn.classList.remove('sending');
                updateCharCount();
                updateSendButton();
                DOM.messageInput.focus();

                showTypingIndicator();
                setTimeout(() => {
                    hideTypingIndicator();
                    addSystemMessage('✅ Pesan terkirim. Dr. Sarah akan segera merespon.');
                }, 2000);
            }, 800);
        }

        function addMessage(text, sender) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${sender}`;
            
            const time = new Date().toLocaleTimeString('id-ID', { 
                hour: '2-digit', 
                minute: '2-digit' 
            });
            
            const content = sender === 'therapist' 
                ? `<div class="therapist-badge"><i class="fas fa-user-md"></i>Dr. Sarah Anderson</div>
                   <div class="message-text">${text}</div>`
                : `<div class="message-text">${text}</div>`;
            
            messageDiv.innerHTML = `
                <div class="message-content">
                    ${content}
                    <div class="message-footer">
                        <div class="message-time">
                            <i class="far fa-clock"></i>
                            <span>${time}</span>
                        </div>
                        ${sender === 'user' ? '<div><i class="fas fa-check"></i></div>' : ''}
                    </div>
                </div>
            `;
            
            DOM.messagesContainer.appendChild(messageDiv);
            scrollToBottom();
            
            state.messages.push({ text, sender, time: new Date() });
        }

        function addSystemMessage(text) {
            const messageDiv = document.createElement('div');
            messageDiv.className = 'message system';
            messageDiv.innerHTML = `<div class="message-content">${text}</div>`;
            DOM.messagesContainer.appendChild(messageDiv);
            scrollToBottom();
        }

        function showTypingIndicator() {
            const indicator = document.createElement('div');
            indicator.className = 'message therapist';
            indicator.id = 'typingIndicator';
            indicator.innerHTML = `
                <div class="typing-indicator">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            `;
            DOM.messagesContainer.appendChild(indicator);
            scrollToBottom();
        }

        function hideTypingIndicator() {
            const indicator = document.getElementById('typingIndicator');
            if (indicator) indicator.remove();
        }

        function scrollToBottom() {
            setTimeout(() => {
                DOM.messagesContainer.scrollTop = DOM.messagesContainer.scrollHeight;
            }, 100);
        }

        function useTemplate(type) {
            if (templates[type]) {
                DOM.messageInput.value = templates[type];
                autoResize(DOM.messageInput);
                updateCharCount();
                updateSendButton();
                DOM.messageInput.focus();
            }
        }

        function requestResource(type) {
            if (resources[type]) {
                DOM.messageInput.value = resources[type];
                autoResize(DOM.messageInput);
                updateCharCount();
                updateSendButton();
                DOM.messageInput.focus();
            }
        }

        function shareResource() {
            const options = [
                "Bisakah Anda membagikan materi tentang mengelola kecemasan?",
                "Ada rekomendasi bahan bacaan untuk self-development?",
                "Boleh minta panduan untuk meditasi pemula?",
                "Saya ingin belajar tentang cognitive behavioral therapy, ada materinya?"
            ];
            
            DOM.messageInput.value = options[Math.floor(Math.random() * options.length)];
            autoResize(DOM.messageInput);
            updateCharCount();
            updateSendButton();
            DOM.messageInput.focus();
        }

        function viewProgress() {
            const msg = `📊 Progress Terapi:\n\n• Sesi: ${state.session.number}/${state.session.total}\n• Pesan terkirim: ${state.messageCount}\n• Topik: Kecemasan & Manajemen Stres\n• Durasi per sesi: 60 menit\n\nTerus berjuang! Anda sudah melangkah lebih jauh. 💪`;
            addSystemMessage(msg);
        }

        function attachFile() {
            document.getElementById('fileInput').click();
        }

        function attachImage() {
            document.getElementById('imageInput').click();
        }

        function insertEmoji() {
            const emojis = ['😊', '😢', '😡', '😴', '🤔', '❤️', '🙏', '😌', '💪', '😔', '😰', '🥺'];
            const emoji = emojis[Math.floor(Math.random() * emojis.length)];
            DOM.messageInput.value += emoji;
            handleInput({ target: DOM.messageInput });
        }

        function openModal(id) {
            document.getElementById(id).classList.add('active');
            if (id === 'videoCallModal') {
                const tomorrow = new Date();
                tomorrow.setDate(tomorrow.getDate() + 1);
                document.getElementById('callDate').valueAsDate = tomorrow;
            }
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }

        function closeAllModals() {
            document.querySelectorAll('.modal').forEach(m => m.classList.remove('active'));
        }

        function scheduleVideoCall() {
            const date = document.getElementById('callDate').value;
            const time = document.getElementById('callTime').value;
            
            if (!date) {
                alert('Pilih tanggal terlebih dahulu');
                return;
            }
            
            const dateObj = new Date(date);
            const dateStr = dateObj.toLocaleDateString('id-ID', { 
                weekday: 'long', 
                day: 'numeric',
                month: 'long'
            });
            
            closeModal('videoCallModal');
            addSystemMessage(`📅 Permintaan video call untuk ${dateStr} pukul ${time} telah dikirim.`);
            
            DOM.messageInput.value = `Saya ingin menjadwalkan video call pada ${dateStr} pukul ${time}. Apakah waktu tersebut tersedia?`;
            handleInput({ target: DOM.messageInput });
            DOM.messageInput.focus();
        }

        function saveNote() {
            const note = document.getElementById('noteContent').value.trim();
            if (!note) {
                alert('Tulis catatan terlebih dahulu');
                return;
            }
            
            const notes = JSON.parse(localStorage.getItem('therapyNotes') || '[]');
            notes.push({
                content: note,
                date: new Date().toISOString(),
                session: state.session.number
            });
            localStorage.setItem('therapyNotes', JSON.stringify(notes));
            
            closeModal('noteModal');
            addSystemMessage('📝 Catatan sesi telah disimpan dengan aman.');
            document.getElementById('noteContent').value = '';
        }

        function toggleSidebar() {
            if (window.innerWidth <= 768) {
                DOM.sidebar.classList.toggle('active');
            }
        }

        document.getElementById('fileInput').addEventListener('change', (e) => {
            if (e.target.files[0]) {
                const name = e.target.files[0].name;
                addSystemMessage(`📎 File "${name}" siap dikirim.`);
                DOM.messageInput.value += ` [File: ${name}]`;
                handleInput({ target: DOM.messageInput });
            }
        });

        document.getElementById('imageInput').addEventListener('change', (e) => {
            if (e.target.files[0]) {
                const name = e.target.files[0].name;
                addSystemMessage(`🖼️ Gambar "${name}" siap dikirim.`);
                DOM.messageInput.value += ` [Gambar: ${name}]`;
                handleInput({ target: DOM.messageInput });
            }
        });

        setTimeout(() => {
            if (state.messages.length === 0) {
                addSystemMessage('💡 Tips: Gunakan template pesan di sidebar untuk memulai percakapan dengan cepat.');
            }
        }, 15000);
    </script>
</body>
</html>