@props(['laporan'])
<a href="{{ route('laporan.show', $laporan) }}" class="rp-lap">
    <div class="foto">
        @if ($laporan->fotoUrl())
            <img src="{{ $laporan->fotoUrl() }}" alt="Foto {{ $laporan->judul }}" loading="lazy">
        @else
            Tidak ada foto
        @endif
    </div>
    <div class="isi">
        <div style="display:flex;justify-content:space-between;gap:8px;align-items:flex-start">
            <span class="judul">{{ $laporan->judul }}</span>
            <x-status-badge :status="$laporan->status" />
        </div>
        <div class="meta">{{ $laporan->kategori->nama_kategori }} · {{ $laporan->kode_tiket }}</div>
        <div class="meta">{{ \Illuminate\Support\Str::limit($laporan->alamat_lokasi, 70) }}</div>
        <div class="foot">
            <span>{{ $laporan->created_at->diffForHumans() }}</span>
            <span>▲ {{ $laporan->dukungans_count ?? 0 }} &nbsp; 💬 {{ $laporan->komentars_count ?? 0 }}</span>
        </div>
    </div>
</a>
