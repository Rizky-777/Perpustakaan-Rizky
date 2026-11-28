<?php
/**
 * File        : pages/anggota/tambah.php
 * Deskripsi   : Halaman tambah anggota baru
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

define('BASE_URL', '/Perpustakaan-Rizky');

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../functions/helper.php';
require_once __DIR__ . '/../../functions/anggota.func.php';

cekLogin();

$pageTitle = 'Tambah Anggota';
$errors    = [];
$input     = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = [
        'kode_anggota'  => trim($_POST['kode_anggota']  ?? ''),
        'nama'          => trim($_POST['nama']           ?? ''),
        'jenis_kelamin' => trim($_POST['jenis_kelamin']  ?? ''),
        'alamat'        => trim($_POST['alamat']         ?? ''),
        'telepon'       => trim($_POST['telepon']        ?? ''),
        'email'         => trim($_POST['email']          ?? ''),
    ];

    // Validasi server-side
    if ($input['kode_anggota'] === '') $errors[] = 'Kode anggota wajib diisi.';
    if ($input['nama']         === '') $errors[] = 'Nama wajib diisi.';
    if (!in_array($input['jenis_kelamin'], ['L', 'P'], true)) $errors[] = 'Jenis kelamin tidak valid.';
    if ($input['alamat']   === '') $errors[] = 'Alamat wajib diisi.';
    if ($input['telepon']  === '') $errors[] = 'Nomor telepon wajib diisi.';
    if ($input['email']    === '' || !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email tidak valid.';
    }

    if ($input['kode_anggota'] !== '' && kodeAnggotaSudahAda($pdo, $input['kode_anggota'])) {
        $errors[] = 'Kode anggota "' . htmlspecialchars($input['kode_anggota']) . '" sudah digunakan.';
    }

    if (empty($errors)) {
        $berhasil = tambahAnggota($pdo, $input);

        if ($berhasil) {
            setFlash('success', 'Anggota "' . htmlspecialchars($input['nama']) . '" berhasil ditambahkan.');
            redirect(BASE_URL . '/pages/anggota/index.php');
        } else {
            $errors[] = 'Gagal menyimpan data. Silakan coba lagi.';
        }
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <h1><i class="bi bi-person-plus me-2 text-success"></i>Tambah Anggota</h1>
    <a href="<?= BASE_URL ?>/pages/anggota/index.php" class="btn btn-outline-secondary">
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
        <form method="POST" action="" novalidate id="formTambahAnggota">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="kode_anggota" class="form-label">Kode Anggota <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="kode_anggota" name="kode_anggota"
                           placeholder="Contoh: AG006"
                           value="<?= htmlspecialchars($input['kode_anggota'] ?? '') ?>"
                           required maxlength="10">
                </div>
                <div class="col-md-5">
                    <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama" name="nama"
                           placeholder="Nama lengkap anggota"
                           value="<?= htmlspecialchars($input['nama'] ?? '') ?>"
                           required maxlength="100">
                </div>
                <div class="col-md-3">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">-- Pilih --</option>
                        <option value="L" <?= (($input['jenis_kelamin'] ?? '') === 'L') ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= (($input['jenis_kelamin'] ?? '') === 'P') ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div class="col-12">
                    <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="2"
                              placeholder="Alamat lengkap anggota"
                              required><?= htmlspecialchars($input['alamat'] ?? '') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label for="telepon" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                    <input type="tel" class="form-control" id="telepon" name="telepon"
                           placeholder="08xxxxxxxxxx"
                           value="<?= htmlspecialchars($input['telepon'] ?? '') ?>"
                           required maxlength="20">
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email"
                           placeholder="anggota@email.com"
                           value="<?= htmlspecialchars($input['email'] ?? '') ?>"
                           required maxlength="100">
                </div>
            </div>

            <hr class="my-3">
            <div class="d-flex gap-2 justify-content-end">
                <a href="<?= BASE_URL ?>/pages/anggota/index.php" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-success" id="btnSimpanAnggota">
                    <i class="bi bi-save me-1"></i>Simpan Anggota
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
