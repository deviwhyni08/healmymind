<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal Kesehatan Mental - Informasi terpercaya, artikel berkualitas, dan panduan lengkap tentang kesehatan mental">
    <title>Portal Kesehatan Mental - Informasi Terpercaya</title>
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

        /* Top Notification */
        .top-notification {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 12px 20px;
            text-align: center;
            font-size: 14px;
            font-weight: 500;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px var(--shadow);
        }

        .top-notification i {
            color: var(--accent-light);
            margin-right: 8px;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #F0F7F4 0%, #E8F3EE 50%, #E3EEF7 100%);
            padding: 80px 20px 100px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(91, 138, 114, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 20s ease-in-out infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(139, 123, 168, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 25s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
            color: var(--text-primary);
        }

        .hero-content h1 .highlight {
            color: var(--primary);
            position: relative;
        }

        .hero-content h1 .highlight::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 2px;
        }

        .hero-content p {
            font-size: 1.2rem;
            color: var(--text-secondary);
            margin-bottom: 35px;
            line-height: 1.8;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-cta-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 50px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 32px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(91, 138, 114, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(91, 138, 114, 0.4);
        }

        .btn-outline {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }

        /* Category Navigation */
        .category-nav {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 50px;
        }

        .category-btn {
            padding: 12px 24px;
            background: white;
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .category-btn:hover,
        .category-btn.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(91, 138, 114, 0.3);
        }

        /* Trust Section */
        .trust-section {
            background: white;
            padding: 60px 20px;
            border-top: 1px solid var(--border);
        }

        .trust-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            text-align: center;
        }

        .trust-item h4 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .trust-item p {
            font-size: 0.95rem;
            color: var(--text-secondary);
        }

        /* Articles Section */
        .articles-section {
            padding: 80px 20px;
            background: var(--background);
        }

        .section-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 60px;
        }

        .section-header h2 {
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 15px;
        }

        .section-header p {
            font-size: 1.1rem;
            color: var(--text-secondary);
            line-height: 1.7;
        }

        .articles-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .article-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .article-card::before {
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

        .article-card:hover::before {
            transform: scaleX(1);
        }

        .article-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px var(--shadow);
        }

        .article-image {
            width: 100%;
            height: 200px;
            overflow: hidden;
            position: relative;
            background: var(--border);
        }

        .article-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .article-card:hover .article-image img {
            transform: scale(1.05);
        }

        .article-image::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.2) 100%);
        }

        .article-body {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .article-category {
            display: inline-block;
            background: linear-gradient(135deg, rgba(91, 138, 114, 0.1) 0%, rgba(139, 123, 168, 0.1) 100%);
            color: var(--primary);
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 15px;
            width: fit-content;
        }

        .article-title {
            font-size: 1.3rem;
            color: var(--text-primary);
            margin-bottom: 12px;
            font-weight: 700;
            line-height: 1.4;
        }

        .article-description {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .article-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            font-size: 0.85rem;
        }

        .article-source {
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .article-source i {
            color: var(--primary-light);
        }

        .read-more {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: gap 0.3s ease;
        }

        .read-more:hover {
            gap: 10px;
        }

        /* Stats Section */
        .stats-section {
            background: white;
            padding: 80px 20px;
        }

        .stats-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            text-align: center;
        }

        .stat-item {
            padding: 30px;
            background: linear-gradient(135deg, rgba(91, 138, 114, 0.05) 0%, rgba(139, 123, 168, 0.05) 100%);
            border-radius: 15px;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px var(--shadow);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .stat-icon i {
            font-size: 1.5rem;
            color: white;
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        /* CTA Section */
        .cta-section {
            padding: 100px 20px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .cta-content h2 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .cta-content p {
            font-size: 1.2rem;
            margin-bottom: 40px;
            opacity: 0.95;
            line-height: 1.7;
        }

        .cta-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-white {
            background: white;
            color: var(--primary);
        }

        .btn-white:hover {
            background: var(--accent-light);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        /* Footer */
        .footer {
            background: var(--text-primary);
            color: white;
            padding: 80px 20px 30px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 50px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: var(--accent-light);
        }

        .footer-column p {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.7;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 12px;
        }

        .footer-column ul li a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-column ul li a:hover {
            color: var(--accent-light);
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Loading Spinner */
        .loading {
            text-align: center;
            padding: 40px;
            display: none;
        }

        .spinner {
            border: 4px solid var(--border);
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero-content h1 {
                font-size: 2.8rem;
            }

            .articles-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .trust-container,
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-container {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.2rem;
            }

            .hero-content p {
                font-size: 1rem;
            }

            .section-header h2,
            .cta-content h2 {
                font-size: 2rem;
            }

            .articles-grid {
                grid-template-columns: 1fr;
            }

            .trust-container,
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .category-nav {
                flex-direction: column;
            }

            .category-btn {
                width: 100%;
            }

            .footer-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .hero-cta-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <!-- Top Notification -->
    <div class="top-notification">
        <i class="fas fa-heart"></i>
        <span>Kesehatan mental Anda adalah prioritas kami - Temukan artikel dan informasi terpercaya</span>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1>🧠 Portal <span class="highlight">Kesehatan Mental</span></h1>
                <p>Temukan artikel berkualitas, informasi terpercaya, dan panduan lengkap tentang kesehatan mental dari berbagai sumber terpercaya. Memahami kesehatan mental adalah langkah pertama menuju kehidupan yang lebih seimbang.</p>
                <div class="hero-cta-group">
                    <a href="#articles" class="btn btn-primary">
                        <i class="fas fa-book-open"></i>
                        Jelajahi Artikel
                    </a>
                    <a href="#stats" class="btn btn-outline">
                        <i class="fas fa-chart-line"></i>
                        Lihat Statistik
                    </a>
                </div>
                
                <div class="category-nav">
                    <button class="category-btn active" onclick="filterArticles('semua', event)">
                        <i class="fas fa-th"></i> Semua Artikel
                    </button>
                    <button class="category-btn" onclick="filterArticles('gangguan', event)">
                        <i class="fas fa-heartbeat"></i> Gangguan Mental
                    </button>
                    <button class="category-btn" onclick="filterArticles('psikologi', event)">
                        <i class="fas fa-brain"></i> Psikologi
                    </button>
                    <button class="category-btn" onclick="filterArticles('sosial', event)">
                        <i class="fas fa-users"></i> Isu Sosial
                    </button>
                    <button class="category-btn" onclick="filterArticles('terapi', event)">
                        <i class="fas fa-spa"></i> Terapi & Mindfulness
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Section -->
    <section class="trust-section">
        <div class="trust-container">
            <div class="trust-item fade-in">
                <h4>20+</h4>
                <p>Artikel Berkualitas</p>
            </div>
            <div class="trust-item fade-in">
                <h4>100%</h4>
                <p>Sumber Terpercaya</p>
            </div>
            <div class="trust-item fade-in">
                <h4>5+</h4>
                <p>Kategori Topik</p>
            </div>
            <div class="trust-item fade-in">
                <h4>24/7</h4>
                <p>Akses Informasi</p>
            </div>
        </div>
    </section>

    <!-- Articles Section -->
    <section id="articles" class="articles-section">
        <div class="section-header">
            <h2>Artikel Kesehatan Mental</h2>
            <p>Koleksi artikel pilihan dari berbagai sumber terpercaya untuk membantu Anda memahami dan menjaga kesehatan mental</p>
        </div>

        <div class="articles-grid">
            <!-- Artikel 1: Depresi -->
            <div class="article-card fade-in" data-category="gangguan">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1499209974431-9dddcece7f88?w=800&q=80" alt="Depresi" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Gangguan Mental</span>
                    <h3 class="article-title">Memahami Depresi: Lebih dari Sekadar Sedih</h3>
                    <p class="article-description">
                        Depresi adalah gangguan mental serius yang mempengaruhi jutaan orang. Pelajari gejala, penyebab, dan cara mengatasi depresi dengan pendekatan komprehensif.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-building"></i> UNICEF Indonesia
                        </span>
                        <a href="https://www.unicef.org/indonesia/id/kesehatan-mental/artikel/depresi" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 2: Stress -->
            <div class="article-card fade-in" data-category="gangguan">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=800&q=80" alt="Stress" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Manajemen Stress</span>
                    <h3 class="article-title">Mengelola Stres di Kehidupan Modern</h3>
                    <p class="article-description">
                        Stres adalah respons alami tubuh terhadap tekanan. Temukan cara efektif untuk mengidentifikasi sumber stres dan teknik mengelolanya dalam kehidupan sehari-hari.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-star"></i> Al Wujud
                        </span>
                        <a href="https://www.alwujud.com/id/stress/" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 3: Anxiety -->
            <div class="article-card fade-in" data-category="gangguan">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1584208639156-e850e6e0ccb8?w=800&q=80" alt="Anxiety" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Gangguan Kecemasan</span>
                    <h3 class="article-title">Anxiety: Mengenal Gangguan Kecemasan</h3>
                    <p class="article-description">
                        Gangguan kecemasan lebih dari sekadar khawatir biasa. Pelajari berbagai jenis gangguan kecemasan, gejala, dan pilihan pengobatan yang tersedia.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-hospital"></i> Halodoc
                        </span>
                        <a href="https://www.halodoc.com/artikel/mengenal-anxiety-gangguan-kecemasan-dan-jenis-jenisnya" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 4: Psikologi Pendidikan -->
            <div class="article-card fade-in" data-category="psikologi">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=800&q=80" alt="Psikologi Pendidikan" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Psikologi Pendidikan</span>
                    <h3 class="article-title">Memahami Proses Belajar Manusia</h3>
                    <p class="article-description">
                        Psikologi pendidikan mempelajari bagaimana manusia belajar. Eksplorasi teori pembelajaran, motivasi belajar, dan strategi pengajaran yang efektif.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-university"></i> UNIMMA
                        </span>
                        <a href="https://psikologi.unimma.ac.id/studi-psikologi/psikologi-pendidikan/" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 5: Psikologi Umum -->
            <div class="article-card fade-in" data-category="psikologi">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1516302752625-fcc3c50ae61f?w=800&q=80" alt="Psikologi" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Psikologi</span>
                    <h3 class="article-title">Dasar-Dasar Psikologi & Kesehatan Mental</h3>
                    <p class="article-description">
                        Memahami dasar psikologi membantu mengenal diri sendiri dan orang lain. Pelajari konsep penting dari perkembangan kepribadian hingga kesehatan mental.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-heartbeat"></i> DokterSehat
                        </span>
                        <a href="https://doktersehat.com/psikologi/" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 6: Bullying -->
            <div class="article-card fade-in" data-category="sosial">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1588072432836-e10032774350?w=800&q=80" alt="Bullying" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Isu Sosial</span>
                    <h3 class="article-title">Bullying: Penyebab & Solusinya</h3>
                    <p class="article-description">
                        Bullying mempengaruhi kesehatan mental anak secara serius. Pakar psikologi mengungkap akar masalah dan memberikan solusi praktis untuk mencegahnya.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-graduation-cap"></i> UNESA
                        </span>
                        <a href="https://www.unesa.ac.id/bullying-marak-di-sekolah-pakar-psikologi-anak-unesa-ungkap-penyebab-dan-solusinya" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 7: Trauma -->
            <div class="article-card fade-in" data-category="gangguan">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1545167622-3a6ac756afa4?w=800&q=80" alt="Trauma" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Trauma</span>
                    <h3 class="article-title">Memahami Trauma & Proses Penyembuhannya</h3>
                    <p class="article-description">
                        Trauma dapat meninggalkan bekas mendalam pada kesehatan mental. Kenali berbagai jenis trauma, dampaknya, dan langkah-langkah untuk proses penyembuhan yang sehat.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-heart"></i> Hello Sehat
                        </span>
                        <a href="https://hellosehat.com/mental/gangguan-kecemasan/trauma/" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 8: PTSD -->
            <div class="article-card fade-in" data-category="gangguan">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1527689368864-3a821dbccc34?w=800&q=80" alt="PTSD" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">PTSD</span>
                    <h3 class="article-title">PTSD: Gangguan Stres Pasca Trauma</h3>
                    <p class="article-description">
                        Post-Traumatic Stress Disorder (PTSD) adalah kondisi serius yang berkembang setelah pengalaman traumatis. Kenali gejala, faktor risiko, dan pilihan pengobatan.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-hospital-alt"></i> RSUD Haulus
                        </span>
                        <a href="https://rsudhaulussymaluku.com/artikel/NfOz4I99OZ" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 9: Psikologi Kepribadian -->
            <div class="article-card fade-in" data-category="psikologi">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=800&q=80" alt="Kepribadian" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Kepribadian</span>
                    <h3 class="article-title">Psikologi Kepribadian: Mengenal Diri Sendiri</h3>
                    <p class="article-description">
                        Kepribadian membentuk cara kita berinteraksi dengan dunia. Pelajari teori kepribadian, faktor-faktor yang mempengaruhinya, dan cara memahami karakter diri.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-user-graduate"></i> INCA
                        </span>
                        <a href="https://inca.ac.id/psikologi-kepribadian/" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 10: Psikologi Komunikasi -->
            <div class="article-card fade-in" data-category="sosial">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=800&q=80" alt="Komunikasi" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Hubungan Interpersonal</span>
                    <h3 class="article-title">Psikologi Komunikasi dalam Hubungan</h3>
                    <p class="article-description">
                        Komunikasi efektif adalah kunci hubungan sehat. Pelajari aspek psikologis dalam komunikasi interpersonal, dari bahasa tubuh hingga empati dalam percakapan.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-university"></i> UMSU
                        </span>
                        <a href="https://fisip.umsu.ac.id/psikologi-komunikasi-dalam-hubungan-interpersonal/" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 11: Burnout -->
            <div class="article-card fade-in" data-category="gangguan">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1551836022-4c4c79ecde51?w=800&q=80" alt="Burnout" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Burnout</span>
                    <h3 class="article-title">Burnout: Kelelahan Emosional di Tempat Kerja</h3>
                    <p class="article-description">
                        Burnout adalah kondisi kelelahan fisik, emosional, dan mental akibat stres berkepanjangan. Kenali tanda-tandanya dan pelajari cara mencegah serta mengatasinya.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-briefcase"></i> Kompas
                        </span>
                        <a href="#" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 12: Self-Care -->
            <div class="article-card fade-in" data-category="terapi">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=800&q=80" alt="Self-Care" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Self-Care</span>
                    <h3 class="article-title">Pentingnya Self-Care untuk Kesehatan Mental</h3>
                    <p class="article-description">
                        Self-care bukan sekadar balasan diri, tetapi investasi kesehatan mental jangka panjang. Temukan berbagai praktik self-care yang bisa Anda terapkan setiap hari.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-spa"></i> Wellness
                        </span>
                        <a href="#" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 13: Mindfulness -->
            <div class="article-card fade-in" data-category="terapi">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&q=80" alt="Mindfulness" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Mindfulness</span>
                    <h3 class="article-title">Mindfulness: Hidup di Saat Ini</h3>
                    <p class="article-description">
                        Mindfulness adalah praktik kesadaran penuh terhadap momen saat ini. Pelajari teknik mindfulness yang terbukti efektif mengurangi stres dan meningkatkan kesejahteraan mental.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-leaf"></i> Mindful Living
                        </span>
                        <a href="#" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 14: Bipolar Disorder -->
            <div class="article-card fade-in" data-category="gangguan">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1542128962-4240dd5de6f8?w=800&q=80" alt="Bipolar" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Gangguan Mood</span>
                    <h3 class="article-title">Memahami Gangguan Bipolar</h3>
                    <p class="article-description">
                        Gangguan bipolar ditandai perubahan mood ekstrem dari mania ke depresi. Pahami gejala, penyebab, dan pentingnya penanganan medis profesional untuk kondisi ini.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-stethoscope"></i> Medical
                        </span>
                        <a href="#" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 15: OCD -->
            <div class="article-card fade-in" data-category="gangguan">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800&q=80" alt="OCD" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">OCD</span>
                    <h3 class="article-title">OCD: Obsessive-Compulsive Disorder</h3>
                    <p class="article-description">
                        OCD adalah gangguan yang ditandai pikiran obsesif dan perilaku kompulsif berulang. Kenali gejala, memahami penyebabnya, dan ketahui pilihan terapi yang tersedia.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-brain"></i> Psychology
                        </span>
                        <a href="#" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 16: Kesehatan Mental Remaja -->
            <div class="article-card fade-in" data-category="sosial">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1517164850305-99a3e65bb47e?w=800&q=80" alt="Remaja" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Remaja</span>
                    <h3 class="article-title">Kesehatan Mental Remaja di Era Digital</h3>
                    <p class="article-description">
                        Remaja menghadapi tantangan unik dalam era digital. Pelajari dampak media sosial, tekanan akademik, dan cara mendukung kesehatan mental generasi muda.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-mobile-alt"></i> Digital Health
                        </span>
                        <a href="#" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 17: Terapi Kognitif Behavioral -->
            <div class="article-card fade-in" data-category="terapi">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=800&q=80" alt="CBT" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Terapi</span>
                    <h3 class="article-title">Terapi Kognitif Behavioral (CBT)</h3>
                    <p class="article-description">
                        CBT adalah terapi berbasis bukti yang efektif untuk berbagai gangguan mental. Pahami bagaimana CBT bekerja mengubah pola pikir dan perilaku negatif.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-user-md"></i> Therapy
                        </span>
                        <a href="#" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 18: Eating Disorders -->
            <div class="article-card fade-in" data-category="gangguan">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1490818387583-1baba5e638af?w=800&q=80" alt="Eating Disorder" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Gangguan Makan</span>
                    <h3 class="article-title">Gangguan Makan & Kesehatan Mental</h3>
                    <p class="article-description">
                        Gangguan makan seperti anoreksia dan bulimia berdampak serius pada kesehatan fisik dan mental. Kenali tanda peringatan dini dan pentingnya intervensi profesional.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-utensils"></i> Health
                        </span>
                        <a href="#" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 19: Stigma Kesehatan Mental -->
            <div class="article-card fade-in" data-category="sosial">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?w=800&q=80" alt="Stigma" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Isu Sosial</span>
                    <h3 class="article-title">Melawan Stigma Kesehatan Mental</h3>
                    <p class="article-description">
                        Stigma masih menjadi penghalang utama dalam mencari bantuan kesehatan mental. Pelajari cara kita bisa bersama-sama menghapus stigma dan menciptakan lingkungan suportif.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-hands-helping"></i> Community
                        </span>
                        <a href="#" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 20: Meditasi -->
            <div class="article-card fade-in" data-category="terapi">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1499209974431-9dddcece7f88?w=800&q=80" alt="Meditasi" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Meditasi</span>
                    <h3 class="article-title">Manfaat Meditasi untuk Kesehatan Mental</h3>
                    <p class="article-description">
                        Meditasi terbukti secara ilmiah mengurangi stres, meningkatkan fokus, dan memperbaiki kesejahteraan emosional. Mulai praktik meditasi dengan panduan sederhana.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-om"></i> Meditation
                        </span>
                        <a href="#" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Artikel 21: Resiliensi -->
            <div class="article-card fade-in" data-category="psikologi">
                <div class="article-image">
                    <img src="https://images.unsplash.com/photo-1552581234-26160f608093?w=800&q=80" alt="Resiliensi" loading="lazy">
                </div>
                <div class="article-body">
                    <span class="article-category">Psikologi Positif</span>
                    <h3 class="article-title">Membangun Resiliensi Mental</h3>
                    <p class="article-description">
                        Resiliensi adalah kemampuan bangkit dari kesulitan. Pelajari strategi membangun ketahanan mental untuk menghadapi tantangan hidup dengan lebih kuat.
                    </p>
                    <div class="article-meta">
                        <span class="article-source">
                            <i class="fas fa-mountain"></i> Resilience
                        </span>
                        <a href="#" target="_blank" class="read-more">
                            Baca <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="loading">
            <div class="spinner"></div>
            <p style="margin-top: 20px; color: var(--text-secondary);">Memuat artikel...</p>
        </div>
    </section>

    <!-- Stats Section -->
    <section id="stats" class="stats-section">
        <div class="section-header">
            <h2>Fakta Kesehatan Mental</h2>
            <p>Data dan statistik penting tentang kesehatan mental yang perlu Anda ketahui</p>
        </div>
        <div class="stats-grid">
            <div class="stat-item fade-in">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">1/4</div>
                <div class="stat-label">Orang mengalami masalah mental dalam hidupnya</div>
            </div>
            <div class="stat-item fade-in">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-number">75%</div>
                <div class="stat-label">Gangguan mental dimulai sebelum usia 24 tahun</div>
            </div>
            <div class="stat-item fade-in">
                <div class="stat-icon">
                    <i class="fas fa-globe"></i>
                </div>
                <div class="stat-number">264M</div>
                <div class="stat-label">Orang di dunia mengalami depresi</div>
            </div>
            <div class="stat-item fade-in">
                <div class="stat-icon">
                    <i class="fas fa-phone-volume"></i>
                </div>
                <div class="stat-number">24/7</div>
                <div class="stat-label">Bantuan tersedia kapan saja</div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-content">
            <h2>💚 Butuh Berbicara dengan Seseorang?</h2>
            <p>Jangan ragu untuk mencari bantuan profesional. Kesehatan mental Anda adalah prioritas utama. Tim konselor profesional siap membantu Anda 24 jam setiap hari.</p>
            <div class="cta-buttons">
                <a href="tel:119" class="btn btn-white">
                    <i class="fas fa-phone"></i>
                    Hubungi Hotline 119 ext. 8
                </a>
            </div>
            <p style="margin-top: 25px; font-size: 0.95rem; opacity: 0.9;">
                Layanan konseling profesional tersedia 24 jam setiap hari
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-column">
                <h3>Portal Kesehatan Mental</h3>
                <p>Platform informasi kesehatan mental terpercaya yang menyediakan artikel berkualitas dari berbagai sumber terpercaya untuk membantu Anda memahami dan menjaga kesehatan mental.</p>
            </div>
            <div class="footer-column">
                <h3>Kategori</h3>
                <ul>
                    <li><a href="#"><i class="fas fa-heartbeat"></i> Gangguan Mental</a></li>
                    <li><a href="#"><i class="fas fa-brain"></i> Psikologi</a></li>
                    <li><a href="#"><i class="fas fa-users"></i> Isu Sosial</a></li>
                    <li><a href="#"><i class="fas fa-spa"></i> Terapi & Mindfulness</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Informasi</h3>
                <ul>
                    <li><a href="#">Tentang Kami</a></li>
                    <li><a href="#">Sumber Artikel</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                    <li><a href="#">Disclaimer</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Hubungi Kami</h3>
                <ul>
                    <li><a href="mailto:info@kesehatan-mental.id"><i class="fas fa-envelope"></i> info@kesehatan-mental.id</a></li>
                    <li><a href="tel:+622112345678"><i class="fas fa-phone"></i> +62 21 1234 5678</a></li>
                    <li><a href="#"><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Portal Kesehatan Mental. All rights reserved.</p>
            <p style="margin-top: 10px; font-size: 0.9rem;">Informasi dalam website ini bersifat edukatif dan tidak menggantikan konsultasi medis profesional.</p>
        </div>
    </footer>

    <script>
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Filter articles by category
        function filterArticles(category, event) {
            const cards = document.querySelectorAll('.article-card');
            const buttons = document.querySelectorAll('.category-btn');
            
            // Update active button
            buttons.forEach(btn => btn.classList.remove('active'));
            if (event && event.target) {
                event.target.classList.add('active');
            }
            
            // Filter cards with animation
            cards.forEach(card => {
                if (category === 'semua' || card.dataset.category === category) {
                    card.style.display = 'flex';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.9)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        }

        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        // Observe all fade-in elements
        document.querySelectorAll('.fade-in').forEach(element => {
            observer.observe(element);
        });

        // Add smooth transitions to article cards
        document.querySelectorAll('.article-card').forEach(card => {
            card.style.transition = 'all 0.3s ease';
        });

        // Counter animation for trust section
        function animateCounters() {
            const counters = document.querySelectorAll('.trust-item h4');
            let hasAnimated = false;
            
            const trustObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !hasAnimated) {
                        hasAnimated = true;
                        counters.forEach(counter => {
                            const target = counter.textContent;
                            const isPercentage = target.includes('%');
                            
                            if (isPercentage) {
                                const finalValue = parseInt(target.replace('%', ''));
                                let currentValue = 0;
                                const increment = finalValue / 50;
                                const timer = setInterval(() => {
                                    currentValue += increment;
                                    if (currentValue >= finalValue) {
                                        counter.textContent = target;
                                        clearInterval(timer);
                                    } else {
                                        counter.textContent = Math.floor(currentValue) + '%';
                                    }
                                }, 30);
                            }
                        });
                    }
                });
            }, { threshold: 0.5 });

            const trustSection = document.querySelector('.trust-section');
            if (trustSection) {
                trustObserver.observe(trustSection);
            }
        }

        // Initialize animations
        window.addEventListener('load', () => {
            animateCounters();
        });

        // Add parallax effect to hero section
        let ticking = false;
        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    const scrolled = window.pageYOffset;
                    const hero = document.querySelector('.hero');
                    
                    if (hero && scrolled < hero.offsetHeight) {
                        hero.style.transform = `translateY(${scrolled * 0.3}px)`;
                    }
                    ticking = false;
                });
                ticking = true;
            }
        });

        // Add loading state to buttons
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.getAttribute('href') && this.getAttribute('href').startsWith('#')) {
                    // Allow smooth scroll for anchor links
                    return;
                }
            });
        });

        // Accessibility improvements
        document.querySelectorAll('a, button').forEach(element => {
            if (!element.getAttribute('aria-label') && !element.textContent.trim()) {
                const icon = element.querySelector('i');
                if (icon) {
                    const iconClass = icon.className;
                    let label = 'Link';
                    if (iconClass.includes('phone')) label = 'Hubungi Hotline';
                    else if (iconClass.includes('book')) label = 'Jelajahi Artikel';
                    else if (iconClass.includes('arrow')) label = 'Lihat Detail';
                    element.setAttribute('aria-label', label);
                }
            }
        });

        // Add keyboard navigation support
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Tab') {
                document.body.classList.add('keyboard-nav');
            }
        });

        document.addEventListener('mousedown', function() {
            document.body.classList.remove('keyboard-nav');
        });

        // Search functionality (optional enhancement)
        function searchArticles(query) {
            const cards = document.querySelectorAll('.article-card');
            const searchTerm = query.toLowerCase();
            
            cards.forEach(card => {
                const title = card.querySelector('.article-title').textContent.toLowerCase();
                const description = card.querySelector('.article-description').textContent.toLowerCase();
                const category = card.querySelector('.article-category').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || description.includes(searchTerm) || category.includes(searchTerm)) {
                    card.style.display = 'flex';
                    card.style.opacity = '1';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Scroll to top button (optional)
        const scrollTopBtn = document.createElement('button');
        scrollTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
        scrollTopBtn.className = 'scroll-to-top';
        scrollTopBtn.style.cssText = `
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(91, 138, 114, 0.3);
            transition: all 0.3s ease;
            z-index: 999;
        `;
        document.body.appendChild(scrollTopBtn);

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollTopBtn.style.display = 'flex';
            } else {
                scrollTopBtn.style.display = 'none';
            }
        });

        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        scrollTopBtn.addEventListener('mouseenter', () => {
            scrollTopBtn.style.transform = 'translateY(-5px)';
            scrollTopBtn.style.boxShadow = '0 6px 20px rgba(91, 138, 114, 0.4)';
        });

        scrollTopBtn.addEventListener('mouseleave', () => {
            scrollTopBtn.style.transform = 'translateY(0)';
            scrollTopBtn.style.boxShadow = '0 4px 15px rgba(91, 138, 114, 0.3)';
        });

        // Console message
        console.log('%c🧠 Portal Kesehatan Mental ', 'color: #5B8A72; font-size: 20px; font-weight: bold;');
        console.log('%cTerima kasih telah mengunjungi portal kami!', 'color: #8B7BA8; font-size: 14px;');
        console.log('%cKesehatan mental Anda adalah prioritas kami.', 'color: #5D6D7E; font-size: 12px;');

        // Performance optimization - Lazy loading images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src || img.src;
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[loading="lazy"]').forEach(img => {
                imageObserver.observe(img);
            });
        }

        // Article card click tracking (optional for analytics)
        document.querySelectorAll('.article-card').forEach(card => {
            card.addEventListener('click', function(e) {
                if (!e.target.closest('.read-more')) {
                    const link = this.querySelector('.read-more');
                    if (link) {
                        window.open(link.href, '_blank');
                    }
                }
            });
        });

        // Prevent right-click on images (optional protection)
        document.querySelectorAll('.article-image img').forEach(img => {
            img.addEventListener('contextmenu', (e) => {
                e.preventDefault();
                return false;
            });
        });

        // Dynamic year in footer
        const currentYear = new Date().getFullYear();
        const yearElements = document.querySelectorAll('.footer-bottom p');
        if (yearElements.length > 0) {
            yearElements[0].textContent = yearElements[0].textContent.replace('2024', currentYear);
        }

        // Add smooth reveal animation on page load
        window.addEventListener('load', () => {
            document.body.style.opacity = '0';
            setTimeout(() => {
                document.body.style.transition = 'opacity 0.5s ease';
                document.body.style.opacity = '1';
            }, 100);
        });

        // Error handling for external links
        document.querySelectorAll('a[target="_blank"]').forEach(link => {
            link.addEventListener('click', function(e) {
                try {
                    // Link tracking could go here
                    console.log('Opening external link:', this.href);
                } catch (error) {
                    console.error('Error opening link:', error);
                }
            });
        });

        // Mobile menu toggle (if needed in future)
        const mobileMenuToggle = () => {
            // Placeholder for mobile menu functionality
            console.log('Mobile menu toggle');
        };

        // Detect if user prefers reduced motion
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion) {
            // Disable animations for users who prefer reduced motion
            document.querySelectorAll('.fade-in').forEach(el => {
                el.style.transition = 'none';
                el.classList.add('visible');
            });
        }

        // Service Worker registration (for PWA capabilities - optional)
        if ('serviceWorker' in navigator) {
            // Uncomment to enable PWA
            // navigator.serviceWorker.register('/sw.js').then(() => {
            //     console.log('Service Worker registered successfully');
            // }).catch(err => {
            //     console.log('Service Worker registration failed:', err);
            // });
        }
    </script>
</body>
</html>