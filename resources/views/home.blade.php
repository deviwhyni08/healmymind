<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heal My Mind - Platform Kesehatan Mental Terpercaya</title>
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
            --secondary-light: #A78BFA;
            --accent: #F59E0B;
            --accent-light: #FCD34D;
            --success: #10B981;
            --background: #F8FAFC;
            --surface: #FFFFFF;
            --text-primary: #0F172A;
            --text-secondary: #475569;
            --text-light: #94A3B8;
            --border: #E2E8F0;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 20px 40px rgba(0, 0, 0, 0.1);
            --gradient-primary: linear-gradient(135deg, #0D9488 0%, #14B8A6 100%);
            --gradient-secondary: linear-gradient(135deg, #7C3AED 0%, #A78BFA 100%);
            --gradient-warm: linear-gradient(135deg, #F59E0B 0%, #FCD34D 100%);
            --gradient-hero: linear-gradient(135deg, #0D9488 0%, #14B8A6 50%, #7C3AED 100%);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--background);
            color: var(--text-primary);
            line-height: 1.7;
            overflow-x: hidden;
        }

        /* Top Banner */
        .top-banner {
            background: var(--gradient-hero);
            color: white;
            padding: 16px 24px;
            text-align: center;
            font-size: 0.95rem;
            font-weight: 600;
            position: relative;
            overflow: hidden;
        }

        .top-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            to { left: 100%; }
        }

        .banner-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }

        .banner-icon {
            font-size: 1.3rem;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        /* Navigation */
        .navbar {
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 20px 0;
            z-index: 999;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            padding: 14px 0;
            box-shadow: var(--shadow-lg);
            background: rgba(255, 255, 255, 0.98);
        }

        .nav-container {
            max-width: 1320px;
            margin: 0 auto;
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 1.7rem;
            font-weight: 900;
            color: var(--primary);
            text-decoration: none;
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: var(--gradient-primary);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: 0 4px 14px rgba(13, 148, 136, 0.3);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 40px;
            list-style: none;
        }

        .nav-links a {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 700;
            font-size: 0.98rem;
            transition: all 0.3s ease;
            position: relative;
            padding: 10px 0;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: var(--gradient-primary);
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-cta {
            display: flex;
            gap: 14px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 32px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 4px 20px rgba(13, 148, 136, 0.35);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(13, 148, 136, 0.45);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .btn-white {
            background: white;
            color: var(--primary);
            box-shadow: var(--shadow-md);
        }

        .btn-white:hover {
            background: var(--primary-lighter);
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero {
            padding: 120px 32px 140px;
            background: linear-gradient(135deg, #E0F2FE 0%, #F0FDFA 30%, #F5F3FF 70%, #FAE8FF 100%);
            position: relative;
            overflow: hidden;
        }

        .hero::before,
        .hero::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
        }

        .hero::before {
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(13, 148, 136, 0.2), transparent 70%);
            top: -250px;
            right: -150px;
            animation: float 20s ease-in-out infinite;
        }

        .hero::after {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.15), transparent 70%);
            bottom: -200px;
            left: -150px;
            animation: float 25s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(50px, -50px) rotate(120deg); }
            66% { transform: translate(-40px, 40px) rotate(240deg); }
        }

        .hero-container {
            max-width: 1320px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 100px;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-content {
            animation: slideInLeft 0.9s ease-out;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-60px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            background: white;
            border-radius: 30px;
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 28px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 2px solid var(--primary-lighter);
        }

        .hero-content h1 {
            font-size: 4.5rem;
            font-weight: 900;
            line-height: 1.12;
            margin-bottom: 28px;
            color: var(--text-primary);
            letter-spacing: -0.04em;
        }

        .gradient-text {
            background: var(--gradient-hero);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientShift 3s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% { filter: hue-rotate(0deg); }
            50% { filter: hue-rotate(10deg); }
        }

        .hero-content p {
            font-size: 1.3rem;
            color: var(--text-secondary);
            margin-bottom: 44px;
            line-height: 1.85;
            max-width: 580px;
        }

        .hero-buttons {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 56px;
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px 24px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 2px solid var(--border);
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-light);
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            background: var(--primary-lighter);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.3rem;
        }

        .stat-info strong {
            display: block;
            font-size: 1.7rem;
            font-weight: 900;
            color: var(--text-primary);
            line-height: 1;
        }

        .stat-info span {
            font-size: 0.88rem;
            color: var(--text-secondary);
            font-weight: 600;
        }

        /* Chat Card */
        .chat-card {
            background: white;
            border-radius: 32px;
            padding: 36px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
            position: relative;
            animation: slideInRight 0.9s ease-out;
            border: 3px solid transparent;
            background-clip: padding-box;
        }

        .chat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-hero);
            border-radius: 32px 32px 0 0;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(60px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .chat-header {
            display: flex;
            align-items: center;
            gap: 18px;
            padding-bottom: 26px;
            border-bottom: 2px solid var(--border);
            margin-bottom: 26px;
        }

        .therapist-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 20px rgba(124, 58, 237, 0.3);
            border: 3px solid white;
        }

        .therapist-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .status-indicator {
            position: absolute;
            bottom: 3px;
            right: 3px;
            width: 16px;
            height: 16px;
            background: var(--success);
            border: 3px solid white;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.15); opacity: 0.85; }
        }

        .therapist-info h3 {
            font-size: 1.3rem;
            color: var(--text-primary);
            margin-bottom: 6px;
            font-weight: 800;
        }

        .therapist-info p {
            font-size: 0.92rem;
            color: var(--text-light);
            font-weight: 600;
        }

        .online-badge {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 8px 18px;
            background: #DCFCE7;
            color: var(--success);
            border-radius: 24px;
            font-size: 0.88rem;
            font-weight: 700;
        }

        .chat-messages {
            display: flex;
            flex-direction: column;
            gap: 18px;
            max-height: 400px;
            overflow-y: auto;
            padding-right: 10px;
        }

        .chat-messages::-webkit-scrollbar {
            width: 7px;
        }

        .chat-messages::-webkit-scrollbar-track {
            background: var(--background);
            border-radius: 10px;
        }

        .chat-messages::-webkit-scrollbar-thumb {
            background: var(--primary-light);
            border-radius: 10px;
        }

        .message {
            padding: 18px 24px;
            border-radius: 20px;
            max-width: 87%;
            font-size: 0.98rem;
            line-height: 1.65;
            animation: messageSlide 0.5s ease;
        }

        @keyframes messageSlide {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.user {
            background: var(--primary-lighter);
            color: var(--text-primary);
            align-self: flex-end;
            border-bottom-right-radius: 6px;
            border: 2px solid var(--primary-light);
        }

        .message.therapist {
            background: var(--gradient-primary);
            color: white;
            align-self: flex-start;
            border-bottom-left-radius: 6px;
            box-shadow: 0 4px 14px rgba(13, 148, 136, 0.25);
        }

        /* Trust Section */
        .trust-section {
            padding: 90px 32px;
            background: white;
        }

        .trust-container {
            max-width: 1320px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
        }

        .trust-card {
            text-align: center;
            padding: 40px 28px;
            background: linear-gradient(135deg, #F8FAFC 0%, #FFFFFF 100%);
            border-radius: 24px;
            border: 2px solid var(--border);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .trust-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 0;
            background: var(--gradient-primary);
            transition: height 0.4s ease;
        }

        .trust-card:hover {
            transform: translateY(-8px);
            border-color: var(--primary);
            box-shadow: 0 12px 40px rgba(13, 148, 136, 0.15);
        }

        .trust-card:hover::before {
            height: 5px;
        }

        .trust-number {
            font-size: 3.8rem;
            font-weight: 900;
            background: var(--gradient-hero);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 14px;
            display: block;
            line-height: 1;
        }

        .trust-label {
            font-size: 1.05rem;
            color: var(--text-secondary);
            font-weight: 700;
        }

        /* Services Section */
        .services {
            padding: 130px 32px;
            background: var(--background);
        }

        .section-header {
            text-align: center;
            max-width: 850px;
            margin: 0 auto 90px;
        }

        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 28px;
            background: white;
            border: 2px solid var(--primary-light);
            border-radius: 30px;
            font-size: 0.92rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 28px;
            box-shadow: 0 4px 16px rgba(13, 148, 136, 0.1);
        }

        .section-header h2 {
            font-size: 3.5rem;
            font-weight: 900;
            color: var(--text-primary);
            margin-bottom: 24px;
            letter-spacing: -0.03em;
            line-height: 1.18;
        }

        .section-header p {
            font-size: 1.25rem;
            color: var(--text-secondary);
            line-height: 1.85;
        }

        .services-grid {
            max-width: 1320px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 36px;
        }

        .service-card {
            background: white;
            padding: 44px 36px;
            border-radius: 28px;
            border: 2px solid var(--border);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 0;
            background: var(--gradient-hero);
            transition: height 0.4s ease;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
            border-color: transparent;
        }

        .service-card:hover::before {
            height: 7px;
        }

        .service-icon-wrapper {
            width: 88px;
            height: 88px;
            background: var(--primary-lighter);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            transition: all 0.4s ease;
        }

        .service-card:hover .service-icon-wrapper {
            background: var(--gradient-primary);
            transform: scale(1.08) rotate(6deg);
        }

        .service-icon-wrapper i {
            font-size: 2.4rem;
            color: var(--primary);
            transition: color 0.4s ease;
        }

        .service-card:hover .service-icon-wrapper i {
            color: white;
        }

        .service-card h3 {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 16px;
        }

        .service-card p {
            color: var(--text-secondary);
            line-height: 1.75;
            margin-bottom: 26px;
            font-size: 1.02rem;
        }

        .service-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--primary);
            font-weight: 800;
            text-decoration: none;
            font-size: 0.98rem;
            transition: gap 0.3s ease;
        }

        .service-link:hover {
            gap: 16px;
        }

        /* Why Section */
        .why-section {
            padding: 130px 32px;
            background: white;
        }

        .why-container {
            max-width: 1320px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 100px;
            align-items: center;
        }

        .why-visual {
            position: relative;
        }

        .visual-main {
            width: 100%;
            aspect-ratio: 1;
            background: #F8FAFC;
            border-radius: 36px;
            overflow: hidden;
            box-shadow: none;
            position: relative;
        }

        .visual-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .visual-badge {
            position: absolute;
            bottom: 36px;
            right: 36px;
            background: #F8FAFC; /* samakan dengan background utama */
            padding: 24px 32px;
            border-radius: 24px;
            box-shadow: none;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .badge-icon-wrapper {
            width: 62px;
            height: 62px;
            background: var(--gradient-warm);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
        }

        .badge-content strong {
            display: block;
            font-size: 2.2rem;
            color: var(--text-primary);
            font-weight: 900;
            line-height: 1;
        }

        .badge-content span {
            font-size: 0.9rem;
            color: var(--text-secondary);
            font-weight: 700;
        }

        .why-content h2 {
            font-size: 3.2rem;
            font-weight: 900;
            color: var(--text-primary);
            margin-bottom: 26px;
            letter-spacing: -0.03em;
            line-height: 1.18;
        }

        .why-content > p {
            font-size: 1.2rem;
            color: var(--text-secondary);
            line-height: 1.85;
            margin-bottom: 44px;
        }

        .features-grid {
            display: grid;
            gap: 22px;
        }

        .feature-card {
            display: flex;
            gap: 22px;
            padding: 32px;
            background: var(--background);
            border-radius: 24px;
            border: 2px solid var(--border);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            background: white;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            border-color: var(--primary);
            transform: translateX(10px);
        }

        .feature-icon-box {
            width: 62px;
            height: 62px;
            background: var(--gradient-primary);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .feature-icon-box i {
            color: white;
            font-size: 1.5rem;
        }

        .feature-text h4 {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 10px;
        }

        .feature-text p {
            font-size: 0.98rem;
            color: var(--text-secondary);
            line-height: 1.7;
        }

        /* Testimonials */
        .testimonials {
            padding: 130px 32px;
            background: var(--background);
        }

        .testimonials-grid {
            max-width: 1320px;
            margin: 70px auto 0;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 36px;
        }

        .testimonial-card {
            background: white;
            padding: 48px;
            border-radius: 32px;
            border: 2px solid var(--border);
            position: relative;
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            transform: translateY(-6px);
            border-color: var(--primary-light);
        }

        .quote-icon-box {
            width: 70px;
            height: 70px;
            background: var(--primary-lighter);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
        }

        .quote-icon-box i {
            color: var(--primary);
            font-size: 2rem;
        }

        .testimonial-text {
            font-size: 1.08rem;
            color: var(--text-secondary);
            line-height: 1.85;
            margin-bottom: 36px;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 18px;
            padding-top: 30px;
            border-top: 2px solid var(--border);
        }

        .author-avatar {
            width: 66px;
            height: 66px;
            background: #E0F2FE ;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 900;
            font-size: 1.6rem;
        }

        .author-details h5 {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        .author-details p {
            font-size: 0.92rem;
            color: var(--text-light);
            font-weight: 600;
        }

        /* CTA Section */
        .cta-section {
            padding: 130px 32px;
            background: var(--gradient-hero);
            position: relative;
            overflow: hidden;
        }

        .cta-section::before,
        .cta-section::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
        }

        .cta-section::before {
            width: 650px;
            height: 650px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.18), transparent 70%);
            top: -320px;
            right: -170px;
            animation: float 15s ease-in-out infinite;
        }

        .cta-section::after {
            width: 550px;
            height: 550px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.12), transparent 70%);
            bottom: -270px;
            left: -170px;
            animation: float 20s ease-in-out infinite reverse;
        }

        .cta-container {
            max-width: 950px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .cta-container h2 {
            font-size: 3.8rem;
            font-weight: 900;
            color: white;
            margin-bottom: 26px;
            letter-spacing: -0.03em;
            line-height: 1.18;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .cta-container p {
            font-size: 1.35rem;
            color: rgba(255, 255, 255, 0.97);
            line-height: 1.85;
            margin-bottom: 52px;
            max-width: 750px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-buttons {
            display: flex;
            gap: 18px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Footer */
        .footer {
            background: #0F172A;
            color: rgba(255, 255, 255, 0.9);
            padding: 90px 32px 36px;
        }

        .footer-container {
            max-width: 1320px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 70px;
            margin-bottom: 52px;
        }

        .footer-about h3 {
            font-size: 1.6rem;
            margin-bottom: 22px;
            color: white;
            font-weight: 900;
        }

        .footer-about p {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.85;
            margin-bottom: 26px;
            font-size: 1.02rem;
        }

        .footer-column h4 {
            font-size: 1.15rem;
            margin-bottom: 22px;
            color: white;
            font-weight: 800;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 16px;
        }

        .footer-column ul li a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 11px;
            font-size: 0.98rem;
        }

        .footer-column ul li a:hover {
            color: var(--accent-light);
            transform: translateX(6px);
        }

        .footer-bottom {
            max-width: 1320px;
            margin: 0 auto;
            padding-top: 36px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.92rem;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero-container,
            .why-container {
                grid-template-columns: 1fr;
                gap: 70px;
            }

            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .trust-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .testimonials-grid {
                grid-template-columns: 1fr;
            }

            .footer-container {
                grid-template-columns: 1fr 1fr;
            }

            .nav-links {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.8rem;
            }

            .section-header h2,
            .why-content h2,
            .cta-container h2 {
                font-size: 2.2rem;
            }

            .services-grid,
            .trust-container {
                grid-template-columns: 1fr;
            }

            .hero-stats {
                flex-direction: column;
                gap: 24px;
            }

            .footer-container {
                grid-template-columns: 1fr;
            }
        }

        /* Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>

    <!-- Top Banner -->
    <div class="top-banner">
        <div class="banner-content">
            <i class="fas fa-gift banner-icon"></i>
            <span>🎉 Dapatkan konsultasi gratis 15 menit dengan psikolog profesional kami!</span>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="#" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-heart-pulse"></i>
                </div>
                <span>Heal My Mind</span>
            </a>
            <ul class="nav-links">
                <li><a href="#services">Layanan</a></li>
                <li><a href="#why">Tentang</a></li>
                <li><a href="#testimonials">Testimoni</a></li>
                <li><a href="{{ route('artikel.index') }}">Artikel</a></li>
            </ul>
            <div class="nav-cta">
            @auth
                <a href="{{ route('profile.index') }}" class="btn btn-outline">
                    <i class="fas fa-user-circle"></i>
                    {{ Auth::user()->name }}
                </a>
                <a href="{{ route('logout') }}" class="btn btn-primary" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline">
                    <i class="fas fa-sign-in-alt"></i>
                    Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i>
                    Daftar
                </a>
            @endauth
        </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-star"></i>
                    Platform Kesehatan Mental #1 di Indonesia
                </div>
                <h1>
                    Kesehatan Mental Anda,<br>
                    <span class="gradient-text">Prioritas Utama Kami</span>
                </h1>
                <p>Platform kesehatan mental terpercaya dengan psikolog profesional bersertifikat. Dapatkan terapi online, tes psikologi komprehensif, dan program mindfulness yang dirancang khusus untuk kesejahteraan Anda.</p>
                <div class="hero-buttons">
                    <a href="{{ route('test.index') }}" class="btn btn-primary">
                        <i class="fas fa-calendar-alt"></i>
                        Konsultasi Gratis
                    </a>
                    <a href="#services" class="btn btn-outline">
                        <i class="fas fa-compass"></i>
                        Jelajahi Layanan
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <strong>115K+</strong>
                            <span>Klien Terpuaskan</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-info">
                            <strong>4.9/5</strong>
                            <span>Rating Kepuasan</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="chat-card">
                <div class="chat-header">
                    <div class="therapist-avatar">
                        <img src="/images/home.png" alt="Dr. Sarah Wijaya">
                        <span class="status-indicator"></span>
                    </div>
                    <div class="therapist-info">
                        <h3>Dr. Sarah Wijaya, M.Psi</h3>
                        <p>Psikolog Klinis • 8 Tahun Pengalaman</p>
                    </div>
                    <div class="online-badge">
                        <i class="fas fa-circle"></i>
                        Online
                    </div>
                </div>
                <div class="chat-messages">
                    <div class="message user">
                        Saya akhir-akhir ini merasa cemas dan sulit tidur 😔
                    </div>
                    <div class="message therapist">
                        Terima kasih sudah berbagi 🌿 Perasaan yang Anda alami sangat wajar. Mari kita pahami bersama dengan pendekatan yang tepat.
                    </div>
                    <div class="message user">
                        Kadang saya juga sulit fokus saat bekerja...
                    </div>
                    <div class="message therapist">
                        Saya mengerti 💚 Kita akan eksplorasi pola rutinitas Anda untuk menemukan solusi yang efektif dan berkelanjutan.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Section -->
    <section class="trust-section">
        <div class="trust-container">
            <div class="trust-card fade-in">
                <span class="trust-number">1,200+</span>
                <span class="trust-label">Psikolog Profesional</span>
            </div>
            <div class="trust-card fade-in">
                <span class="trust-number">115K+</span>
                <span class="trust-label">Klien Terpuaskan</span>
            </div>
            <div class="trust-card fade-in">
                <span class="trust-number">250K+</span>
                <span class="trust-label">Jam Konsultasi</span>
            </div>
            <div class="trust-card fade-in">
                <span class="trust-number">4.9/5</span>
                <span class="trust-label">Rating Kepuasan</span>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services">
        <div class="section-header fade-in">
            <div class="section-badge">
                <i class="fas fa-sparkles"></i>
                Layanan Kami
            </div>
            <h2>Solusi Kesehatan Mental Terlengkap</h2>
            <p>Kami menyediakan berbagai layanan profesional yang dirancang untuk membantu Anda mencapai kesejahteraan mental optimal dengan pendekatan yang holistik dan personal.</p>
        </div>
        <div class="services-grid">
            <div class="service-card fade-in">
                <div class="service-icon-wrapper">
                    <i class="fas fa-user-doctor"></i>
                </div>
                <h3>Konsultasi Psikolog</h3>
                <p>Sesi terapi online dengan psikolog berlisensi HIMPSI dan berpengalaman lebih dari 5 tahun. Fleksibel, aman, dan 100% privat.</p>
                <a href="{{ route('test.index') }}" class="service-link">
                    Mulai Konsultasi
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="service-card fade-in">
                <div class="service-icon-wrapper">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h3>Tes Psikologi</h3>
                <p>Berbagai tes psikologi komprehensif untuk memahami kepribadian, kecerdasan emosional, dan potensi diri Anda secara mendalam.</p>
                <a href="{{ route('test.terapi') }}" class="service-link">
                    Mulai Tes
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="service-card fade-in">
                <div class="service-icon-wrapper">
                    <i class="fas fa-spa"></i>
                </div>
                <h3>Program Mindfulness</h3>
                <p>Kelas meditasi dan mindfulness terpandu untuk mengurangi stres, meningkatkan fokus, dan kesejahteraan mental Anda.</p>
                <a href="{{ route('mindfulness.index') }}" class="service-link">
                    Ikuti Program
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="service-card fade-in">
                <div class="service-icon-wrapper">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <h3>Privasi Terjamin</h3>
                <p>Semua data dan sesi Anda dilindungi dengan enkripsi end-to-end sesuai standar internasional dan kode etik psikologi profesional.</p>
                <a href="#" class="service-link">
                    Pelajari Lebih Lanjut
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="service-card fade-in">
                <div class="service-icon-wrapper">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>Dukungan 24/7</h3>
                <p>Tim support profesional kami siap membantu Anda kapan saja melalui live chat, email, atau telepon untuk kebutuhan mendesak.</p>
                <a href="#" class="service-link">
                    Hubungi Support
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="service-card fade-in">
                <div class="service-icon-wrapper">
                    <i class="fas fa-mobile-screen"></i>
                </div>
                <h3>Akses Mudah</h3>
                <p>Akses layanan dari mana saja, kapan saja melalui aplikasi mobile atau website yang user-friendly dan mudah digunakan.</p>
                <a href="#" class="service-link">
                    Download App
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Why Section -->
    <section id="why" class="why-section">
        <div class="why-container">
            <div class="why-visual fade-in">
                <div class="visual-main">
                    <img src="/images/home.png" alt="Dr. Sarah Wijaya">
                </div>
                <div class="visual-badge">
                    <div class="badge-icon-wrapper">
                        <i class="fas fa-award"></i>
                    </div>
                    <div class="badge-content">
                        <strong>98%</strong>
                        <span>Tingkat Kepuasan</span>
                    </div>
                </div>
            </div>
            
            <div class="why-content">
                <div class="section-badge">
                    <i class="fas fa-star"></i>
                    Mengapa Kami?
                </div>
                <h2>Dipercaya oleh Ribuan Orang untuk Kesehatan Mental Mereka</h2>
                <p>Kami memahami setiap perjalanan kesehatan mental adalah unik. Dengan pendekatan personal dan profesional, kami hadir mendampingi Anda di setiap langkah menuju kesejahteraan optimal.</p>
                
                <div class="features-grid">
                    <div class="feature-card fade-in">
                        <div class="feature-icon-box">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Psikolog Bersertifikat</h4>
                            <p>Semua psikolog kami memiliki lisensi resmi HIMPSI dan pengalaman klinis minimal 5 tahun di bidangnya.</p>
                        </div>
                    </div>
                    
                    <div class="feature-card fade-in">
                        <div class="feature-icon-box">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Jadwal Fleksibel</h4>
                            <p>Konsultasi kapan saja sesuai kebutuhan Anda, termasuk malam hari dan akhir pekan untuk kenyamanan maksimal.</p>
                        </div>
                    </div>
                    
                    <div class="feature-card fade-in">
                        <div class="feature-icon-box">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div class="feature-text">
                            <h4>100% Konfidensial</h4>
                            <p>Privasi Anda adalah prioritas utama dengan enkripsi tingkat bank dan kepatuhan penuh pada etika profesional.</p>
                        </div>
                    </div>
                    
                    <div class="feature-card fade-in">
                        <div class="feature-icon-box">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Pendekatan Holistik</h4>
                            <p>Kombinasi terapi modern dengan teknik mindfulness untuk hasil yang berkelanjutan dan transformatif.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials">
        <div class="section-header fade-in">
            <div class="section-badge">
                <i class="fas fa-comments"></i>
                Testimoni
            </div>
            <h2>Cerita Transformasi Mereka</h2>
            <p>Bergabunglah dengan ribuan orang yang telah menemukan keseimbangan dan kebahagiaan dalam hidup mereka bersama Heal My Mind</p>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card fade-in">
                <div class="quote-icon-box">
                    <i class="fas fa-quote-left"></i>
                </div>
                <p class="testimonial-text">
                    "Dengan jadwal yang sangat padat, saya tidak punya waktu untuk diri sendiri. Berkat terapi online Heal My Mind, saya bisa konsultasi kapan saja. Psikolog saya sangat pengertian dan profesional. Hidup saya jauh lebih seimbang sekarang."
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">N</div>
                    <div class="author-details">
                        <h5>Nursema Nuraini</h5>
                        <p>Business Professional, Jakarta</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card fade-in">
                <div class="quote-icon-box">
                    <i class="fas fa-quote-left"></i>
                </div>
                <p class="testimonial-text">
                    "Setelah mengalami burnout parah di kantor, saya mencoba Heal My Mind. Prosesnya sangat mudah dan nyaman. Sekarang saya punya teknik untuk mengelola stres dan anxiety dengan lebih baik. Terima kasih telah menyelamatkan kesehatan mental saya!"
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">A</div>
                    <div class="author-details">
                        <h5>Andi Prasetyo</h5>
                        <p>Marketing Manager, Jakarta</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-container fade-in">
            <h2>Siap Memulai Perjalanan Kesehatan Mental Anda?</h2>
            <p>Merasa aman, mendapat dukungan profesional, dan mengambil langkah terbaik untuk diri sendiri. Bergabunglah dengan ribuan orang yang telah menemukan keseimbangan hidup mereka bersama kami.</p>
            <div class="cta-buttons">
                <a href="{{ route('test.index') }}" class="btn btn-white">
                    <i class="fas fa-calendar-check"></i>
                    Mulai Konsultasi Gratis
                </a>
                <a href="#services" class="btn btn-outline">
                    <i class="fas fa-compass"></i>
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-about">
                <h3>Heal My Mind</h3>
                <p>Platform kesehatan mental terpercaya yang menyediakan layanan konsultasi dengan psikolog profesional bersertifikat secara online. Terdaftar dan terverifikasi oleh HIMPSI.</p>
            </div>
            
            <div class="footer-column">
                <h4>Layanan</h4>
                <ul>
                    <li><a href="{{ route('test.index') }}"><i class="fas fa-chevron-right"></i> Konsultasi Psikolog</a></li>
                    <li><a href="{{ route('test.terapi') }}"><i class="fas fa-chevron-right"></i> Tes Psikologi</a></li>
                    <li><a href="{{ route('mindfulness.index') }}"><i class="fas fa-chevron-right"></i> Program Mindfulness</a></li>
                    <li><a href="{{ route('artikel.index') }}"><i class="fas fa-chevron-right"></i> Artikel Kesehatan</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h4>Perusahaan</h4>
                <ul>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Tentang Kami</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Tim Profesional</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Karir</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Blog & Berita</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h4>Hubungi Kami</h4>
                <ul>
                    <li><a href="mailto:hello@healmymind.id"><i class="fas fa-envelope"></i> hello@healmymind.id</a></li>
                    <li><a href="tel:+622112345678"><i class="fas fa-phone"></i> +62 21 1234 5678</a></li>
                    <li><a href="#"><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Heal My Mind. All rights reserved. | Terdaftar & Terverifikasi HIMPSI</p>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        const navbar = document.querySelector('.navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offsetTop = target.offsetTop - 80;
                    window.scrollTo({ top: offsetTop, behavior: 'smooth' });
                }
            });
        });

        // Intersection Observer for animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

        // Chat auto-scroll
        const chatMessages = document.querySelector('.chat-messages');
        if (chatMessages) {
            setTimeout(() => chatMessages.scrollTop = chatMessages.scrollHeight, 100);
        }

        // Counter animation
        function animateCounter(element) {
            const target = element.textContent;
            const isRating = target.includes('/');
            
            if (isRating) {
                const [current] = target.split('/');
                const finalValue = parseFloat(current);
                let currentValue = 0;
                const increment = finalValue / 50;
                
                const timer = setInterval(() => {
                    currentValue += increment;
                    if (currentValue >= finalValue) {
                        element.textContent = target;
                        clearInterval(timer);
                    } else {
                        element.textContent = currentValue.toFixed(1) + '/5';
                    }
                }, 30);
            } else {
                const hasPlus = target.includes('+');
                const hasK = target.includes('K');
                const cleanValue = parseInt(target.replace(/[,K+]/g, ''));
                const finalValue = hasK ? cleanValue * 1000 : cleanValue;
                let currentValue = 0;
                const increment = finalValue / 50;
                
                const timer = setInterval(() => {
                    currentValue += increment;
                    if (currentValue >= finalValue) {
                        element.textContent = target;
                        clearInterval(timer);
                    } else {
                        let displayValue = Math.floor(currentValue);
                        if (hasK) {
                            displayValue = (displayValue / 1000).toFixed(0) + 'K';
                        } else {
                            displayValue = displayValue.toLocaleString();
                        }
                        element.textContent = displayValue + (hasPlus ? '+' : '');
                    }
                }, 30);
            }
        }

        // Trigger counter animation
        const trustSection = document.querySelector('.trust-section');
        const trustObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    document.querySelectorAll('.trust-number').forEach(animateCounter);
                    trustObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        if (trustSection) trustObserver.observe(trustSection);

        // Console branding
        console.log('%c🌿 Heal My Mind ', 'color: #0D9488; font-size: 24px; font-weight: bold; padding: 10px;');
        console.log('%cPlatform Kesehatan Mental Terpercaya', 'color: #7C3AED; font-size: 16px;');
    </script>
</body>
</html>