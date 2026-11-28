<?php
/**
 * File        : pages/buku/tambah.php
 * Deskripsi   : Halaman tambah data buku baru
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

define('BASE_URL', '/Perpustakaan-Rizky');

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../functions/helper.php';
require_once __DIR__ . '/../../functions/buku.func.php';

cekLogin();

$pageTitle = 'Tambah Buku';
$errors    = [];
$input     = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = [
        'kode_buku'  => trim($_POST['kode_buku']  ?? ''),
        'judul'      => trim($_POST['judul']       ?? ''),
        'pengarang'  => trim($_POST['pengarang']   ?? ''),
        'penerbit'   => trim($_POST['penerbit']    ?? ''),
        'tahun'      => trim($_POST['tahun']       ?? ''),
        'kategori'   => trim($_POST['kategori']    ?? ''),
        'stok'       => trim($_POST['stok']        ?? ''),
    ];

    // Validasi server-side
    if ($input['kode_buku'] === '')   $errors[] = 'Kode buku wajib diisi.';
    if ($input['judul']     === '')   $errors[] = 'Judul buku wajib diisi.';
    if ($input['pengarang'] === '')   $errors[] = 'Pengarang wajib diisi.';
    if ($input['penerbit']  === '')   $errors[] = 'Penerbit wajib diisi.';

    if ($input['tahun'] === '' || !preg_match('/^\d{4}$/', $input['tahun'])) {
        $errors[] = 'Tahun harus berupa 4 digit angka yang valid.';
    } elseif ((int)$input['tahun'] < 1900 || (int)$input['tahun'] > (int)date('Y')) {
        $errors[] = 'Tahun tidak valid.';
    }

    if ($input['kategori'] === '') $errors[] = 'Kategori wajib diisi.';

    if (!is_numeric($input['stok']) || (int)$input['stok'] < 0) {
        $errors[] = 'Stok harus berupa angka tidak negatif.';
    }

    // Cek unik kode buku
    if ($input['kode_buku'] !== '' && kodeBukuSudahAda($pdo, $input['kode_buku'])) {
        $errors[] = 'Kode buku "' . htmlspecialchars($input['kode_buku']) . '" sudah digunakan.';
    }

    if (empty($errors)) {
        $berhasil = tambahBuku($pdo, [
            'kode_buku'  => $input['kode_buku'],
            'judul'      => $input['judul'],
            'pengarang'  => $input['pengarang'],
            'penerbit'   => $input['penerbit'],
            'tahun'      => (int)$input['tahun'],
            'kategori'   => $input['kategori'],
            'stok'       => (int)$input['stok'],
        ]);

        if ($berhasil) {
            setFlash('success', 'Buku "' . htmlspecialchars($input['judul']) . '" berhasil ditambahkan.');
            redirect(BASE_URL . '/pages/buku/index.php');
        } else {
            $errors[] = 'Gagal menyimpan data. Silakan coba lagi.';
        }
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <h1><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Buku</h1>
    <a href="<?= BASE_URL ?>/pages/buku/index.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <strong>Terdapat kesalahan:</strong>
    <ul class="mb-0 mt-1">
        <?php foreach ($errors as $e): ?>
        <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" action="" novalidate id="formTambahBuku">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="kode_buku" class="form-label">Kode Buku <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="kode_buku" name="kode_buku"
                           placeholder="Contoh: BK011"
                           value="<?= htmlspecialchars($input['kode_buku'] ?? '') ?>"
                           required maxlength="10">
                </div>
                <div class="col-md-8">
                    <label for="judul" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="judul" name="judul"
                           placeholder="Judul buku"
                           value="<?= htmlspecialchars($input['judul'] ?? '') ?>"
                           required maxlength="200">
                </div>
                <div class="col-md-6">
                    <label for="pengarang" class="form-label">Pengarang <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="pengarang" name="pengarang"
                           placeholder="Nama pengarang"
                           value="<?= htmlspecialchars($input['pengarang'] ?? '') ?>"
                           required maxlength="100">
                </div>
                <div class="col-md-6">
                    <label for="penerbit" class="form-label">Penerbit <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="penerbit" name="penerbit"
                           placeholder="Nama penerbit"
                           value="<?= htmlspecialchars($input['penerbit'] ?? '') ?>"
                           required maxlength="100">
                </div>
                <div class="col-md-4">
                    <label for="tahun" class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="tahun" name="tahun"
                           placeholder="Contoh: 2020"
                           value="<?= htmlspecialchars($input['tahun'] ?? '') ?>"
                           required min="1900" max="<?= date('Y') ?>">
                </div>
                <div class="col-md-4">
                    <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="kategori" name="kategori"
                           placeholder="Contoh: Komputer"
                           value="<?= htmlspecialchars($input['kategori'] ?? '') ?>"
                           required maxlength="50">
                </div>
                <div class="col-md-4">
                    <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="stok" name="stok"
                           placeholder="0"
                           value="<?= htmlspecialchars($input['stok'] ?? '0') ?>"
                           required min="0">
                </div>
            </div>

            <hr class="my-3">
            <div class="d-flex gap-2 justify-content-end">
                <a href="<?= BASE_URL ?>/pages/buku/index.php" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary" id="btnSimpanBuku">
                    <i class="bi bi-save me-1"></i>Simpan Buku
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
