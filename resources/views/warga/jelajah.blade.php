@extends('layouts.app')
@section('title', 'Jelajahi Laporan')
@section('content')
    <div class="rp-page-head">
        <div>
            <h1>Jelajahi laporan</h1>
            <p>Lihat laporan warga di seluruh Kota Makassar. Dukung masalah yang sama agar lebih cepat ditangani.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('laporan.jelajahi') }}" class="rp-card" style="margin-bottom:20px;padding:16px 18px">
        <div class="rp-row" style="align-items:flex-end;flex-wrap:wrap">
            <div style="flex:2;min-width:200px">
                <label class="rp-small" style="font-weight:700;display:block;margin-bottom:5px">Cari</label>
                <input class="rp-input" name="q" value="{{ $q }}" placeholder="Judul, alamat, atau kode tiket">
            </div>
            <div style="min-width:160px">
                <label class="rp-small" style="font-weight:700;display:block;margin-bottom:5px">Kategori</label>
                <select class="rp-select" name="kategori">
                    <option value="">Semua</option>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}" @selected((string) $kategoriDipilih === (string) $k->id)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div style="min-width:150px">
                <label class="rp-small" style="font-weight:700;display:block;margin-bottom:5px">Status</label>
                <select class="rp-select" name="status">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Laporan::ALUR as $s)
                        <option value="{{ $s }}" @selected($status === $s)>{{ \App\Models\Laporan::LABEL_STATUS[$s] }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex:0 0 auto;display:flex;gap:8px">
                <button class="rp-btn">Terapkan</button>
                <a href="{{ route('laporan.jelajahi') }}" class="rp-btn outline">Reset</a>
            </div>
        </div>
    </form>

    <div class="rp-card" style="margin-bottom:22px">
        <h2>Peta sebaran laporan</h2>
        <div id="peta" class="rp-map tall"></div>
        <div class="rp-legend">
            @foreach (['menunggu' => '#e0a800', 'diverifikasi' => '#2f6fd1', 'diproses' => '#7a4fd6', 'selesai' => '#1f9d55'] as $s => $warna)
                <span><i style="background:{{ $warna }}"></i>{{ \App\Models\Laporan::LABEL_STATUS[$s] }}</span>
            @endforeach
            <span>· {{ $penanda->count() }} titik laporan</span>
        </div>
    </div>

    @if ($laporans->count())
        <div class="rp-grid-cards">
            @foreach ($laporans as $l)
                <x-laporan-card :laporan="$l" />
            @endforeach
        </div>
        <div class="rp-pagination">{{ $laporans->links() }}</div>
    @else
        <div class="rp-card rp-empty">Tidak ada laporan yang cocok dengan filter.</div>
    @endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const cfg = @json(config('reportly.peta'));
    Reportly.petaSebaran({
        el: 'peta', center: cfg.center, zoom: cfg.zoom, bounds: cfg.bounds,
        markers: @json($penanda),
    });
});
</script>
@endpush
