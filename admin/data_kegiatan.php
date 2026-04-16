<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// EXPORT CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=data_kegiatan_' . date('Y-m-d') . '.csv');
    $output = fopen('php://output', 'w');
    // BOM for Excel
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($output, ['No', 'Judul', 'Deskripsi', 'Tanggal', 'Gambar']);
    $exportData = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY tanggal DESC");
    $no = 1;
    while ($row = mysqli_fetch_assoc($exportData)) {
        fputcsv($output, [$no++, $row['judul'], $row['deskripsi'], $row['tanggal'], $row['gambar']]);
    }
    fclose($output);
    exit;
}

// HAPUS
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM kegiatan WHERE id=$_GET[id]");
    header("Location: data_kegiatan.php?msg=deleted");
    exit;
}

// AMBIL DATA
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
if ($search) {
    $data = mysqli_query($conn, "SELECT * FROM kegiatan WHERE judul LIKE '%$search%' OR deskripsi LIKE '%$search%' ORDER BY tanggal DESC");
} else {
    $data = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY tanggal DESC");
}

$page_title = "Data Kegiatan";
$active_page = "kegiatan";
include 'admin_layout.php';
?>

<!-- Header Actions -->
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
    <div>
        <p class="text-sm text-slate-500 dark:text-slate-400">Kelola semua data kegiatan sekolah</p>
    </div>
    <div class="flex items-center gap-3 w-full sm:w-auto">
        <a href="kegiatan.php" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-primary-600/20 hover:shadow-primary-500/30 transition-all duration-300 hover:-translate-y-0.5">
            <i class="fas fa-plus text-xs"></i> Tambah Kegiatan
        </a>
        <a href="?export=csv" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-emerald-600/20 hover:shadow-emerald-500/30 transition-all duration-300 hover:-translate-y-0.5">
            <i class="fas fa-download text-xs"></i> Export CSV
        </a>
    </div>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') { ?>
<div class="mb-4 flex items-center gap-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-xl px-4 py-3">
    <i class="fas fa-check-circle text-emerald-500"></i>
    <p class="text-emerald-700 dark:text-emerald-300 text-sm font-medium">Data kegiatan berhasil dihapus!</p>
</div>
<?php } ?>

<!-- Search -->
<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
    <div class="p-4 border-b border-slate-200 dark:border-slate-700">
        <form method="GET" class="flex items-center gap-3">
            <div class="relative flex-1 max-w-md">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" name="q" value="<?= htmlspecialchars($search) ?>"
                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl pl-10 pr-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-500/20 transition-all duration-200"
                    placeholder="Cari kegiatan...">
            </div>
            <button type="submit" class="px-4 py-2.5 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-600 dark:text-slate-300 rounded-xl text-sm font-medium transition-all duration-200">
                Cari
            </button>
            <?php if ($search) { ?>
            <a href="data_kegiatan.php" class="px-4 py-2.5 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-400 rounded-xl text-sm font-medium transition-all duration-200">
                <i class="fas fa-times"></i> Reset
            </a>
            <?php } ?>
        </form>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-12">No</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Gambar</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Judul</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider hidden md:table-cell">Deskripsi</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tanggal</th>
                    <th class="text-right px-5 py-3.5 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) { ?>
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors duration-150 group">
                    <td class="px-5 py-4">
                        <span class="text-sm font-semibold text-slate-400"><?= $no++ ?></span>
                    </td>
                    <td class="px-5 py-4">
                        <?php if ($row['gambar']) { ?>
                        <div class="w-14 h-14 rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-700 shadow-sm">
                            <img src="../img/<?= $row['gambar'] ?>" alt="" class="w-full h-full object-cover">
                        </div>
                        <?php } else { ?>
                        <div class="w-14 h-14 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
                            <i class="fas fa-image text-slate-300 dark:text-slate-500"></i>
                        </div>
                        <?php } ?>
                    </td>
                    <td class="px-5 py-4">
                        <p class="text-sm font-semibold text-slate-900 dark:text-white"><?= htmlspecialchars($row['judul']) ?></p>
                    </td>
                    <td class="px-5 py-4 hidden md:table-cell">
                        <p class="text-sm text-slate-500 dark:text-slate-400 max-w-xs truncate"><?= htmlspecialchars(substr($row['deskripsi'], 0, 80)) ?>...</p>
                    </td>
                    <td class="px-5 py-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 text-xs font-medium">
                            <i class="far fa-calendar-alt text-[10px]"></i>
                            <?= $row['tanggal'] ? date('d M Y', strtotime($row['tanggal'])) : '-' ?>
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="kegiatan.php?id=<?= $row['id'] ?>" class="w-8 h-8 rounded-lg bg-accent-50 dark:bg-accent-900/20 flex items-center justify-center text-accent-600 dark:text-accent-400 hover:bg-accent-100 dark:hover:bg-accent-900/30 transition-all duration-200" title="Edit">
                                <i class="fas fa-pen text-xs"></i>
                            </a>
                            <a href="?hapus&id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus kegiatan ini?')" class="w-8 h-8 rounded-lg bg-red-50 dark:bg-red-900/20 flex items-center justify-center text-red-500 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/30 transition-all duration-200" title="Hapus">
                                <i class="fas fa-trash text-xs"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <?php if (mysqli_num_rows($data) === 0) { ?>
        <div class="text-center py-12">
            <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
                <i class="fas fa-search text-2xl text-slate-300 dark:text-slate-500"></i>
            </div>
            <p class="text-slate-400 text-sm font-medium"><?= $search ? 'Tidak ditemukan hasil untuk "' . htmlspecialchars($search) . '"' : 'Belum ada data kegiatan' ?></p>
        </div>
        <?php } ?>
    </div>
</div>

<?php include 'admin_footer.php'; ?>