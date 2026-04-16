<?php
session_start();
include '../config/koneksi.php';

// PROTEKSI LOGIN
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// ANTI BACK
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// HITUNG DATA
$jml_kegiatan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kegiatan"));
$jml_properti = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM properti"));

// 5 kegiatan terbaru
$kegiatan_terbaru = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY id DESC LIMIT 5");

// Total gambar
$total_gambar_k = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kegiatan WHERE gambar IS NOT NULL AND gambar != ''"));
$total_gambar_p = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM properti WHERE gambar IS NOT NULL AND gambar != ''"));
$total_gambar = $total_gambar_k + $total_gambar_p;

$page_title = "Dashboard";
$active_page = "dashboard";
include 'admin_layout.php';
?>

<!-- Dashboard Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <!-- Total Kegiatan -->
    <div class="group bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm hover:shadow-xl border border-slate-200 dark:border-slate-700 transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-primary-500/10 to-primary-600/10 dark:from-primary-400/20 dark:to-primary-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-calendar-alt text-lg text-primary-600 dark:text-primary-400"></i>
            </div>
            <a href="data_kegiatan.php" class="text-xs text-slate-400 hover:text-primary-500 transition-colors duration-200">
                Lihat <i class="fas fa-arrow-right text-[10px] ml-1"></i>
            </a>
        </div>
        <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white"><?= $jml_kegiatan ?></h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 font-medium mt-1">Total Kegiatan</p>
    </div>

    <!-- Total Properti -->
    <div class="group bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm hover:shadow-xl border border-slate-200 dark:border-slate-700 transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500/10 to-emerald-600/10 dark:from-emerald-400/20 dark:to-emerald-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-building text-lg text-emerald-600 dark:text-emerald-400"></i>
            </div>
            <a href="properti.php" class="text-xs text-slate-400 hover:text-emerald-500 transition-colors duration-200">
                Lihat <i class="fas fa-arrow-right text-[10px] ml-1"></i>
            </a>
        </div>
        <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white"><?= $jml_properti ?></h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 font-medium mt-1">Total Properti</p>
    </div>

    <!-- Total Gambar -->
    <div class="group bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm hover:shadow-xl border border-slate-200 dark:border-slate-700 transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-accent-500/10 to-accent-600/10 dark:from-accent-400/20 dark:to-accent-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-images text-lg text-accent-600 dark:text-accent-400"></i>
            </div>
            <span class="text-xs text-slate-400">Media</span>
        </div>
        <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white"><?= $total_gambar ?></h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 font-medium mt-1">Total Gambar</p>
    </div>

    <!-- Total Semua -->
    <div class="group bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm hover:shadow-xl border border-slate-200 dark:border-slate-700 transition-all duration-300 hover:-translate-y-1">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-rose-500/10 to-rose-600/10 dark:from-rose-400/20 dark:to-rose-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-database text-lg text-rose-600 dark:text-rose-400"></i>
            </div>
            <span class="text-xs text-slate-400">Total</span>
        </div>
        <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white"><?= $jml_kegiatan + $jml_properti ?></h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 font-medium mt-1">Total Data</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Quick Actions -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-200 dark:border-slate-700">
        <h3 class="text-base font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
            <i class="fas fa-bolt text-accent-500 text-sm"></i> Aksi Cepat
        </h3>
        <div class="space-y-3">
            <a href="kegiatan.php" class="flex items-center gap-3 p-3 rounded-xl bg-primary-50 dark:bg-primary-900/20 hover:bg-primary-100 dark:hover:bg-primary-900/30 text-primary-700 dark:text-primary-300 transition-all duration-200 group">
                <div class="w-10 h-10 rounded-xl bg-primary-500/10 dark:bg-primary-500/20 flex items-center justify-center">
                    <i class="fas fa-plus text-primary-500 text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold">Tambah Kegiatan</p>
                    <p class="text-xs text-primary-500/60 dark:text-primary-400/60">Buat kegiatan baru</p>
                </div>
                <i class="fas fa-arrow-right ml-auto text-xs opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all duration-300"></i>
            </a>
            <a href="tambah_properti.php" class="flex items-center gap-3 p-3 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 hover:bg-emerald-100 dark:hover:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 transition-all duration-200 group">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 flex items-center justify-center">
                    <i class="fas fa-plus text-emerald-500 text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold">Tambah Properti</p>
                    <p class="text-xs text-emerald-500/60 dark:text-emerald-400/60">Tambah fasilitas baru</p>
                </div>
                <i class="fas fa-arrow-right ml-auto text-xs opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all duration-300"></i>
            </a>
            <a href="pengaturan.php" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 hover:bg-slate-100 dark:hover:bg-slate-700/50 text-slate-700 dark:text-slate-300 transition-all duration-200 group">
                <div class="w-10 h-10 rounded-xl bg-slate-200/60 dark:bg-slate-600/30 flex items-center justify-center">
                    <i class="fas fa-cog text-slate-500 text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold">Pengaturan</p>
                    <p class="text-xs text-slate-400">Kelola profil & situs</p>
                </div>
                <i class="fas fa-arrow-right ml-auto text-xs opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all duration-300"></i>
            </a>
        </div>
    </div>

    <!-- Kegiatan Terbaru -->
    <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-200 dark:border-slate-700">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-clock text-primary-500 text-sm"></i> Kegiatan Terbaru
            </h3>
            <a href="data_kegiatan.php" class="text-xs text-primary-500 hover:text-primary-600 font-medium transition-colors duration-200">
                Lihat Semua <i class="fas fa-arrow-right text-[10px] ml-1"></i>
            </a>
        </div>

        <?php if (mysqli_num_rows($kegiatan_terbaru) > 0) { ?>
        <div class="space-y-3">
            <?php while($row = mysqli_fetch_assoc($kegiatan_terbaru)) { ?>
            <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-all duration-200 group">
                <div class="w-14 h-14 rounded-xl overflow-hidden shrink-0 bg-slate-100 dark:bg-slate-700">
                    <?php if ($row['gambar']) { ?>
                        <img src="../img/<?= $row['gambar'] ?>" alt="<?= htmlspecialchars($row['judul']) ?>" class="w-full h-full object-cover">
                    <?php } else { ?>
                        <div class="w-full h-full flex items-center justify-center text-slate-300 dark:text-slate-600">
                            <i class="fas fa-image text-lg"></i>
                        </div>
                    <?php } ?>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white truncate"><?= htmlspecialchars($row['judul']) ?></p>
                    <p class="text-xs text-slate-400 mt-0.5">
                        <i class="far fa-calendar-alt mr-1"></i>
                        <?= $row['tanggal'] ? date('d M Y', strtotime($row['tanggal'])) : '-' ?>
                    </p>
                </div>
                <a href="kegiatan.php?id=<?= $row['id'] ?>" class="opacity-0 group-hover:opacity-100 w-8 h-8 rounded-lg bg-primary-50 dark:bg-primary-900/30 flex items-center justify-center text-primary-500 text-xs transition-all duration-200 hover:bg-primary-100 dark:hover:bg-primary-900/50">
                    <i class="fas fa-pen"></i>
                </a>
            </div>
            <?php } ?>
        </div>
        <?php } else { ?>
        <div class="text-center py-10">
            <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
                <i class="fas fa-inbox text-2xl text-slate-300 dark:text-slate-500"></i>
            </div>
            <p class="text-slate-400 text-sm">Belum ada kegiatan</p>
            <a href="kegiatan.php" class="text-primary-500 text-sm font-medium mt-2 inline-block hover:text-primary-600">+ Tambah Kegiatan Pertama</a>
        </div>
        <?php } ?>
    </div>
</div>

<?php include 'admin_footer.php'; ?>