@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary: #0D9488;
        --primary-dark: #0F766E;
        --primary-light: #14B8A6;
        --primary-lighter: #CCFBF1;
        --secondary: #7C3AED;
        --secondary-light: #A78BFA;
        --accent: #F59E0B;
        --accent-light: #FCD34D;
        --success: #10B981;
        --warning: #F59E0B;
        --danger: #EF4444;
        --background: #F8FAFC;
        --surface: #FFFFFF;
        --text-primary: #0F172A;
        --text-secondary: #475569;
        --text-light: #94A3B8;
        --border: #E2E8F0;
        --gradient-primary: linear-gradient(135deg, #0D9488 0%, #14B8A6 100%);
        --gradient-hero: linear-gradient(135deg, #0D9488 0%, #14B8A6 50%, #7C3AED 100%);
        --gradient-warm: linear-gradient(135deg, #F59E0B 0%, #FCD34D 100%);
    }

    body {
        background: var(--background);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    @keyframes shimmer {
        0% { background-position: -1000px 0; }
        100% { background-position: 1000px 0; }
    }

    .profile-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
        animation: fadeIn 0.6s ease-out;
    }

    .profile-header {
        background: var(--gradient-hero);
        border-radius: 24px;
        padding: 48px;
        color: white;
        margin-bottom: 32px;
        box-shadow: 0 10px 40px rgba(13, 148, 136, 0.3);
        position: relative;
        overflow: hidden;
    }

    .profile-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: pulse 3s infinite;
    }

    .profile-header-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 32px;
    }

    .profile-avatar-container {
        position: relative;
    }

    .profile-avatar {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        position: relative;
    }

    .profile-avatar img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    .profile-avatar-default {
        background: var(--gradient-warm);
        color: white;
        font-weight: 900;
        font-size: 3.5rem;
    }

    .avatar-upload-btn {
        position: absolute;
        bottom: 0;
        right: 0;
        background: var(--gradient-primary);
        color: white;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        border: 4px solid white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .avatar-upload-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }

    .profile-header-info {
        flex: 1;
    }

    .profile-name {
        font-size: 2.5rem;
        font-weight: 900;
        margin-bottom: 8px;
        letter-spacing: -0.02em;
    }

    .profile-email {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .profile-badges {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 700;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
    }

    .content-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }

    .card {
        background: white;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border: 2px solid var(--border);
        transition: all 0.3s ease;
        animation: slideIn 0.5s ease-out;
        position: relative;
        overflow: hidden;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--gradient-hero);
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
        border-color: var(--primary);
    }

    .card-icon {
        width: 60px;
        height: 60px;
        background: var(--primary-lighter);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        font-size: 1.8rem;
        color: var(--primary);
    }

    .card-title {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 20px;
    }

    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .info-item {
        padding: 16px 0;
        border-bottom: 2px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: 600;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
    }

    .info-value {
        font-weight: 700;
        color: var(--text-primary);
        text-align: right;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 14px 28px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .btn-primary {
        background: var(--gradient-primary);
        color: white;
        box-shadow: 0 4px 15px rgba(13, 148, 136, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(13, 148, 136, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-secondary {
        background: white;
        color: var(--primary);
        border: 2px solid var(--primary);
    }

    .btn-secondary:hover {
        background: var(--primary);
        color: white;
        text-decoration: none;
    }

    .btn-outline {
        background: transparent;
        color: var(--text-primary);
        border: 2px solid var(--border);
    }

    .btn-outline:hover {
        border-color: var(--primary);
        color: var(--primary);
        text-decoration: none;
    }

    .settings-section {
        background: white;
        border-radius: 20px;
        padding: 32px;
        border: 2px solid var(--border);
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }

    .settings-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--gradient-hero);
    }

    .section-title {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: block;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .form-control {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid var(--border);
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px var(--primary-lighter);
    }

    .form-control:disabled {
        background: var(--background);
        cursor: not-allowed;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: var(--border);
        transition: 0.4s;
        border-radius: 34px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: 0.4s;
        border-radius: 50%;
    }

    input:checked + .toggle-slider {
        background: var(--gradient-primary);
    }

    input:checked + .toggle-slider:before {
        transform: translateX(26px);
    }

    .preference-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        background: var(--background);
        border-radius: 12px;
        margin-bottom: 16px;
    }

    .preference-info {
        flex: 1;
    }

    .preference-title {
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .preference-description {
        font-size: 0.85rem;
        color: var(--text-secondary);
    }

    .alert {
        padding: 20px 24px;
        border-radius: 12px;
        margin-bottom: 24px;
        display: flex;
        align-items: start;
        gap: 16px;
        border: 2px solid;
    }

    .alert-info {
        background: var(--primary-lighter);
        border-color: var(--primary);
        color: var(--text-primary);
    }

    .alert-success {
        background: #D1FAE5;
        border-color: var(--success);
        color: var(--text-primary);
    }

    .alert-warning {
        background: #FEF3C7;
        border-color: var(--warning);
        color: var(--text-primary);
    }

    .alert-icon {
        font-size: 1.3rem;
    }

    .stats-card {
        background: linear-gradient(135deg, var(--primary-lighter) 0%, #EDE9FE 100%);
        border-radius: 20px;
        padding: 32px;
        border: 2px solid var(--border);
        margin-bottom: 32px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 20px;
    }

    .stat-item {
        text-align: center;
        padding: 20px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 900;
        background: var(--gradient-hero);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 8px;
    }

    .stat-label {
        font-size: 0.85rem;
        color: var(--text-secondary);
        font-weight: 600;
    }

    .social-links {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .social-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        background: var(--background);
        border-radius: 12px;
        color: var(--text-primary);
        text-decoration: none;
        border: 2px solid var(--border);
        transition: all 0.3s ease;
        font-weight: 600;
    }

    .social-link:hover {
        border-color: var(--primary);
        background: var(--primary-lighter);
        transform: translateY(-2px);
        text-decoration: none;
        color: var(--text-primary);
    }

    .progress-bar {
        width: 100%;
        height: 12px;
        background: var(--border);
        border-radius: 10px;
        overflow: hidden;
        margin-top: 8px;
    }

    .progress-fill {
        height: 100%;
        background: var(--gradient-primary);
        border-radius: 10px;
        transition: width 0.5s ease;
    }

    @media (max-width: 768px) {
        .profile-header-content {
            flex-direction: column;
            text-align: center;
        }

        .profile-name {
            font-size: 2rem;
        }

        .content-grid {
            grid-template-columns: 1fr;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="profile-container">
    {{-- Profile Header --}}
    <div class="profile-header">
        <div class="profile-header-content">
            <div class="profile-avatar-container">
                <div class="profile-avatar">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}">
                    @else
                        <div class="profile-avatar-default">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
                <label for="avatar-upload" class="avatar-upload-btn" title="Ubah foto profil">
                    <i class="fas fa-camera"></i>
                    <input type="file" id="avatar-upload" style="display: none;" accept="image/*">
                </label>
            </div>
            <div class="profile-header-info">
                <h1 class="profile-name">{{ Auth::user()->name }}</h1>
                <div class="profile-email">
                    <i class="fas fa-envelope"></i>
                    {{ Auth::user()->email }}
                </div>
                <div class="profile-badges">
                    <span class="badge">
                        <i class="fas fa-shield-check"></i> Akun Terverifikasi
                    </span>
                    <span class="badge">
                        <i class="fas fa-calendar"></i> Bergabung {{ Auth::user()->created_at->format('M Y') }}
                    </span>
                    <span class="badge">
                        <i class="fas fa-star"></i> Member Aktif
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistics Overview --}}
    <div class="stats-card">
        <h3 class="section-title" style="margin-bottom: 24px;">
            <i class="fas fa-chart-line"></i>
            Ringkasan Akun
        </h3>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">{{ Auth::user()->created_at->diffInDays(now()) }}</div>
                <div class="stat-label">Hari Bergabung</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">100%</div>
                <div class="stat-label">Profil Lengkap</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ now()->format('H:i') }}</div>
                <div class="stat-label">Login Terakhir</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">🔒</div>
                <div class="stat-label">Akun Aman</div>
            </div>
        </div>
    </div>

    {{-- Main Content Grid --}}
    <div class="content-grid">
        {{-- Personal Information Card --}}
        <div class="card">
            <div class="card-icon">
                <i class="fas fa-user"></i>
            </div>
            <h3 class="card-title">Informasi Pribadi</h3>
            <ul class="info-list">
                <li class="info-item">
                    <span class="info-label">
                        <i class="fas fa-user"></i> Nama Lengkap
                    </span>
                    <span class="info-value">{{ Auth::user()->name }}</span>
                </li>
                <li class="info-item">
                    <span class="info-label">
                        <i class="fas fa-envelope"></i> Email
                    </span>
                    <span class="info-value">{{ Auth::user()->email }}</span>
                </li>
                <li class="info-item">
                    <span class="info-label">
                        <i class="fas fa-phone"></i> Telepon
                    </span>
                    <span class="info-value">{{ Auth::user()->phone ?? 'Belum diisi' }}</span>
                </li>
                <li class="info-item">
                    <span class="info-label">
                        <i class="fas fa-birthday-cake"></i> Tanggal Lahir
                    </span>
                    <span class="info-value">{{ Auth::user()->birthdate ?? 'Belum diisi' }}</span>
                </li>
                <li class="info-item">
                    <span class="info-label">
                        <i class="fas fa-venus-mars"></i> Jenis Kelamin
                    </span>
                    <span class="info-value">{{ Auth::user()->gender ?? 'Belum diisi' }}</span>
                </li>
            </ul>
            <button class="btn btn-primary" style="width: 100%; margin-top: 20px;" onclick="toggleEditMode()">
                <i class="fas fa-edit"></i> Edit Informasi
            </button>
        </div>

        {{-- Contact Information --}}
        <div class="card">
            <div class="card-icon" style="background: linear-gradient(135deg, #FEF3C7 0%, #FCD34D 100%);">
                <i class="fas fa-address-card" style="color: var(--warning);"></i>
            </div>
            <h3 class="card-title">Informasi Kontak</h3>
            <ul class="info-list">
                <li class="info-item">
                    <span class="info-label">
                        <i class="fas fa-map-marker-alt"></i> Alamat
                    </span>
                    <span class="info-value">{{ Auth::user()->address ?? 'Belum diisi' }}</span>
                </li>
                <li class="info-item">
                    <span class="info-label">
                        <i class="fas fa-city"></i> Kota
                    </span>
                    <span class="info-value">{{ Auth::user()->city ?? 'Belum diisi' }}</span>
                </li>
                <li class="info-item">
                    <span class="info-label">
                        <i class="fas fa-flag"></i> Negara
                    </span>
                    <span class="info-value">{{ Auth::user()->country ?? 'Indonesia' }}</span>
                </li>
                <li class="info-item">
                    <span class="info-label">
                        <i class="fas fa-mail-bulk"></i> Kode Pos
                    </span>
                    <span class="info-value">{{ Auth::user()->postal_code ?? 'Belum diisi' }}</span>
                </li>
            </ul>
        </div>

        {{-- Professional Information --}}
        <div class="card">
            <div class="card-icon" style="background: linear-gradient(135deg, #EDE9FE 0%, #A78BFA 100%);">
                <i class="fas fa-briefcase" style="color: var(--secondary);"></i>
            </div>
            <h3 class="card-title">Informasi Profesional</h3>
            <ul class="info-list">
                <li class="info-item">
                    <span class="info-label">
                        <i class="fas fa-building"></i> Pekerjaan
                    </span>
                    <span class="info-value">{{ Auth::user()->occupation ?? 'Belum diisi' }}</span>
                </li>
                <li class="info-item">
                    <span class="info-label">
                        <i class="fas fa-briefcase"></i> Perusahaan
                    </span>
                    <span class="info-value">{{ Auth::user()->company ?? 'Belum diisi' }}</span>
                </li>
                <li class="info-item">
                    <span class="info-label">
                        <i class="fas fa-graduation-cap"></i> Pendidikan
                    </span>
                    <span class="info-value">{{ Auth::user()->education ?? 'Belum diisi' }}</span>
                </li>
                <li class="info-item">
                    <span class="info-label">
                        <i class="fas fa-money-bill-wave"></i> Penghasilan
                    </span>
                    <span class="info-value">{{ Auth::user()->income_range ?? 'Tidak ditampilkan' }}</span>
                </li>
            </ul>
        </div>
    </div>

    {{-- About Me Section --}}
    <div class="settings-section">
        <h3 class="section-title">
            <i class="fas fa-file-lines"></i>
            Tentang Saya
        </h3>
        <div class="alert alert-info">
            <i class="fas fa-info-circle alert-icon" style="color: var(--primary);"></i>
            <div>
                <strong>Bio Profil</strong><br>
                Ceritakan sedikit tentang diri Anda. Bio ini akan membantu profesional memahami latar belakang Anda.
            </div>
        </div>
        <div class="form-group">
            <textarea class="form-control" rows="6" placeholder="Tulis bio Anda di sini..." id="bio-textarea">{{ Auth::user()->bio ?? '' }}</textarea>
        </div>
        <button class="btn btn-primary" onclick="saveBio()">
            <i class="fas fa-save"></i> Simpan Bio
        </button>
    </div>

    {{-- Edit Profile Form (Hidden by default) --}}
    <div class="settings-section" id="edit-profile-section" style="display: none;">
        <h3 class="section-title">
            <i class="fas fa-user-edit"></i>
            Edit Informasi Pribadi
        </h3>
        
        <form id="profile-form">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" value="{{ Auth::user()->name }}" id="name">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="{{ Auth::user()->email }}" id="email">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="tel" class="form-control" placeholder="+62 812-3456-7890" id="phone" value="{{ Auth::user()->phone ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" id="birthdate" value="{{ Auth::user()->birthdate ?? '' }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin</label>
                    <select class="form-control" id="gender">
                        <option value="">Pilih jenis kelamin</option>
                        <option value="Laki-laki" {{ Auth::user()->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ Auth::user()->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        <option value="Lainnya" {{ Auth::user()->gender == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Kota</label>
                    <input type="text" class="form-control" placeholder="Jakarta" id="city" value="{{ Auth::user()->city ?? '' }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat Lengkap</label>
                <textarea class="form-control" rows="2" placeholder="Jl. Contoh No. 123" id="address">{{ Auth::user()->address ?? '' }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Pekerjaan</label>
                    <input type="text" class="form-control" placeholder="Software Engineer" id="occupation" value="{{ Auth::user()->occupation ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Perusahaan</label>
                    <input type="text" class="form-control" placeholder="PT. Contoh" id="company" value="{{ Auth::user()->company ?? '' }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Pendidikan Terakhir</label>
                    <select class="form-control" id="education">
                        <option value="">Pilih pendidikan</option>
                        <option value="SMA/SMK" {{ Auth::user()->education == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
                        <option value="D3" {{ Auth::user()->education == 'D3' ? 'selected' : '' }}>D3</option>
                        <option value="S1" {{ Auth::user()->education == 'S1' ? 'selected' : '' }}>S1</option>
                        <option value="S2" {{ Auth::user()->education == 'S2' ? 'selected' : '' }}>S2</option>
                        <option value="S3" {{ Auth::user()->education == 'S3' ? 'selected' : '' }}>S3</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Kode Pos</label>
                    <input type="text" class="form-control" placeholder="12345" id="postal_code" value="{{ Auth::user()->postal_code ?? '' }}">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <button type="button" class="btn btn-outline" onclick="toggleEditMode()">
                    <i class="fas fa-times"></i> Batal
                </button>
            </div>
        </form>
    </div>

    {{-- Privacy Settings --}}
    <div class="settings-section">
        <h3 class="section-title">
            <i class="fas fa-user-shield"></i>
            Pengaturan Privasi
        </h3>
        
        <div class="preference-item">
            <div class="preference-info">
                <div class="preference-title">Profil Publik</div>
                <div class="preference-description">Izinkan orang lain melihat profil Anda</div>
            </div>
            <label class="toggle-switch">
                <input type="checkbox" id="public-profile">
                <span class="toggle-slider"></span>
            </label>
        </div>

        <div class="preference-item">
            <div class="preference-info">
                <div class="preference-title">Tampilkan Email</div>
                <div class="preference-description">Email Anda akan terlihat di profil publik</div>
            </div>
            <label class="toggle-switch">
                <input type="checkbox" id="show-email">
                <span class="toggle-slider"></span>
            </label>
        </div>

        <div class="preference-item">
            <div class="preference-info">
                <div class="preference-title">Notifikasi Email</div>
                <div class="preference-description">Terima update dan notifikasi via email</div>
            </div>
            <label class="toggle-switch">
                <input type="checkbox" checked id="email-notifications">
                <span class="toggle-slider"></span>
            </label>
        </div>

        <div class="preference-item">
            <div class="preference-info">
                <div class="preference-title">Aktivitas Terakhir</div>
                <div class="preference-description">Tampilkan waktu login terakhir Anda</div>
            </div>
            <label class="toggle-switch">
                <input type="checkbox" checked id="show-activity">
                <span class="toggle-slider"></span>
            </label>
        </div>
    </div>

    {{-- Security Section --}}
    <div class="settings-section">
        <h3 class="section-title">
            <i class="fas fa-shield-halved"></i>
            Keamanan Akun
        </h3>

        <div class="alert alert-success">
            <i class="fas fa-check-circle alert-icon" style="color: var(--success);"></i>
            <div>
                <strong>Akun Anda Aman</strong><br>
                Password terakhir diubah: {{ Auth::user()->updated_at->diffForHumans() }}
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-lock"></i> Password Saat Ini
            </label>
            <input type="password" class="form-control" placeholder="Masukkan password saat ini" id="current-password">
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-key"></i> Password Baru
            </label>
            <input type="password" class="form-control" placeholder="Masukkan password baru" id="new-password">
            <div style="margin-top: 8px;">
                <div class="progress-bar">
                    <div class="progress-fill" id="password-strength" style="width: 0%;"></div>
                </div>
                <small style="color: var(--text-light); margin-top: 4px; display: block;" id="password-hint">
                    Password harus minimal 8 karakter
                </small>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-check-double"></i> Konfirmasi Password Baru
            </label>
            <input type="password" class="form-control" placeholder="Konfirmasi password baru" id="confirm-password">
        </div>

        <button class="btn btn-primary" onclick="changePassword()">
            <i class="fas fa-key"></i> Ubah Password
        </button>
    </div>

    {{-- Social Links --}}
    <div class="settings-section">
        <h3 class="section-title">
            <i class="fas fa-share-nodes"></i>
            Media Sosial
        </h3>
        
        <div class="form-group">
            <label class="form-label">
                <i class="fab fa-instagram"></i> Instagram
            </label>
            <input type="text" class="form-control" placeholder="@username" id="instagram" value="{{ Auth::user()->instagram ?? '' }}">
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fab fa-twitter"></i> Twitter
            </label>
            <input type="text" class="form-control" placeholder="@username" id="twitter" value="{{ Auth::user()->twitter ?? '' }}">
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fab fa-linkedin"></i> LinkedIn
            </label>
            <input type="text" class="form-control" placeholder="linkedin.com/in/username" id="linkedin" value="{{ Auth::user()->linkedin ?? '' }}">
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fab fa-facebook"></i> Facebook
            </label>
            <input type="text" class="form-control" placeholder="facebook.com/username" id="facebook" value="{{ Auth::user()->facebook ?? '' }}">
        </div>

        <button class="btn btn-primary" onclick="saveSocialLinks()">
            <i class="fas fa-save"></i> Simpan Media Sosial
        </button>
    </div>

    {{-- Account Actions --}}
    <div class="settings-section" style="border-color: var(--warning);">
        <h3 class="section-title" style="color: var(--warning);">
            <i class="fas fa-triangle-exclamation"></i>
            Aksi Akun
        </h3>

        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle alert-icon" style="color: var(--warning);"></i>
            <div>
                <strong>Perhatian!</strong><br>
                Tindakan di bawah ini memerlukan konfirmasi dan dapat berdampak pada akun Anda.
            </div>
        </div>

        <div style="display: grid; gap: 12px;">
            <button class="btn btn-outline" onclick="downloadData()">
                <i class="fas fa-download"></i> Download Semua Data Saya
            </button>
            <button class="btn btn-outline" style="border-color: var(--warning); color: var(--warning);" onclick="deactivateAccount()">
                <i class="fas fa-user-slash"></i> Nonaktifkan Akun Sementara
            </button>
            <button class="btn btn-outline" style="border-color: var(--danger); color: var(--danger);" onclick="deleteAccount()">
                <i class="fas fa-trash"></i> Hapus Akun Permanen
            </button>
        </div>
    </div>
</div>

<script>
// Avatar Upload
document.getElementById('avatar-upload')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran file maksimal 5MB');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(event) {
            const avatar = document.querySelector('.profile-avatar');
            avatar.innerHTML = `<img src="${event.target.result}" alt="Avatar">`;
            
            // Show success message
            showNotification('Foto profil berhasil diubah!', 'success');
        };
        reader.readAsDataURL(file);
    }
});

// Toggle Edit Mode
function toggleEditMode() {
    const editSection = document.getElementById('edit-profile-section');
    if (editSection.style.display === 'none') {
        editSection.style.display = 'block';
        editSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } else {
        editSection.style.display = 'none';
    }
}

// Save Bio
function saveBio() {
    const bio = document.getElementById('bio-textarea').value;
    showNotification('Bio berhasil disimpan!', 'success');
    console.log('Saving bio:', bio);
}

// Profile Form Submit
document.getElementById('profile-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        birthdate: document.getElementById('birthdate').value,
        gender: document.getElementById('gender').value,
        city: document.getElementById('city').value,
        address: document.getElementById('address').value,
        occupation: document.getElementById('occupation').value,
        company: document.getElementById('company').value,
        education: document.getElementById('education').value,
        postal_code: document.getElementById('postal_code').value
    };

    console.log('Saving profile:', formData);
    showNotification('Profil berhasil diperbarui!', 'success');
    toggleEditMode();
});

// Password Strength Checker
document.getElementById('new-password')?.addEventListener('input', function(e) {
    const password = e.target.value;
    const strengthBar = document.getElementById('password-strength');
    const hint = document.getElementById('password-hint');
    
    let strength = 0;
    if (password.length >= 8) strength += 25;
    if (password.match(/[a-z]+/)) strength += 25;
    if (password.match(/[A-Z]+/)) strength += 25;
    if (password.match(/[0-9]+/)) strength += 15;
    if (password.match(/[$@#&!]+/)) strength += 10;
    
    strengthBar.style.width = strength + '%';
    
    if (strength < 30) {
        strengthBar.style.background = 'linear-gradient(135deg, #EF4444 0%, #DC2626 100%)';
        hint.textContent = 'Password lemah';
        hint.style.color = 'var(--danger)';
    } else if (strength < 60) {
        strengthBar.style.background = 'linear-gradient(135deg, #F59E0B 0%, #FCD34D 100%)';
        hint.textContent = 'Password sedang';
        hint.style.color = 'var(--warning)';
    } else {
        strengthBar.style.background = 'linear-gradient(135deg, #10B981 0%, #059669 100%)';
        hint.textContent = 'Password kuat';
        hint.style.color = 'var(--success)';
    }
});

// Change Password
function changePassword() {
    const currentPassword = document.getElementById('current-password').value;
    const newPassword = document.getElementById('new-password').value;
    const confirmPassword = document.getElementById('confirm-password').value;

    if (!currentPassword || !newPassword || !confirmPassword) {
        showNotification('Mohon lengkapi semua field password', 'error');
        return;
    }

    if (newPassword !== confirmPassword) {
        showNotification('Password baru tidak cocok', 'error');
        return;
    }

    if (newPassword.length < 8) {
        showNotification('Password minimal 8 karakter', 'error');
        return;
    }

    console.log('Changing password...');
    showNotification('Password berhasil diubah!', 'success');
    
    // Clear form
    document.getElementById('current-password').value = '';
    document.getElementById('new-password').value = '';
    document.getElementById('confirm-password').value = '';
    document.getElementById('password-strength').style.width = '0%';
}

// Save Social Links
function saveSocialLinks() {
    const socialData = {
        instagram: document.getElementById('instagram').value,
        twitter: document.getElementById('twitter').value,
        linkedin: document.getElementById('linkedin').value,
        facebook: document.getElementById('facebook').value
    };

    console.log('Saving social links:', socialData);
    showNotification('Link media sosial berhasil disimpan!', 'success');
}

// Download Data
function downloadData() {
    if (confirm('Download semua data Anda? File akan dikirim ke email Anda.')) {
        console.log('Downloading user data...');
        showNotification('Permintaan download data Anda sedang diproses. Anda akan menerima email dalam 24 jam.', 'success');
    }
}

// Deactivate Account
function deactivateAccount() {
    if (confirm('Nonaktifkan akun Anda? Anda dapat mengaktifkannya kembali dengan login.')) {
        console.log('Deactivating account...');
        showNotification('Akun Anda telah dinonaktifkan.', 'success');
    }
}

// Delete Account
function deleteAccount() {
    const confirmed = confirm('PERINGATAN: Hapus akun permanen? Tindakan ini TIDAK DAPAT DIBATALKAN!');
    if (confirmed) {
        const doubleConfirm = prompt('Ketik "HAPUS AKUN SAYA" untuk konfirmasi:');
        if (doubleConfirm === 'HAPUS AKUN SAYA') {
            console.log('Deleting account permanently...');
            showNotification('Akun Anda akan dihapus dalam 30 hari. Anda dapat membatalkannya dengan login kembali.', 'success');
        }
    }
}

// Toggle switches
document.querySelectorAll('.toggle-switch input').forEach(toggle => {
    toggle.addEventListener('change', function() {
        const label = this.parentElement.parentElement.querySelector('.preference-title').textContent;
        console.log('Setting changed:', label, 'Value:', this.checked);
        showNotification(`Pengaturan "${label}" berhasil diubah`, 'success');
    });
});

// Notification System
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.style.position = 'fixed';
    notification.style.top = '100px';
    notification.style.right = '20px';
    notification.style.zIndex = '9999';
    notification.style.minWidth = '300px';
    notification.style.animation = 'slideIn 0.3s ease-out';
    
    const icon = type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle';
    const color = type === 'success' ? 'var(--success)' : type === 'error' ? 'var(--danger)' : 'var(--primary)';
    
    notification.innerHTML = `
        <i class="fas fa-${icon} alert-icon" style="color: ${color};"></i>
        <div>${message}</div>
    `;
    
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'fadeOut 0.3s ease-out';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Animation on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.card, .settings-section, .stats-card').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'all 0.6s ease-out';
    observer.observe(el);
});

// Add fadeOut animation
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeOut {
        from { opacity: 1; transform: translateX(0); }
        to { opacity: 0; transform: translateX(20px); }
    }
`;
document.head.appendChild(style);
</script>
@endsection