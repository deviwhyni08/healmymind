<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Konsultasi Psikolog - Heal My Mind</title>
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

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            background: var(--primary);
            color: white;
            transform: translateX(-5px);
        }

        /* Hero Section */
        .hero-section {
            padding: 80px 32px 60px;
            background: linear-gradient(135deg, #E0F2FE 0%, #F0FDFA 30%, #F5F3FF 70%, #FAE8FF 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-section::before,
        .hero-section::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
        }

        .hero-section::before {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(13, 148, 136, 0.2), transparent 70%);
            top: -200px;
            right: -100px;
            animation: float 20s ease-in-out infinite;
        }

        .hero-section::after {
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.15), transparent 70%);
            bottom: -150px;
            left: -100px;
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
            text-align: center;
            position: relative;
            z-index: 1;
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
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 2px solid var(--primary-lighter);
        }

        .hero-container h1 {
            font-size: 3.5rem;
            font-weight: 900;
            line-height: 1.15;
            margin-bottom: 20px;
            color: var(--text-primary);
            letter-spacing: -0.03em;
        }

        .gradient-text {
            background: var(--gradient-hero);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-container p {
            font-size: 1.25rem;
            color: var(--text-secondary);
            margin-bottom: 40px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Stats Section */
        .stats-section {
            padding: 60px 32px;
            background: white;
        }

        .stats-container {
            max-width: 1320px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .stat-card {
            text-align: center;
            padding: 32px 24px;
            background: linear-gradient(135deg, #F8FAFC 0%, #FFFFFF 100%);
            border-radius: 20px;
            border: 2px solid var(--border);
            transition: all 0.4s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            border-color: var(--primary);
            box-shadow: 0 12px 40px rgba(13, 148, 136, 0.15);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            background: var(--primary-lighter);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            color: var(--primary);
            transition: all 0.4s ease;
        }

        .stat-card:hover .stat-icon {
            background: var(--gradient-primary);
            color: white;
            transform: scale(1.1) rotate(6deg);
        }

        .stat-number {
            font-size: 2.8rem;
            font-weight: 900;
            background: var(--gradient-hero);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            display: block;
        }

        .stat-label {
            font-size: 1rem;
            color: var(--text-secondary);
            font-weight: 600;
        }

        /* Filter Section */
        .filter-section {
            padding: 60px 32px;
            background: var(--background);
        }

        .filter-container {
            max-width: 1320px;
            margin: 0 auto;
        }

        .filter-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
        }

        .filter-header h3 {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text-primary);
        }

        .filter-header i {
            color: var(--primary);
            font-size: 1.3rem;
        }

        .filter-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .filter-tag {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            background: white;
            color: var(--text-primary);
            border: 2px solid var(--border);
            border-radius: 14px;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-tag:hover {
            background: var(--primary-lighter);
            border-color: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(13, 148, 136, 0.2);
        }

        .filter-tag.active {
            background: var(--gradient-primary);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 4px 20px rgba(13, 148, 136, 0.3);
        }

        /* Psychologists Grid */
        .psychologists-section {
            padding: 0 32px 80px;
            background: var(--background);
        }

        .psychologists-container {
            max-width: 1320px;
            margin: 0 auto;
        }

        .psychologists-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 32px;
        }

        /* Psychologist Card */
        .psychologist-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            border: 2px solid var(--border);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            animation: fadeInUp 0.6s ease backwards;
        }

        .psychologist-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
            border-color: var(--primary-light);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .psychologist-image {
            width: 100%;
            height: 300px;
            position: relative;
            overflow: hidden;
            background: var(--gradient-primary);
        }

        .psychologist-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .psychologist-card:hover .psychologist-image img {
            transform: scale(1.1);
        }

        .psychologist-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.4) 100%);
            z-index: 1;
        }

        .online-indicator {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 20px;
            height: 20px;
            background: var(--success);
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
            z-index: 2;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { 
                opacity: 1; 
                transform: scale(1); 
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }
            50% { 
                opacity: 0.9; 
                transform: scale(1.1);
                box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
            }
        }

        .psychologist-info {
            padding: 32px;
        }

        .psychologist-name {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 12px;
        }

        .rating {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .stars {
            color: #F59E0B;
            font-size: 1.1rem;
        }

        .rating-text {
            color: var(--text-secondary);
            font-size: 0.95rem;
            font-weight: 700;
        }

        .specialty-badge {
            display: inline-block;
            padding: 10px 20px;
            background: var(--primary-lighter);
            color: var(--primary);
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .psychologist-card:nth-child(2n) .specialty-badge {
            background: #EDE9FE;
            color: var(--secondary);
        }

        .psychologist-card:nth-child(3n) .specialty-badge {
            background: #FEF3C7;
            color: #D97706;
        }

        .experience {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-secondary);
            font-size: 0.98rem;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .experience i {
            color: var(--primary);
        }

        .btn-consult {
            width: 100%;
            padding: 16px;
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-consult:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(13, 148, 136, 0.4);
        }

        .btn-consult i {
            transition: transform 0.3s ease;
        }

        .btn-consult:hover i {
            transform: translateX(4px);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(8px);
            z-index: 9999;
            overflow-y: auto;
            padding: 40px 20px;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background: white;
            border-radius: 32px;
            max-width: 900px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: slideUp 0.4s ease;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.3);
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

        .modal-header {
            padding: 40px 40px 32px;
            border-bottom: 2px solid var(--border);
            position: relative;
        }

        .modal-close {
            position: absolute;
            top: 32px;
            right: 32px;
            width: 44px;
            height: 44px;
            background: var(--background);
            border: 2px solid var(--border);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.3rem;
            color: var(--text-secondary);
        }

        .modal-close:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            transform: rotate(90deg);
        }

        .modal-header h2 {
            font-size: 2rem;
            font-weight: 900;
            color: var(--text-primary);
            margin-bottom: 10px;
        }

        .modal-header p {
            color: var(--text-secondary);
            font-size: 1.05rem;
        }

        .modal-body {
            padding: 40px;
        }

        /* Booking Step */
        .booking-step {
            display: none;
        }

        .booking-step.active {
            display: block;
            animation: fadeInStep 0.4s ease;
        }

        @keyframes fadeInStep {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 48px;
            position: relative;
        }

        .step-indicator::before {
            content: '';
            position: absolute;
            top: 24px;
            left: 40px;
            right: 40px;
            height: 3px;
            background: var(--border);
            z-index: 0;
        }

        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            flex: 1;
            position: relative;
            z-index: 1;
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: white;
            border: 3px solid var(--border);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 1.2rem;
            color: var(--text-light);
            transition: all 0.3s ease;
        }

        .step-item.completed .step-number,
        .step-item.active .step-number {
            background: var(--gradient-primary);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 4px 20px rgba(13, 148, 136, 0.3);
        }

        .step-label {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text-light);
            text-align: center;
        }

        .step-item.active .step-label,
        .step-item.completed .step-label {
            color: var(--primary);
        }

        /* Psychologist Summary */
        .psychologist-summary {
            display: flex;
            gap: 24px;
            padding: 28px;
            background: var(--background);
            border-radius: 20px;
            margin-bottom: 36px;
            border: 2px solid var(--border);
        }

        .summary-image {
            width: 120px;
            height: 120px;
            border-radius: 18px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .summary-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .summary-info h3 {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .summary-specialty {
            display: inline-block;
            padding: 6px 14px;
            background: var(--primary-lighter);
            color: var(--primary);
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .summary-rating {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .summary-experience {
            color: var(--text-secondary);
            font-size: 0.95rem;
            font-weight: 600;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 28px;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 12px;
            font-size: 1.05rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-lighter);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        /* Date Time Selection */
        .datetime-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 12px;
        }

        .datetime-option {
            padding: 16px 20px;
            background: white;
            border: 2px solid var(--border);
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .datetime-option:hover {
            border-color: var(--primary-light);
            background: var(--primary-lighter);
        }

        .datetime-option.selected {
            background: var(--gradient-primary);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 4px 15px rgba(13, 148, 136, 0.3);
        }

        .datetime-option .date {
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .datetime-option .time {
            font-size: 1.05rem;
            font-weight: 800;
        }

        /* Package Options */
        .package-grid {
            display: grid;
            gap: 20px;
        }

        .package-option {
            padding: 28px;
            background: white;
            border: 2px solid var(--border);
            border-radius: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .package-option:hover {
            border-color: var(--primary-light);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }

        .package-option.selected {
            border-color: var(--primary);
            background: var(--primary-lighter);
            box-shadow: 0 8px 30px rgba(13, 148, 136, 0.15);
        }

        .package-option.selected::before {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            top: 24px;
            right: 24px;
            width: 36px;
            height: 36px;
            background: var(--gradient-primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }

        .package-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .package-name {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .package-price {
            font-size: 2rem;
            font-weight: 900;
            background: var(--gradient-hero);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .package-duration {
            color: var(--text-secondary);
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .package-features {
            list-style: none;
        }

        .package-features li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        .package-features li i {
            color: var(--success);
            font-size: 1.1rem;
        }

        /* Payment Methods */
        .payment-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .payment-method {
            padding: 24px;
            background: white;
            border: 2px solid var(--border);
            border-radius: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .payment-method:hover {
            border-color: var(--primary-light);
            background: var(--primary-lighter);
        }

        .payment-method.selected {
            border-color: var(--primary);
            background: var(--primary-lighter);
            box-shadow: 0 4px 20px rgba(13, 148, 136, 0.2);
        }

        .payment-icon {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            flex-shrink: 0;
            border: 2px solid var(--border);
}
    .payment-method.selected .payment-icon {
        border-color: var(--primary);
    }

    .payment-info h4 {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .payment-info p {
        font-size: 0.85rem;
        color: var(--text-secondary);
        font-weight: 600;
    }

    /* Order Summary */
    .order-summary {
        background: var(--background);
        padding: 32px;
        border-radius: 20px;
        border: 2px solid var(--border);
    }

    .summary-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 24px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--border);
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 0;
        border-bottom: 1px solid var(--border);
    }

    .summary-row:last-child {
        border-bottom: none;
        padding-top: 20px;
        margin-top: 12px;
        border-top: 2px solid var(--border);
    }

    .summary-label {
        font-size: 1rem;
        color: var(--text-secondary);
        font-weight: 600;
    }

    .summary-row:last-child .summary-label {
        font-size: 1.2rem;
        color: var(--text-primary);
        font-weight: 800;
    }

    .summary-value {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--text-primary);
    }

    .summary-row:last-child .summary-value {
        font-size: 1.8rem;
        background: var(--gradient-hero);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Success Message */
    .success-icon {
        width: 120px;
        height: 120px;
        background: var(--gradient-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 32px;
        font-size: 4rem;
        color: white;
        animation: successPop 0.6s ease;
    }

    @keyframes successPop {
        0% {
            transform: scale(0);
            opacity: 0;
        }
        50% {
            transform: scale(1.2);
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .success-title {
        font-size: 2.2rem;
        font-weight: 900;
        color: var(--text-primary);
        text-align: center;
        margin-bottom: 16px;
    }

    .success-message {
        font-size: 1.15rem;
        color: var(--text-secondary);
        text-align: center;
        margin-bottom: 32px;
        line-height: 1.7;
    }

    .confirmation-card {
        background: var(--background);
        padding: 32px;
        border-radius: 20px;
        border: 2px solid var(--border);
        margin-bottom: 32px;
    }

    .confirmation-row {
        display: flex;
        justify-content: space-between;
        padding: 16px 0;
        border-bottom: 1px solid var(--border);
    }

    .confirmation-row:last-child {
        border-bottom: none;
    }

    .confirmation-label {
        font-weight: 700;
        color: var(--text-secondary);
        font-size: 0.95rem;
    }

    .confirmation-value {
        font-weight: 800;
        color: var(--text-primary);
        text-align: right;
        font-size: 1rem;
    }

    /* Modal Footer Buttons */
    .modal-footer {
        display: flex;
        gap: 16px;
        padding: 32px 40px 40px;
        border-top: 2px solid var(--border);
    }

    .btn {
        flex: 1;
        padding: 18px 32px;
        border: none;
        border-radius: 14px;
        font-size: 1.05rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-secondary {
        background: var(--background);
        color: var(--text-primary);
        border: 2px solid var(--border);
    }

    .btn-secondary:hover {
        background: white;
        border-color: var(--primary);
        color: var(--primary);
    }

    .btn-primary {
        background: var(--gradient-primary);
        color: white;
        box-shadow: 0 4px 20px rgba(13, 148, 136, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(13, 148, 136, 0.4);
    }

    .btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .stats-container {
            grid-template-columns: repeat(2, 1fr);
        }

        .psychologists-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .hero-container h1 {
            font-size: 2.5rem;
        }

        .stats-container,
        .psychologists-grid,
        .payment-grid {
            grid-template-columns: 1fr;
        }

        .modal-content {
            margin: 0;
            border-radius: 0;
            max-height: 100vh;
        }

        .modal-header,
        .modal-body,
        .modal-footer {
            padding: 24px;
        }

        .step-indicator {
            flex-direction: column;
            gap: 16px;
        }

        .step-indicator::before {
            display: none;
        }

        .psychologist-summary {
            flex-direction: column;
        }

        .datetime-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* Loading Animation */
    .loading {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>
</head>
<body>
    <!-- Top Banner -->
    <div class="top-banner">
        <div class="banner-content">
            <i class="fas fa-sparkles banner-icon"></i>
            <span>Promo Spesial: Diskon 20% untuk konsultasi pertama Anda!</span>
        </div>
    </div>
<!-- Navigation -->
<nav class="navbar">
    <div class="nav-container">
        <a href="#" class="logo">
            <div class="logo-icon">
                <i class="fas fa-brain"></i>
            </div>
            Heal My Mind
        </a>
        <a href="{{ route('home') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-container">
        <div class="hero-badge">
            <i class="fas fa-user-md"></i>
            Konsultasi Profesional
        </div>
        <h1>
            Temukan Psikolog <span class="gradient-text">Profesional</span><br>
            yang Tepat untuk Anda
        </h1>
        <p>Konsultasi dengan psikolog bersertifikat yang siap membantu perjalanan kesehatan mental Anda dengan penuh empati dan profesionalitas</p>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-user-doctor"></i>
            </div>
            <span class="stat-number">25+</span>
            <div class="stat-label">Psikolog Bersertifikat</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-star"></i>
            </div>
            <span class="stat-number">4.9</span>
            <div class="stat-label">Rating Rata-rata</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <span class="stat-number">12K+</span>
            <div class="stat-label">Klien Puas</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <span class="stat-number">24/7</span>
            <div class="stat-label">Layanan Tersedia</div>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="filter-section">
    <div class="filter-container">
        <div class="filter-header">
            <i class="fas fa-filter"></i>
            <h3>Filter Berdasarkan Spesialisasi</h3>
        </div>
        <div class="filter-tags">
            <div class="filter-tag active" data-filter="all">
                <i class="fas fa-th"></i> Semua
            </div>
            <div class="filter-tag" data-filter="kecemasan">
                <i class="fas fa-heart-pulse"></i> Kecemasan & Stres
            </div>
            <div class="filter-tag" data-filter="hubungan">
                <i class="fas fa-heart"></i> Hubungan & Keluarga
            </div>
            <div class="filter-tag" data-filter="remaja">
                <i class="fas fa-child"></i> Remaja & Anak
            </div>
            <div class="filter-tag" data-filter="trauma">
                <i class="fas fa-shield-heart"></i> Trauma
            </div>
            <div class="filter-tag" data-filter="emosi">
                <i class="fas fa-brain"></i> Manajemen Emosi
            </div>
        </div>
    </div>
</section>

<!-- Psychologists Section -->
<section class="psychologists-section">
    <div class="psychologists-container">
        <div class="psychologists-grid">
            <!-- Psychologist Cards will be generated by JavaScript -->
        </div>
    </div>
</section>

<!-- Booking Modal -->
<div class="modal" id="bookingModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Buat Janji Konsultasi</h2>
            <p>Lengkapi informasi berikut untuk melanjutkan</p>
            <div class="modal-close" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </div>
        </div>

        <div class="modal-body">
            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step-item active" data-step="1">
                    <div class="step-number">1</div>
                    <div class="step-label">Jadwal</div>
                </div>
                <div class="step-item" data-step="2">
                    <div class="step-number">2</div>
                    <div class="step-label">Paket</div>
                </div>
                <div class="step-item" data-step="3">
                    <div class="step-number">3</div>
                    <div class="step-label">Pembayaran</div>
                </div>
                <div class="step-item" data-step="4">
                    <div class="step-number">4</div>
                    <div class="step-label">Konfirmasi</div>
                </div>
            </div>

            <!-- Step 1: Schedule -->
            <div class="booking-step active" data-step="1">
                <!-- Psychologist Summary -->
                <div class="psychologist-summary" id="modalPsychologistSummary">
                    <!-- Will be filled by JavaScript -->
                </div>

                <div class="form-group">
                    <label>Pilih Tanggal & Waktu Konsultasi</label>
                    <div class="datetime-grid" id="datetimeGrid">
                        <!-- Will be generated by JavaScript -->
                    </div>
                </div>

                <div class="form-group">
                    <label>Catatan Tambahan (Opsional)</label>
                    <textarea id="notes" placeholder="Ceritakan sedikit tentang yang ingin Anda diskusikan..."></textarea>
                </div>
            </div>

            <!-- Step 2: Package Selection -->
            <div class="booking-step" data-step="2">
                <div class="form-group">
                    <label>Pilih Paket Konsultasi</label>
                    <div class="package-grid">
                        <div class="package-option" data-package="single" data-price="150000" onclick="selectPackage(this)">
                            <div class="package-header">
                                <div>
                                    <div class="package-name">Sesi Tunggal</div>
                                    <div class="package-duration">1 Sesi (60 menit)</div>
                                </div>
                                <div class="package-price">Rp 150K</div>
                            </div>
                            <ul class="package-features">
                                <li><i class="fas fa-check-circle"></i> Konsultasi 60 menit</li>
                                <li><i class="fas fa-check-circle"></i> Video call HD</li>
                                <li><i class="fas fa-check-circle"></i> Laporan konsultasi</li>
                            </ul>
                        </div>

                        <div class="package-option" data-package="package3" data-price="400000" onclick="selectPackage(this)">
                            <div class="package-header">
                                <div>
                                    <div class="package-name">Paket 3 Sesi</div>
                                    <div class="package-duration">3 Sesi (180 menit total)</div>
                                </div>
                                <div class="package-price">Rp 400K</div>
                            </div>
                            <ul class="package-features">
                                <li><i class="fas fa-check-circle"></i> 3x Konsultasi 60 menit</li>
                                <li><i class="fas fa-check-circle"></i> Hemat Rp 50.000</li>
                                <li><i class="fas fa-check-circle"></i> Chat support 24/7</li>
                                <li><i class="fas fa-check-circle"></i> Program terstruktur</li>
                            </ul>
                        </div>

                        <div class="package-option" data-package="package6" data-price="750000" onclick="selectPackage(this)">
                            <div class="package-header">
                                <div>
                                    <div class="package-name">Paket 6 Sesi</div>
                                    <div class="package-duration">6 Sesi (360 menit total)</div>
                                </div>
                                <div class="package-price">Rp 750K</div>
                            </div>
                            <ul class="package-features">
                                <li><i class="fas fa-check-circle"></i> 6x Konsultasi 60 menit</li>
                                <li><i class="fas fa-check-circle"></i> Hemat Rp 150.000</li>
                                <li><i class="fas fa-check-circle"></i> Priority support</li>
                                <li><i class="fas fa-check-circle"></i> Materi eksklusif</li>
                                <li><i class="fas fa-check-circle"></i> Follow-up gratis</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 3: Payment -->
            <div class="booking-step" data-step="3">
                <div class="form-group">
                    <label>Pilih Metode Pembayaran</label>
                    <div class="payment-grid">
                        <div class="payment-method" data-payment="gopay" onclick="selectPayment(this)">
                            <div class="payment-icon" style="color: #00AED6;">
                                <i class="fab fa-google-pay"></i>
                            </div>
                            <div class="payment-info">
                                <h4>GoPay</h4>
                                <p>Transfer instan</p>
                            </div>
                        </div>

                        <div class="payment-method" data-payment="ovo" onclick="selectPayment(this)">
                            <div class="payment-icon" style="color: #4C3494;">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <div class="payment-info">
                                <h4>OVO</h4>
                                <p>Transfer instan</p>
                            </div>
                        </div>

                        <div class="payment-method" data-payment="dana" onclick="selectPayment(this)">
                            <div class="payment-icon" style="color: #118EEA;">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="payment-info">
                                <h4>DANA</h4>
                                <p>Transfer instan</p>
                            </div>
                        </div>

                        <div class="payment-method" data-payment="bank" onclick="selectPayment(this)">
                            <div class="payment-icon" style="color: #0D9488;">
                                <i class="fas fa-university"></i>
                            </div>
                            <div class="payment-info">
                                <h4>Transfer Bank</h4>
                                <p>BCA, Mandiri, BNI, BRI</p>
                            </div>
                        </div>

                        <div class="payment-method" data-payment="card" onclick="selectPayment(this)">
                            <div class="payment-icon" style="color: #7C3AED;">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div class="payment-info">
                                <h4>Kartu Kredit/Debit</h4>
                                <p>Visa, Mastercard</p>
                            </div>
                        </div>

                        <div class="payment-method" data-payment="qris" onclick="selectPayment(this)">
                            <div class="payment-icon" style="color: #F59E0B;">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div class="payment-info">
                                <h4>QRIS</h4>
                                <p>Scan & bayar</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="order-summary">
                    <h3 class="summary-title">Ringkasan Pesanan</h3>
                    <div class="summary-row">
                        <span class="summary-label">Paket Konsultasi</span>
                        <span class="summary-value" id="summaryPackage">-</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Harga</span>
                        <span class="summary-value" id="summaryPrice">Rp 0</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Diskon (20%)</span>
                        <span class="summary-value" id="summaryDiscount" style="color: var(--success);">- Rp 0</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Total Pembayaran</span>
                        <span class="summary-value" id="summaryTotal">Rp 0</span>
                    </div>
                </div>
            </div>

            <!-- Step 4: Confirmation -->
        <div class="booking-step" data-step="4">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h3 class="success-title">Pembayaran Berhasil!</h3>
            <p class="success-message">
                Terima kasih! Janji konsultasi Anda telah dikonfirmasi. Anda akan menerima email konfirmasi beserta link meeting dalam beberapa menit.
            </p>

            <div class="confirmation-card">
                <div class="confirmation-row">
                    <span class="confirmation-label">Nomor Booking</span>
                    <span class="confirmation-value" id="bookingNumber">-</span>
                </div>
                <div class="confirmation-row">
                    <span class="confirmation-label">Psikolog</span>
                    <span class="confirmation-value" id="confirmPsychologist">-</span>
                </div>
                <div class="confirmation-row">
                    <span class="confirmation-label">Tanggal & Waktu</span>
                    <span class="confirmation-value" id="confirmDateTime">-</span>
                </div>
                <div class="confirmation-row">
                    <span class="confirmation-label">Paket</span>
                    <span class="confirmation-value" id="confirmPackage">-</span>
                </div>
                <div class="confirmation-row">
                    <span class="confirmation-label">Total Dibayar</span>
                    <span class="confirmation-value" id="confirmTotal" style="color: var(--primary); font-size: 1.3rem;">-</span>
                </div>
            </div>
            <a href="/consult/livechat" class="btn btn-primary">
                Buka Chat dengan Psikolog
            </a>
        </div> <!-- Penutup booking-step -->

        <div class="modal-footer">
            <button class="btn btn-secondary" id="prevBtn" onclick="previousStep()" style="display: none;">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </button>
            <button class="btn btn-primary" id="nextBtn" onclick="nextStep()">
                Lanjutkan
                <i class="fas fa-arrow-right"></i>
            </button>
        </div>
    </div>
</div>

    <script>
        // Psychologists Data
        const psychologists = [
            {
                id: 1,
                name: "Dr. Sarah Anderson",
                specialty: "Kecemasan & Stres",
                category: "kecemasan",
                rating: 4.9,
                experience: "10 tahun",
                image: "https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=400"
            },
            {
                id: 2,
                name: "Dr. Michael Chen",
                specialty: "Hubungan & Keluarga",
                category: "hubungan",
                rating: 4.8,
                experience: "12 tahun",
                image: "https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=400"
            },
            {
                id: 3,
                name: "Dr. Emily Rodriguez",
                specialty: "Remaja & Anak",
                category: "remaja",
                rating: 4.9,
                experience: "8 tahun",
                image: "https://images.unsplash.com/photo-1594824476967-48c8b964273f?w=400"
            },
            {
                id: 4,
                name: "Dr. James Wilson",
                specialty: "Trauma",
                category: "trauma",
                rating: 4.9,
                experience: "15 tahun",
                image: "https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=400"
            },
            {
                id: 5,
                name: "Dr. Lisa Thompson",
                specialty: "Manajemen Emosi",
                category: "emosi",
                rating: 4.8,
                experience: "9 tahun",
                image: "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400"
            },
            {
                id: 6,
                name: "Dr. David Park",
                specialty: "Kecemasan & Stres",
                category: "kecemasan",
                rating: 4.9,
                experience: "11 tahun",
                image: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400"
            },
            {
                id: 7,
                name: "Dr. Amanda Foster",
                specialty: "Hubungan & Keluarga",
                category: "hubungan",
                rating: 4.8,
                experience: "7 tahun",
                image: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400"
            },
            {
                id: 8,
                name: "Dr. Rachel Kim",
                specialty: "Trauma",
                category: "trauma",
                rating: 4.9,
                experience: "13 tahun",
                image: "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400"
            },
            {
                id: 9,
                name: "Dr. Nathan Brooks",
                specialty: "Remaja & Anak",
                category: "remaja",
                rating: 4.8,
                experience: "9 tahun",
                image: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400"
            },
            {
                id: 10,
                name: "Dr. Olivia Martinez",
                specialty: "Manajemen Emosi",
                category: "emosi",
                rating: 4.9,
                experience: "11 tahun",
                image: "https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400"
            },
            {
                id: 11,
                name: "Dr. Ryan Cooper",
                specialty: "Kecemasan & Stres",
                category: "kecemasan",
                rating: 4.8,
                experience: "8 tahun",
                image: "https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400"
            },
            {
                id: 12,
                name: "Dr. Jessica Taylor",
                specialty: "Hubungan & Keluarga",
                category: "hubungan",
                rating: 4.9,
                experience: "14 tahun",
                image: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400"
            }
        ];

        // State Management
        let currentStep = 1;
        let selectedPsychologist = null;
        let selectedDateTime = null;
        let selectedPackage = null;
        let selectedPayment = null;

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            renderPsychologists();
            setupFilterTags();
            generateDateTimeSlots();
            
            // Add animation delay to cards
            const cards = document.querySelectorAll('.psychologist-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });

        // Render Psychologists
        function renderPsychologists(filter = 'all') {
            const grid = document.querySelector('.psychologists-grid');
            grid.innerHTML = '';

            const filtered = filter === 'all' 
                ? psychologists 
                : psychologists.filter(p => p.category === filter);

            filtered.forEach(psychologist => {
                const card = document.createElement('div');
                card.className = 'psychologist-card';
                card.setAttribute('data-category', psychologist.category);
                card.innerHTML = `
                    <div class="psychologist-image">
                        <img src="${psychologist.image}" alt="${psychologist.name}">
                        <div class="online-indicator"></div>
                    </div>
                    <div class="psychologist-info">
                        <h3 class="psychologist-name">${psychologist.name}</h3>
                        <div class="rating">
                            <div class="stars">${'★'.repeat(5)}</div>
                            <span class="rating-text">(${psychologist.rating})</span>
                        </div>
                        <div class="specialty-badge">${psychologist.specialty}</div>
                        <div class="experience">
                            <i class="fas fa-briefcase"></i>
                            ${psychologist.experience} pengalaman
                        </div>
                        <button class="btn-consult" onclick="openBookingModal(${psychologist.id})">
                            <span>Buat Janji Konsultasi</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        // Setup Filter Tags
        function setupFilterTags() {
            const tags = document.querySelectorAll('.filter-tag');
            tags.forEach(tag => {
                tag.addEventListener('click', function() {
                    tags.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    const filter = this.getAttribute('data-filter');
                    renderPsychologists(filter);
                });
            });
        }

        // Generate DateTime Slots
        function generateDateTimeSlots() {
            const grid = document.getElementById('datetimeGrid');
            const dates = [];
            const times = ['09:00', '10:30', '13:00', '14:30', '16:00', '19:00'];
            
            // Generate next 7 days
            for (let i = 1; i <= 7; i++) {
                const date = new Date();
                date.setDate(date.getDate() + i);
                dates.push(date);
            }

            grid.innerHTML = '';
            dates.forEach(date => {
                times.forEach(time => {
                    const option = document.createElement('div');
                    option.className = 'datetime-option';
                    option.setAttribute('data-datetime', `${date.toISOString().split('T')[0]} ${time}`);
                    option.onclick = function() { selectDateTime(this); };
                    option.innerHTML = `
                        <div class="date">${date.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short' })}</div>
                        <div class="time">${time}</div>
                    `;
                    grid.appendChild(option);
                });
            });
        }

        // Open Booking Modal
        function openBookingModal(psychologistId) {
            selectedPsychologist = psychologists.find(p => p.id === psychologistId);
            
            const modal = document.getElementById('bookingModal');
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';

            // Fill psychologist summary
            const summary = document.getElementById('modalPsychologistSummary');
            summary.innerHTML = `
                <div class="summary-image">
                    <img src="${selectedPsychologist.image}" alt="${selectedPsychologist.name}">
                </div>
                <div class="summary-info">
                    <h3>${selectedPsychologist.name}</h3>
                    <div class="summary-specialty">${selectedPsychologist.specialty}</div>
                    <div class="summary-rating">
                        <div class="stars" style="color: #F59E0B;">${'★'.repeat(5)}</div>
                        <span style="color: var(--text-secondary); font-weight: 700;">(${selectedPsychologist.rating})</span>
                    </div>
                    <div class="summary-experience">${selectedPsychologist.experience} pengalaman</div>
                </div>
            `;

            resetModal();
        }

        // Close Modal
        function closeModal() {
            const modal = document.getElementById('bookingModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Reset Modal
        function resetModal() {
            currentStep = 1;
            updateStepIndicator();
            showStep(1);
            updateButtons();
            
            selectedDateTime = null;
            selectedPackage = null;
            selectedPayment = null;

            // Reset selections
            document.querySelectorAll('.datetime-option').forEach(el => el.classList.remove('selected'));
            document.querySelectorAll('.package-option').forEach(el => el.classList.remove('selected'));
            document.querySelectorAll('.payment-method').forEach(el => el.classList.remove('selected'));
        }

        // Select DateTime
        function selectDateTime(element) {
            document.querySelectorAll('.datetime-option').forEach(el => el.classList.remove('selected'));
            element.classList.add('selected');
            selectedDateTime = element.getAttribute('data-datetime');
        }

        // Select Package
        function selectPackage(element) {
            document.querySelectorAll('.package-option').forEach(el => el.classList.remove('selected'));
            element.classList.add('selected');
            selectedPackage = {
                type: element.getAttribute('data-package'),
                price: parseInt(element.getAttribute('data-price')),
                name: element.querySelector('.package-name').textContent
            };
            updateOrderSummary();
        }

        // Select Payment
        function selectPayment(element) {
            document.querySelectorAll('.payment-method').forEach(el => el.classList.remove('selected'));
            element.classList.add('selected');
            selectedPayment = element.getAttribute('data-payment');
        }

        // Update Order Summary
        function updateOrderSummary() {
            if (!selectedPackage) return;

            const price = selectedPackage.price;
            const discount = Math.floor(price * 0.2);
            const total = price - discount;

            document.getElementById('summaryPackage').textContent = selectedPackage.name;
            document.getElementById('summaryPrice').textContent = `Rp ${price.toLocaleString('id-ID')}`;
            document.getElementById('summaryDiscount').textContent = `- Rp ${discount.toLocaleString('id-ID')}`;
            document.getElementById('summaryTotal').textContent = `Rp ${total.toLocaleString('id-ID')}`;
        }

        // Next Step
        function nextStep() {
            // Validation
            if (currentStep === 1 && !selectedDateTime) {
                alert('Silakan pilih tanggal dan waktu konsultasi');
                return;
            }
            if (currentStep === 2 && !selectedPackage) {
                alert('Silakan pilih paket konsultasi');
                return;
            }
            if (currentStep === 3 && !selectedPayment) {
                alert('Silakan pilih metode pembayaran');
                return;
            }

            if (currentStep < 4) {
                if (currentStep === 3) {
                    // Process payment (simulate)
                    processPayment();
                } else {
                    currentStep++;
                    updateStepIndicator();
                    showStep(currentStep);
                    updateButtons();
                }
            } else {
                closeModal();
                window.location.href = '#'; // Redirect to dashboard
            }
        }

        // Previous Step
        function previousStep() {
            if (currentStep > 1) {
                currentStep--;
                updateStepIndicator();
                showStep(currentStep);
                updateButtons();
            }
        }

        // Update Step Indicator
        function updateStepIndicator() {
            const steps = document.querySelectorAll('.step-item');
            steps.forEach((step, index) => {
                const stepNum = index + 1;
                step.classList.remove('active', 'completed');
                
                if (stepNum < currentStep) {
                    step.classList.add('completed');
                } else if (stepNum === currentStep) {
                    step.classList.add('active');
                }
            });
        }

        // Show Step
        function showStep(step) {
            document.querySelectorAll('.booking-step').forEach(s => s.classList.remove('active'));
            document.querySelector(`.booking-step[data-step="${step}"]`).classList.add('active');
        }

        // Update Buttons
        function updateButtons() {
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');

            if (currentStep === 1) {
                prevBtn.style.display = 'none';
                nextBtn.innerHTML = 'Lanjutkan <i class="fas fa-arrow-right"></i>';
            } else if (currentStep === 4) {
                prevBtn.style.display = 'none';
                nextBtn.innerHTML = 'Selesai <i class="fas fa-check"></i>';
            } else {
                prevBtn.style.display = 'flex';
                if (currentStep === 3) {
                    nextBtn.innerHTML = '<span class="loading" style="display:none;"></span><span>Bayar Sekarang</span> <i class="fas fa-credit-card"></i>';
                } else {
                    nextBtn.innerHTML = 'Lanjutkan <i class="fas fa-arrow-right"></i>';
                }
            }
        }

        // Process Payment
        function processPayment() {
            const nextBtn = document.getElementById('nextBtn');
            const loading = nextBtn.querySelector('.loading');
            const text = nextBtn.querySelector('span:not(.loading)');
            
            nextBtn.disabled = true;
            loading.style.display = 'inline-block';
            text.textContent = 'Memproses...';

            // Simulate API call
            setTimeout(() => {
                nextBtn.disabled = false;
                loading.style.display = 'none';
                text.textContent = 'Bayar Sekarang';
                
                // Generate booking number
                const bookingNumber = 'BK' + Date.now().toString().slice(-8);
                const total = selectedPackage.price * 0.8; // 20% discount

                // Fill confirmation details
                document.getElementById('bookingNumber').textContent = bookingNumber;
                document.getElementById('confirmPsychologist').textContent = selectedPsychologist.name;
                document.getElementById('confirmDateTime').textContent = formatDateTime(selectedDateTime);
                document.getElementById('confirmPackage').textContent = selectedPackage.name;
                document.getElementById('confirmTotal').textContent = `Rp ${total.toLocaleString('id-ID')}`;

                // Go to step 4
                currentStep++;
                updateStepIndicator();
                showStep(currentStep);
                updateButtons();
            }, 2000);
        }

        // Format DateTime
        function formatDateTime(datetime) {
            const [date, time] = datetime.split(' ');
            const [year, month, day] = date.split('-');
            const dateObj = new Date(year, month - 1, day);
            const dayName = dateObj.toLocaleDateString('id-ID', { weekday: 'long' });
            const monthName = dateObj.toLocaleDateString('id-ID', { month: 'long' });
            return `${dayName}, ${parseInt(day)} ${monthName} ${year} • ${time} WIB`;
        }

        // Close modal when clicking outside
        document.getElementById('bookingModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            const modal = document.getElementById('bookingModal');
            if (modal.classList.contains('active')) {
                if (e.key === 'Escape') {
                    closeModal();
                }
            }
        });
    </script>
</body>
</html>