<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
</head>
<body class="rp">
<div class="lp-hero">
    <div class="lp-nav">
        <a href="{{ route('home') }}" class="rp-brand" style="padding:0"><x-logo /> Reportly</a>
        <nav>
            <a href="#cara-kerja">Cara Kerja</a>
            <a href="#untuk-siapa">Untuk Siapa</a>
            <a href="{{ route('laporan.jelajahi') }}">Laporan Publik</a>
        </nav>
        <div style="display:flex;gap:10px">
            <a href="{{ route('login') }}" class="rp-btn outline sm">Masuk</a>
            <a href="{{ route('register') }}" class="rp-btn sm">Daftar</a>
        </div>
    </div>
    <div class="lp-wrap">
        <div class="inner">
            <div>
                <span class="lp-chip">Pengaduan fasilitas umum</span>
                <h1>Lapor sekali, pantau sampai selesai.</h1>
                <p class="rp-muted" style="max-width:420px;font-size:16px">Satu pintu digital untuk melaporkan jalan rusak, lampu mati, sampah, dan drainase di Kota Makassar. Setiap laporan punya foto, titik peta, dan status yang bisa dilacak.</p>
                <div style="display:flex;gap:12px;margin-top:26px">
                    <a href="{{ route('laporan.create') }}" class="rp-btn">Buat Laporan</a>
                    <a href="{{ route('laporan.jelajahi') }}" class="rp-btn outline">Lacak Laporan</a>
                </div>
            </div>
            <div class="rp-card" style="padding:22px;box-shadow:0 20px 50px rgba(20,32,28,.08)">
                <img
                    src="https://www.mediasulsel.com/wp-content/uploads/2021/01/IMG_20210123_082308.jpg"
                    alt="Jalan berlubang di depan pasar"
                    style="width:100%;height:200px;object-fit:cover;border-radius:12px;margin-bottom:16px;display:block"
                >
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <strong>Jalan berlubang di depan pasar</strong><span class="rp-badge b-diproses">Diproses</span>
                </div>
                <p class="rp-small rp-muted" style="margin:6px 0 12px">Contoh laporan · Kategori: Jalan Rusak · Dinas PU</p>
                <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap">
                    <span class="rp-badge b-menunggu">Menunggu</span>→<span class="rp-badge b-diverifikasi">Diverifikasi</span>→<span class="rp-badge b-diproses">Diproses</span>→<span class="rp-badge b-selesai">Selesai</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="lp-sec" id="cara-kerja">
    <div class="lp-wrap">
        <h2>Dari laporan sampai perbaikan</h2>
        <p class="rp-muted">Empat langkah, semuanya terlihat oleh pelapor.</p>
        <div class="lp-steps">
            <div><div class="n">1</div><h3>Buat laporan</h3><p class="rp-small rp-muted">Isi judul, kategori, foto, dan tandai lokasi di peta.</p></div>
            <div><div class="n">2</div><h3>Verifikasi admin</h3><p class="rp-small rp-muted">Admin memeriksa, menentukan prioritas, lalu meneruskan ke dinas.</p></div>
            <div><div class="n">3</div><h3>Penanganan petugas</h3><p class="rp-small rp-muted">Petugas memperbarui progres dan mengunggah bukti foto.</p></div>
            <div><div class="n">4</div><h3>Selesai</h3><p class="rp-small rp-muted">Pelapor menerima notifikasi email dan melihat hasil perbaikan.</p></div>
        </div>
    </div>
</section>

<section class="lp-sec alt" id="untuk-siapa">
    <div class="lp-wrap">
        <h2>Satu platform, tiga peran</h2>
        <div class="lp-roles">
            <div class="rp-card"><h3>Warga</h3><p class="rp-muted" style="margin-top:8px">Melapor, memantau status, mendukung laporan serupa, dan berdiskusi di kolom komentar.</p></div>
            <div class="rp-card"><h3>Petugas Dinas</h3><p class="rp-muted" style="margin-top:8px">Menerima tugas terdisposisi, mengurutkan berdasarkan prioritas, dan melaporkan penyelesaian.</p></div>
            <div class="rp-card"><h3>Admin Pemda</h3><p class="rp-muted" style="margin-top:8px">Verifikasi, tetapkan prioritas, pantau statistik, kelola data master, dan ekspor rekap PDF atau Excel.</p></div>
        </div>
        <div class="lp-cta">
            <div><h2>Temukan fasilitas rusak? Laporkan sekarang.</h2><p>Gratis, cukup dengan akun warga.</p></div>
            <a href="{{ route('register') }}" class="rp-btn">Daftar Sekarang</a>
        </div>
    </div>
</section>

<footer class="lp-foot"><div class="lp-wrap">Reportly · Proyek UAS · Maitsa Rifdah Fadhilah, Amelya Rahma, Muh. Fharel Pebrian Pratama</div></footer>
</body>
</html>
