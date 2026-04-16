<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// CEK EDIT
$edit = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM properti WHERE id=$id"));
}

// TAMBAH
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    if ($gambar != "") {
        move_uploaded_file($tmp, "../img/" . $gambar);
    }

    mysqli_query($conn, "INSERT INTO properti (nama_properti, deskripsi, gambar) VALUES (
        '$nama',
        '$deskripsi',
        '$gambar'
    )");

    header("Location: properti.php");
    exit;
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];

    if ($_FILES['gambar']['name'] != "") {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmp, "../img/" . $gambar);

        mysqli_query($conn, "UPDATE properti SET
            nama_properti='$nama',
            deskripsi='$deskripsi',
            gambar='$gambar'
            WHERE id=$id
        ");
    } else {
        mysqli_query($conn, "UPDATE properti SET
            nama_properti='$nama',
            deskripsi='$deskripsi'
            WHERE id=$id
        ");
    }

    header("Location: properti.php");
    exit;
}

$page_title = $edit ? "Edit Properti" : "Tambah Properti";
$active_page = "properti";
include 'admin_layout.php';
?>

<!-- Breadcrumb -->
<div class="flex items-center gap-2 text-sm mb-6">
    <a href="properti.php" class="text-slate-400 hover:text-primary-500 transition-colors duration-200">
        <i class="fas fa-building mr-1"></i> Data Properti
    </a>
    <i class="fas fa-chevron-right text-slate-300 text-xs"></i>
    <span class="text-slate-600 dark:text-slate-300 font-medium"><?= $edit ? 'Edit' : 'Tambah' ?></span>
</div>

<!-- Form Card -->
<div class="max-w-2xl">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fas <?= $edit ? 'fa-pen' : 'fa-plus-circle' ?> text-primary-500 text-sm"></i>
                <?= $edit ? "Edit Properti" : "Tambah Properti Baru" ?>
            </h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1"><?= $edit ? 'Ubah detail properti yang ada' : 'Isi form untuk menambahkan properti/fasilitas baru' ?></p>
        </div>

        <form method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

            <!-- Nama Properti -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2" for="nama">
                    Nama Properti <span class="text-red-400">*</span>
                </label>
                <input id="nama" type="text" name="nama" required
                    value="<?= htmlspecialchars($edit['nama_properti'] ?? '') ?>"
                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-500/20 transition-all duration-200"
                    placeholder="Masukkan nama properti/fasilitas">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2" for="deskripsi">
                    Deskripsi <span class="text-red-400">*</span>
                </label>
                <textarea id="deskripsi" name="deskripsi" required rows="5"
                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-500/20 transition-all duration-200 resize-y"
                    placeholder="Tulis deskripsi properti..."><?= htmlspecialchars($edit['deskripsi'] ?? '') ?></textarea>
            </div>

            <!-- Upload Gambar -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">
                    Gambar <?= $edit ? '(kosongkan jika tidak ingin mengubah)' : '' ?>
                </label>
                <input type="file" name="gambar" id="gambarInput" accept="image/*"
                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 border-dashed rounded-xl px-4 py-3 text-sm text-slate-900 dark:text-white file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary-50 dark:file:bg-primary-900/30 file:text-primary-600 dark:file:text-primary-400 hover:file:bg-primary-100 transition-all duration-200"
                    onchange="previewImage(event)">
                <!-- Preview -->
                <div id="previewContainer" class="mt-3 <?= empty($edit['gambar']) ? 'hidden' : '' ?>">
                    <?php if (!empty($edit['gambar'])) { ?>
                    <img id="imagePreview" src="../img/<?= $edit['gambar'] ?>" class="w-32 h-24 object-cover rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                    <?php } else { ?>
                    <img id="imagePreview" src="" class="w-32 h-24 object-cover rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                    <?php } ?>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-3 pt-4 border-t border-slate-200 dark:border-slate-700">
                <?php if ($edit) { ?>
                <button name="update" class="inline-flex items-center gap-2 bg-accent-500 hover:bg-accent-600 text-white px-6 py-3 rounded-xl text-sm font-semibold shadow-lg shadow-accent-500/20 hover:shadow-accent-500/30 transition-all duration-300 hover:-translate-y-0.5">
                    <i class="fas fa-save text-xs"></i> Update Properti
                </button>
                <?php } else { ?>
                <button name="tambah" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-500 text-white px-6 py-3 rounded-xl text-sm font-semibold shadow-lg shadow-primary-600/20 hover:shadow-primary-500/30 transition-all duration-300 hover:-translate-y-0.5">
                    <i class="fas fa-plus text-xs"></i> Tambah Properti
                </button>
                <?php } ?>
                <a href="properti.php" class="inline-flex items-center gap-2 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-600 dark:text-slate-300 px-6 py-3 rounded-xl text-sm font-semibold transition-all duration-300">
                    <i class="fas fa-arrow-left text-xs"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('previewContainer').classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
}
</script>

<?php include 'admin_footer.php'; ?>