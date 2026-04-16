<?php
session_start();
include '../config/koneksi.php';

// CEK LOGIN
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // SESUAI SOAL
    if ($username == 'admin' && $password == 'Dlanggu') {
        $_SESSION['login'] = true;
        header("Location: ../admin/dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login Admin SMKN 1 Dlanggu">
    <title>Login - SMKN 1 Dlanggu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        primary: { 50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',300:'#a5b4fc',400:'#818cf8',500:'#6366f1',600:'#4f46e5',700:'#4338ca',800:'#3730a3',900:'#312e81',950:'#1e1b4b' },
                        accent: { 400:'#fbbf24',500:'#f59e0b',600:'#d97706' },
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-slow': 'float 8s ease-in-out 2s infinite',
                        'float-slower': 'float 10s ease-in-out 4s infinite',
                        'slide-up': 'slideUp 0.7s ease-out forwards',
                        'slide-up-d1': 'slideUp 0.7s ease-out 0.1s forwards',
                        'slide-up-d2': 'slideUp 0.7s ease-out 0.2s forwards',
                        'slide-up-d3': 'slideUp 0.7s ease-out 0.3s forwards',
                        'slide-up-d4': 'slideUp 0.7s ease-out 0.4s forwards',
                        'shake': 'shake 0.5s ease-in-out',
                        'gradient': 'gradient 12s ease infinite',
                    },
                    keyframes: {
                        float: { '0%,100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-20px)' } },
                        slideUp: { '0%': { opacity:'0', transform:'translateY(30px)' }, '100%': { opacity:'1', transform:'translateY(0)' } },
                        shake: { '0%,100%': { transform:'translateX(0)' }, '10%,30%,50%,70%,90%': { transform:'translateX(-4px)' }, '20%,40%,60%,80%': { transform:'translateX(4px)' } },
                        gradient: { '0%,100%': { backgroundPosition:'0% 50%' }, '50%': { backgroundPosition:'100% 50%' } },
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet">
    <style>
        .login-bg {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 25%, #3730a3 50%, #1e1b4b 75%, #0f172a 100%);
            background-size: 400% 400%;
            animation: gradient 12s ease infinite;
        }
        .orb { position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.3; }
        .glass { background: rgba(255,255,255,0.08); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); border: 1px solid rgba(255,255,255,0.12); }
        input:focus { box-shadow: 0 0 0 3px rgba(99,102,241,0.3); }
        @keyframes gradient { 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-20px)} }

        /* Grid pattern */
        .grid-pattern {
            background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
        }
    </style>
</head>
<body class="font-sans antialiased">

