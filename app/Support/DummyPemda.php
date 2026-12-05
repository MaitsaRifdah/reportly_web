<?php

namespace App\Support;

/**
 * DATA DUMMY untuk modul Admin Pemda (belum terhubung ke database).
 * Nanti tinggal diganti query Eloquent di controller masing-masing.
 * Semua koordinat hanya perkiraan lokasi di Kota Makassar untuk ilustrasi.
 */
class DummyPemda
{
    public static function statistik(): array
    {
        return ['menunggu' => 24, 'diverifikasi' => 18, 'diproses' => 31, 'selesai' => 87];
    }

    public static function persenSelesai(): int
    {
        $s = self::statistik();

        return (int) round($s['selesai'] / array_sum($s) * 100);
    }

    public static function perKategori(): array
    {
        return [
            'Jalan rusak' => 56,
            'Lampu jalan mati' => 38,
            'Sampah menumpuk' => 30,
            'Drainase mampet' => 22,
            'Taman & halte' => 14,
        ];
    }

    public static function perKecamatan(): array
    {
        return [
            'Panakkukang' => 21, 'Rappocini' => 19, 'Tamalate' => 18, 'Biringkanaya' => 16,
            'Manggala' => 14, 'Tamalanrea' => 13, 'Makassar' => 12, 'Tallo' => 11,
        ];
    }

    public static function laporan(): array
    {
        return [
            ['id' => 1, 'kode' => 'RPT-261201-A1B2', 'judul' => 'Jalan berlubang di depan pasar', 'kategori' => 'Jalan rusak', 'dinas' => 'Dinas PU', 'prioritas' => 'tinggi', 'status' => 'menunggu', 'pelapor' => 'Andi Mappaita', 'tanggal' => '1 Des 2026', 'alamat' => 'Dekat Pasar Terong, Kec. Bontoala', 'lat' => -5.1357, 'lng' => 119.4203, 'deskripsi' => 'Lubang sedalam kira-kira 20 cm di tengah jalan, sudah beberapa motor terjatuh.'],
            ['id' => 2, 'kode' => 'RPT-261202-C3D4', 'judul' => 'Lampu mati di lorong sekolah', 'kategori' => 'Lampu jalan', 'dinas' => 'Dinas Perhubungan', 'prioritas' => 'sedang', 'status' => 'menunggu', 'pelapor' => 'Sitti Nurhaliza', 'tanggal' => '2 Des 2026', 'alamat' => 'Jl. Sultan Alauddin, Kec. Tamalate', 'lat' => -5.1840, 'lng' => 119.4250, 'deskripsi' => 'Tiga tiang lampu padam sehingga lorong menuju sekolah gelap saat sore.'],
            ['id' => 3, 'kode' => 'RPT-261202-E5F6', 'judul' => 'Drainase tersumbat sampah', 'kategori' => 'Drainase', 'dinas' => 'Dinas PU', 'prioritas' => 'rendah', 'status' => 'menunggu', 'pelapor' => 'Muh. Ardiansyah', 'tanggal' => '2 Des 2026', 'alamat' => 'Jl. Hertasning, Kec. Rappocini', 'lat' => -5.1800, 'lng' => 119.4480, 'deskripsi' => 'Saluran air penuh sampah plastik dan menimbulkan genangan saat hujan.'],
            ['id' => 4, 'kode' => 'RPT-261203-G7H8', 'judul' => 'Sampah menumpuk di bahu jalan', 'kategori' => 'Sampah', 'dinas' => 'DLH', 'prioritas' => 'sedang', 'status' => 'diverifikasi', 'pelapor' => 'Nurul Hikmah', 'tanggal' => '3 Des 2026', 'alamat' => 'Jl. Perintis Kemerdekaan, Kec. Tamalanrea', 'lat' => -5.1330, 'lng' => 119.4880, 'deskripsi' => 'Tumpukan sampah rumah tangga belum diangkut lebih dari seminggu.'],
            ['id' => 5, 'kode' => 'RPT-261203-J9K1', 'judul' => 'Halte rusak dan atap bocor', 'kategori' => 'Taman & halte', 'dinas' => 'Dinas Perhubungan', 'prioritas' => 'rendah', 'status' => 'diproses', 'pelapor' => 'Rahmat Hidayat', 'tanggal' => '3 Des 2026', 'alamat' => 'Jl. AP Pettarani, Kec. Panakkukang', 'lat' => -5.1612, 'lng' => 119.4385, 'deskripsi' => 'Atap halte berlubang dan bangku patah sehingga tidak nyaman dipakai.'],
            ['id' => 6, 'kode' => 'RPT-261204-L2M3', 'judul' => 'Aspal bergelombang dekat Pantai Losari', 'kategori' => 'Jalan rusak', 'dinas' => 'Dinas PU', 'prioritas' => 'tinggi', 'status' => 'diproses', 'pelapor' => 'Dewi Anggraini', 'tanggal' => '4 Des 2026', 'alamat' => 'Jl. Penghibur, Kec. Ujung Pandang', 'lat' => -5.1436, 'lng' => 119.4073, 'deskripsi' => 'Aspal bergelombang dan retak memanjang, membahayakan pengendara.'],
            ['id' => 7, 'kode' => 'RPT-261128-N4P5', 'judul' => 'Lampu PJU Jl. Veteran padam', 'kategori' => 'Lampu jalan', 'dinas' => 'Dinas Perhubungan', 'prioritas' => 'sedang', 'status' => 'selesai', 'pelapor' => 'Yusuf Amir', 'tanggal' => '28 Nov 2026', 'alamat' => 'Jl. Veteran Selatan, Kec. Mamajang', 'lat' => -5.1700, 'lng' => 119.4090, 'deskripsi' => 'Lampu penerangan jalan mati total sejak dua minggu lalu.'],
            ['id' => 8, 'kode' => 'RPT-261204-Q6R7', 'judul' => 'Selokan meluap di Jl. Boulevard', 'kategori' => 'Drainase', 'dinas' => 'Dinas PU', 'prioritas' => 'tinggi', 'status' => 'diverifikasi', 'pelapor' => 'Fitriani Basri', 'tanggal' => '4 Des 2026', 'alamat' => 'Jl. Boulevard, Kec. Panakkukang', 'lat' => -5.1530, 'lng' => 119.4450, 'deskripsi' => 'Air selokan meluap ke badan jalan setiap kali hujan deras.'],
        ];
    }

