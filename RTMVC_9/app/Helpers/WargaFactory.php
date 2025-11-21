<?php
class WargaFactory {

    private static $namaDepan = ['Andi', 'Budi', 'Cahya', 'Dewi', 'Eka', 'Fajar', 'Gita', 'Hadi', 'Indah', 'Joko'];
    private static $namaBelakang = ['Santoso', 'Wijaya', 'Susanto', 'Lestari', 'Permata', 'Gunawan', 'Putra', 'Wati'];
    private static $kota = ['Jakarta', 'Surabaya', 'Bandung', 'Medan', 'Semarang', 'Makassar', 'Palembang'];
    private static $jalan = ['Merdeka', 'Sudirman', 'Thamrin', 'Diponegoro', 'Gajah Mada', 'Kartini', 'Imam Bonjol'];
    private static $kerja = ['Wiraswasta', 'PNS', 'Karyawan Swasta', 'Guru', 'Mahasiswa', 'Dokter', 'Belum Bekerja'];
    private static $statusKawin = ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'];

    public static function create($data = []) {
        $jk = (rand(0, 1) == 0) ? 'L' : 'P';
        $nama = self::$namaDepan[array_rand(self::$namaDepan)] . ' ' . self::$namaBelakang[array_rand(self::$namaBelakang)];
        
        return array_merge([
            'nik' => '3201' . str_pad(rand(0, 999999999999), 12, '0', STR_PAD_LEFT),
            'nama' => $nama,
            'jenis_kelamin' => $jk,
            'tempat_lahir' => self::$kota[array_rand(self::$kota)],
            'tanggal_lahir' => date('Y-m-d', rand(strtotime('1970-01-01'), strtotime('2005-01-01'))),
            'alamat' => 'Jl. ' . self::$jalan[array_rand(self::$jalan)] . ' No. ' . rand(1, 100),
            'rt' => '001',
            'rw' => '005',
            'no_telepon' => '0812' . str_pad(rand(0, 99999999), 8, '0', STR_PAD_LEFT),
            'pekerjaan' => self::$kerja[array_rand(self::$kerja)],
            'status_perkawinan' => self::$statusKawin[array_rand(self::$statusKawin)],
            'created_by' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ], $data);
    }

    public static function createMany($count) {
        $warga = [];
        for ($i = 0; $i < $count; $i++) {
            $warga[] = self::create();
        }
        return $warga;
    }
}