<div class="min-h-screen login-bg flex items-center justify-center relative overflow-hidden p-4">
    <!-- Animated orbs -->
    <div class="orb w-[400px] h-[400px] bg-primary-500 -top-32 -right-32 animate-float" style="position:absolute;"></div>
    <div class="orb w-[300px] h-[300px] bg-accent-500 -bottom-20 -left-20 animate-float-slow" style="position:absolute;"></div>
    <div class="orb w-[200px] h-[200px] bg-primary-400 top-1/2 left-1/3 animate-float-slower" style="position:absolute;"></div>

    <!-- Grid pattern -->
    <div class="absolute inset-0 grid-pattern opacity-[0.03]"></div>

    <!-- Login Container -->
    <div class="relative z-10 w-full max-w-5xl">
        <!-- Back to home -->
        <a href="../index.php" class="animate-slide-up opacity-0 inline-flex items-center gap-2 text-white/60 hover:text-white text-sm font-medium mb-6 transition-colors duration-300 group">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform duration-300"></i>
            Kembali ke Beranda
        </a>

        <div class="animate-slide-up-d1 opacity-0 glass rounded-[2.5rem] overflow-hidden shadow-2xl flex flex-col lg:flex-row">
            <!-- Left Side: Info Section -->
            <div class="lg:w-1/2 p-8 sm:p-12 lg:p-16 flex flex-col justify-center bg-gradient-to-br from-primary-600/20 to-transparent border-b lg:border-b-0 lg:border-r border-white/10">
                <div class="animate-slide-up-d2 opacity-0 mb-8">
                    <div class="w-20 h-20 rounded-3xl bg-white/10 backdrop-blur-md border border-white/20 p-3 shadow-2xl">
                        <img src="../img/logo.png" alt="Logo" class="w-full h-full object-contain" onerror="this.src='../img/logo-smk.png'">
                    </div>
                </div>
                
                <h2 class="animate-slide-up-d2 opacity-0 text-3xl sm:text-4xl font-extrabold text-white leading-tight mb-6">
                    Pusat Keunggulan <br>
                    <span class="text-accent-400">Vokasi Indonesia</span>
                </h2>
                
                <div class="animate-slide-up-d3 opacity-0 space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-primary-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-graduation-cap text-primary-400"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-bold text-base">Generasi Terampil</h4>
                            <p class="text-white/50 text-sm">Membentuk lulusan yang siap bersaing di dunia industri global.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-accent-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-microchip text-accent-400"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-bold text-base">Fasilitas Modern</h4>
                            <p class="text-white/50 text-sm">Laboratorium dan bengkel dengan standar industri masa kini.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-handshake text-emerald-400"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-bold text-base">Kemitraan Luas</h4>
                            <p class="text-white/50 text-sm">Bekerjasama dengan ratusan perusahaan ternama di Indonesia.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Login Form -->
            <div class="lg:w-1/2 p-8 sm:p-12 lg:p-16 flex flex-col justify-center">
                <div class="text-center lg:text-left mb-10">
                    <h1 class="animate-slide-up-d2 opacity-0 text-3xl font-bold text-white">Login Admin</h1>
                    <p class="animate-slide-up-d3 opacity-0 text-white/50 text-sm mt-2">Silakan masuk menggunakan akun administratif Anda</p>
                </div>

                <!-- Error Message -->
                <?php if (isset($error)) { ?>
                    <div class="animate-shake mb-6 flex items-center gap-3 bg-red-500/15 border border-red-500/30 rounded-2xl px-5 py-4">
                        <div class="w-9 h-9 rounded-xl bg-red-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-exclamation-triangle text-red-400 text-sm"></i>
                        </div>
                        <p class="text-red-300 text-sm font-medium"><?php echo $error; ?></p>
                    </div>
                <?php } ?>

                <!-- Form -->
                <form method="POST" class="space-y-6">
                    <!-- Username -->
                    <div class="animate-slide-up-d3 opacity-0">
                        <label class="block text-white/70 text-sm font-bold mb-2.5 ml-1" for="username">Username</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-user text-white/20 group-focus-within:text-primary-400 transition-colors duration-300"></i>
                            </div>
                            <input id="username" type="text" name="username" required
                                class="w-full bg-white/5 border border-white/10 rounded-2xl pl-11 pr-4 py-4 text-white placeholder-white/20 text-sm font-medium outline-none focus:border-primary-400 focus:ring-4 focus:ring-primary-400/10 transition-all duration-300"
                                placeholder="Username admin">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="animate-slide-up-d3 opacity-0">
                        <label class="block text-white/70 text-sm font-bold mb-2.5 ml-1" for="password">Password</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-white/20 group-focus-within:text-primary-400 transition-colors duration-300"></i>
                            </div>
                            <input id="password" type="password" name="password" required
                                class="w-full bg-white/5 border border-white/10 rounded-2xl pl-11 pr-12 py-4 text-white placeholder-white/20 text-sm font-medium outline-none focus:border-primary-400 focus:ring-4 focus:ring-primary-400/10 transition-all duration-300"
                                placeholder="Password akun">
                            <button type="button" id="togglePassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-white/20 hover:text-white/70 transition-colors duration-300 p-2">
                                <i class="fas fa-eye text-sm" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="animate-slide-up-d4 opacity-0 pt-4">
                        <button name="login" type="submit"
                            class="w-full bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-500 hover:to-primary-400 text-white py-4 rounded-2xl text-base font-bold shadow-xl shadow-primary-600/30 hover:shadow-primary-500/50 transition-all duration-300 hover:-translate-y-1 flex items-center justify-center gap-3">
                            <i class="fas fa-sign-in-alt text-sm"></i>
                            Masuk Sekarang
                        </button>
                    </div>
                </form>

                <div class="animate-slide-up-d4 opacity-0 mt-10 text-center">
                    <p class="text-white/20 text-[11px] font-medium tracking-widest uppercase">
                        Sistem Informasi Manajemen &copy; SMKN 1 Dlanggu
                    </p>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <p class="animate-slide-up-d4 opacity-0 text-center text-white/20 text-xs mt-8">
            &copy; <span id="year"></span> SMKN 1 Dlanggu. Secured by SSL encryption.
        </p>
    </div>
</div>

<script>
    // Show/hide password toggle
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', () => {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        eyeIcon.classList.toggle('fa-eye');
        eyeIcon.classList.toggle('fa-eye-slash');
    });

    // Year
    document.getElementById('year').textContent = new Date().getFullYear();
</script>

</body>
</html>