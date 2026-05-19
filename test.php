<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover, user-scalable=yes">
    <title>Archdiocese of Zamboanga | Since 1910 — Faith • Hope • Community</title>
    <!-- Google Fonts: Poppins + Cinzel for headings -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700;800;900&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* ===== PRIMARY COLOR SYSTEM ===== */
        :root {
            --primary-green: #0F5A34;
            --primary-gold: #D4A017;
            --deep-gold: #B8860B;
            --church-red: #A32626;
            --cathedral-orange: #D96B1D;
            --text-dark: #1E2A2A;
            --text-muted: #4A5B5B;
            --text-light: #FFFFFF;
            --border-light: rgba(15, 90, 52, 0.12);
            --shadow-soft: 0 12px 30px rgba(0, 0, 0, 0.1);
            --glass-bg: rgba(255, 255, 255, 0.75);
            --glass-border: rgba(255, 255, 255, 0.4);
            --transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            --footer-bg: #0A3D25;
            --footer-text: #E8F0E6;
            --footer-gold: #D4A017;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: 
                radial-gradient(circle at top left, rgba(212,160,23,0.12), transparent 30%),
                radial-gradient(circle at bottom right, rgba(15,90,52,0.12), transparent 30%),
                radial-gradient(circle at center, rgba(255,255,255,0.6), transparent 45%),
                linear-gradient(135deg, #f8faf7 0%, #edf5ec 25%, #e5efe4 50%, #f5f7f9 75%, #eef6ef 100%);
            background-attachment: fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            line-height: 1.5;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .section-padding {
            padding: 80px 0;
        }

        /* ===== TOP BAR ===== */
        .top-bar {
            background: var(--primary-green);
            color: var(--text-light);
            padding: 8px 0;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .top-bar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .top-bar-left span {
            margin-right: 24px;
        }

        .top-bar-left i {
            margin-right: 6px;
            color: var(--primary-gold);
        }

        .top-bar-right a {
            color: var(--text-light);
            text-decoration: none;
            margin-left: 20px;
            transition: var(--transition);
        }

        .top-bar-right a:hover {
            color: var(--primary-gold);
        }

        /* ===== MAIN NAVBAR ===== */
        .main-navbar {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            box-shadow: var(--shadow-soft);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--glass-border);
        }

        .navbar-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            padding: 12px 24px;
            max-width: 1280px;
            margin: 0 auto;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .logo-img {
            width: 58px;
            height: 58px;
            object-fit: contain;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.1));
        }

        .logo-text h1 {
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--primary-green);
            letter-spacing: 2px;
            line-height: 1.2;
        }

        .logo-text .established {
            font-size: 0.65rem;
            color: var(--deep-gold);
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* Dropdown Menu Styles */
        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .dropdown {
            position: relative;
        }

        .dropdown > a {
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--text-dark);
            transition: var(--transition);
            position: relative;
            padding: 8px 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .dropdown > a i {
            font-size: 0.7rem;
            transition: transform 0.3s;
        }

        .dropdown > a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-gold);
            transition: var(--transition);
        }

        .dropdown > a:hover::after,
        .dropdown > a.active::after {
            width: 100%;
        }

        .dropdown > a:hover,
        .dropdown > a.active {
            color: var(--primary-green);
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            box-shadow: var(--shadow-soft);
            min-width: 200px;
            padding: 12px 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 100;
            border: 1px solid var(--glass-border);
        }

        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-menu a {
            display: block;
            padding: 10px 20px;
            text-decoration: none;
            font-size: 0.8rem;
            color: var(--text-dark);
            transition: var(--transition);
            font-weight: 500;
        }

        .dropdown-menu a:hover {
            background: rgba(15, 90, 52, 0.08);
            color: var(--primary-green);
            padding-left: 24px;
        }

        /* Regular nav links without dropdown */
        .nav-links > a {
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--text-dark);
            transition: var(--transition);
            position: relative;
            padding: 8px 0;
        }

        .nav-links > a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-gold);
            transition: var(--transition);
        }

        .nav-links > a:hover::after,
        .nav-links > a.active::after {
            width: 100%;
        }

        .nav-links > a:hover,
        .nav-links > a.active {
            color: var(--primary-green);
        }

        .btn-donate {
            background: var(--primary-green);
            color: white !important;
            padding: 8px 22px !important;
            border-radius: 40px;
        }

        .btn-donate::after {
            display: none;
        }

        .btn-donate:hover {
            background: var(--deep-gold);
            transform: translateY(-2px);
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            background: none;
            border: none;
            z-index: 1100;
        }

        .hamburger span {
            width: 26px;
            height: 2px;
            background: var(--primary-green);
            border-radius: 4px;
            transition: var(--transition);
        }

        .mobile-menu {
            position: fixed;
            top: 0;
            right: -100%;
            width: 280px;
            height: 100vh;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            box-shadow: -4px 0 20px rgba(0,0,0,0.1);
            z-index: 1050;
            padding: 100px 24px 40px;
            transition: right 0.3s ease;
            display: flex;
            flex-direction: column;
            gap: 16px;
            overflow-y: auto;
        }

        .mobile-menu.active {
            right: 0;
        }

        .mobile-menu a {
            text-decoration: none;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 1rem;
            padding: 12px 0;
            border-bottom: 1px solid var(--border-light);
        }

        .mobile-dropdown-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--border-light);
            font-weight: 600;
            color: var(--text-dark);
            cursor: pointer;
        }

        .mobile-dropdown-header i {
            transition: transform 0.3s;
        }

        .mobile-dropdown-header.active i {
            transform: rotate(180deg);
        }

        .mobile-submenu {
            display: none;
            flex-direction: column;
            gap: 0;
            padding-left: 16px;
        }

        .mobile-submenu.show {
            display: flex;
        }

        .mobile-submenu a {
            border-bottom: none;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 10px 0 10px 16px;
        }

        .mobile-donate {
            background: var(--primary-green);
            color: white;
            text-align: center;
            border-radius: 40px;
            padding: 12px;
            margin-top: 16px;
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            z-index: 1040;
        }

        .overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* ===== HERO SECTION ===== */
        .hero {
            position: relative;
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--text-light);
            overflow: hidden;
        }

        .hero-bg-single {
            position: absolute;
            inset: 0;
            background-image: url('assets/slides/back1.png');
            background-size: cover;
            background-position: center 30%;
            background-repeat: no-repeat;
            filter: brightness(0.5) contrast(1.15);
            z-index: 0;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(15,90,52,0.25) 0%, rgba(0,0,0,0.3) 100%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            max-width: 850px;
            padding: 0 24px;
            animation: fadeUp 1s ease-out;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-badge {
            background: rgba(212,160,23,0.2);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 0.75rem;
            margin-bottom: 24px;
            border: 1px solid rgba(212,160,23,0.5);
            backdrop-filter: blur(4px);
        }

        .hero h1 {
            font-family: 'Cinzel', serif;
            font-size: 4rem;
            font-weight: 800;
            letter-spacing: 4px;
            margin-bottom: 16px;
            text-shadow: 0 2px 15px rgba(0,0,0,0.4);
        }

        .hero h1 span {
            color: var(--primary-gold);
        }

        .hero-date {
            font-size: 1rem;
            margin-bottom: 24px;
            font-family: 'Cinzel', serif;
            letter-spacing: 1px;
            text-shadow: 0 1px 5px rgba(0,0,0,0.3);
        }

        .hero-date strong {
            color: var(--primary-gold);
        }

        .hero p {
            max-width: 600px;
            margin: 0 auto 32px;
            font-size: 1rem;
            opacity: 0.95;
            text-shadow: 0 1px 5px rgba(0,0,0,0.3);
        }

        .btn-hero {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--primary-gold);
            color: var(--primary-green);
            padding: 12px 32px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .btn-hero:hover {
            background: var(--deep-gold);
            transform: translateY(-3px);
            color: white;
        }

        /* Section Titles */
        .section-title {
            font-family: 'Cinzel', serif;
            font-size: 2.5rem;
            color: var(--primary-green);
            text-align: center;
            margin-bottom: 12px;
        }

        .section-subtitle {
            text-align: center;
            color: var(--text-muted);
            max-width: 650px;
            margin: 0 auto 48px;
            font-weight: 400;
            font-size: 1rem;
        }

        .gold-divider {
            width: 70px;
            height: 3px;
            background: var(--primary-gold);
            margin: 16px auto 40px;
            border-radius: 4px;
        }

        /* Cards, Schedule, Sacraments, Stats, Events, Footer - same as before */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 32px;
        }
        .info-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: var(--shadow-soft);
            transition: var(--transition);
            border: 1px solid var(--glass-border);
        }
        .info-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px rgba(15,90,52,0.15);
            border-color: var(--primary-gold);
        }
        .card-img {
            height: 180px;
            background: linear-gradient(145deg, var(--primary-green), #0A3D25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--primary-gold);
        }
        .card-content {
            padding: 28px 24px;
        }
        .card-content h3 {
            font-family: 'Cinzel', serif;
            color: var(--primary-green);
            margin-bottom: 12px;
            font-size: 1.2rem;
        }
        .card-content p {
            font-size: 0.85rem;
            color: var(--text-muted);
        }
        .schedule-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 28px;
            margin-top: 20px;
        }
        .schedule-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            padding: 28px;
            box-shadow: var(--shadow-soft);
            border: 1px solid var(--glass-border);
            transition: var(--transition);
        }
        .schedule-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary-gold);
        }
        .schedule-card h3 {
            font-family: 'Cinzel', serif;
            color: var(--primary-green);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.1rem;
        }
        .schedule-card ul li {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid var(--border-light);
            font-size: 0.85rem;
        }
        .sacraments-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 24px;
        }
        .sacrament-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            padding: 28px 20px;
            text-align: center;
            border-radius: 28px;
            transition: var(--transition);
            border: 1px solid var(--glass-border);
        }
        .sacrament-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-gold);
        }
        .sacrament-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 16px;
            background: rgba(15,90,52,0.08);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: var(--primary-gold);
        }
        .sacrament-card h4 {
            font-family: 'Cinzel', serif;
            font-size: 1rem;
            margin-bottom: 8px;
        }
        .sacrament-card p {
            font-size: 0.8rem;
            color: var(--text-muted);
        }
        .stats-section {
            background: rgba(255,255,255,0.5);
            backdrop-filter: blur(4px);
            padding: 60px 0;
            margin: 20px 0;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 32px;
            text-align: center;
        }
        .stat-number {
            font-family: 'Cinzel', serif;
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-gold);
        }
        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 28px;
        }
        .event-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            padding: 24px;
            display: flex;
            gap: 16px;
            transition: var(--transition);
            border: 1px solid var(--glass-border);
        }
        .event-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary-gold);
        }
        .event-date {
            background: var(--primary-green);
            color: white;
            text-align: center;
            padding: 12px;
            border-radius: 20px;
            min-width: 70px;
        }
        .event-month {
            font-size: 0.65rem;
            text-transform: uppercase;
        }
        .event-day {
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1;
        }
        .event-body h3 {
            font-size: 1rem;
            margin-bottom: 6px;
            color: var(--primary-green);
        }
        .footer {
            background: var(--footer-bg);
            color: var(--footer-text);
            padding: 60px 0 20px;
            margin-top: 60px;
            border-top: 4px solid var(--footer-gold);
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        .footer-col h4 {
            color: var(--footer-gold);
            font-family: 'Cinzel', serif;
            margin-bottom: 20px;
            font-size: 1rem;
            position: relative;
            display: inline-block;
        }
        .footer-col h4::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            width: 35px;
            height: 2px;
            background: var(--footer-gold);
        }
        .footer-col ul li {
            list-style: none;
            margin-bottom: 12px;
        }
        .footer-col ul li a {
            color: rgba(232, 240, 230, 0.8);
            text-decoration: none;
            font-size: 0.8rem;
            transition: var(--transition);
            display: inline-block;
        }
        .footer-col ul li a:hover {
            color: var(--footer-gold);
            transform: translateX(4px);
        }
        .footer-col ul li i {
            margin-right: 8px;
            color: var(--footer-gold);
            width: 20px;
        }
        .footer-social {
            display: flex;
            gap: 16px;
            margin-top: 20px;
        }
        .footer-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            background: rgba(212,160,23,0.15);
            border-radius: 50%;
            color: var(--footer-gold);
            font-size: 1.1rem;
            transition: var(--transition);
        }
        .footer-social a:hover {
            background: var(--footer-gold);
            color: var(--footer-bg);
            transform: translateY(-3px);
        }
        .footer-bottom {
            text-align: center;
            padding-top: 24px;
            border-top: 1px solid rgba(212,160,23,0.25);
            font-size: 0.7rem;
            color: rgba(232, 240, 230, 0.7);
        }
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }

        @media (max-width: 900px) {
            .nav-links {
                display: none;
            }
            .hamburger {
                display: flex;
            }
            .top-bar .container {
                flex-direction: column;
                text-align: center;
            }
        }
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.8rem; letter-spacing: 2px; }
            .hero p { font-size: 0.9rem; }
            .hero-date { font-size: 0.85rem; }
            .section-title { font-size: 1.8rem; }
            .stat-number { font-size: 2rem; }
        }
        @media (max-width: 640px) {
            .section-padding { padding: 50px 0; }
            .hero { min-height: 70vh; }
            .card-grid, .schedule-grid, .events-grid { grid-template-columns: 1fr; }
            .event-card { flex-direction: column; text-align: center; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 20px; }
            .hero h1 { font-size: 2.2rem; }
            .footer-col h4::after { left: 50%; transform: translateX(-50%); }
            .footer-col { text-align: center; }
            .footer-social { justify-content: center; }
        }
        @media (max-width: 480px) {
            .container { padding: 0 18px; }
            .btn-hero { width: 100%; justify-content: center; }
            .logo-img { width: 44px; height: 44px; }
            .hero h1 { font-size: 1.8rem; }
            .section-title { font-size: 1.5rem; }
            .sacraments-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
        }
    </style>
