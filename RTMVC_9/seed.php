<?php
require_once __DIR__ . '/app/bootstrap.php';

echo "Memulai seeding data...\n";

$wargaModel = new WargaModel();
$userModel = new UserModel();

$jumlahWarga = 20;
$dataWarga = WargaFactory::createMany($jumlahWarga);

$sukses = 0;
foreach ($dataWarga as $warga) {
    try {
        if ($wargaModel->create($warga)) {
            $sukses++;
        }
    } catch (Exception $e) {
    }
}
echo "Seeding selesai. Berhasil menambahkan $sukses dari $jumlahWarga data warga.\n";