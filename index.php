<?php
include 'config/koneksi.php';

$kegiatan = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY id DESC");
$properti = mysqli_query($conn, "SELECT * FROM properti ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="description" content="SMKN 1 Dlanggu - Pusat Keunggulan Vokasi di Mojokerto. Sekolah berkarakter, terampil, dan siap kerja.">
    <title>SMKN 1 Dlanggu - Beranda</title>
    <!-- Tailwind CSS v3 CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                            950: '#1e1b4b',
                        },
                        accent: {
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                        },
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delayed': 'float 6s ease-in-out 3s infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'slide-up': 'slideUp 0.6s ease-out forwards',
                        'slide-up-delayed': 'slideUp 0.6s ease-out 0.2s forwards',
                        'slide-up-delayed-2': 'slideUp 0.6s ease-out 0.4s forwards',
                        'fade-in': 'fadeIn 0.8s ease-out forwards',
                        'gradient': 'gradient 8s ease infinite',
                        'shimmer': 'shimmer 2s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(30px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        gradient: {
                            '0%, 100%': { backgroundPosition: '0% 50%' },
                            '50%': { backgroundPosition: '100% 50%' },
                        },
                        shimmer: {
                            '0%': { backgroundPosition: '-200% 0' },
                            '100%': { backgroundPosition: '200% 0' },
                        },
                    },
                }
            }
        }
    </script>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet">
    <style>
        /* Custom styles that complement Tailwind */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        /* Animated gradient background for hero */
        .hero-gradient {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 25%, #3730a3 50%, #1e1b4b 75%, #0f172a 100%);
            background-size: 400% 400%;
            animation: gradient 12s ease infinite;
        }

        /* Glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .dark .glass-card {
            background: rgba(30, 27, 75, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Glowing orbs for hero background */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
        }

        .orb-1 {
            width: 400px; height: 400px;
            background: #6366f1;
            top: -100px; right: -100px;
            animation: float 8s ease-in-out infinite;
        }

        .orb-2 {
            width: 300px; height: 300px;
            background: #f59e0b;
            bottom: -80px; left: -80px;
            animation: float 10s ease-in-out 2s infinite;
        }

        .orb-3 {
            width: 200px; height: 200px;
            background: #818cf8;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            animation: float 7s ease-in-out 4s infinite;
        }

        /* Smooth underline animation for nav links */
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
            border-radius: 2px;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }

        /* Fancy card hover glow */
        .card-glow {
            position: relative;
            overflow: hidden;
        }
        .card-glow::before {
            content: '';
            position: absolute;
            top: -2px; left: -2px; right: -2px; bottom: -2px;
            background: linear-gradient(135deg, #6366f1, #f59e0b, #6366f1);
            border-radius: inherit;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        .card-glow:hover::before {
            opacity: 1;
        }

        /* Skeleton loading */
        .skeleton-loading {
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        .dark .skeleton-loading {
            background: linear-gradient(90deg, #1e293b 25%, #334155 50%, #1e293b 75%);
            background-size: 200% 100%;
        }

        /* Scroll reveal */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Particle canvas */
        #particles-canvas {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 1;
            pointer-events: none;
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #1e1b4b; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #6366f1, #f59e0b);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover { background: #818cf8; }

        /* Counter animation */
        .counter-value { transition: all 0.3s ease; }

        /* Mobile menu */
        .mobile-menu {
            transform: translateX(100%);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .mobile-menu.open {
            transform: translateX(0);
        }

        /* Modal animations */
        .modal-backdrop {
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }
        .modal-backdrop.active {
            opacity: 1;
            pointer-events: all;
        }
        .modal-panel {
            transform: scale(0.9) translateY(20px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .modal-backdrop.active .modal-panel {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        /* Image zoom on hover */
        .img-zoom img {
            transition: transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .img-zoom:hover img {
            transform: scale(1.08);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes gradient {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* Badge pulse */
        .badge-pulse {
            animation: badgePulse 2s ease-in-out infinite;
        }
        @keyframes badgePulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.4); }
            50% { box-shadow: 0 0 0 8px rgba(245, 158, 11, 0); }
        }
    </style>
</head>

<body class="font-sans antialiased bg-slate-50 dark:bg-[#0a0a1a] text-slate-800 dark:text-slate-200 transition-colors duration-500">

<!-- ==================== NAVBAR ==================== -->
<nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-500 ease-out">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20" id="navInner">
            <!-- Logo -->
            <a href="#home" class="flex items-center gap-4 group">
                <div class="relative">
                    <div class="p-1.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 shadow-xl group-hover:bg-white/20 transition-all duration-300">
                        <img src="img/logo.png" alt="Logo SMKN 1 Dlanggu" class="h-11 w-auto object-contain" onerror="this.src='img/logo-smk.png'">
                    </div>
                </div>
                <div class="hidden sm:block">
                    <h2 class="text-white font-extrabold text-xl leading-tight tracking-tight">SMKN 1 <span class="text-accent-400">DLANGGU</span></h2>
                    <p class="text-white/40 text-[10px] font-bold tracking-[0.2em] uppercase">Excellence in Vocation</p>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <div class="hidden lg:flex items-center gap-1">
                <a href="#home" class="nav-link text-white/80 hover:text-white px-4 py-2 text-sm font-medium transition-colors duration-300">Beranda</a>
                <a href="#kegiatan-properti" class="nav-link text-white/80 hover:text-white px-4 py-2 text-sm font-medium transition-colors duration-300">Kegiatan</a>

                <a href="#hubungi" class="nav-link text-white/80 hover:text-white px-4 py-2 text-sm font-medium transition-colors duration-300">Hubungi</a>
                <div class="w-px h-6 bg-white/20 mx-2"></div>
                <button id="darkModeToggle" class="text-white/70 hover:text-accent-400 w-10 h-10 rounded-xl hover:bg-white/10 flex items-center justify-center transition-all duration-300" aria-label="Toggle Dark Mode">
                    <i class="fas fa-moon text-base"></i>
                </button>
                <a href="auth/login.php" class="ml-2 inline-flex items-center gap-2 bg-gradient-to-r from-accent-500 to-accent-400 hover:from-accent-600 hover:to-accent-500 text-slate-900 px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-accent-500/25 hover:shadow-accent-500/40 transition-all duration-300 hover:-translate-y-0.5">
                    <i class="fas fa-sign-in-alt text-xs"></i> Masuk
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobileMenuBtn" class="lg:hidden text-white w-10 h-10 rounded-xl hover:bg-white/10 flex items-center justify-center transition-all duration-300" aria-label="Menu">
                <i class="fas fa-bars text-lg" id="menuIcon"></i>
            </button>
        </div>
    </div>
</nav>

<!-- Mobile Menu Overlay -->
<div id="mobileMenu" class="fixed inset-0 z-[60] hidden">
    <div id="mobileMenuOverlay" class="absolute inset-0 bg-black/60 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>
    <div class="mobile-menu absolute right-0 top-0 h-full w-80 max-w-[85vw] bg-primary-950/95 backdrop-blur-xl border-l border-white/10 p-8 flex flex-col">
        <div class="flex items-center justify-between mb-10">
            <h3 class="text-white font-bold text-lg">Menu</h3>
            <button id="mobileMenuClose" class="text-white/70 hover:text-white w-10 h-10 rounded-xl hover:bg-white/10 flex items-center justify-center transition-all duration-300">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>
        <div class="flex flex-col gap-2">
            <a href="#home" class="mobile-nav-link text-white/80 hover:text-white hover:bg-white/10 px-4 py-3 rounded-xl text-base font-medium transition-all duration-300 flex items-center gap-3">
                <i class="fas fa-home w-5 text-center text-accent-400"></i> Beranda
            </a>
            <a href="#kegiatan-properti" class="mobile-nav-link text-white/80 hover:text-white hover:bg-white/10 px-4 py-3 rounded-xl text-base font-medium transition-all duration-300 flex items-center gap-3">
                <i class="fas fa-calendar-alt w-5 text-center text-accent-400"></i> Kegiatan
            </a>

            <a href="#hubungi" class="mobile-nav-link text-white/80 hover:text-white hover:bg-white/10 px-4 py-3 rounded-xl text-base font-medium transition-all duration-300 flex items-center gap-3">
                <i class="fas fa-envelope w-5 text-center text-accent-400"></i> Hubungi
            </a>
        </div>
        <div class="mt-auto flex flex-col gap-3">
            <button id="darkModeToggleMobile" class="flex items-center gap-3 text-white/70 hover:text-white hover:bg-white/10 px-4 py-3 rounded-xl transition-all duration-300">
                <i class="fas fa-moon w-5 text-center"></i> <span>Mode Gelap</span>
            </button>
            <a href="auth/login.php" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-accent-500 to-accent-400 text-slate-900 px-5 py-3 rounded-xl text-sm font-semibold shadow-lg shadow-accent-500/25 transition-all duration-300">
                <i class="fas fa-sign-in-alt"></i> Masuk
            </a>
        </div>
    </div>
</div>

<!-- ==================== HERO SECTION ==================== -->
<section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden hero-gradient">
    <!-- Animated orbs -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <!-- Particles -->
    <canvas id="particles-canvas"></canvas>

    <!-- Hero Slider Background -->
    <div class="absolute inset-0 z-0">
        <div class="hero-slide active absolute inset-0 bg-cover bg-center opacity-0 transition-opacity duration-1000" style="background-image: url('img/slider1.jpg');"></div>
        <div class="hero-slide absolute inset-0 bg-cover bg-center opacity-0 transition-opacity duration-1000" style="background-image: url('img/slider2.jpg');"></div>
        <div class="hero-slide absolute inset-0 bg-cover bg-center opacity-0 transition-opacity duration-1000" style="background-image: url('img/slider3.jpg');"></div>
        <!-- Gradient overlay on slider -->
        <div class="absolute inset-0 bg-gradient-to-b from-primary-950/90 via-primary-900/80 to-primary-950/95"></div>
    </div>

    <!-- Grid pattern overlay -->
    <div class="absolute inset-0 z-[1] opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23ffffff&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

    <!-- Hero Content -->
    <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 text-center">
        <!-- Badge -->
        <div class="animate-slide-up inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 rounded-full px-5 py-2 mb-8">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span class="text-white/90 text-sm font-medium">Pendaftaran Tahun Ajaran 2025/2026 Dibuka</span>
        </div>

        <h1 class="animate-slide-up-delayed opacity-0 text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold text-white leading-[1.1] tracking-tight mb-6">
            SMKN 1 Dlanggu
            <br>
            <span class="bg-gradient-to-r from-accent-400 via-amber-300 to-accent-500 bg-clip-text text-transparent">Pusat Keunggulan</span>
            <br>
            <span class="text-3xl sm:text-4xl md:text-5xl font-semibold text-white/70">Vokasi</span>
        </h1>

        <p class="animate-slide-up-delayed-2 opacity-0 text-base sm:text-lg md:text-xl text-white/70 max-w-2xl mx-auto mb-10 leading-relaxed">
            Mencetak generasi berkarakter, terampil, dan siap bersaing di era industri 4.0 dengan kurikulum unggulan dan fasilitas terdepan.
        </p>

        <!-- CTA Buttons -->
        <div class="animate-slide-up-delayed-2 opacity-0 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="#kegiatan-properti" class="group inline-flex items-center gap-3 bg-gradient-to-r from-accent-500 to-accent-400 hover:from-accent-600 hover:to-accent-500 text-slate-900 px-8 py-4 rounded-2xl text-base font-bold shadow-2xl shadow-accent-500/30 hover:shadow-accent-500/50 transition-all duration-300 hover:-translate-y-1">
                Jelajahi Program
                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
            </a>
            <a href="#hubungi" class="group inline-flex items-center gap-3 bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 text-white px-8 py-4 rounded-2xl text-base font-semibold transition-all duration-300 hover:-translate-y-1">
                <i class="fas fa-phone-alt text-accent-400"></i>
                Hubungi Kami
            </a>
        </div>
    </div>

    <!-- Slider Dots -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 flex items-center gap-3" id="sliderDots"></div>

    <!-- Scroll indicator -->
    <div class="absolute bottom-8 right-8 z-10 hidden md:flex flex-col items-center gap-2 text-white/40 animate-bounce">
        <span class="text-xs font-medium tracking-widest uppercase rotate-90 origin-center mb-6">Scroll</span>
        <i class="fas fa-chevron-down text-sm"></i>
    </div>
</section>


<!-- ==================== KEGIATAN & PROPERTI SECTION ==================== -->
<section id="kegiatan-properti" class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="reveal text-center mb-16">
            <span class="inline-block text-accent-500 dark:text-accent-400 text-sm font-bold tracking-widest uppercase mb-3">Program & Fasilitas</span>
            <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-4">
                Program <span class="bg-gradient-to-r from-primary-600 to-primary-400 bg-clip-text text-transparent">Unggulan</span>
            </h2>
            <div class="w-20 h-1.5 bg-gradient-to-r from-accent-500 to-accent-400 mx-auto rounded-full"></div>
        </div>

        <!-- Filter Buttons -->
        <div class="reveal flex flex-wrap items-center justify-center gap-3 mb-12">
            <button class="filter-btn active px-6 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 bg-primary-600 text-white shadow-lg shadow-primary-600/25" data-filter="all">
                <i class="fas fa-th-large mr-2"></i>Semua
            </button>
            <button class="filter-btn px-6 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:border-primary-400 hover:text-primary-600 dark:hover:text-primary-400" data-filter="kegiatan">
                <i class="fas fa-calendar-check mr-2"></i>Kegiatan
            </button>
            <button class="filter-btn px-6 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:border-primary-400 hover:text-primary-600 dark:hover:text-primary-400" data-filter="properti">
                <i class="fas fa-school mr-2"></i>Fasilitas
            </button>
        </div>

        <!-- Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8" id="cardsContainer">
            <!-- Skeleton loading -->
            <div class="skeleton-loading rounded-2xl h-[380px]"></div>
            <div class="skeleton-loading rounded-2xl h-[380px]"></div>
            <div class="skeleton-loading rounded-2xl h-[380px]"></div>
        </div>
    </div>
</section>

<!-- ==================== HUBUNGI KAMI SECTION ==================== -->
<section id="hubungi" class="py-20 relative overflow-hidden">
    <!-- Background decoration -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-primary-500/5 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-accent-500/5 rounded-full blur-3xl translate-x-1/2 translate-y-1/2"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Section Header -->
        <div class="reveal text-center mb-16">
            <span class="inline-block text-accent-500 dark:text-accent-400 text-sm font-bold tracking-widest uppercase mb-3">Kontak</span>
            <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-4">
                Hubungi <span class="bg-gradient-to-r from-primary-600 to-primary-400 bg-clip-text text-transparent">Kami</span>
            </h2>
            <div class="w-20 h-1.5 bg-gradient-to-r from-accent-500 to-accent-400 mx-auto rounded-full"></div>
        </div>

        <div class="reveal grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Contact Info -->
            <div class="glass-card rounded-3xl p-8 md:p-10 shadow-xl dark:shadow-primary-900/10">
                <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">SMKN 1 Dlanggu</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm mb-8">Siap melayani Anda. Hubungi kami melalui informasi berikut.</p>

                <div class="space-y-5">
                    <div class="flex items-start gap-4 group">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-primary-500/10 to-primary-600/10 dark:from-primary-400/20 dark:to-primary-500/20 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-map-marker-alt text-primary-600 dark:text-primary-400"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-slate-900 dark:text-white mb-0.5">Alamat</h4>
                            <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">Jl. Raya Dlanggu No. 27, Kec. Dlanggu, Kab. Mojokerto, Jawa Timur 61371</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 group">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500/10 to-emerald-600/10 dark:from-emerald-400/20 dark:to-emerald-500/20 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-phone-alt text-emerald-600 dark:text-emerald-400"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-slate-900 dark:text-white mb-0.5">Telepon</h4>
                            <a href="tel:+623211234567" class="text-slate-500 dark:text-slate-400 text-sm hover:text-primary-600 dark:hover:text-primary-400 transition-colors duration-300">(0321) 1234567</a>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 group">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-accent-500/10 to-accent-600/10 dark:from-accent-400/20 dark:to-accent-500/20 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-envelope text-accent-600 dark:text-accent-400"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-slate-900 dark:text-white mb-0.5">Email</h4>
                            <a href="mailto:info@smkn1dlanggu.sch.id" class="text-slate-500 dark:text-slate-400 text-sm hover:text-primary-600 dark:hover:text-primary-400 transition-colors duration-300">info@smkn1dlanggu.sch.id</a>
                        </div>
                    </div>
                </div>

                <!-- Social Links -->
                <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-700/50">
                    <h4 class="text-sm font-semibold text-slate-900 dark:text-white mb-4">Ikuti Kami</h4>
                    <div class="flex items-center gap-3">
                        <a href="https://instagram.com/smkn1dlanggu" target="_blank" class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-500/10 to-purple-500/10 dark:from-pink-400/20 dark:to-purple-400/20 flex items-center justify-center text-pink-600 dark:text-pink-400 hover:scale-110 transition-transform duration-300" aria-label="Instagram">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                        <a href="https://youtube.com/@smkn1dlanggu" target="_blank" class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-500/10 to-red-600/10 dark:from-red-400/20 dark:to-red-500/20 flex items-center justify-center text-red-600 dark:text-red-400 hover:scale-110 transition-transform duration-300" aria-label="YouTube">
                            <i class="fab fa-youtube text-lg"></i>
                        </a>
                        <a href="https://facebook.com/smkn1dlanggu" target="_blank" class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500/10 to-blue-600/10 dark:from-blue-400/20 dark:to-blue-500/20 flex items-center justify-center text-blue-600 dark:text-blue-400 hover:scale-110 transition-transform duration-300" aria-label="Facebook">
                            <i class="fab fa-facebook-f text-lg"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="glass-card rounded-3xl overflow-hidden shadow-xl dark:shadow-primary-900/10 min-h-[400px]">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.984417660859!2d112.45522431477542!3d-7.409982994612377!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e780b6b8b6b6b6b%3A0x6b6b6b6b6b6b6b6b!2sSMKN%201%20Dlanggu!5e0!3m2!1sid!2sid!4v1612345678901!5m2!1sid!2sid" class="w-full h-full min-h-[400px]" style="border:0;" allowfullscreen loading="lazy"></iframe>
            </div>
        </div>
    </div>
</section>

<!-- ==================== FOOTER ==================== -->
<footer class="relative bg-primary-950 dark:bg-[#050510] overflow-hidden">
    <!-- Top gradient line -->
    <div class="h-1 bg-gradient-to-r from-primary-600 via-accent-500 to-primary-600"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Brand -->
            <div class="lg:col-span-2">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center">
                        <img src="img/logo-smk.png" alt="Logo" class="h-6 w-auto filter brightness-0 invert" onerror="this.parentElement.innerHTML='<span class=\'text-white font-bold\'>S1</span>'">
                    </div>
                    <h3 class="text-white font-bold text-lg">SMKN 1 <span class="text-accent-400">Dlanggu</span></h3>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed max-w-sm mb-6">Sekolah Menengah Kejuruan Negeri dengan program keunggulan vokasi di Kabupaten Mojokerto, menghasilkan lulusan siap kerja dan berkarakter.</p>
                <div class="flex items-center gap-3">
                    <a href="https://instagram.com/smkn1dlanggu" target="_blank" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center text-slate-400 hover:text-accent-400 transition-all duration-300" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://youtube.com/@smkn1dlanggu" target="_blank" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center text-slate-400 hover:text-accent-400 transition-all duration-300" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="https://facebook.com/smkn1dlanggu" target="_blank" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center text-slate-400 hover:text-accent-400 transition-all duration-300" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-white font-semibold text-sm tracking-wider uppercase mb-5">Link Cepat</h4>
                <ul class="space-y-3">
                    <li><a href="#home" class="text-slate-400 hover:text-accent-400 text-sm transition-colors duration-300 flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-accent-500/60"></i> Beranda</a></li>
                    <li><a href="#kegiatan-properti" class="text-slate-400 hover:text-accent-400 text-sm transition-colors duration-300 flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-accent-500/60"></i> Kegiatan & Fasilitas</a></li>
                    <li><a href="#hubungi" class="text-slate-400 hover:text-accent-400 text-sm transition-colors duration-300 flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-accent-500/60"></i> Kontak</a></li>
                    <li><a href="auth/login.php" class="text-slate-400 hover:text-accent-400 text-sm transition-colors duration-300 flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-accent-500/60"></i> Login</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-white font-semibold text-sm tracking-wider uppercase mb-5">Kontak</h4>
                <ul class="space-y-3">
                    <li class="text-slate-400 text-sm flex items-start gap-2"><i class="fas fa-map-marker-alt mt-1 text-accent-500/60"></i> Jl. Raya Dlanggu No.27, Mojokerto</li>
                    <li><a href="tel:+623211234567" class="text-slate-400 hover:text-accent-400 text-sm transition-colors duration-300 flex items-center gap-2"><i class="fas fa-phone-alt text-accent-500/60"></i> (0321) 1234567</a></li>
                    <li><a href="mailto:info@smkn1dlanggu.sch.id" class="text-slate-400 hover:text-accent-400 text-sm transition-colors duration-300 flex items-center gap-2"><i class="fas fa-envelope text-accent-500/60"></i> info@smkn1dlanggu.sch.id</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bottom bar -->
    <div class="border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-slate-500 text-xs">&copy; <span id="footerYear"></span> SMKN 1 Dlanggu. All rights reserved.</p>
            <p class="text-slate-500 text-xs flex items-center gap-1">Built with <i class="fas fa-heart text-accent-500 text-[10px] mx-0.5"></i> for education</p>
        </div>
    </div>
</footer>

<!-- ==================== SCROLL TO TOP ==================== -->
<button id="scrollTop" class="fixed bottom-6 right-6 z-50 w-12 h-12 rounded-2xl bg-gradient-to-br from-primary-600 to-primary-500 text-white shadow-xl shadow-primary-600/30 flex items-center justify-center opacity-0 invisible hover:-translate-y-1 hover:shadow-primary-600/50 transition-all duration-300 cursor-pointer" aria-label="Scroll to top">
    <i class="fas fa-arrow-up text-sm"></i>
</button>

<!-- ==================== DETAIL MODAL ==================== -->
<div class="modal-backdrop fixed inset-0 z-[100] bg-black/70 backdrop-blur-sm flex items-center justify-center p-4" id="detailModal">
    <div class="modal-panel glass-card w-full max-w-lg rounded-3xl overflow-hidden shadow-2xl dark:shadow-primary-900/30">
        <div class="relative">
            <img src="" alt="" id="modalImg" class="w-full h-56 object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
            <button class="absolute top-4 right-4 w-10 h-10 rounded-xl bg-black/30 backdrop-blur-md hover:bg-black/50 text-white flex items-center justify-center transition-all duration-300" id="modalClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-6 md:p-8">
            <h3 id="modalTitle" class="text-xl font-bold text-slate-900 dark:text-white mb-3"></h3>
            <p id="modalDesc" class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed mb-4"></p>
            <div id="modalDate" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-primary-50 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 text-xs font-medium"></div>
        </div>
    </div>
</div>

<!-- ==================== SCRIPTS ==================== -->
<script>
    // ===== DATA FROM PHP =====
    const kegiatanData = <?php
        $kegArr = [];
        while($row = mysqli_fetch_assoc($kegiatan)) {
            $kegArr[] = [
                'id' => $row['id'],
                'judul' => $row['judul'],
                'deskripsi' => $row['deskripsi'],
                'tanggal' => $row['tanggal'],
                'gambar' => $row['gambar'],
                'type' => 'kegiatan'
            ];
        }
        echo json_encode($kegArr);
    ?>;
    const propertiData = <?php
        $propArr = [];
        while($row = mysqli_fetch_assoc($properti)) {
            $propArr[] = [
                'id' => $row['id'],
                'judul' => $row['nama_properti'],
                'deskripsi' => $row['deskripsi'],
                'tanggal' => null,
                'gambar' => $row['gambar'],
                'type' => 'properti'
            ];
        }
        echo json_encode($propArr);
    ?>;

    let allItems = [...kegiatanData, ...propertiData];
    let currentFilter = 'all';

    // ===== RENDER CARDS =====
    function renderCards(filter) {
        const container = document.getElementById('cardsContainer');
        let filtered = allItems;
        if (filter === 'kegiatan') filtered = kegiatanData;
        if (filter === 'properti') filtered = propertiData;

        if (filtered.length === 0) {
            container.innerHTML = `
                <div class="col-span-full text-center py-16">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                        <i class="fas fa-inbox text-3xl text-slate-300 dark:text-slate-600"></i>
                    </div>
                    <p class="text-slate-400 dark:text-slate-500 font-medium">Belum ada data tersedia.</p>
                </div>`;
            return;
        }

        container.innerHTML = filtered.map((item, idx) => `
            <div class="reveal group glass-card rounded-2xl overflow-hidden shadow-lg dark:shadow-primary-900/10 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 cursor-pointer" data-type="${item.type}" data-id="${item.id}" style="transition-delay: ${idx * 80}ms">
                <div class="relative overflow-hidden h-52 img-zoom">
                    <img src="img/${item.gambar}" alt="${escapeHtml(item.judul)}" class="w-full h-full object-cover" onerror="this.src='img/download.jpg'" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-500"></div>
                    <!-- Type Badge -->
                    <div class="absolute top-4 left-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider ${item.type === 'kegiatan' ? 'bg-primary-500/90 text-white' : 'bg-accent-500/90 text-slate-900'} backdrop-blur-sm">
                            <i class="fas ${item.type === 'kegiatan' ? 'fa-calendar-check' : 'fa-school'} text-[10px]"></i>
                            ${item.type === 'kegiatan' ? 'Kegiatan' : 'Fasilitas'}
                        </span>
                    </div>
                    <!-- Title overlay -->
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <h3 class="text-white font-bold text-lg leading-snug drop-shadow-lg">${escapeHtml(item.judul)}</h3>
                    </div>
                </div>
                <div class="p-5">
                    <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed line-clamp-3 mb-4">${escapeHtml(item.deskripsi.substring(0, 140))}${item.deskripsi.length > 140 ? '...' : ''}</p>
                    <div class="flex items-center justify-between">
                        ${item.tanggal ? `<span class="inline-flex items-center gap-1.5 text-xs font-medium text-primary-600 dark:text-primary-400"><i class="far fa-calendar-alt"></i> ${new Date(item.tanggal).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'})}</span>` : '<span></span>'}
                        <button class="btn-detail inline-flex items-center gap-1.5 text-sm font-semibold text-primary-600 dark:text-primary-400 hover:text-accent-500 dark:hover:text-accent-400 group/btn transition-colors duration-300" data-id="${item.id}" data-type="${item.type}">
                            Selengkapnya
                            <i class="fas fa-arrow-right text-xs group-hover/btn:translate-x-1 transition-transform duration-300"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');

        // Attach detail button events
        document.querySelectorAll('.btn-detail').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const id = btn.dataset.id;
                const type = btn.dataset.type;
                const item = allItems.find(i => i.id == id && i.type === type);
                if (item) showModal(item);
            });
        });

        // Trigger reveal for new cards
        requestAnimationFrame(() => observeRevealElements());
    }

    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }

    // ===== MODAL =====
    function showModal(item) {
        document.getElementById('modalTitle').innerText = item.judul;
        document.getElementById('modalDesc').innerHTML = item.deskripsi.replace(/\n/g, '<br>');
        document.getElementById('modalImg').src = 'img/' + item.gambar;
        const dateEl = document.getElementById('modalDate');
        if (item.tanggal) {
            dateEl.innerHTML = '<i class="far fa-calendar-alt"></i> ' + new Date(item.tanggal).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'});
            dateEl.style.display = 'inline-flex';
        } else {
            dateEl.innerHTML = '';
            dateEl.style.display = 'none';
        }
        document.getElementById('detailModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        document.getElementById('detailModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    document.getElementById('modalClose').addEventListener('click', closeModal);
    document.getElementById('detailModal').addEventListener('click', (e) => {
        if (e.target === document.getElementById('detailModal')) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeModal();
    });

    // ===== FILTER BUTTONS =====
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('active', 'bg-primary-600', 'text-white', 'shadow-lg', 'shadow-primary-600/25');
                b.classList.add('bg-white', 'dark:bg-slate-800', 'text-slate-600', 'dark:text-slate-300', 'border', 'border-slate-200', 'dark:border-slate-700');
            });
            btn.classList.add('active', 'bg-primary-600', 'text-white', 'shadow-lg', 'shadow-primary-600/25');
            btn.classList.remove('bg-white', 'dark:bg-slate-800', 'text-slate-600', 'dark:text-slate-300', 'border', 'border-slate-200', 'dark:border-slate-700');
            currentFilter = btn.dataset.filter;
            renderCards(currentFilter);
        });
    });

    // Initial render
    renderCards('all');

    // ===== HERO SLIDER =====
    const slides = document.querySelectorAll('.hero-slide');
    const dotsContainer = document.getElementById('sliderDots');
    let currentSlide = 0;

    function createDots() {
        slides.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.className = `w-2 h-2 rounded-full transition-all duration-300 ${i === 0 ? 'bg-accent-400 w-8' : 'bg-white/40 hover:bg-white/60'}`;
            dot.setAttribute('aria-label', `Slide ${i+1}`);
            dot.addEventListener('click', () => goToSlide(i));
            dotsContainer.appendChild(dot);
        });
    }

    function goToSlide(index) {
        slides.forEach((slide, i) => {
            slide.style.opacity = i === index ? '0.3' : '0';
        });
        document.querySelectorAll('#sliderDots button').forEach((dot, i) => {
            if (i === index) {
                dot.className = 'w-8 h-2 rounded-full bg-accent-400 transition-all duration-300';
            } else {
                dot.className = 'w-2 h-2 rounded-full bg-white/40 hover:bg-white/60 transition-all duration-300';
            }
        });
        currentSlide = index;
    }

    function nextSlide() {
        goToSlide((currentSlide + 1) % slides.length);
    }

    createDots();
    goToSlide(0);
    setInterval(nextSlide, 5000);

    // ===== NAVBAR SCROLL =====
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('bg-primary-950/90', 'backdrop-blur-xl', 'shadow-2xl', 'shadow-primary-950/50');
            document.getElementById('navInner').classList.remove('h-20');
            document.getElementById('navInner').classList.add('h-16');
        } else {
            navbar.classList.remove('bg-primary-950/90', 'backdrop-blur-xl', 'shadow-2xl', 'shadow-primary-950/50');
            document.getElementById('navInner').classList.add('h-20');
            document.getElementById('navInner').classList.remove('h-16');
        }

        // Scroll to top button
        const scrollBtn = document.getElementById('scrollTop');
        if (window.scrollY > 400) {
            scrollBtn.classList.remove('opacity-0', 'invisible');
            scrollBtn.classList.add('opacity-100', 'visible');
        } else {
            scrollBtn.classList.add('opacity-0', 'invisible');
            scrollBtn.classList.remove('opacity-100', 'visible');
        }
    });

    document.getElementById('scrollTop').addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // ===== DARK MODE =====
    const darkToggle = document.getElementById('darkModeToggle');
    const darkToggleMobile = document.getElementById('darkModeToggleMobile');

    function enableDark() {
        document.documentElement.classList.add('dark');
        localStorage.setItem('darkMode', 'enabled');
        darkToggle.innerHTML = '<i class="fas fa-sun text-base text-accent-400"></i>';
        if (darkToggleMobile) {
            darkToggleMobile.querySelector('i').className = 'fas fa-sun w-5 text-center text-accent-400';
            darkToggleMobile.querySelector('span').textContent = 'Mode Terang';
        }
    }

    function disableDark() {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('darkMode', 'disabled');
        darkToggle.innerHTML = '<i class="fas fa-moon text-base"></i>';
        if (darkToggleMobile) {
            darkToggleMobile.querySelector('i').className = 'fas fa-moon w-5 text-center';
            darkToggleMobile.querySelector('span').textContent = 'Mode Gelap';
        }
    }

    if (localStorage.getItem('darkMode') === 'enabled') {
        enableDark();
    }

    darkToggle.addEventListener('click', () => {
        document.documentElement.classList.contains('dark') ? disableDark() : enableDark();
    });

    if (darkToggleMobile) {
        darkToggleMobile.addEventListener('click', () => {
            document.documentElement.classList.contains('dark') ? disableDark() : enableDark();
        });
    }

    // ===== MOBILE MENU =====
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
    const mobileMenuPanel = mobileMenu.querySelector('.mobile-menu');

    document.getElementById('mobileMenuBtn').addEventListener('click', () => {
        mobileMenu.classList.remove('hidden');
        requestAnimationFrame(() => {
            mobileMenuOverlay.classList.add('opacity-100');
            mobileMenuPanel.classList.add('open');
        });
        document.body.style.overflow = 'hidden';
    });

    function closeMobileMenu() {
        mobileMenuOverlay.classList.remove('opacity-100');
        mobileMenuPanel.classList.remove('open');
        setTimeout(() => {
            mobileMenu.classList.add('hidden');
        }, 400);
        document.body.style.overflow = '';
    }

    document.getElementById('mobileMenuClose').addEventListener('click', closeMobileMenu);
    mobileMenuOverlay.addEventListener('click', closeMobileMenu);
    document.querySelectorAll('.mobile-nav-link').forEach(link => {
        link.addEventListener('click', closeMobileMenu);
    });

    // ===== SMOOTH SCROLL =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // ===== SCROLL REVEAL =====
    function observeRevealElements() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        document.querySelectorAll('.reveal:not(.visible)').forEach(el => observer.observe(el));
    }
    observeRevealElements();



    // ===== PARTICLES =====
    (function() {
        const canvas = document.getElementById('particles-canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        let particles = [];
        let w, h;

        function resize() {
            w = canvas.width = canvas.parentElement.offsetWidth;
            h = canvas.height = canvas.parentElement.offsetHeight;
        }
        resize();
        window.addEventListener('resize', resize);

        class Particle {
            constructor() { this.reset(); }
            reset() {
                this.x = Math.random() * w;
                this.y = Math.random() * h;
                this.size = Math.random() * 2 + 0.5;
                this.speedX = (Math.random() - 0.5) * 0.5;
                this.speedY = (Math.random() - 0.5) * 0.5;
                this.opacity = Math.random() * 0.5 + 0.1;
            }
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                if (this.x < 0 || this.x > w || this.y < 0 || this.y > h) this.reset();
            }
            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(255,255,255,${this.opacity})`;
                ctx.fill();
            }
        }

        const count = Math.min(80, Math.floor(w * h / 15000));
        for (let i = 0; i < count; i++) particles.push(new Particle());

        function animate() {
            ctx.clearRect(0, 0, w, h);
            particles.forEach(p => { p.update(); p.draw(); });

            // Draw connections
            for (let i = 0; i < particles.length; i++) {
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx*dx + dy*dy);
                    if (dist < 120) {
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.strokeStyle = `rgba(255,255,255,${0.05 * (1 - dist/120)})`;
                        ctx.lineWidth = 0.5;
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(animate);
        }
        animate();
    })();

    // ===== FOOTER YEAR =====
    document.getElementById('footerYear').textContent = new Date().getFullYear();
</script>
</body>

</html>