    public static function cariLaporan(int $id): ?array
    {
        foreach (self::laporan() as $l) {
            if ($l['id'] === $id) {
                return $l;
            }
        }

        return null;
    }

    public static function dinas(): array
    {
        return [
            ['nama' => 'Dinas Pekerjaan Umum (PU)', 'kontak' => '(0411) 111-001', 'petugas' => 6, 'deskripsi' => 'Jalan, jembatan, dan drainase.'],
            ['nama' => 'Dinas Lingkungan Hidup (DLH)', 'kontak' => '(0411) 111-002', 'petugas' => 4, 'deskripsi' => 'Kebersihan dan persampahan.'],
            ['nama' => 'Dinas Perhubungan', 'kontak' => '(0411) 111-003', 'petugas' => 3, 'deskripsi' => 'Lampu jalan dan halte.'],
        ];
    }

    public static function kategori(): array
    {
        return [
            ['nama' => 'Jalan rusak', 'dinas' => 'Dinas PU', 'total' => 56],
            ['nama' => 'Lampu jalan mati', 'dinas' => 'Dinas Perhubungan', 'total' => 38],
            ['nama' => 'Sampah menumpuk', 'dinas' => 'DLH', 'total' => 30],
            ['nama' => 'Drainase mampet', 'dinas' => 'Dinas PU', 'total' => 22],
            ['nama' => 'Taman & halte', 'dinas' => 'Dinas Perhubungan', 'total' => 14],
        ];
    }

    public static function users(): array
    {
        return [
            ['nama' => 'Hasanuddin Daeng', 'email' => 'hasanuddin@pu.makassarkota.test', 'role' => 'Petugas Dinas', 'dinas' => 'Dinas PU'],
            ['nama' => 'Marwah Salsabila', 'email' => 'marwah@dlh.makassarkota.test', 'role' => 'Petugas Dinas', 'dinas' => 'DLH'],
            ['nama' => 'Ilham Saputra', 'email' => 'ilham@dishub.makassarkota.test', 'role' => 'Petugas Dinas', 'dinas' => 'Dinas Perhubungan'],
            ['nama' => 'Admin Pemda', 'email' => 'admin@reportly.test', 'role' => 'Admin Pemda', 'dinas' => '-'],
        ];
    }
}
