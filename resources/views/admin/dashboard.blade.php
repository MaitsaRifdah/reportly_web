@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
    <div class="rp-page-head">
        <div>
            <h1>Dashboard Admin Pemda</h1>
            <p>Tampilan contoh dengan data ilustrasi</p>
        </div>
        <a href="{{ route('admin.ekspor') }}" class="rp-btn">Ekspor PDF / Excel</a>
    </div>

    <div class="rp-grid-4" style="margin-bottom:20px">
        @foreach ($statistik as $status => $jumlah)
            <a href="{{ route('admin.verifikasi.index', ['status' => $status]) }}" class="rp-stat">
                <x-status-badge :status="$status" />
                <div class="num">{{ $jumlah }}</div>
            </a>
        @endforeach
    </div>

    <div class="rp-grid-2" style="margin-bottom:20px">
        <div class="rp-card">
            <h2>Laporan per kategori</h2>
            @php $maks = max($perKategori); @endphp
            @foreach ($perKategori as $nama => $jml)
                <div class="rp-bar">
                    <div class="lbl"><span>{{ $nama }}</span><strong>{{ $jml }}</strong></div>
                    <div class="track"><div class="fill" style="width: {{ round($jml / $maks * 100) }}%"></div></div>
                </div>
            @endforeach
            <hr style="border:0;border-top:1px solid var(--rp-line);margin:18px 0">
            <div class="rp-bar" style="margin:0">
                <div class="lbl"><span>Persentase laporan selesai</span><strong>{{ $persenSelesai }}%</strong></div>
                <div class="track"><div class="fill" style="width: {{ $persenSelesai }}%"></div></div>
            </div>
        </div>

        <div class="rp-card">
            <h2>Perlu verifikasi</h2>
            <div class="rp-scroll">
                <table class="rp-table">
                    <thead><tr><th>Laporan</th><th>Kategori</th><th>Prioritas</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @foreach ($perluVerifikasi as $l)
                        <tr>
                            <td>{{ $l['judul'] }}</td>
                            <td>{{ $l['kategori'] }}</td>
                            <td><span class="rp-badge b-{{ $l['prioritas'] }}">{{ ucfirst($l['prioritas']) }}</span></td>
                            <td><x-status-badge :status="$l['status']" /></td>
                            <td><a href="{{ route('admin.verifikasi.show', $l['id']) }}" class="rp-btn outline sm">Periksa</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="rp-grid-detail">
        <div class="rp-card">
            <h2>Peta sebaran laporan · Kota Makassar</h2>
            <div id="peta" class="rp-map tall"></div>
            <div class="rp-legend">
                @foreach (['menunggu' => '#e0a800', 'diverifikasi' => '#2f6fd1', 'diproses' => '#7a4fd6', 'selesai' => '#1f9d55'] as $s => $warna)
                    <span><i style="background:{{ $warna }}"></i>{{ \App\Models\Laporan::LABEL_STATUS[$s] }}</span>
                @endforeach
            </div>
        </div>

        <div class="rp-card">
            <h2>Sebaran per kecamatan</h2>
            @php $mk = max($perKecamatan); @endphp
            @foreach ($perKecamatan as $nama => $jml)
                <div class="rp-bar">
                    <div class="lbl"><span>{{ $nama }}</span><strong>{{ $jml }}</strong></div>
                    <div class="track"><div class="fill" style="width: {{ round($jml / $mk * 100) }}%"></div></div>
                </div>
            @endforeach
        </div>
    </div>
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
