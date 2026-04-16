<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// ANTI BACK
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$success = '';
$error = '';

// UBAH PASSWORD
if (isset($_POST['ubah_password'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    // Hardcoded password check (sesuai soal)
    if ($current !== 'Dlanggu') {
        $error = 'Password saat ini salah!';
    } elseif ($new !== $confirm) {
        $error = 'Konfirmasi password tidak cocok!';
    } elseif (strlen($new) < 4) {
        $error = 'Password baru minimal 4 karakter!';
    } else {
        // In a real app, this would update a database. For now, show success.
        $success = 'Fitur ubah password berhasil divalidasi! (Dalam mode demo, password tidak diubah secara permanen)';
    }
}

$page_title = "Pengaturan";
$active_page = "pengaturan";
include 'admin_layout.php';
?>

<?php if ($success) { ?>
<div class="mb-6 flex items-center gap-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-xl px-4 py-3">
    <i class="fas fa-check-circle text-emerald-500"></i>
    <p class="text-emerald-700 dark:text-emerald-300 text-sm font-medium"><?= $success ?></p>
</div>
<?php } ?>

<?php if ($error) { ?>
<div class="mb-6 flex items-center gap-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl px-4 py-3">
    <i class="fas fa-exclamation-circle text-red-500"></i>
    <p class="text-red-700 dark:text-red-300 text-sm font-medium"><?= $error ?></p>
</div>
<?php } ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column: Profile & Info -->
    <div class="space-y-6">
        <!-- Profile Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="bg-gradient-to-br from-primary-600 to-primary-700 h-24 relative">
                <div class="absolute -bottom-8 left-6">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-white text-xl font-bold shadow-lg shadow-primary-500/30 border-4 border-white dark:border-slate-800">
                        AD
                    </div>
                </div>
            </div>
            <div class="pt-12 pb-6 px-6">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Administrator</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Admin SMKN 1 Dlanggu</p>
                <div class="mt-4 flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Online
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 text-xs font-semibold">
                        <i class="fas fa-shield-halved text-[10px]"></i>
                        Super Admin
                    </span>
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="p-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-server text-primary-500 text-xs"></i> Metrik Sistem
                </h3>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex flex-col gap-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Status Infrastruktur</span>
                    <div class="flex items-center justify-between mt-1">
                        <span class="text-sm font-medium text-slate-600 dark:text-slate-300">Environment status</span>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-500 text-[10px] font-bold border border-emerald-500/20 uppercase">
                            <span class="w-1 h-1 rounded-full bg-emerald-500 animate-pulse"></span>
                            Stable
                        </span>
                    </div>
                </div>
                
                <div class="pt-2 grid grid-cols-2 gap-4 border-t border-slate-100 dark:border-slate-700">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">PHP Core</span>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white mt-0.5">v<?= phpversion() ?></p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Engine</span>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white mt-0.5">MySQL 8.0</p>
                    </div>
                </div>
                
                <div class="pt-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Akses Terakhir</span>
                    <div class="flex items-center gap-2 mt-1">
                        <i class="fas fa-clock text-slate-300 text-xs"></i>
                        <p class="text-sm font-medium text-slate-600 dark:text-slate-400"><?= date('d F Y, H:i') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Settings -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Informasi Sekolah -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="p-6 border-b border-slate-200 dark:border-slate-700">
                <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-school text-primary-500 text-sm"></i> Informasi Sekolah
                </h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Detail informasi sekolah yang ditampilkan di halaman publik</p>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Nama Sekolah</label>
                        <input type="text" value="SMKN 1 Dlanggu" readonly
                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white outline-none cursor-not-allowed opacity-70">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">NPSN</label>
                        <input type="text" value="20549521" readonly
                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white outline-none cursor-not-allowed opacity-70">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Alamat</label>
                    <input type="text" value="Jl. Raya Dlanggu No. 27, Kec. Dlanggu, Kab. Mojokerto, Jawa Timur 61371" readonly
                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white outline-none cursor-not-allowed opacity-70">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Telepon</label>
                        <input type="text" value="(0321) 1234567" readonly
                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white outline-none cursor-not-allowed opacity-70">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Email</label>
                        <input type="text" value="info@smkn1dlanggu.sch.id" readonly
                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white outline-none cursor-not-allowed opacity-70">
                    </div>
                </div>
                <div class="bg-primary-50 dark:bg-primary-900/20 rounded-xl px-4 py-3 flex items-center gap-3">
                    <i class="fas fa-info-circle text-primary-500 text-sm"></i>
                    <p class="text-primary-700 dark:text-primary-300 text-xs">Data sekolah bersifat read-only. Hubungi developer untuk mengubah.</p>
                </div>
            </div>
        </div>

        <!-- Change Password -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="p-6 border-b border-slate-200 dark:border-slate-700">
                <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-lock text-accent-500 text-sm"></i> Ubah Password
                </h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Perbarui password login admin Anda</p>
            </div>
            <form method="POST" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2" for="current_password">
                        Password Saat Ini <span class="text-red-400">*</span>
                    </label>
                    <input id="current_password" type="password" name="current_password" required
                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-500/20 transition-all duration-200"
                        placeholder="Masukkan password saat ini">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2" for="new_password">
                            Password Baru <span class="text-red-400">*</span>
                        </label>
                        <input id="new_password" type="password" name="new_password" required minlength="4"
                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-500/20 transition-all duration-200"
                            placeholder="Password baru">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2" for="confirm_password">
                            Konfirmasi Password <span class="text-red-400">*</span>
                        </label>
                        <input id="confirm_password" type="password" name="confirm_password" required minlength="4"
                            class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-500/20 transition-all duration-200"
                            placeholder="Ulangi password baru">
                    </div>
                </div>
                <div class="pt-2">
                    <button name="ubah_password" class="inline-flex items-center gap-2 bg-accent-500 hover:bg-accent-600 text-white px-6 py-3 rounded-xl text-sm font-semibold shadow-lg shadow-accent-500/20 hover:shadow-accent-500/30 transition-all duration-300 hover:-translate-y-0.5">
                        <i class="fas fa-key text-xs"></i> Ubah Password
                    </button>
                </div>
            </form>
        </div>

        <!-- Theme -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="p-6 border-b border-slate-200 dark:border-slate-700">
                <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-palette text-primary-500 text-sm"></i> Tampilan
                </h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Sesuaikan tema tampilan admin panel</p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4">
                    <button onclick="setTheme('light')" class="theme-option relative flex flex-col items-center gap-3 p-5 rounded-xl border-2 border-slate-200 dark:border-slate-700 hover:border-primary-400 transition-all duration-200 group" id="themeLight">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center shadow-sm">
                            <i class="fas fa-sun text-xl text-amber-500"></i>
                        </div>
                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">Mode Terang</span>
                        <div class="absolute top-3 right-3 w-5 h-5 rounded-full border-2 border-slate-300 dark:border-slate-600 flex items-center justify-center transition-all duration-200" id="themeLightCheck">
                        </div>
                    </button>
                    <button onclick="setTheme('dark')" class="theme-option relative flex flex-col items-center gap-3 p-5 rounded-xl border-2 border-slate-200 dark:border-slate-700 hover:border-primary-400 transition-all duration-200 group" id="themeDark">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center shadow-sm">
                            <i class="fas fa-moon text-xl text-primary-400"></i>
                        </div>
                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">Mode Gelap</span>
                        <div class="absolute top-3 right-3 w-5 h-5 rounded-full border-2 border-slate-300 dark:border-slate-600 flex items-center justify-center transition-all duration-200" id="themeDarkCheck">
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function setTheme(theme) {
    if (theme === 'dark') {
        document.documentElement.classList.add('dark');
        localStorage.setItem('adminDark', 'yes');
    } else {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('adminDark', 'no');
    }
    updateThemeUI();
}

function updateThemeUI() {
    const isDark = document.documentElement.classList.contains('dark');
    const lightCheck = document.getElementById('themeLightCheck');
    const darkCheck = document.getElementById('themeDarkCheck');
    const lightBtn = document.getElementById('themeLight');
    const darkBtn = document.getElementById('themeDark');

    if (isDark) {
        darkBtn.classList.add('border-primary-500');
        darkBtn.classList.remove('border-slate-200', 'dark:border-slate-700');
        darkCheck.innerHTML = '<i class="fas fa-check text-[10px] text-primary-500"></i>';
        darkCheck.classList.add('border-primary-500', 'bg-primary-50', 'dark:bg-primary-900/30');

        lightBtn.classList.remove('border-primary-500');
        lightBtn.classList.add('border-slate-200', 'dark:border-slate-700');
        lightCheck.innerHTML = '';
        lightCheck.classList.remove('border-primary-500', 'bg-primary-50', 'dark:bg-primary-900/30');
    } else {
        lightBtn.classList.add('border-primary-500');
        lightBtn.classList.remove('border-slate-200', 'dark:border-slate-700');
        lightCheck.innerHTML = '<i class="fas fa-check text-[10px] text-primary-500"></i>';
        lightCheck.classList.add('border-primary-500', 'bg-primary-50');

        darkBtn.classList.remove('border-primary-500');
        darkBtn.classList.add('border-slate-200', 'dark:border-slate-700');
        darkCheck.innerHTML = '';
        darkCheck.classList.remove('border-primary-500', 'bg-primary-50', 'dark:bg-primary-900/30');
    }
}

// Initial
updateThemeUI();
</script>

<?php include 'admin_footer.php'; ?>
