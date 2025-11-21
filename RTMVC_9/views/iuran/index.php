<?php
$title = 'Data Iuran';
$pageTitle = 'Manajemen Iuran Warga';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Iuran Warga</h5>
        <?php if (AuthHelper::hasRole(['admin', 'sekretaris'])): ?>
        <a href="/iuran/create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Catat Iuran
        </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <?php if (AuthHelper::hasRole(['admin', 'sekretaris'])): ?>
                        <th>Nama Warga</th>
                        <?php endif; ?>
                        <th>Jenis Iuran</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($iuran)): ?>
                        <?php foreach ($iuran as $i => $item): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <?php if (AuthHelper::hasRole(['admin', 'sekretaris'])): ?>
                            <td><?= htmlspecialchars($item['nama_warga'] ?? 'N/A') ?></td>
                            <?php endif; ?>
                            <td><?= htmlspecialchars($item['jenis_iuran']) ?></td>
                            <td><?= date('d/m/Y', strtotime($item['tanggal_iuran'])) ?></td>
                            <td>Rp <?= number_format($item['jumlah'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge bg-<?= $item['status'] === 'lunas' ? 'success' : 'warning' ?>">
                                    <?= ucfirst($item['status']) ?>
                                </span>
                            </td>
                            <td>
                            <?php if (AuthHelper::hasRole(['admin', 'sekretaris']) && $item['status'] == 'belum_lunas'): ?>
                                <form action="/iuran/updateStatus/<?= $item['id'] ?>" method="POST" class="d-inline">
                                    <?= CSRFHelper::field() ?>
                                    <input type="hidden" name="status" value="lunas">
                                    <button type="submit" class="btn btn-sm btn-success" title="Tandai Lunas">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                            <?php if (AuthHelper::hasRole(['admin'])): ?>
                                <form action="/iuran/delete/<?= $item['id'] ?>" method="POST" class="d-inline">
                                    <?= CSRFHelper::field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger btn-delete" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= AuthHelper::hasRole(['admin', 'sekretaris']) ? '7' : '6' ?>" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                <p class="text-muted mt-3">Belum ada data iuran</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>