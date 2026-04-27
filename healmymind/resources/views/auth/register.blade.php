<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Heal My Mind</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0D9488 0%, #14B8A6 50%, #2DD4BF 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            padding: 2rem 0;
        }

        /* Animated Background Elements */
        .bg-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 20s infinite ease-in-out;
        }

        .shape:nth-child(1) {
            width: 400px;
            height: 400px;
            top: -150px;
            right: -100px;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 300px;
            height: 300px;
            bottom: -100px;
            left: -80px;
            animation-delay: 3s;
        }

        .shape:nth-child(3) {
            width: 200px;
            height: 200px;
            top: 40%;
            left: 10%;
            animation-delay: 6s;
        }

        .shape:nth-child(4) {
            width: 250px;
            height: 250px;
            top: 20%;
            right: 20%;
            animation-delay: 9s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-50px) rotate(180deg);
            }
        }

        .main-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1400px;
            padding: 0 2rem;
        }

        .register-wrapper {
            display: grid;
            grid-template-columns: 400px 1fr;
            gap: 0;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Left Panel - Decorative */
        .left-panel {
            background: linear-gradient(135deg, #0D9488 0%, #14B8A6 100%);
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 30s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .left-content {
            position: relative;
            z-index: 1;
            color: white;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            backdrop-filter: blur(10px);
            border: 3px solid rgba(255, 255, 255, 0.3);
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 0 0 20px rgba(255, 255, 255, 0);
            }
        }

        .logo-icon i {
            font-size: 2.5rem;
        }

        .brand-name {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .brand-tagline {
            font-size: 0.95rem;
            opacity: 0.95;
            font-weight: 300;
        }

        /* Benefits Section */
        .benefits-section {
            margin-top: 2rem;
        }

        .benefits-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .benefit-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.2rem;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .benefit-item:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }

        .benefit-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .benefit-icon i {
            font-size: 1.2rem;
        }

        .benefit-text h6 {
            margin: 0 0 0.3rem 0;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .benefit-text p {
            margin: 0;
            font-size: 0.8rem;
            opacity: 0.9;
        }

        /* Stats */
        .stats-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            display: block;
        }

        .stat-label {
            font-size: 0.8rem;
            opacity: 0.9;
        }

        /* Right Panel - Form */
        .right-panel {
            padding: 3rem;
            max-height: 90vh;
            overflow-y: auto;
        }

        .right-panel::-webkit-scrollbar {
            width: 8px;
        }

        .right-panel::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }

        .right-panel::-webkit-scrollbar-thumb {
            background: #14B8A6;
            border-radius: 10px;
        }

        .form-header {
            margin-bottom: 2rem;
            text-align: center;
        }

        .form-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: #64748B;
            font-size: 0.95rem;
        }

        /* User Badge */
        .user-badge {
            background: linear-gradient(135deg, #0D9488 0%, #14B8A6 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 20px;
            text-align: center;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(13, 148, 136, 0.3);
        }

        .user-badge i {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            opacity: 0.9;
        }

        .user-badge h5 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .user-badge p {
            margin: 0;
            font-size: 0.85rem;
            opacity: 0.9;
        }

        /* Alert */
        .alert {
            border: none;
            border-radius: 15px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-danger {
            background: #FEE2E2;
            color: #991B1B;
        }

        /* Form Sections */
        .form-section {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid #F1F5F9;
        }

        .form-section:last-of-type {
            border-bottom: none;
            padding-bottom: 0;
        }

        .section-title {
            color: #0D9488;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 0.5rem;
            width: 30px;
            height: 30px;
            background: rgba(13, 148, 136, 0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            font-weight: 600;
            color: #1E293B;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
            display: block;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
            font-size: 1rem;
            z-index: 1;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: #F8FAFC;
        }

        .has-icon .form-control,
        .has-icon .form-select {
            padding-left: 2.75rem;
        }

        .form-control:focus,
        .form-select:focus {
            outline: none;
            border-color: #14B8A6;
            background: white;
            box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.1);
        }

        .form-control:focus + .input-icon {
            color: #14B8A6;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 80px;
        }

        .form-text {
            font-size: 0.75rem;
            color: #64748B;
            margin-top: 0.25rem;
        }

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94A3B8;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .password-toggle:hover {
            color: #14B8A6;
        }

        /* Buttons */
        .btn-register {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #0D9488 0%, #14B8A6 100%);
            border: none;
            border-radius: 15px;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(13, 148, 136, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-register::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn-register:hover::before {
            left: 100%;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(13, 148, 136, 0.4);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .btn-register.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            margin-right: 0.5rem;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Login Link */
        .login-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 2px solid #F1F5F9;
        }

        .login-link p {
            color: #64748B;
            margin-bottom: 0.5rem;
        }

        .login-link a {
            color: #14B8A6;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
            color: #0D9488;
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .register-wrapper {
                grid-template-columns: 350px 1fr;
            }
        }

        @media (max-width: 992px) {
            .register-wrapper {
                grid-template-columns: 1fr;
            }

            .left-panel {
                display: none;
            }

            .right-panel {
                max-height: none;
            }
        }

        @media (max-width: 576px) {
            .main-container {
                padding: 0 1rem;
            }

            .right-panel {
                padding: 2rem 1.5rem;
            }

            .form-header h2 {
                font-size: 1.5rem;
            }

            .user-badge {
                padding: 1.25rem;
            }

            .row > div {
                margin-bottom: 1rem;
            }
        }

        /* Progress Bar */
        .progress-bar-container {
            margin-bottom: 2rem;
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .progress-step {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .progress-step::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: #E2E8F0;
            z-index: 0;
        }

        .progress-step:first-child::before {
            left: 50%;
        }

        .progress-step:last-child::before {
            right: 50%;
        }

        .step-circle {
            width: 30px;
            height: 30px;
            background: white;
            border: 3px solid #E2E8F0;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: #94A3B8;
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
        }

        .progress-step.active .step-circle {
            background: #14B8A6;
            border-color: #14B8A6;
            color: white;
        }

        .step-label {
            font-size: 0.7rem;
            color: #94A3B8;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        .progress-step.active .step-label {
            color: #14B8A6;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- Background Shapes -->
    <div class="bg-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="main-container">
        <div class="register-wrapper">
            <!-- Left Panel -->
            <div class="left-panel">
                <div class="left-content">
                    <div class="logo-section">
                        <div class="logo-icon">
                            <i class="fas fa-heart-pulse"></i>
                        </div>
                        <div class="brand-name">Heal My Mind</div>
                        <div class="brand-tagline">Kesehatan Mental Anda, Prioritas Kami</div>
                    </div>

                    <div class="benefits-section">
                        <div class="benefits-title">✨ Mengapa Bergabung?</div>
                        
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-user-doctor"></i>
                            </div>
                            <div class="benefit-text">
                                <h6>Psikolog Profesional</h6>
                                <p>Konsultasi dengan ahli bersertifikat</p>
                            </div>
                        </div>

                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <div class="benefit-text">
                                <h6>Tes Psikologi</h6>
                                <p>Assessment lengkap & terstruktur</p>
                            </div>
                        </div>

                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-spa"></i>
                            </div>
                            <div class="benefit-text">
                                <h6>Program Mindfulness</h6>
                                <p>Meditasi & relaksasi terpandu</p>
                            </div>
                        </div>

                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-shield-halved"></i>
                            </div>
                            <div class="benefit-text">
                                <h6>Privasi Terjamin</h6>
                                <p>Data terenkripsi & aman 100%</p>
                            </div>
                        </div>

                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="benefit-text">
                                <h6>Support 24/7</h6>
                                <p>Bantuan kapan saja Anda butuhkan</p>
                            </div>
                        </div>
                    </div>

                    <div class="stats-section">
                        <div class="stat-item">
                            <span class="stat-number">10K+</span>
                            <span class="stat-label">Pengguna Aktif</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">98%</span>
                            <span class="stat-label">Kepuasan</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel -->
            <div class="right-panel">
                <div class="form-header">
                    <h2>Buat Akun Baru 🌿</h2>
                    <p>Bergabunglah untuk mulai perjalanan kesehatan mental Anda</p>
                </div>

                <!-- Progress Bar -->
                <div class="progress-bar-container">
                    <div class="progress-steps">
                        <div class="progress-step active">
                            <span class="step-circle">1</span>
                            <div class="step-label">Informasi</div>
                        </div>
                        <div class="progress-step">
                            <span class="step-circle">2</span>
                            <div class="step-label">Keamanan</div>
                        </div>
                        <div class="progress-step">
                            <span class="step-circle">3</span>
                            <div class="step-label">Selesai</div>
                        </div>
                    </div>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- User Badge -->
                <div class="user-badge">
                    <i class="fas fa-user-circle"></i>
                    <h5>Akun Pengguna</h5>
                    <p>Akses penuh ke layanan konsultasi dan dukungan kesehatan mental</p>
                </div>

                <form method="POST" action="{{ route('register') }}" id="registerForm">
                    @csrf

                    <!-- Informasi Pribadi -->
                    <div class="form-section">
                        <h5 class="section-title">
                            <i class="fas fa-user-circle"></i>
                            Informasi Pribadi
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <div class="input-wrapper has-icon">
                                        <i class="fas fa-user input-icon"></i>
                                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <div class="input-wrapper has-icon">
                                        <i class="fas fa-envelope input-icon"></i>
                                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@email.com" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                                    <div class="input-wrapper has-icon">
                                        <i class="fas fa-phone input-icon"></i>
                                        <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="08123456789" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <div class="input-wrapper has-icon">
                                        <i class="fas fa-calendar input-icon"></i>
                                        <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}" required>
                                    </div>
                                    <small class="form-text">Minimal 13 tahun</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <div class="input-wrapper has-icon">
                                        <i class="fas fa-venus-mars input-icon"></i>
                                        <select name="gender" class="form-select" required>
                                            <option value="">Pilih Jenis Kelamin</option>
                                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Perempuan</option>
                                            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Lainnya</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Alamat</label>
                                    <div class="input-wrapper has-icon">
                                        <i class="fas fa-map-marker-alt input-icon"></i>
                                        <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="Kota, Provinsi">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Keamanan -->
                    <div class="form-section">
                        <h5 class="section-title">
                            <i class="fas fa-shield-alt"></i>
                            Keamanan Akun
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Kata Sandi <span class="text-danger">*</span></label>
                                    <div class="input-wrapper has-icon">
                                        <i class="fas fa-lock input-icon"></i>
                                        <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 8 karakter" required>
                                        <i class="fas fa-eye password-toggle" id="togglePassword1"></i>
                                    </div>
                                    <small class="form-text">Kombinasi huruf, angka, dan simbol</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                                    <div class="input-wrapper has-icon">
                                        <i class="fas fa-lock input-icon"></i>
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required>
                                        <i class="fas fa-eye password-toggle" id="togglePassword2"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Password Strength Indicator -->
                        <div id="passwordStrContinue5:27 PMength" style="display: none; margin-top: 0.5rem;">
<small class="form-text">Kekuatan Password: <span id="strengthText"></span></small>
<div style="height: 4px; background: #E2E8F0; border-radius: 2px; margin-top: 0.25rem;">
<div id="strengthBar" style="height: 100%; border-radius: 2px; transition: all 0.3s ease; width: 0%;"></div>
</div>
</div>
</div>
                <!-- Hidden Fields -->
                <input type="hidden" name="role" value="user">
                <input type="hidden" name="is_active" value="1">

                <!-- Submit -->
                <button type="submit" class="btn-register" id="submitBtn">
                    <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                </button>
            </form>

            <!-- Login Link -->
            <div class="login-link">
                <p>Sudah punya akun?</p>
                <a href="{{ route('login') }}">
                    <i class="fas fa-sign-in-alt me-1"></i>Masuk di sini
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // Password Toggle
    function setupPasswordToggle(toggleId, fieldId) {
        const toggle = document.getElementById(toggleId);
        const field = document.getElementById(fieldId);
        
        toggle.addEventListener('click', function() {
            const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
            field.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }

    setupPasswordToggle('togglePassword1', 'password');
    setupPasswordToggle('togglePassword2', 'password_confirmation');

    // Password Strength Checker
    const passwordField = document.getElementById('password');
    const strengthIndicator = document.getElementById('passwordStrength');
    const strengthText = document.getElementById('strengthText');
    const strengthBar = document.getElementById('strengthBar');

    passwordField.addEventListener('input', function() {
        const password = this.value;
        
        if (password.length === 0) {
            strengthIndicator.style.display = 'none';
            return;
        }
        
        strengthIndicator.style.display = 'block';
        
        let strength = 0;
        if (password.length >= 8) strength++;
        if (password.match(/[a-z]/)) strength++;
        if (password.match(/[A-Z]/)) strength++;
        if (password.match(/[0-9]/)) strength++;
        if (password.match(/[^a-zA-Z0-9]/)) strength++;
        
        let color, text, width;
        if (strength <= 2) {
            color = '#EF4444';
            text = 'Lemah';
            width = '33%';
        } else if (strength === 3) {
            color = '#F59E0B';
            text = 'Sedang';
            width = '66%';
        } else {
            color = '#10B981';
            text = 'Kuat';
            width = '100%';
        }
        
        strengthBar.style.backgroundColor = color;
        strengthBar.style.width = width;
        strengthText.textContent = text;
        strengthText.style.color = color;
    });

    // Form Validation & Submission
    const registerForm = document.getElementById('registerForm');
    const submitBtn = document.getElementById('submitBtn');

    registerForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('password_confirmation').value;
        const dob = new Date(document.querySelector('input[name="date_of_birth"]').value);
        
        // Password match validation
        if (password !== confirmPassword) {
            alert('❌ Kata sandi dan konfirmasi kata sandi tidak cocok!');
            return false;
        }
        
        // Password length validation
        if (password.length < 8) {
            alert('❌ Kata sandi harus minimal 8 karakter!');
            return false;
        }
        
        // Age validation (minimum 13 years old)
        const today = new Date();
        let age = today.getFullYear() - dob.getFullYear();
        const monthDiff = today.getMonth() - dob.getMonth();
        
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
            age--;
        }
        
        if (age < 13) {
            alert('❌ Anda harus berusia minimal 13 tahun untuk mendaftar.');
            return false;
        }
        
        // Show loading state
        submitBtn.classList.add('loading');
        submitBtn.innerHTML = '<span class="spinner"></span>Memproses Pendaftaran...';
        submitBtn.disabled = true;
        
        // Submit form
        this.submit();
    });

    // Set maximum date for date of birth (13 years ago)
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date();
        const maxDate = new Date(today.getFullYear() - 13, today.getMonth(), today.getDate());
        const dateInput = document.querySelector('input[name="date_of_birth"]');
        dateInput.max = maxDate.toISOString().split('T')[0];
        
        // Auto-focus on name field
        document.querySelector('input[name="name"]').focus();
    });

    // Input Animation
    const inputs = document.querySelectorAll('.form-control, .form-select');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.01)';
        });
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });

    // Progress Step Animation
    const formSections = document.querySelectorAll('.form-section');
    const progressSteps = document.querySelectorAll('.progress-step');

    window.addEventListener('scroll', function() {
        const scrollPosition = window.scrollY;
        
        formSections.forEach((section, index) => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            
            if (scrollPosition >= sectionTop - 200 && scrollPosition < sectionTop + sectionHeight) {
                progressSteps.forEach(step => step.classList.remove('active'));
                if (progressSteps[index]) {
                    progressSteps[index].classList.add('active');
                }
            }
        });
    });

    // Phone number formatting
    const phoneInput = document.querySelector('input[name="phone"]');
    phoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.startsWith('62')) {
            value = '0' + value.substring(2);
        }
        e.target.value = value;
    });
</script>
</body>
</html>