</head>
<body>

    <!-- TOP BAR -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-left">
                <span><i class="fas fa-phone-alt"></i> (062) 991-2541</span>
                <span><i class="fas fa-envelope"></i> chancery@archdiocesezamboanga.org</span>
            </div>
            <div class="top-bar-right">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fas fa-cross"></i> Minister Portal</a>
            </div>
        </div>
    </div>

    <!-- MAIN NAVBAR WITH DROPDOWNS -->
    <div class="main-navbar">
        <div class="navbar-container">
            <div class="logo-area">
                <img src="assets/logo.png" alt="Archdiocese of Zamboanga Logo" class="logo-img" onerror="this.style.display='none';">
                <div class="logo-text">
                    <h1>ARCHDIOCESE OF<br>ZAMBOANGA</h1>
                    <div class="established">APRIL 10, 1910 · METROPOLITAN SEE</div>
                </div>
            </div>
            <div class="nav-links">
                <a href="#" class="active">Home</a>
                
                <!-- Archdiocese Dropdown -->
                <div class="dropdown">
                    <a href="#">Archdiocese <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-menu">
                        <a href="#">History & Heritage</a>
                        <a href="#">The Archbishop</a>
                        <a href="#">Coat of Arms</a>
                    </div>
                </div>
                
                <!-- Vicariate Dropdown -->
                <div class="dropdown">
                    <a href="#">Vicariate <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-menu">
                        <a href="#">Eastern Vicariate</a>
                        <a href="#">Central Vicariate</a>
                        <a href="#">Western Vicariate</a>
                    </div>
                </div>
                
                <!-- Clergy Dropdown -->
                <div class="dropdown">
                    <a href="#">Clergy <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-menu">
                        <a href="#">Priests</a>
                        <a href="#">Auxiliary Bishops</a>
                        <a href="#">Clergy Directory</a>
                    </div>
                </div>
                
                <a href="#">News & Updates</a>
                <a href="#">Contact</a>
                <a href="#" class="btn-donate"><i class="fas fa-hand-holding-heart"></i> Donate</a>
            </div>
            <button class="hamburger" id="hamburgerBtn"><span></span><span></span><span></span></button>
        </div>
    </div>

    <!-- Mobile Menu with Dropdowns -->
    <div class="mobile-menu" id="mobileMenu">
        <a href="#">Home</a>
        
        <div class="mobile-dropdown-header" data-target="archdioceseSub">
            Archdiocese <i class="fas fa-chevron-down"></i>
        </div>
        <div class="mobile-submenu" id="archdioceseSub">
            <a href="#">History & Heritage</a>
            <a href="#">The Archbishop</a>
            <a href="#">Curia & Offices</a>
            <a href="#">Suffragan Dioceses</a>
            <a href="#">Coat of Arms</a>
        </div>
        
        <div class="mobile-dropdown-header" data-target="vicariateSub">
            Vicariate <i class="fas fa-chevron-down"></i>
        </div>
        <div class="mobile-submenu" id="vicariateSub">
            <a href="#">Vicariate of St. Peter</a>
            <a href="#">Vicariate of St. Paul</a>
            <a href="#">Vicariate of St. John</a>
            <a href="#">Vicariate of St. Matthew</a>
            <a href="#">Parish Directory</a>
        </div>
        
        <div class="mobile-dropdown-header" data-target="clergySub">
            Clergy <i class="fas fa-chevron-down"></i>
        </div>
        <div class="mobile-submenu" id="clergySub">
            <a href="#">Archbishop & Bishops</a>
            <a href="#">Diocesan Priests</a>
            <a href="#">Religious Priests</a>
            <a href="#">Permanent Deacons</a>
            <a href="#">Priest Assignments</a>
            <a href="#">Clergy Directory</a>
        </div>
        
        <a href="#">News & Updates</a>
        <a href="#">Contact</a>
        <a href="#" class="mobile-donate"><i class="fas fa-hand-holding-heart"></i> Donate</a>
    </div>
    <div class="overlay" id="overlay"></div>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-bg-single"></div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-badge"><i class="fas fa-church"></i> Metropolitan Cathedral of the Immaculate Conception</div>
            <h1>ARCHDIOCESE OF<br><span>ZAMBOANGA</span></h1>
            <div class="hero-date"><strong>✠ APRIL 10, 1910 ✠</strong> — Founded as Diocese of Zamboanga</div>
            <p>Serving the faithful in Western Mindanao with faith, hope, and unwavering devotion. A pilgrim Church rooted in the Gospel.</p>
            <a href="#" class="btn-hero"><i class="fas fa-cross"></i> Discover Our Heritage</a>
        </div>
    </section>

    <!-- PARISHES SECTION -->
    <div class="container section-padding">
        <div class="section-title reveal">Our Faith Communities</div>
        <div class="gold-divider reveal"></div>
        <div class="section-subtitle reveal">The Archdiocese of Zamboanga serves through vibrant parishes, mission stations, and outreach ministries.</div>
        <div class="card-grid">
            <div class="info-card reveal reveal-delay-1"><div class="card-img"><i class="fas fa-church"></i></div><div class="card-content"><h3>Metropolitan Cathedral</h3><p>The historic seat of the Archbishop, heart of Catholic faith in Zamboanga City.</p></div></div>
            <div class="info-card reveal reveal-delay-2"><div class="card-img"><i class="fas fa-pray"></i></div><div class="card-content"><h3>Fort Pilar Shrine</h3><p>National shrine dedicated to Our Lady of the Pillar, patroness of Zamboanga.</p></div></div>
            <div class="info-card reveal reveal-delay-3"><div class="card-img"><i class="fas fa-hand-holding-heart"></i></div><div class="card-content"><h3>Social Action Center</h3><p>Charitable works, disaster response, and community development.</p></div></div>
        </div>
    </div>

    <!-- MASS SCHEDULE -->
    <div style="background: rgba(239, 245, 235, 0.5); margin: 20px 0;">
        <div class="container section-padding">
            <div class="section-title reveal">Holy Mass Schedule</div>
            <div class="gold-divider reveal"></div>
            <div class="schedule-grid">
                <div class="schedule-card reveal"><h3><i class="fas fa-calendar-day"></i> Weekday Masses</h3><ul><li><span>Monday – Friday</span><span>6:00 AM & 6:00 PM</span></li><li><span>Wednesday Novena</span><span>5:30 PM</span></li></ul></div>
                <div class="schedule-card reveal reveal-delay-1"><h3><i class="fas fa-calendar-alt"></i> Weekend Masses</h3><ul><li><span>Saturday (Anticipated)</span><span>6:00 PM</span></li><li><span>Sunday</span><span>6:00 AM | 8:00 AM | 6:00 PM</span></li></ul></div>
                <div class="schedule-card reveal reveal-delay-2"><h3><i class="fas fa-church"></i> Cathedral Schedule</h3><ul><li><span>Sunday</span><span>5:30 AM, 7:00 AM, 8:30 AM, 10:00 AM, 5:00 PM, 7:00 PM</span></li><li><span>Confessions</span><span>Daily 5:30–6:00 PM & Sat 9–11 AM</span></li></ul></div>
            </div>
        </div>
    </div>

    <!-- SACRAMENTS -->
    <div class="container section-padding">
        <div class="section-title reveal">Sacramental Life</div>
        <div class="gold-divider reveal"></div>
        <div class="sacraments-grid">
            <div class="sacrament-card reveal"><div class="sacrament-icon"><i class="fas fa-water"></i></div><h4>Baptism</h4><p>Saturday 9:00 AM, seminar required</p></div>
            <div class="sacrament-card reveal reveal-delay-1"><div class="sacrament-icon"><i class="fas fa-handshake"></i></div><h4>Confirmation</h4><p>Annually during Easter season</p></div>
            <div class="sacrament-card reveal reveal-delay-2"><div class="sacrament-icon"><i class="fas fa-heart"></i></div><h4>Matrimony</h4><p>6 months advance notice</p></div>
            <div class="sacrament-card reveal reveal-delay-3"><div class="sacrament-icon"><i class="fas fa-cross"></i></div><h4>Reconciliation</h4><p>Daily before evening Mass</p></div>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div><div class="stat-number">45+</div><p>Parishes & Missions</p></div>
                <div><div class="stat-number">85</div><p>Active Priests</p></div>
                <div><div class="stat-number">1.2M</div><p>Catholic Faithful</p></div>
                <div><div class="stat-number">114</div><p>Years of Grace</p></div>
            </div>
        </div>
    </div>

    <!-- EVENTS -->
    <div class="container section-padding">
        <div class="section-title reveal">Archdiocesan Events</div>
        <div class="gold-divider reveal"></div>
        <div class="events-grid">
            <div class="event-card reveal"><div class="event-date"><span class="event-month">Oct</span><span class="event-day">12</span></div><div class="event-body"><h3>Fiesta Pilar 2025</h3><p>Grand celebration at Fort Pilar Shrine.</p></div></div>
            <div class="event-card reveal reveal-delay-1"><div class="event-date"><span class="event-month">Nov</span><span class="event-day">25</span></div><div class="event-body"><h3>Youth Summit 2025</h3><p>Gathering of young Catholic leaders.</p></div></div>
            <div class="event-card reveal reveal-delay-2"><div class="event-date"><span class="event-month">Dec</span><span class="event-day">08</span></div><div class="event-body"><h3>Priestly Ordination</h3><p>Solemn ordination at the Cathedral.</p></div></div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>Archdiocese of Zamboanga</h4>
                    <ul>
                        <li><a href="#">Metropolitan Cathedral</a></li>
                        <li><a href="#">Chancery Office</a></li>
                        <li><a href="#">Clergy & Religious</a></li>
                        <li><a href="#">History & Heritage</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#">Mass Schedule</a></li>
                        <li><a href="#">Parishes Directory</a></li>
                        <li><a href="#">Sacraments</a></li>
                        <li><a href="#">Bulletin & News</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="#">Daily Readings</a></li>
                        <li><a href="#">Catechism</a></li>
                        <li><a href="#">Social Action Center</a></li>
                        <li><a href="#">Vocation Inquiry</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact Us</h4>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> Don Alfaro St., Zamboanga City</li>
                        <li><i class="fas fa-phone-alt"></i> (062) 991-2541</li>
                        <li><i class="fas fa-envelope"></i> chancery@archdiocesezamboanga.org</li>
                    </ul>
                    <div class="footer-social">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2026 Archdiocese of Zamboanga — Established April 10, 1910 | All Rights Reserved</p>
                <p style="margin-top: 6px;">✠ In the service of faith, hope, and community ✠</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const hamburger = document.getElementById('hamburgerBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const overlayDiv = document.getElementById('overlay');

        function toggleMenu() {
            hamburger.classList.toggle('active');
            mobileMenu.classList.toggle('active');
            overlayDiv.classList.toggle('active');
            document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
        }
        hamburger.addEventListener('click', toggleMenu);
        overlayDiv.addEventListener('click', toggleMenu);

        // Mobile dropdown toggles
        const mobileDropdownHeaders = document.querySelectorAll('.mobile-dropdown-header');
        mobileDropdownHeaders.forEach(header => {
            header.addEventListener('click', () => {
                const targetId = header.getAttribute('data-target');
                const submenu = document.getElementById(targetId);
                header.classList.toggle('active');
                submenu.classList.toggle('show');
            });
        });

        // Close mobile menu when clicking a link (except dropdown headers)
        document.querySelectorAll('.mobile-menu a:not(.mobile-dropdown-header)').forEach(link => {
            link.addEventListener('click', () => {
                if (mobileMenu.classList.contains('active')) toggleMenu();
            });
        });

        // Navbar shadow on scroll
        const navbar = document.querySelector('.main-navbar');
        window.addEventListener('scroll', () => { navbar.style.boxShadow = window.scrollY > 20 ? '0 12px 30px rgba(0,0,0,0.12)' : '0 12px 30px rgba(0,0,0,0.08)'; });

        // Reveal on scroll
        const reveals = document.querySelectorAll('.reveal');
        const obs = new IntersectionObserver((entries) => { entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); }); }, { threshold: 0.1 });
        reveals.forEach(r => obs.observe(r));

        // Active link highlight (simple)
        const navLinks = document.querySelectorAll('.nav-links > a, .dropdown > a');
        window.addEventListener('scroll', () => { if (window.scrollY < 150) { navLinks.forEach(link => { link.classList.remove('active'); if (link.innerText === 'Home') link.classList.add('active'); }); } });
    </script>
</body>
</html>