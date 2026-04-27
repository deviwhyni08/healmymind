<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Kami - Mental Health</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #5B8A72;
            --primary-light: #7BA891;
            --primary-dark: #4A7360;
            --secondary: #8B7BA8;
            --accent: #E8B4A8;
            --accent-light: #F5D5CE;
            --background: #FDFBF7;
            --surface: #FFFFFF;
            --text-primary: #2C3E50;
            --text-secondary: #5D6D7E;
            --text-light: #8395A7;
            --success: #6FCF97;
            --border: #E8ECF1;
            --shadow: rgba(0, 0, 0, 0.08);
        }

        body {
            font-family: 'Inter', 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--background);
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Services Section */
        .services-section {
            background: linear-gradient(135deg, #F0F7F4 0%, #E8F3EE 50%, #E3EEF7 100%);
            position: relative;
            overflow: hidden;
            min-height: 100vh;
            padding: 120px 20px 100px;
        }

        /* Animated background elements */
        .bg-decoration {
            position: absolute;
            border-radius: 50%;
            opacity: 0.6;
            animation: float 15s ease-in-out infinite;
        }

        .bg-decoration-1 {
            top: 10%;
            right: 5%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(91, 138, 114, 0.15) 0%, transparent 70%);
            animation-delay: 0s;
        }

        .bg-decoration-2 {
            bottom: 15%;
            left: 8%;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(139, 123, 168, 0.15) 0%, transparent 70%);
            animation-delay: 5s;
        }

        .bg-decoration-3 {
            top: 40%;
            left: 50%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(232, 180, 168, 0.12) 0%, transparent 70%);
            animation-delay: 10s;
        }

        @keyframes float {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            33% {
                transform: translate(30px, -30px) scale(1.1);
            }
            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }
        }

        .container {
            max-width: 1300px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* Section Header */
        .section-header {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 70px;
            animation: fadeInDown 0.8s ease-out;
        }

        .section-header .badge {
            display: inline-block;
            padding: 8px 20px;
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
            color: white;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 20px;
            text-transform: uppercase;
            box-shadow: 0 4px 15px rgba(91, 138, 114, 0.3);
        }

        .section-header h1 {
            font-size: 3.8rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 20px;
            line-height: 1.2;
            letter-spacing: -1px;
        }

        .section-header h1 .highlight {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
        }

        .section-header p {
            font-size: 1.25rem;
            color: var(--text-secondary);
            line-height: 1.8;
            max-width: 650px;
            margin: 0 auto;
        }

        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 35px;
            margin-top: 3rem;
        }

        /* Service Cards */
        .service-card {
            background: white;
            border-radius: 28px;
            padding: 45px 35px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            border: 2px solid transparent;
            display: flex;
            flex-direction: column;
            min-height: 450px;
            animation: fadeInUp 0.8s ease-out both;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        }

        .service-card:nth-child(1) { 
            animation-delay: 0.2s;
            border-color: rgba(91, 138, 114, 0.15);
        }
        .service-card:nth-child(2) { 
            animation-delay: 0.3s;
            border-color: rgba(139, 123, 168, 0.15);
        }
        .service-card:nth-child(3) { 
            animation-delay: 0.4s;
            border-color: rgba(232, 180, 168, 0.15);
        }
        .service-card:nth-child(4) { 
            animation-delay: 0.5s;
            border-color: rgba(111, 207, 151, 0.15);
        }

        /* Gradient top border */
        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 50%, var(--accent) 100%);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        /* Shimmer effect */
        .service-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent 30%,
                rgba(255, 255, 255, 0.4) 50%,
                transparent 70%
            );
            transform: rotate(45deg);
            transition: all 0.8s;
            opacity: 0;
        }

        .service-card:hover::after {
            opacity: 1;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%) translateY(-100%) rotate(45deg);
            }
            100% {
                transform: translateX(100%) translateY(100%) rotate(45deg);
            }
        }

        .service-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 
                0 25px 60px rgba(0, 0, 0, 0.12),
                0 0 0 1px rgba(91, 138, 114, 0.1);
        }

        .service-card:nth-child(1):hover {
            border-color: var(--primary);
        }

        .service-card:nth-child(2):hover {
            border-color: var(--secondary);
        }

        .service-card:nth-child(3):hover {
            border-color: var(--accent);
        }

        .service-card:nth-child(4):hover {
            border-color: var(--success);
        }

        /* Service Icons */
        .service-icon-wrapper {
            margin-bottom: 30px;
            position: relative;
        }

        .service-icon {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
            border-radius: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            box-shadow: 0 12px 30px rgba(91, 138, 114, 0.3);
        }

        .service-card:nth-child(2) .service-icon {
            background: linear-gradient(135deg, #9D8BB5 0%, var(--secondary) 100%);
            box-shadow: 0 12px 30px rgba(139, 123, 168, 0.3);
        }

        .service-card:nth-child(3) .service-icon {
            background: linear-gradient(135deg, var(--accent-light) 0%, var(--accent) 100%);
            box-shadow: 0 12px 30px rgba(232, 180, 168, 0.3);
        }

        .service-card:nth-child(4) .service-icon {
            background: linear-gradient(135deg, #8ADDB1 0%, var(--success) 100%);
            box-shadow: 0 12px 30px rgba(111, 207, 151, 0.3);
        }

        .service-icon::before {
            content: '';
            position: absolute;
            top: -8px;
            left: -8px;
            right: -8px;
            bottom: -8px;
            border-radius: 28px;
            background: inherit;
            opacity: 0;
            transition: all 0.5s ease;
            z-index: -1;
        }

        .service-card:hover .service-icon {
            transform: scale(1.15) rotate(8deg);
            box-shadow: 0 20px 50px rgba(91, 138, 114, 0.5);
        }

        .service-card:nth-child(2):hover .service-icon {
            box-shadow: 0 20px 50px rgba(139, 123, 168, 0.5);
        }

        .service-card:nth-child(3):hover .service-icon {
            box-shadow: 0 20px 50px rgba(232, 180, 168, 0.5);
        }

        .service-card:nth-child(4):hover .service-icon {
            box-shadow: 0 20px 50px rgba(111, 207, 151, 0.5);
        }

        .service-card:hover .service-icon::before {
            opacity: 0.3;
            animation: pulse 2s infinite;
        }

        .service-icon i {
            font-size: 2.2rem;
            color: white;
            position: relative;
            z-index: 1;
        }

        /* Card Content */
        .service-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .service-card h3 {
            color: var(--text-primary);
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            letter-spacing: -0.3px;
        }

        .service-card:hover h3 {
            color: var(--primary);
        }

        .service-card:nth-child(2):hover h3 {
            color: var(--secondary);
        }

        .service-card:nth-child(3):hover h3 {
            color: var(--accent);
        }

        .service-card:nth-child(4):hover h3 {
            color: var(--success);
        }

        .service-card p {
            color: var(--text-secondary);
            line-height: 1.8;
            font-size: 1rem;
            margin-bottom: 30px;
            flex: 1;
        }

        /* Buttons */
        .btn-container {
            margin-top: auto;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border: none;
            padding: 14px 32px;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            border-radius: 14px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(91, 138, 114, 0.35);
            width: 100%;
        }

        .service-card:nth-child(2) .btn {
            background: linear-gradient(135deg, var(--secondary) 0%, #7A6A92 100%);
            box-shadow: 0 6px 20px rgba(139, 123, 168, 0.35);
        }

        .service-card:nth-child(3) .btn {
            background: linear-gradient(135deg, var(--accent) 0%, #D89E92 100%);
            box-shadow: 0 6px 20px rgba(232, 180, 168, 0.35);
        }

        .service-card:nth-child(4) .btn {
            background: linear-gradient(135deg, var(--success) 0%, #5AB584 100%);
            box-shadow: 0 6px 20px rgba(111, 207, 151, 0.35);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.6s;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(91, 138, 114, 0.5);
        }

        .service-card:nth-child(2) .btn:hover {
            box-shadow: 0 10px 30px rgba(139, 123, 168, 0.5);
        }

        .service-card:nth-child(3) .btn:hover {
            box-shadow: 0 10px 30px rgba(232, 180, 168, 0.5);
        }

        .service-card:nth-child(4) .btn:hover {
            box-shadow: 0 10px 30px rgba(111, 207, 151, 0.5);
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:active {
            transform: translateY(-1px);
        }

        .btn i {
            transition: transform 0.3s ease;
        }

        .btn:hover i {
            transform: translateX(4px);
        }

        /* Trust Section */
        .trust-section {
            margin-top: 100px;
            padding: 60px 40px;
            background: white;
            border-radius: 32px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.08);
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }

        .trust-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .trust-header h3 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 10px;
        }

        .trust-header p {
            color: var(--text-secondary);
            font-size: 1.05rem;
        }

        .trust-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
        }

        .trust-item {
            text-align: center;
            padding: 30px 20px;
            background: var(--background);
            border-radius: 20px;
            border: 2px solid var(--border);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .trust-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .trust-item:hover::before {
            transform: scaleX(1);
        }

        .trust-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-light);
        }

        .trust-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .trust-item .number {
            font-size: 2.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            letter-spacing: -1px;
        }

        .trust-item .label {
            font-size: 1rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        /* Animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.3;
            }
            50% {
                transform: scale(1.15);
                opacity: 0.15;
            }
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .trust-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 30px;
            }
        }

        @media (max-width: 768px) {
            .services-section {
                padding: 80px 20px 60px;
            }

            .section-header h1 {
                font-size: 2.8rem;
            }

            .section-header p {
                font-size: 1.1rem;
            }

            .services-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .service-card {
                min-height: auto;
                padding: 35px 25px;
            }

            .service-icon {
                width: 75px;
                height: 75px;
            }

            .service-icon i {
                font-size: 1.8rem;
            }

            .service-card h3 {
                font-size: 1.3rem;
            }

            .trust-section {
                margin-top: 60px;
                padding: 40px 25px;
            }

            .trust-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .bg-decoration {
                display: none;
            }
        }
    </style>
</head>
<body>
    <section class="services-section">
        <!-- Background Decorations -->
        <div class="bg-decoration bg-decoration-1"></div>
        <div class="bg-decoration bg-decoration-2"></div>
        <div class="bg-decoration bg-decoration-3"></div>

        <div class="container">
            <!-- Section Header -->
            <div class="section-header">
                <div class="badge">
                    <i class="fas fa-sparkles"></i> Layanan Profesional
                </div>
                <h1>Layanan <span class="highlight">Terbaik Kami</span></h1>
                <p>
                    Kami hadir dengan dedikasi penuh untuk mendukung perjalanan kesehatan mental Anda melalui berbagai layanan profesional yang dirancang dengan penuh perhatian dan empati.
                </p>
            </div>

            <!-- Services Grid -->
            <div class="services-grid">
                <!-- Konsultasi Psikolog -->
                <div class="service-card">
                    <div class="service-icon-wrapper">
                        <div class="service-icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                    </div>
                    <div class="service-content">
                        <h3>Konsultasi Psikolog</h3>
                        <p>
                            Dapatkan sesi konsultasi privat dengan psikolog profesional bersertifikat untuk membantu memahami dan mengatasi permasalahan mental Anda secara mendalam.
                        </p>
                    </div>
                    <div class="btn-container">
                        <a href="{{ route('test.index') }}" class="btn">
                            <span>Ikuti Tes Sekarang</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Tes Psikologi -->
                <div class="service-card">
                    <div class="service-icon-wrapper">
                        <div class="service-icon">
                            <i class="fas fa-brain"></i>
                        </div>
                    </div>
                    <div class="service-content">
                        <h3>Tes Psikologi</h3>
                        <p>
                            Lakukan tes psikologi komprehensif untuk mengenali potensi diri, kepribadian, dan kondisi mental Anda dengan hasil yang akurat dan terpercaya.
                        </p>
                    </div>
                    <div class="btn-container">
                        <a href="{{ route('test.terapi') }}" class="btn">
                            <span>Ikuti Tes Sekarang</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Kelas Mindfulness -->
                <div class="service-card">
                    <div class="service-icon-wrapper">
                        <div class="service-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                    </div>
                    <div class="service-content">
                        <h3>Kelas Mindfulness</h3>
                        <p>
                            Ikuti kelas mindfulness interaktif untuk melatih kesadaran diri, mengurangi stres, dan menumbuhkan ketenangan batin dalam kehidupan sehari-hari.
                        </p>
                    </div>
                    <div class="btn-container">
                        <a href="{{ route('mindfulness.index') }}" class="btn">
                            <span>Gabung Sekarang</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Artikel Kesehatan Mental -->
                <div class="service-card">
                    <div class="service-icon-wrapper">
                        <div class="service-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                    </div>
                    <div class="service-content">
                        <h3>Artikel & Edukasi</h3>
                        <p>
                            Akses koleksi artikel inspiratif dan edukatif seputar kesehatan mental untuk memperluas wawasan dan menjaga keseimbangan hidup Anda.
                        </p>
                    </div>
                    <div class="btn-container">
                        <a href="{{ route('artikel.index') }}" class="btn">
                            <span>Baca Artikel</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Trust Section -->
            <div class="trust-section">
                <div class="trust-header">
                    <h3>Dipercaya oleh Ribuan Pengguna</h3>
                    <p>Komitmen kami untuk kesehatan mental Anda</p>
                </div>
                <div class="trust-grid">
                    <div class="trust-item">
                        <div class="trust-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="number">8,500+</div>
                        <div class="label">Pengguna Aktif</div>
                    </div>
                    <div class="trust-item">
                        <div class="trust-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="number">4.9/5</div>
                        <div class="label">Rating Kepuasan</div>
                    </div>
                    <div class="trust-item">
                        <div class="trust-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="number">24/7</div>
                        <div class="label">Layanan Tersedia</div>
                    </div>
                    <div class="trust-item">
                        <div class="trust-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="number">75+</div>
                        <div class="label">Psikolog Profesional</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>