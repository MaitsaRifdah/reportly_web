@extends('layouts.app')
@section('title', 'Perbarui Progres')
@section('content')
    <div class="rp-page-head">
        <div>
            <p class="rp-small rp-muted" style="margin:0 0 6px">{{ $laporan->kode_tiket }}</p>
            <h1>Perbarui progres</h1>
            <p>Catat tindakan di lapangan dan lampirkan foto bukti penyelesaian.</p>
        </div>
        <a href="{{ route('petugas.tugas.index') }}" class="rp-btn outline">← Daftar Tugas</a>
    </div>

    <div class="rp-grid-detail">
        {{-- KIRI: form progres + riwayat --}}
        <div class="rp-stack">
            <div class="rp-card">
                <h2>Form tindak lanjut</h2>

                @if (count($opsiStatus))
                    <form method="POST" action="{{ route('petugas.tugas.update', $laporan) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="rp-field">
                            <label for="status_baru">Status pengerjaan</label>
                            <select class="rp-select" id="status_baru" name="status_baru" required>
                                @foreach ($opsiStatus as $s)
                                    <option value="{{ $s }}" @selected(old('status_baru') === $s)>{{ \App\Models\Laporan::LABEL_STATUS[$s] }}</option>
                                @endforeach
                            </select>
                            @error('status_baru') <div class="rp-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="rp-field">
                            <label for="catatan_progres">Catatan tindakan</label>
                            <textarea class="rp-textarea" id="catatan_progres" name="catatan_progres" maxlength="1000"
                                      placeholder="Jelaskan tindakan yang sudah dilakukan" required>{{ old('catatan_progres') }}</textarea>
                            @error('catatan_progres') <div class="rp-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="rp-field">
                            <label for="foto_penyelesaian">Foto bukti (wajib saat Selesai)</label>
                            <input class="rp-input" id="foto_penyelesaian" type="file" name="foto_penyelesaian" accept="image/png,image/jpeg">
                            <div class="rp-hint">Format JPG/PNG, maksimal 2 MB.</div>
                            @error('foto_penyelesaian') <div class="rp-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="rp-actions">
                            <a href="{{ route('petugas.tugas.index') }}" class="rp-btn outline">Batal</a>
                            <button type="submit" class="rp-btn">Simpan Progres</button>
                        </div>
                    </form>
                @else
                    <div class="rp-alert success" style="margin-bottom:0">
                        Laporan ini sudah berstatus {{ $laporan->labelStatus() }} dan tidak dapat diperbarui lagi.
                    </div>
                @endif
            </div>

            <div class="rp-card">
                <h2>Riwayat penanganan</h2>
                <div class="rp-log">
                    @forelse ($laporan->riwayat->reverse() as $r)
                        <div class="item">
                            <x-status-badge :status="$r->status_baru" />
                            <span class="rp-small rp-muted"> · {{ $r->created_at->translatedFormat('d M Y, H:i') }}</span>
                            @if ($r->catatan_progres)
                                <div style="margin-top:4px">{{ $r->catatan_progres }}</div>
                            @endif
                            <div class="rp-small rp-muted">oleh {{ $r->petugas->nama }}</div>
                            @if ($r->fotoUrl())
                                <img src="{{ $r->fotoUrl() }}" alt="Foto progres">
                            @endif
                        </div>
                    @empty
                        <p class="rp-muted">Belum ada riwayat penanganan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- KANAN: detail laporan + peta --}}
        <div class="rp-stack">
            <div class="rp-card">
                @if ($laporan->fotoUrl())
                    <img class="rp-foto-besar" src="{{ $laporan->fotoUrl() }}" alt="Foto bukti kerusakan">
                @else
                    <div class="rp-foto-kosong">Tidak ada foto bukti</div>
                @endif

                <h2 style="margin-top:14px">{{ $laporan->judul }}</h2>
                <p style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:14px">
                    <x-status-badge :status="$laporan->status" />
                    @if ($laporan->prioritas)
                        <span class="rp-badge b-{{ $laporan->prioritas }}">Prioritas {{ \App\Models\Laporan::LABEL_PRIORITAS[$laporan->prioritas] }}</span>
                    @endif
                </p>

                <dl class="rp-info">
                    <dt>Kategori</dt><dd>{{ $laporan->kategori->nama_kategori }}</dd>
                    <dt>Pelapor</dt><dd>{{ $laporan->user->nama }}</dd>
                    <dt>Deskripsi</dt><dd>{{ $laporan->deskripsi }}</dd>
                    <dt>Alamat</dt><dd>{{ $laporan->alamat_lokasi }}</dd>
                    <dt>Koordinat</dt><dd>{{ $laporan->latitude }}, {{ $laporan->longitude }}</dd>
                </dl>
                <p style="margin-top:12px">
                    <a href="{{ route('laporan.show', $laporan) }}" class="rp-btn outline sm">Lihat diskusi warga</a>
                </p>
            </div>

            <div class="rp-card">
                <h2>Lokasi di peta</h2>
                <div id="peta" class="rp-map small"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const cfg = @json(config('reportly.peta'));
    Reportly.petaSatuTitik({
        el: 'peta', center: cfg.center, zoom: cfg.zoom, bounds: cfg.bounds,
        lat: {{ $laporan->latitude }}, lng: {{ $laporan->longitude }}, status: @json($laporan->status),
    });
});
</script>
@endpush
