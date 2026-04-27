<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tes Kesehatan Mental - Heal My Mind</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --primary: #0D9488; --primary-dark: #0F766E; --primary-light: #14B8A6; --primary-lighter: #CCFBF1;
            --secondary: #7C3AED; --secondary-light: #A78BFA; --accent: #F59E0B; --accent-light: #FCD34D;
            --success: #10B981; --warning: #F59E0B; --danger: #EF4444; --emergency: #DC2626; --background: #F8FAFC; --surface: #FFFFFF;
            --text-primary: #0F172A; --text-secondary: #475569; --text-light: #94A3B8; --border: #E2E8F0;
            --gradient-primary: linear-gradient(135deg, #0D9488 0%, #14B8A6 100%);
            --gradient-hero: linear-gradient(135deg, #0D9488 0%, #14B8A6 50%, #7C3AED 100%);
            --gradient-warm: linear-gradient(135deg, #F59E0B 0%, #FCD34D 100%);
            --gradient-danger: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
            --gradient-emergency: linear-gradient(135deg, #DC2626 0%, #991B1B 100%);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--background); color: var(--text-primary); line-height: 1.7;
            min-height: 100vh; padding: 20px;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideIn { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes shine { to { left: 200%; } }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        @keyframes shake { 0%, 100% { transform: translateX(0); } 10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); } 20%, 40%, 60%, 80% { transform: translateX(5px); } }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

        .fade-in { animation: fadeIn 0.5s ease-out; }
        .slide-in { animation: slideIn 0.4s ease-out; }
        .pulse { animation: pulse 2s infinite; }
        .shake { animation: shake 0.5s ease-in-out; }

        .top-banner {
            background: var(--gradient-hero); color: white; padding: 16px 24px; text-align: center;
            font-size: 0.95rem; font-weight: 600; position: fixed; top: 0; left: 0; right: 0;
            z-index: 1000; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .container { max-width: 900px; margin: 80px auto 40px; }

        .card {
            background: white; border-radius: 24px; padding: 48px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06); position: relative;
            overflow: hidden; border: 2px solid var(--border);
        }

        .card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 6px;
            background: var(--gradient-hero);
        }

        .header-icon {
            width: 100px; height: 100px; background: var(--gradient-primary);
            border-radius: 24px; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px; box-shadow: 0 8px 30px rgba(13, 148, 136, 0.3);
        }

        .header-icon i { font-size: 3rem; color: white; }

        h1 {
            font-size: 2.8rem; font-weight: 900; color: var(--text-primary);
            margin-bottom: 16px; text-align: center; letter-spacing: -0.02em;
        }

        h2 {
            font-size: 2.2rem; font-weight: 800; color: var(--text-primary);
            margin-bottom: 16px; letter-spacing: -0.02em;
        }

        .subtitle {
            text-align: center; color: var(--text-secondary); font-size: 1.15rem;
            margin-bottom: 36px; line-height: 1.6;
        }

        .alert {
            border-radius: 16px; padding: 24px; margin-bottom: 32px;
            border: 2px solid; display: flex; align-items: start; gap: 18px;
        }

        .alert-info { background: var(--primary-lighter); border-color: var(--primary-light); }
        .alert-warning { background: #FEF3C7; border-color: var(--warning); }
        .alert-danger { background: #FEE2E2; border-color: var(--danger); }
        .alert-emergency { background: #FEE2E2; border-color: var(--emergency); border-width: 3px; }
        .alert-success { background: #D1FAE5; border-color: var(--success); }

        .alert-icon {
            width: 28px; height: 28px; display: flex; align-items: center;
            justify-content: center; flex-shrink: 0;
        }

        .alert-icon i { font-size: 1.4rem; }
        .alert-content { flex: 1; }
        .alert-title {
            font-weight: 700; font-size: 1.05rem; margin-bottom: 8px;
            color: var(--text-primary);
        }

        .alert-text {
            font-size: 0.98rem; color: var(--text-secondary); line-height: 1.6;
        }

        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            padding: 18px 36px; border-radius: 14px; font-weight: 700; font-size: 1.05rem;
            text-decoration: none; border: none; cursor: pointer; transition: all 0.3s ease;
            width: 100%;
        }

        .btn:disabled { opacity: 0.6; cursor: not-allowed; }
        .btn:focus { outline: 3px solid var(--primary-light); outline-offset: 2px; }

        .btn-primary {
            background: var(--gradient-primary); color: white;
            box-shadow: 0 4px 20px rgba(13, 148, 136, 0.3);
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-3px); box-shadow: 0 8px 30px rgba(13, 148, 136, 0.4);
        }

        .btn-secondary {
            background: white; color: var(--primary); border: 2px solid var(--primary);
        }

        .btn-secondary:hover:not(:disabled) {
            background: var(--primary); color: white; transform: translateY(-2px);
        }

        .btn-danger {
            background: var(--gradient-danger); color: white;
            box-shadow: 0 4px 20px rgba(239, 68, 68, 0.3);
        }

        .btn-danger:hover:not(:disabled) {
            transform: translateY(-3px); box-shadow: 0 8px 30px rgba(239, 68, 68, 0.4);
        }

        .btn-emergency {
            background: var(--gradient-emergency); color: white;
            box-shadow: 0 4px 20px rgba(220, 38, 38, 0.4); animation: pulse 2s infinite;
        }

        .btn-emergency:hover:not(:disabled) {
            transform: translateY(-3px); box-shadow: 0 8px 30px rgba(220, 38, 38, 0.5);
            animation: none;
        }

        .btn-warning {
            background: var(--gradient-warm); color: white;
            box-shadow: 0 4px 20px rgba(245, 158, 11, 0.3);
        }

        .btn-warning:hover:not(:disabled) {
            transform: translateY(-3px); box-shadow: 0 8px 30px rgba(245, 158, 11, 0.4);
        }

        .info-box {
            background: linear-gradient(135deg, var(--primary-lighter) 0%, #EDE9FE 100%);
            border-radius: 16px; padding: 28px; margin-bottom: 32px; border: 2px solid var(--border);
        }

        .info-box h3 {
            color: var(--primary); font-size: 1.2rem; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px; font-weight: 800;
        }

        .step-list { display: grid; gap: 16px; }

        .step-item { display: flex; align-items: start; gap: 16px; }

        .step-number {
            width: 40px; height: 40px; background: var(--gradient-primary); color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-weight: 900; flex-shrink: 0; font-size: 1.1rem;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3);
        }

        .step-text {
            color: var(--text-secondary); padding-top: 8px; font-size: 1rem; line-height: 1.6;
        }

        .test-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 24px; margin-bottom: 32px;
        }

        .test-card {
            background: white; border: 2px solid var(--border); border-radius: 20px;
            padding: 32px 24px; cursor: pointer; transition: all 0.3s ease;
            text-align: center; position: relative; overflow: hidden;
        }

        .test-card:focus { outline: 3px solid var(--primary); outline-offset: 2px; }

        .test-card::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 5px;
            background: var(--gradient-hero); transition: left 0.3s ease;
        }

        .test-card:hover::before { left: 0; }

        .test-card:hover {
            border-color: var(--primary); transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
        }

        .test-icon {
            width: 80px; height: 80px; background: var(--primary-lighter);
            border-radius: 18px; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px; transition: all 0.3s ease;
        }

        .test-card:hover .test-icon {
            background: var(--gradient-primary); transform: scale(1.1) rotate(5deg);
        }

        .test-icon i {
            font-size: 2.2rem; color: var(--primary); transition: color 0.3s ease;
        }

        .test-card:hover .test-icon i { color: white; }

        .test-card h3 {
            font-size: 1.2rem; font-weight: 800; color: var(--text-primary);
            margin-bottom: 10px;
        }

        .test-card p {
            font-size: 0.9rem; color: var(--text-light); font-weight: 600;
        }

        .progress-container { margin-bottom: 36px; }

        .progress-info {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 12px;
        }

        .progress-label {
            font-size: 1rem; font-weight: 700; color: var(--text-secondary);
            display: flex; align-items: center; gap: 10px;
        }

        .progress-count {
            font-size: 1.05rem; font-weight: 800; color: var(--primary);
        }

        .progress-bar-bg {
            width: 100%; height: 10px; background: var(--border);
            border-radius: 10px; overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%; background: var(--gradient-hero); border-radius: 10px;
            transition: width 0.4s ease; position: relative; overflow: hidden;
        }

        .progress-bar-fill::after {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shine 2s infinite;
        }

        .question-card {
            background: linear-gradient(135deg, var(--primary-lighter) 0%, #EDE9FE 100%);
            border-radius: 20px; padding: 36px; margin-bottom: 36px; border: 2px solid var(--border);
        }

        .question-number {
            display: inline-block; background: var(--gradient-primary); color: white;
            padding: 10px 20px; border-radius: 24px; font-size: 0.9rem; font-weight: 700;
            margin-bottom: 20px; box-shadow: 0 4px 15px rgba(13, 148, 136, 0.3);
        }

        .question-text {
            font-size: 1.4rem; font-weight: 700; color: var(--text-primary);
            line-height: 1.6;
        }

        .answer-grid { display: grid; gap: 16px; }

        .answer-option {
            background: white; border: 2px solid var(--border); border-radius: 16px;
            padding: 24px; cursor: pointer; transition: all 0.3s ease; display: flex;
            align-items: center; gap: 18px; position: relative; overflow: hidden;
        }

        .answer-option:focus { outline: 3px solid var(--primary); outline-offset: 2px; }

        .answer-option::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 5px;
            background: var(--gradient-primary); transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .answer-option:hover::before { transform: scaleY(1); }

        .answer-option:hover {
            border-color: var(--primary); background: var(--primary-lighter);
            transform: translateX(8px); box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .answer-emoji {
            font-size: 2rem; flex-shrink: 0; transition: transform 0.3s ease;
        }

        .answer-option:hover .answer-emoji { transform: scale(1.2); }

        .answer-label {
            font-size: 1.1rem; font-weight: 600; color: var(--text-primary);
            flex: 1;
        }

        .answer-score {
            font-size: 0.85rem; font-weight: 700; color: var(--text-light);
            background: var(--background); padding: 6px 14px; border-radius: 20px;
        }

        .psychologist-grid { display: grid; gap: 24px; margin-bottom: 32px; }

        .psychologist-card {
            background: white; border: 2px solid var(--border); border-radius: 20px;
            padding: 28px; transition: all 0.3s ease;
        }

        .psychologist-card:hover {
            border-color: var(--primary); box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
            transform: translateY(-4px);
        }

        .psychologist-header {
            display: flex; gap: 24px; margin-bottom: 24px;
        }

        .psychologist-avatar {
            width: 90px; height: 90px; background: var(--gradient-warm);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 3.5rem; flex-shrink: 0; box-shadow: 0 8px 25px rgba(245, 158, 11, 0.3);
        }

        .psychologist-info { flex: 1; }

        .psychologist-name {
            font-size: 1.3rem; font-weight: 800; color: var(--text-primary);
            margin-bottom: 8px;
        }

        .psychologist-spec {
            font-size: 1rem; color: var(--text-secondary); margin-bottom: 12px;
            display: flex; align-items: center; gap: 8px;
        }

        .psychologist-badges {
            display: flex; gap: 10px; flex-wrap: wrap;
        }

        .badge {
            display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px;
            border-radius: 20px; font-size: 0.85rem; font-weight: 700;
        }

        .badge-success { background: #D1FAE5; color: var(--success); }
        .badge-info { background: var(--primary-lighter); color: var(--primary); }
        .badge-warning { background: #FEF3C7; color: var(--warning); }
        .badge-emergency { background: #FEE2E2; color: var(--emergency); }

        .psychologist-actions {
            display: grid; grid-template-columns: 1fr 1fr; gap: 12px;
        }

        .consultation-methods {
            display: grid; grid-template-columns: 1fr 1fr; gap: 16px;
            margin-top: 24px;
        }

        .consultation-card {
            background: white; border: 2px solid var(--border); border-radius: 16px;
            padding: 28px; text-align: center; cursor: pointer; transition: all 0.3s ease;
        }

        .consultation-card:hover {
            border-color: var(--primary); transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .consultation-icon {
            width: 70px; height: 70px; background: var(--primary-lighter);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px; font-size: 2rem; color: var(--primary);
            transition: all 0.3s ease;
        }

        .consultation-card:hover .consultation-icon {
            background: var(--gradient-primary); color: white;
            transform: scale(1.1);
        }

        .consultation-card h4 {
            font-size: 1.1rem; font-weight: 800; color: var(--text-primary);
            margin-bottom: 8px;
        }

        .consultation-card p {
            font-size: 0.9rem; color: var(--text-light); line-height: 1.5;
        }

        .result-card {
            background: linear-gradient(135deg, var(--primary-lighter) 0%, #EDE9FE 100%);
            border-radius: 20px; padding: 32px; margin-bottom: 32px; border: 2px solid var(--border);
        }

        .score-display {
            text-align: center; padding: 40px; background: white; border-radius: 16px;
            margin-bottom: 24px; box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        }

        .score-number {
            font-size: 5rem; font-weight: 900; background: var(--gradient-hero);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text; line-height: 1; margin-bottom: 12px;
        }

        .score-label {
            font-size: 1.1rem; color: var(--text-secondary); font-weight: 600;
        }

        .result-item {
            padding: 18px 0; border-bottom: 2px solid var(--border);
        }

        .result-item:last-child { border-bottom: none; }

        .result-item-label {
            font-size: 0.95rem; color: var(--text-light); margin-bottom: 6px;
            font-weight: 600;
        }

        .result-item-value {
            font-size: 1.2rem; font-weight: 800; color: var(--text-primary);
        }

        .contact-box {
            background: #FEE2E2; border: 2px solid var(--danger); padding: 24px;
            border-radius: 16px; margin-top: 32px;
        }

        .contact-box h3 {
            color: var(--danger); font-size: 1.2rem; font-weight: 800;
            margin-bottom: 16px; display: flex; align-items: center; gap: 10px;
        }

        .contact-item {
            padding: 10px 0; color: var(--text-primary); font-size: 0.98rem;
            display: flex; align-items: center; gap: 10px;
        }

        .contact-item strong { color: var(--danger); }

        .back-btn {
            display: inline-flex; align-items: center; gap: 8px; color: var(--text-secondary);
            text-decoration: none; font-weight: 600; margin-top: 20px; transition: all 0.3s ease;
            padding: 12px 20px; border-radius: 12px; cursor: pointer;
        }

        .back-btn:hover { color: var(--primary); background: var(--primary-lighter); }

        .button-group {
            display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 32px;
        }

        .button-group.single { grid-template-columns: 1fr; }

        .emergency-bar {
            background: var(--gradient-emergency); color: white; padding: 20px;
            border-radius: 16px; margin-bottom: 32px; text-align: center;
            animation: pulse 2s infinite; border: 3px solid white;
            box-shadow: 0 8px 30px rgba(220, 38, 38, 0.3);
        }

        .emergency-bar h3 {
            color: white; margin-bottom: 12px; font-size: 1.3rem;
            display: flex; align-items: center; justify-content: center; gap: 12px;
        }

        .loading-spinner {
            display: inline-block; width: 50px; height: 50px; border: 5px solid var(--border);
            border-top-color: var(--primary); border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .connecting-screen {
            text-align: center; padding: 60px 20px;
        }

        .modal {
            display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.5); z-index: 2000; align-items: center;
            justify-content: center; padding: 20px;
        }

        .modal.active { display: flex; }

        .modal-content {
            background: white; border-radius: 20px; padding: 40px;
            max-width: 500px; width: 100%; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: fadeIn 0.3s ease-out;
        }

        .modal-header {
            text-align: center; margin-bottom: 24px;
        }

        .modal-header h3 {
            font-size: 1.5rem; font-weight: 800; color: var(--text-primary);
            margin-bottom: 8px;
        }

        .modal-body {
            margin-bottom: 24px;
        }

        .modal-footer {
            display: grid; grid-template-columns: 1fr 1fr; gap: 12px;
        }

        @media print {
            body { background: white; padding: 0; }
            .top-banner, .btn, .button-group, .back-btn { display: none; }
            .card { box-shadow: none; border: 1px solid var(--border); }
        }

        @media (max-width: 768px) {
            body { padding: 10px; }
            .container { margin: 70px auto 20px; }
            .card { padding: 28px 20px; border-radius: 20px; }
            h1 { font-size: 2rem; }
            h2 { font-size: 1.6rem; }
            .test-grid { grid-template-columns: 1fr; }
            .question-text { font-size: 1.15rem; }
            .psychologist-actions, .button-group, .consultation-methods { grid-template-columns: 1fr; }
            .score-number { font-size: 3.5rem; }
            .psychologist-header {
                flex-direction: column; align-items: center; text-align: center;
            }
            .modal-footer { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="top-banner">
        <i class="fas fa-shield-heart"></i> Platform Kesehatan Mental Terpercaya - Dukungan Profesional 24/7
    </div>

    <div id="app" class="container"></div>

    <!-- Modal -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="header-icon" style="width: 80px; height: 80px; margin: 0 auto 16px;">
                    <i id="modal-icon" class="fas fa-info-circle"></i>
                </div>
                <h3 id="modal-title">Informasi</h3>
            </div>
            <div class="modal-body">
                <p id="modal-message" style="text-align: center; color: var(--text-secondary);"></p>
            </div>
            <div class="modal-footer">
                <button onclick="closeModal()" class="btn btn-primary">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        const testTypes = [
            {
                id: 'depresi', name: 'Tes Depresi (PHQ-9)', icon: 'fa-cloud-rain',
                description: 'Patient Health Questionnaire',
                questions: [
                    'Kurang tertarik atau senang melakukan sesuatu',
                    'Merasa sedih, tertekan, atau putus asa',
                    'Kesulitan tidur atau tidur berlebihan',
                    'Merasa lelah atau kurang energi',
                    'Nafsu makan berkurang atau makan berlebihan',
                    'Merasa buruk tentang diri sendiri atau merasa gagal',
                    'Kesulitan berkonsentrasi',
                    'Bergerak atau berbicara lambat, atau sebaliknya gelisah',
                    'Pikiran bahwa lebih baik mati atau menyakiti diri sendiri'
                ]
            },
            {
                id: 'kecemasan', name: 'Tes Kecemasan (GAD-7)', icon: 'fa-heart-pulse',
                description: 'Generalized Anxiety Disorder',
                questions: [
                    'Merasa gugup, cemas, atau tegang',
                    'Tidak dapat menghentikan atau mengontrol kekhawatiran',
                    'Khawatir berlebihan tentang berbagai hal',
                    'Kesulitan untuk rileks',
                    'Sangat gelisah sehingga sulit untuk duduk diam',
                    'Mudah terganggu atau kesal',
                    'Merasa takut seolah sesuatu buruk akan terjadi'
                ]
            },
            {
                id: 'stres', name: 'Tes Stres (PSS-10)', icon: 'fa-bolt',
                description: 'Perceived Stress Scale',
                questions: [
                    'Merasa kesal karena sesuatu yang tidak terduga',
                    'Merasa tidak mampu mengontrol hal penting dalam hidup',
                    'Merasa gugup dan stres',
                    'Tidak yakin mampu menangani masalah pribadi',
                    'Merasa hal tidak berjalan sesuai keinginan',
                    'Merasa tidak mampu mengatasi semua yang harus dilakukan',
                    'Tidak mampu mengontrol rasa kesal dalam hidup',
                    'Merasa tidak dapat mengatasi semua hal',
                    'Marah karena hal di luar kontrol',
                    'Merasa kesulitan menumpuk hingga tidak dapat diatasi'
                ]
            },
            {
                id: 'burnout', name: 'Tes Burnout (MBI)', icon: 'fa-fire',
                description: 'Maslach Burnout Inventory',
                questions: [
                    'Merasa kelelahan emosional dari pekerjaan',
                    'Merasa lelah di akhir hari kerja',
                    'Merasa lelah saat bangun menghadapi hari kerja',
                    'Mudah memahami perasaan rekan kerja',
                    'Merasa memperlakukan orang lain seperti objek impersonal',
                    'Bekerja dengan orang sepanjang hari terasa melelahkan',
                    'Menangani masalah orang lain dengan efektif',
                    'Merasa terbakar dari pekerjaan',
                    'Merasa memberikan kontribusi positif melalui pekerjaan',
                    'Menjadi kurang peduli terhadap orang sejak bekerja'
                ]
            }
        ];

        const answerOptions = [
            { label: 'Tidak Sama Sekali', score: 0, emoji: '😊', description: 'Tidak pernah mengalami' },
            { label: 'Beberapa Hari', score: 1, emoji: '🙂', description: '1-2 hari dalam seminggu' },
            { label: 'Lebih dari Setengah Waktu', score: 2, emoji: '😐', description: '3-4 hari dalam seminggu' },
            { label: 'Hampir Setiap Hari', score: 3, emoji: '😟', description: '5-7 hari dalam seminggu' }
        ];

        const psychologists = [
            {
                id: 1, name: 'Dr. Sarah Anderson, M.Psi., Psikolog',
                specialization: 'Depresi & Gangguan Mood', available: true,
                experience: '12 tahun', avatar: '👩‍⚕️', rating: 4.9,
                responseTime: '< 5 menit', patients: '500+ klien',
                emergencyAvailable: true, phoneConsultation: true, videoConsultation: true
            },
            {
                id: 2, name: 'Dr. Michael Chen, M.Psi., Psikolog',
                specialization: 'Kecemasan & Stress Management', available: true,
                experience: '10 tahun', avatar: '👨‍⚕️', rating: 4.8,
                responseTime: '< 10 menit', patients: '450+ klien',
                emergencyAvailable: true, phoneConsultation: true, videoConsultation: true
            },
            {
                id: 3, name: 'Dr. Lisa Thompson, M.Psi., Psikolog',
                specialization: 'Burnout & Work-Life Balance', available: true,
                experience: '8 tahun', avatar: '👩‍⚕️', rating: 4.9,
                responseTime: '< 5 menit', patients: '380+ klien',
                emergencyAvailable: true, phoneConsultation: true, videoConsultation: true
            }
        ];

        let state = {
            currentStep: 'start',
            selectedTest: null,
            currentQuestion: 0,
            answers: [],
            totalScore: 0,
            result: null,
            mentalTestHistory: '',
            emergencyMode: false,
            selectedPsychologist: null,
            consultationMethod: null,
            testStartTime: null,
            testEndTime: null
        };

        // Utility Functions
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function saveState() {
            try {
                sessionStorage.setItem('mentalTestState', JSON.stringify(state));
            } catch (e) {
                console.error('Error saving state:', e);
            }
        }

        function loadState() {
            try {
                const saved = sessionStorage.getItem('mentalTestState');
                if (saved) {
                    const parsed = JSON.parse(saved);
                    if (parsed.currentStep !== 'start') {
                        if (confirm('Anda memiliki tes yang belum selesai. Lanjutkan tes sebelumnya?')) {
                            state = parsed;
                            return true;
                        }
                    }
                }
            } catch (e) {
                console.error('Error loading state:', e);
            }
            return false;
        }

        function showModal(title, message, icon = 'fa-info-circle') {
            document.getElementById('modal-title').textContent = title;
            document.getElementById('modal-message').textContent = message;
            document.getElementById('modal-icon').className = `fas ${icon}`;
            document.getElementById('modal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('modal').classList.remove('active');
        }

        // RENDER FUNCTIONS

        function renderStartScreen() {
            return `
                <div class="card fade-in">
                    <div class="header-icon"><i class="fas fa-brain"></i></div>
                    <h1>Tes Kesehatan Mental</h1>
                    <p class="subtitle">Evaluasi kondisi kesehatan mental Anda dengan instrumen skrining yang tervalidasi secara klinis</p>

                    <div class="alert alert-info">
                        <div class="alert-icon"><i class="fas fa-info-circle" style="color: var(--primary);"></i></div>
                        <div class="alert-content">
                            <div class="alert-title">Sistem Otomatis Rujukan Darurat</div>
                            <p class="alert-text">Jika hasil tes menunjukkan kondisi yang berbahaya, sistem akan <strong>otomatis menghubungkan Anda dengan psikolog aktif</strong> dan memberikan pilihan konsultasi via telepon atau video call.</p>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <div class="alert-icon"><i class="fas fa-shield-check" style="color: var(--primary);"></i></div>
                        <div class="alert-content">
                            <div class="alert-title">Informasi Penting</div>
                            <p class="alert-text">Tes ini menggunakan instrumen skrining yang tervalidasi secara klinis seperti PHQ-9, GAD-7, PSS-10, dan MBI. Hasil tes bukan merupakan diagnosis medis, melainkan indikator awal untuk menentukan apakah Anda perlu konsultasi profesional.</p>
                        </div>
                    </div>

                    <div class="info-box">
                        <h3><i class="fas fa-list-check"></i> Cara Kerja Tes</h3>
                        <div class="step-list">
                            <div class="step-item">
                                <div class="step-number">1</div>
                                <p class="step-text">Pilih jenis tes sesuai dengan kondisi yang ingin Anda evaluasi</p>
                            </div>
                            <div class="step-item">
                                <div class="step-number">2</div>
                                <p class="step-text">Jawab setiap pertanyaan dengan jujur berdasarkan kondisi Anda dalam 2 minggu terakhir</p>
                            </div>
                            <div class="step-item">
                                <div class="step-number">3</div>
                                <p class="step-text">Dapatkan hasil evaluasi dengan kategori dan rekomendasi tindakan yang sesuai</p>
                            </div>
                            <div class="step-item">
                                <div class="step-number">4</div>
                                <p class="step-text">Konsultasi dengan psikolog profesional jika diperlukan</p>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <div class="alert-icon"><i class="fas fa-exclamation-triangle" style="color: var(--warning);"></i></div>
                        <div class="alert-content">
                            <div class="alert-title">Perhatian</div>
                            <p class="alert-text">Jika Anda memiliki pikiran untuk menyakiti diri sendiri atau orang lain, segera hubungi layanan darurat <strong>119 ext 8</strong> atau <strong>112</strong>. Bantuan profesional tersedia 24/7.</p>
                        </div>
                    </div>

                    <button onclick="handleStartTest()" class="btn btn-primary">
                        <i class="fas fa-play-circle"></i> Mulai Tes Sekarang
                    </button>
                </div>
            `;
        }

        function renderSelectTestScreen() {
            const testCards = testTypes.map(test => `
                <div class="test-card slide-in" onclick='handleTestSelection(${JSON.stringify(test).replace(/'/g, "&apos;")})' tabindex="0" role="button" aria-label="Pilih ${escapeHtml(test.name)}">
                    <div class="test-icon"><i class="fas ${test.icon}"></i></div>
                    <h3>${escapeHtml(test.name)}</h3>
                    <p>${escapeHtml(test.description)}</p>
                    <p style="margin-top: 8px; color: var(--text-light); font-size: 0.85rem;">${test.questions.length} pertanyaan</p>
                </div>
            `).join('');

            return `
                <div class="card fade-in">
                    <h2><i class="fas fa-clipboard-list"></i> Pilih Jenis Tes</h2>
                    <p class="subtitle">Pilih instrumen skrining yang sesuai dengan kondisi yang ingin Anda evaluasi</p>
                    <div class="test-grid">${testCards}</div>
                    <button onclick="handleReset()" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Halaman Awal
                    </button>
                </div>
            `;
        }

        function renderQuestionsScreen() {
            const progress = ((state.currentQuestion + 1) / state.selectedTest.questions.length) * 100;
            
            if (state.currentQuestion >= state.selectedTest.questions.length) {
                processResult();
                return '';
            }
            
            const answerButtons = answerOptions.map((option, index) => `
                <div class="answer-option slide-in" onclick="handleAnswer(${index})" tabindex="0" role="button" style="animation-delay: ${index * 0.05}s;">
                    <span class="answer-emoji">${option.emoji}</span>
                    <div style="flex: 1;">
                        <div class="answer-label">${escapeHtml(option.label)}</div>
                        <div style="font-size: 0.85rem; color: var(--text-light); margin-top: 4px;">${escapeHtml(option.description)}</div>
                    </div>
                    <span class="answer-score">Skor ${option.score}</span>
                </div>
            `).join('');

            const backButton = state.currentQuestion > 0 ? `
                <button onclick="handlePreviousQuestion()" class="btn btn-secondary" style="margin-top: 24px;">
                    <i class="fas fa-arrow-left"></i> Pertanyaan Sebelumnya
                </button>
            ` : `
                <a onclick="handleBackToTestSelection()" class="back-btn" style="display: inline-flex;">
                    <i class="fas fa-arrow-left"></i> Kembali ke Pilihan Tes
                </a>
            `;

            return `
                <div class="card fade-in">
                    <div class="progress-container">
                        <div class="progress-info">
                            <span class="progress-label">
                                <i class="fas ${state.selectedTest.icon}"></i> ${escapeHtml(state.selectedTest.name)}
                            </span>
                            <span class="progress-count">${state.currentQuestion + 1} / ${state.selectedTest.questions.length}</span>
                        </div>
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill" style="width: ${progress}%"></div>
                        </div>
                    </div>

                    <div class="question-card">
                        <span class="question-number">
                            <i class="fas fa-question-circle"></i> Pertanyaan ${state.currentQuestion + 1}
                        </span>
                        <div class="question-text">
                            Dalam 2 minggu terakhir, seberapa sering Anda mengalami:<br>
                            <strong>"${escapeHtml(state.selectedTest.questions[state.currentQuestion])}"</strong>
                        </div>
                    </div>

                    <div class="answer-grid">${answerButtons}</div>
                    ${backButton}
                </div>
            `;
        }

        function renderAskMentalTestScreen() {
            const maxScore = state.selectedTest.questions.length * 3;
            const percentage = (state.totalScore / maxScore) * 100;
            
            return `
                <div class="card fade-in">
                    <div class="header-icon" style="background: var(--gradient-warm);">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h2 style="text-align: center;">Evaluasi Lanjutan Diperlukan</h2>
                    <p class="subtitle">Skor Anda: <strong>${state.totalScore}/${maxScore}</strong> (${percentage.toFixed(1)}% - Kategori Tinggi)</p>

                    <div class="alert alert-warning">
                        <div class="alert-icon"><i class="fas fa-info-circle" style="color: var(--warning);"></i></div>
                        <div class="alert-content">
                            <div class="alert-title">Pertanyaan Penting</div>
                            <p class="alert-text">Apakah Anda pernah melakukan tes kesehatan mental atau berkonsultasi dengan profesional (psikolog/psikiater) sebelumnya?</p>
                            <p class="alert-text" style="margin-top: 12px; font-size: 0.9rem; color: var(--text-light);">Informasi ini membantu kami menentukan tingkat prioritas dan jenis dukungan yang paling sesuai untuk Anda.</p>
                        </div>
                    </div>

                    <div style="display: grid; gap: 14px; margin-top: 32px;">
                        <button onclick="handleMentalTestQuestion('ya')" class="btn btn-danger">
                            <i class="fas fa-check-circle"></i> Ya, saya pernah berkonsultasi sebelumnya
                        </button>
                        <button onclick="handleMentalTestQuestion('tidak')" class="btn btn-warning">
                            <i class="fas fa-times-circle"></i> Tidak, ini pertama kalinya
                        </button>
                    </div>

                    <button onclick="handleReset()" class="btn btn-secondary" style="margin-top: 20px;">
                        <i class="fas fa-home"></i> Kembali ke Halaman Awal
                    </button>
                </div>
            `;
        }

        function renderPsychologistPage() {
            const maxScore = state.selectedTest.questions.length * 3;
            const percentage = (state.totalScore / maxScore) * 100;
            const isVeryUrgent = state.mentalTestHistory === 'ya';

            const psychologistCards = psychologists.map(psych => `
                <div class="psychologist-card slide-in">
                    <div class="psychologist-header">
                        <div class="psychologist-avatar">${psych.avatar}</div>
                        <div class="psychologist-info">
                            <div class="psychologist-name">${escapeHtml(psych.name)}</div>
                            <div class="psychologist-spec">
                                <i class="fas fa-stethoscope"></i> ${escapeHtml(psych.specialization)}
                            </div>
                            <div class="psychologist-badges">
                                ${psych.available ? '<span class="badge badge-success"><i class="fas fa-circle"></i> Online</span>' : ''}
                                <span class="badge badge-info"><i class="fas fa-star"></i> ${psych.rating}/5.0</span>
                                <span class="badge badge-info"><i class="fas fa-clock"></i> ${escapeHtml(psych.responseTime)}</span>
                                <span class="badge badge-warning"><i class="fas fa-calendar"></i> ${escapeHtml(psych.experience)}</span>
                            </div>
                        </div>
                    </div>
                    <div class="psychologist-actions">
                        <button onclick='handleConsultation(${JSON.stringify(psych).replace(/'/g, "&apos;")})' class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-video"></i> Konsultasi
                        </button>
                        <button onclick='handleViewProfile(${JSON.stringify(psych).replace(/'/g, "&apos;")})' class="btn btn-secondary" style="width: 100%;">
                            <i class="fas fa-user"></i> Profil
                        </button>
                    </div>
                </div>
            `).join('');

            return `
                <div class="card fade-in">
                    <div class="alert ${isVeryUrgent ? 'alert-danger' : 'alert-warning'}">
                        <div class="alert-icon">
                            <i class="fas fa-exclamation-circle" style="color: ${isVeryUrgent ? 'var(--danger)' : 'var(--warning)'};"></i>
                        </div>
                        <div class="alert-content">
                            <div class="alert-title" style="color: ${isVeryUrgent ? 'var(--danger)' : 'var(--warning)'};">
                                ${isVeryUrgent ? '🚨 PRIORITAS SANGAT TINGGI' : '⚠️ PRIORITAS TINGGI'}
                            </div>
                            <p class="alert-text">
                                <strong>Hasil Tes ${escapeHtml(state.selectedTest.name)}:</strong> Skor ${state.totalScore}/${maxScore} (${percentage.toFixed(1)}%)
                                ${isVeryUrgent ? '<br>Dengan riwayat konsultasi sebelumnya - Memerlukan tindak lanjut segera' : '<br>Konsultasi profesional sangat disarankan'}
                            </p>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <div class="alert-icon"><i class="fas fa-user-doctor" style="color: var(--primary);"></i></div>
                        <div class="alert-content">
                            <div class="alert-title">Konsultasi dengan Psikolog Profesional</div>
                            <p class="alert-text">Berdasarkan hasil tes Anda, kami merekomendasikan konsultasi dengan psikolog klinis berlisensi. Semua psikolog kami memiliki sertifikasi dan pengalaman menangani kasus kesehatan mental.</p>
                        </div>
                    </div>

                    <h3 style="margin: 32px 0 24px; color: var(--text-primary); font-size: 1.4rem;">
                        <i class="fas fa-users"></i> Psikolog Tersedia Saat Ini
                    </h3>

                    <div class="psychologist-grid">${psychologistCards}</div>

                    <div class="contact-box">
                        <h3><i class="fas fa-phone-volume"></i> Layanan Darurat 24/7</h3>
                        <div style="display: grid; gap: 12px;">
                            <div class="contact-item">
                                <i class="fas fa-phone"></i> <strong>Hotline Kesehatan Mental:</strong> 119 ext 8
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-phone"></i> <strong>Halo Kemkes:</strong> 1500-567
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-comments"></i> <strong>Into The Light Indonesia:</strong> 08-211-800-233
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-comments"></i> <strong>LSM Jangan Bunuh Diri:</strong> 021-9696-9293
                            </div>
                            <div class="contact-item" style="margin-top: 12px; padding-top: 12px; border-top: 2px solid var(--danger);">
                                <i class="fas fa-exclamation-triangle"></i> <strong style="color: var(--danger);">Keadaan Darurat:</strong> 112 (Nomor Darurat Nasional)
                            </div>
                        </div>
                    </div>

                    <div class="button-group">
                        <button onclick="handleViewFullResult()" class="btn btn-secondary">
                            <i class="fas fa-file-medical"></i> Lihat Hasil Lengkap
                        </button>
                        <button onclick="handleReset()" class="btn btn-primary">
                            <i class="fas fa-home"></i> Kembali ke Beranda
                        </button>
                    </div>
                </div>
            `;
        }

        function renderEmergencyScreen() {
            const availablePsychologists = psychologists.filter(p => p.emergencyAvailable && p.available);
            const selectedPsych = availablePsychologists[0] || psychologists[0];
            state.selectedPsychologist = selectedPsych;

            const maxScore = state.selectedTest.questions.length * 3;
            const percentage = (state.totalScore / maxScore) * 100;

            return `
                <div class="card fade-in shake">
                    <div class="header-icon" style="background: var(--gradient-emergency);">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    
                    <div class="emergency-bar">
                        <h3><i class="fas fa-bell"></i> PRIORITAS DARURAT</h3>
                        <p>Berdasarkan hasil tes, kami mendeteksi kondisi yang memerlukan perhatian segera. Sistem akan menghubungkan Anda dengan psikolog aktif.</p>
                    </div>

                    <div class="alert alert-emergency">
                        <div class="alert-icon"><i class="fas fa-heart-pulse" style="color: var(--emergency);"></i></div>
                        <div class="alert-content">
                            <div class="alert-title" style="color: var(--emergency);">Penanganan Segera Disarankan</div>
                            <p class="alert-text">
                                <strong>Hasil Tes ${escapeHtml(state.selectedTest.name)}:</strong> Skor ${state.totalScore}/${maxScore} (${percentage.toFixed(1)}%)<br>
                                Hasil menunjukkan kategori <strong>BERAT</strong> yang memerlukan konsultasi segera dengan profesional.
                            </p>
                        </div>
                    </div>

                    <div style="text-align: center; margin: 32px 0;">
                        <div class="psychologist-avatar" style="margin: 0 auto 20px; width: 120px; height: 120px; font-size: 4rem;">
                            ${selectedPsych.avatar}
                        </div>
                        <h3 style="color: var(--text-primary); margin-bottom: 8px;">${escapeHtml(selectedPsych.name)}</h3>
                        <p style="color: var(--text-secondary); margin-bottom: 20px;">
                            <i class="fas fa-stethoscope"></i> ${escapeHtml(selectedPsych.specialization)}
                        </p>
                        <div style="display: flex; justify-content: center; gap: 10px; margin-bottom: 24px; flex-wrap: wrap;">
                            <span class="badge badge-success"><i class="fas fa-circle"></i> Online Sekarang</span>
                            <span class="badge badge-info"><i class="fas fa-star"></i> ${selectedPsych.rating}/5.0</span>
                            <span class="badge badge-warning"><i class="fas fa-clock"></i> ${escapeHtml(selectedPsych.responseTime)}</span>
                        </div>
                    </div>

                    <h3 style="margin: 32px 0 24px; color: var(--text-primary); font-size: 1.4rem; text-align: center;">
                        <i class="fas fa-headset"></i> Pilih Metode Konsultasi Darurat
                    </h3>

                    <div class="consultation-methods">
                        <div class="consultation-card" onclick="handleSelectConsultationMethod('telepon')">
                            <div class="consultation-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <h4>Konsultasi Telepon</h4>
                            <p>Konsultasi langsung via telepon dengan psikolog. Privasi terjamin, bisa dilakukan dari mana saja.</p>
                            <div style="margin-top: 16px; padding: 12px; background: var(--primary-lighter); border-radius: 12px;">
                                <strong>Waktu Tunggu:</strong> < 2 menit
                            </div>
                        </div>

                        <div class="consultation-card" onclick="handleSelectConsultationMethod('video')">
                            <div class="consultation-icon">
                                <i class="fas fa-video"></i>
                            </div>
                            <h4>Video Call</h4>
                            <p>Konsultasi face-to-face via video call. Cocok untuk konsultasi yang memerlukan kontak visual.</p>
                            <div style="margin-top: 16px; padding: 12px; background: var(--primary-lighter); border-radius: 12px;">
                                <strong>Waktu Tunggu:</strong> < 5 menit
                            </div>
                        </div>
                    </div>

                    <div class="contact-box">
                        <h3><i class="fas fa-phone-volume"></i> Layanan Darurat 24/7</h3>
                        <div style="display: grid; gap: 12px;">
                            <div class="contact-item">
                                <i class="fas fa-phone"></i> <strong>Hotline Kesehatan Mental:</strong> 119 ext 8
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-phone"></i> <strong>Halo Kemkes:</strong> 1500-567
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-comments"></i> <strong>Into The Light Indonesia:</strong> 08-211-800-233
                            </div>
                            <div class="contact-item" style="margin-top: 12px; padding-top: 12px; border-top: 2px solid var(--danger);">
                                <i class="fas fa-exclamation-triangle"></i> <strong style="color: var(--emergency);">Keadaan Darurat:</strong> 112 (Nomor Darurat Nasional)
                            </div>
                        </div>
                    </div>

                    <button onclick="handleReset()" class="btn btn-secondary" style="margin-top: 20px;">
                        <i class="fas fa-arrow-left"></i> Kembali ke Halaman Awal
                    </button>
                </div>
            `;
        }

        function renderConsultationConnectingScreen() {
            const method = state.consultationMethod === 'telepon' ? 'Telepon' : 'Video Call';
            const icon = state.consultationMethod === 'telepon' ? 'fa-phone' : 'fa-video';

            return `
                <div class="card fade-in">
                    <div class="connecting-screen">
                        <div class="loading-spinner" style="margin: 0 auto 32px;"></div>
                        <h2 style="margin-bottom: 16px;">Menghubungkan ke ${method}</h2>
                        <p style="color: var(--text-secondary); margin-bottom: 32px;">
                            Mohon tunggu, kami sedang menghubungkan Anda dengan ${escapeHtml(state.selectedPsychologist.name)}...
                        </p>

                        <div class="alert alert-info">
                            <div class="alert-icon"><i class="fas ${icon}" style="color: var(--primary);"></i></div>
                            <div class="alert-content">
                                <div class="alert-title">Persiapan Konsultasi</div>
                                <p class="alert-text">
                                    Pastikan Anda berada di tempat yang tenang dan privat. 
                                    ${state.consultationMethod === 'video' ? 'Periksa kamera dan mikrofon Anda.' : 'Pastikan sinyal telepon Anda stabil.'}
                                </p>
                            </div>
                        </div>

                        <button onclick="handleCancelConsultation()" class="btn btn-secondary" style="max-width: 300px; margin: 0 auto;">
                            <i class="fas fa-times"></i> Batalkan Konsultasi
                        </button>
                    </div>
                </div>
            `;
        }

        function renderResultScreen() {
            const maxScore = state.selectedTest.questions.length * 3;
            const percentage = (state.totalScore / maxScore) * 100;

            const getCategory = () => {
                if (percentage < 25) return { text: 'Minimal', color: 'var(--success)', icon: 'fa-circle-check' };
                if (percentage < 50) return { text: 'Ringan', color: 'var(--warning)', icon: 'fa-triangle-exclamation' };
                if (percentage < 75) return { text: 'Sedang', color: 'var(--warning)', icon: 'fa-exclamation-circle' };
                return { text: 'Berat', color: 'var(--danger)', icon: 'fa-circle-exclamation' };
            };

            const category = getCategory();

            const getRecommendation = () => {
                if (percentage < 25) {
                    return 'Hasil Anda menunjukkan tingkat yang minimal. Pertahankan kesehatan mental dengan pola hidup sehat, istirahat cukup, dan aktivitas positif. Tetap waspada terhadap perubahan kondisi.';
                } else if (percentage < 50) {
                    return 'Hasil menunjukkan gejala ringan. Pertimbangkan untuk berkonsultasi dengan profesional untuk evaluasi lebih lanjut dan strategi pengelolaan yang tepat.';
                } else if (percentage < 75) {
                    return 'Hasil menunjukkan gejala sedang. Sangat disarankan untuk berkonsultasi dengan psikolog atau psikiater untuk mendapatkan penanganan yang sesuai.';
                } else {
                    return 'Hasil menunjukkan gejala berat. Segera konsultasi dengan profesional kesehatan mental. Jangan ragu untuk menghubungi layanan darurat jika diperlukan.';
                }
            };

            return `
                <div class="card fade-in">
                    <div class="header-icon" style="background: ${category.color};">
                        <i class="fas ${category.icon}"></i>
                    </div>
                    <h2 style="text-align: center;">Hasil Tes Kesehatan Mental</h2>
                    <p class="subtitle">${escapeHtml(state.selectedTest.name)}</p>

                    <div class="score-display">
                        <div class="score-number">${state.totalScore}<span style="font-size: 2.5rem; color: var(--text-light);">/${maxScore}</span></div>
                        <div class="score-label">${percentage.toFixed(1)}% dari skor maksimum</div>
                    </div>

                    <div class="result-card">
                        <div class="result-item">
                            <div class="result-item-label">Jenis Tes</div>
                            <div class="result-item-value">${escapeHtml(state.selectedTest.name)}</div>
                        </div>
                        <div class="result-item">
                            <div class="result-item-label">Kategori Hasil</div>
                            <div class="result-item-value" style="color: ${category.color};">
                                <i class="fas ${category.icon}"></i> ${category.text}
                            </div>
                        </div>
                        <div class="result-item">
                            <div class="result-item-label">Tanggal Tes</div>
                            <div class="result-item-value">${new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <div class="alert-icon"><i class="fas fa-lightbulb" style="color: var(--primary);"></i></div>
                        <div class="alert-content">
                            <div class="alert-title">Rekomendasi Berdasarkan Hasil</div>
                            <p class="alert-text">${getRecommendation()}</p>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <div class="alert-icon"><i class="fas fa-info-circle" style="color: var(--warning);"></i></div>
                        <div class="alert-content">
                            <div class="alert-title">Disclaimer Medis</div>
                            <p class="alert-text">Hasil tes ini adalah alat skrining awal dan <strong>bukan merupakan diagnosis medis</strong>. Untuk diagnosis yang akurat dan rencana perawatan yang tepat, konsultasikan dengan psikolog klinis, psikiater, atau profesional kesehatan mental berlisensi.</p>
                        </div>
                    </div>

                    <div class="button-group">
                        <button onclick="handleDownloadPDF()" class="btn btn-secondary">
                            <i class="fas fa-download"></i> Download Hasil (PDF)
                        </button>
                        <button onclick="handleReset()" class="btn btn-primary">
                            <i class="fas fa-home"></i> Selesai
                        </button>
                    </div>
                </div>
            `;
        }

        // EVENT HANDLERS

        function handleStartTest() {
            state.currentStep = 'selectTest';
            state.testStartTime = new Date();
            saveState();
            render();
        }

        function handleTestSelection(test) {
            state.selectedTest = test;
            state.currentQuestion = 0;
            state.answers = [];
            state.totalScore = 0;
            state.currentStep = 'questions';
            saveState();
            render();
        }

        function handleAnswer(answerIndex) {
            const score = answerOptions[answerIndex].score;
            state.answers[state.currentQuestion] = score;
            state.totalScore = state.answers.reduce((sum, val) => sum + (val || 0), 0);
            
            if (state.currentQuestion < state.selectedTest.questions.length - 1) {
                state.currentQuestion++;
                saveState();
                render();
            } else {
                state.testEndTime = new Date();
                saveState();
                setTimeout(() => {
                    processResult();
                }, 100);
            }
        }

        function handlePreviousQuestion() {
            if (state.currentQuestion > 0) {
                state.currentQuestion--;
                if (state.answers[state.currentQuestion] !== undefined) {
                    state.totalScore -= state.answers[state.currentQuestion];
                    state.answers[state.currentQuestion] = undefined;
                }
                saveState();
                render();
            }
        }

        function handleBackToTestSelection() {
            if (confirm('Kembali ke pilihan tes? Progress saat ini akan hilang.')) {
                state.currentStep = 'selectTest';
                state.currentQuestion = 0;
                state.answers = [];
                state.totalScore = 0;
                saveState();
                render();
            }
        }

        function processResult() {
            const maxScore = state.selectedTest.questions.length * 3;
            const percentage = (state.totalScore / maxScore) * 100;
            
            let isDangerousDepression = false;
            
            if (state.selectedTest.id === 'depresi') {
                if (state.answers[8] !== undefined && state.answers[8] >= 2) {
                    isDangerousDepression = true;
                }
                if (state.totalScore >= 20) {
                    isDangerousDepression = true;
                }
            }
            
            const isDangerous = percentage >= 75 || isDangerousDepression;
            
            if (isDangerous) {
                state.emergencyMode = true;
                state.currentStep = 'emergencyScreen';
            } else if (percentage >= 50) {
                state.currentStep = 'askMentalTest';
            } else {
                state.currentStep = 'result';
            }
            
            saveState();
            render();
        }

        function handleMentalTestQuestion(answer) {
            state.mentalTestHistory = answer;
            state.currentStep = 'psychologistPage';
            saveState();
            render();
        }

        function handleConsultation(psychologist) {
            state.selectedPsychologist = psychologist;
            showModal(
                'Pilih Metode Konsultasi',
                `Anda akan berkonsultasi dengan ${psychologist.name}. Pilih metode konsultasi yang Anda inginkan.`,
                'fa-video'
            );
            
            // Override modal footer
            document.querySelector('.modal-footer').innerHTML = `
                <button onclick="closeModal(); handleSelectConsultationMethod('telepon')" class="btn btn-primary">
                    <i class="fas fa-phone"></i> Telepon
                </button>
                <button onclick="closeModal(); handleSelectConsultationMethod('video')" class="btn btn-primary">
                    <i class="fas fa-video"></i> Video Call
                </button>
            `;
        }

        function handleViewProfile(psychologist) {
            showModal(
                psychologist.name,
                `Spesialisasi: ${psychologist.specialization}\nPengalaman: ${psychologist.experience}\nRating: ${psychologist.rating}/5.0\nKlien: ${psychologist.patients}\nWaktu Respon: ${psychologist.responseTime}`,
                'fa-user-doctor'
            );
        }

        function handleSelectConsultationMethod(method) {
            state.consultationMethod = method;
            state.currentStep = 'consultationConnecting';
            saveState();
            render();
            
            // Simulate connection
            setTimeout(() => {
                showModal(
                    'Konsultasi Dimulai',
                    `Ini adalah simulasi. Dalam implementasi nyata, Anda akan terhubung dengan ${state.selectedPsychologist.name} melalui ${method}.`,
                    'fa-check-circle'
                );
            }, 3000);
        }

        function handleCancelConsultation() {
            if (confirm('Batalkan konsultasi?')) {
                state.currentStep = state.emergencyMode ? 'emergencyScreen' : 'psychologistPage';
                state.consultationMethod = null;
                saveState();
                render();
            }
        }

        function handleViewFullResult() {
            state.currentStep = 'result';
            saveState();
            render();
        }

        function handleDownloadPDF() {
            showModal(
                'Download Hasil',
                'Fitur download PDF akan tersedia dalam versi production. Saat ini Anda dapat menggunakan Print to PDF dari browser.',
                'fa-file-pdf'
            );
            
            // In production, implement PDF generation here
            setTimeout(() => {
                window.print();
            }, 2000);
        }

        function handleReset() {
            if (state.currentStep !== 'start') {
                if (confirm('Kembali ke halaman awal? Semua data akan hilang.')) {
                    state = {
                        currentStep: 'start',
                        selectedTest: null,
                        currentQuestion: 0,
                        answers: [],
                        totalScore: 0,
                        result: null,
                        mentalTestHistory: '',
                        emergencyMode: false,
                        selectedPsychologist: null,
                        consultationMethod: null,
                        testStartTime: null,
                        testEndTime: null
                    };
                    sessionStorage.removeItem('mentalTestState');
                    render();
                }
            } else {
                render();
            }
        }

        // MAIN RENDER FUNCTION
        function render() {
            const app = document.getElementById('app');
            let content = '';

            switch (state.currentStep) {
                case 'start': content = renderStartScreen(); break;
                case 'selectTest': content = renderSelectTestScreen(); break;
                case 'questions': content = renderQuestionsScreen(); break;
                case 'askMentalTest': content = renderAskMentalTestScreen(); break;
                case 'psychologistPage': content = renderPsychologistPage(); break;
                case 'result': content = renderResultScreen(); break;
                case 'emergencyScreen': content = renderEmergencyScreen(); break;
                case 'consultationConnecting': content = renderConsultationConnectingScreen(); break;
                default: content = renderStartScreen();
            }

            app.innerHTML = content;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // INITIALIZATION
        document.addEventListener('DOMContentLoaded', function() {
            loadState();
            render();

            // Keyboard navigation
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && e.target.classList.contains('test-card')) {
                    e.target.click();
                }
                if (e.key === 'Enter' && e.target.classList.contains('answer-option')) {
                    e.target.click();
                }
                if (e.key === 'Enter' && e.target.classList.contains('consultation-card')) {
                    e.target.click();
                }
                if (e.key === 'Escape') {
                    closeModal();
                }
            });

            // Close modal when clicking outside
            document.getElementById('modal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal();
                }
            });
        });
    </script>
</body>
</html>