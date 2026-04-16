<?php
// admin_layout.php — Shared layout for admin panel
// Usage: Set $page_title, $active_page before including this file.
// Then output content after including.

if (!isset($page_title)) $page_title = 'Admin Panel';
if (!isset($active_page)) $active_page = 'dashboard';
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - Admin SMKN 1 Dlanggu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        primary: { 50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',300:'#a5b4fc',400:'#818cf8',500:'#6366f1',600:'#4f46e5',700:'#4338ca',800:'#3730a3',900:'#312e81',950:'#1e1b4b' },
                        accent: { 400:'#fbbf24',500:'#f59e0b',600:'#d97706' },
                        sidebar: { DEFAULT:'#0f172a', hover:'#1e293b', active:'#1e1b4b' },
                    },
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Inter', system-ui, sans-serif; }
        .sidebar-transition { transition: transform 0.3s cubic-bezier(0.16,1,0.3,1), width 0.3s ease; }
        .content-transition { transition: margin-left 0.3s ease; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }

        .dark ::-webkit-scrollbar-track { background: #0f172a; }

        /* Toast */
        .toast { animation: toastIn 0.4s ease-out forwards; }
        @keyframes toastIn { 0%{opacity:0;transform:translateY(20px)} 100%{opacity:1;transform:translateY(0)} }

        /* Active nav indicator */
        .nav-active { position: relative; }
        .nav-active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 60%;
            background: linear-gradient(180deg, #6366f1, #818cf8);
            border-radius: 0 4px 4px 0;
        }
    </style>
</head>
<body class="font-sans antialiased bg-slate-100 dark:bg-slate-900 text-slate-800 dark:text-slate-200 min-h-screen">

<!-- ========== SIDEBAR ========== -->
<aside id="sidebar" class="sidebar-transition fixed top-0 left-0 h-full w-64 bg-slate-950 dark:bg-[#050510] z-40 flex flex-col shadow-2xl -translate-x-full lg:translate-x-0">
    <!-- Logo -->
    <div class="p-6 border-b border-white/5">
        <a href="dashboard.php" class="flex items-center gap-4">
            <div class="p-1.5 rounded-xl bg-white/5 border border-white/10 shadow-lg">
                <img src="../img/logo.png" alt="Logo" class="h-9 w-auto object-contain" onerror="this.src='../img/logo-smk.png'">
            </div>
            <div>
                <h2 class="text-white font-extrabold text-sm leading-tight tracking-tight">SMKN 1 <span class="text-primary-400">DLANGGU</span></h2>
                <p class="text-white/30 text-[9px] font-bold tracking-widest uppercase">Admin System</p>
            </div>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-3 space-y-1 overflow-y-auto">
        <p class="text-white/30 text-[10px] font-bold tracking-widest uppercase px-3 py-2 mt-2">Menu Utama</p>

        <a href="dashboard.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 <?= $active_page === 'dashboard' ? 'nav-active bg-primary-600/10 text-primary-400' : 'text-white/60 hover:text-white hover:bg-white/5' ?>">
            <div class="w-8 h-8 rounded-lg <?= $active_page === 'dashboard' ? 'bg-primary-600/20' : 'bg-white/5' ?> flex items-center justify-center">
                <i class="fas fa-th-large text-xs <?= $active_page === 'dashboard' ? 'text-primary-400' : '' ?>"></i>
            </div>
            Dashboard
        </a>

        <a href="data_kegiatan.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 <?= $active_page === 'kegiatan' ? 'nav-active bg-primary-600/10 text-primary-400' : 'text-white/60 hover:text-white hover:bg-white/5' ?>">
            <div class="w-8 h-8 rounded-lg <?= $active_page === 'kegiatan' ? 'bg-primary-600/20' : 'bg-white/5' ?> flex items-center justify-center">
                <i class="fas fa-calendar-alt text-xs <?= $active_page === 'kegiatan' ? 'text-primary-400' : '' ?>"></i>
            </div>
            Kegiatan
        </a>

        <a href="properti.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 <?= $active_page === 'properti' ? 'nav-active bg-primary-600/10 text-primary-400' : 'text-white/60 hover:text-white hover:bg-white/5' ?>">
            <div class="w-8 h-8 rounded-lg <?= $active_page === 'properti' ? 'bg-primary-600/20' : 'bg-white/5' ?> flex items-center justify-center">
                <i class="fas fa-building text-xs <?= $active_page === 'properti' ? 'text-primary-400' : '' ?>"></i>
            </div>
            Properti
        </a>

        <p class="text-white/30 text-[10px] font-bold tracking-widest uppercase px-3 py-2 mt-4">Pengaturan</p>

        <a href="pengaturan.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 <?= $active_page === 'pengaturan' ? 'nav-active bg-primary-600/10 text-primary-400' : 'text-white/60 hover:text-white hover:bg-white/5' ?>">
            <div class="w-8 h-8 rounded-lg <?= $active_page === 'pengaturan' ? 'bg-primary-600/20' : 'bg-white/5' ?> flex items-center justify-center">
                <i class="fas fa-cog text-xs <?= $active_page === 'pengaturan' ? 'text-primary-400' : '' ?>"></i>
            </div>
            Pengaturan
        </a>
    </nav>

    <!-- Sidebar footer -->
    <div class="p-3 border-t border-white/5">
        <a href="logout.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-red-400/70 hover:text-red-400 hover:bg-red-500/10 transition-all duration-200">
            <div class="w-8 h-8 rounded-lg bg-red-500/10 flex items-center justify-center">
                <i class="fas fa-sign-out-alt text-xs"></i>
            </div>
            Logout
        </a>
    </div>
</aside>

<!-- Sidebar Overlay (mobile) -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-30 hidden lg:hidden" onclick="toggleSidebar()"></div>

<!-- ========== MAIN CONTENT ========== -->
<div id="mainContent" class="content-transition lg:ml-64 min-h-screen flex flex-col">
    <!-- Top Bar -->
    <header class="sticky top-0 z-20 bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl border-b border-slate-200 dark:border-slate-800">
        <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 h-16">
            <div class="flex items-center gap-3">
                <!-- Mobile menu button -->
                <button onclick="toggleSidebar()" class="lg:hidden w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all duration-200">
                    <i class="fas fa-bars text-sm"></i>
                </button>
                <!-- Page Title (set dynamically) -->
                <div>
                    <h1 class="text-lg font-bold text-slate-900 dark:text-white" id="pageTitle"><?= $page_title ?></h1>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <!-- Dark Mode Toggle -->
                <button onclick="toggleDarkMode()" class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all duration-200" title="Toggle Dark Mode">
                    <i class="fas fa-moon text-sm dark:hidden"></i>
                    <i class="fas fa-sun text-sm hidden dark:block text-accent-400"></i>
                </button>
                <!-- Visit Site -->
                <a href="../index.php" target="_blank" class="hidden sm:flex w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 items-center justify-center text-slate-500 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all duration-200" title="Lihat Website">
                    <i class="fas fa-external-link-alt text-sm"></i>
                </a>
                <!-- Profile -->
                <div class="flex items-center gap-3 ml-2 pl-3 border-l border-slate-200 dark:border-slate-700">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-500 to-primary-600 flex items-center justify-center text-white text-xs font-bold shadow-lg shadow-primary-500/20">
                        AD
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-sm font-semibold text-slate-900 dark:text-white leading-tight">Admin</p>
                        <p class="text-[11px] text-slate-400">Administrator</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main class="flex-1 p-4 sm:p-6 lg:p-8">
