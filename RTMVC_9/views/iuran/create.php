<?php
$title = 'Catat Iuran';
$pageTitle = 'Form Pencatatan Iuran';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Pencatatan Iuran</h5>
    </div>
    <div class="card-body">
        <form action="/iuran/store" method="POST">
            <?= CSRFHelper::field() ?>
            
            <div class="mb-3">
                <label class="form-label">Pilih Warga <span class="text-danger">*</span></label>
                <select class="form-control" name="warga_id" required>
                    <option value="">-- Pilih Warga --</option>
                    <?php foreach ($warga as $w): ?>
                    <option value="<?= $w['id'] ?>">
                        <?= htmlspecialchars($w['nama']) ?> (NIK: <?= htmlspecialchars($w['nik']) ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Iuran <span class="text-danger">*</span></label>
                    <select class="form-control" name="jenis_iuran" required>
                        <option value="Iuran Bulanan">Iuran Bulanan</option>
                        <option value="Iuran Keamanan">Iuran Keamanan</option>
                        <option value="Iuran Kebersihan">Iuran Kebersihan</option>
                        <option value="Sumbangan Kegiatan">Sumbangan Kegiatan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Iuran <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="tanggal_iuran" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jumlah (Rp) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" name="jumlah" required placeholder="Contoh: 50000">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-control" name="status" required>
                        <option value="lunas">Lunas</option>
                        <option value="belum_lunas">Belum Lunas</option>
                    </select>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="/iuran" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>