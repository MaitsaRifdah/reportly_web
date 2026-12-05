@extends('layouts.app')
@section('title', $laporan->kode_tiket)
@section('content')
    @php
        $alur = \App\Models\Laporan::ALUR;
        $idx = array_search($laporan->status, $alur, true);
        $fotoHasil = $laporan->riwayat->whereNotNull('foto_penyelesaian')->last();
    @endphp

    <div class="rp-page-head">
        <div>
            <p class="rp-small rp-muted" style="margin:0 0 6px">{{ $laporan->kode_tiket }}</p>
            <h1>{{ $laporan->judul }}</h1>
            <p style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-top:10px">
                <x-status-badge :status="$laporan->status" />
                @if ($laporan->prioritas)
                    <span class="rp-badge b-{{ $laporan->prioritas }}">Prioritas {{ \App\Models\Laporan::LABEL_PRIORITAS[$laporan->prioritas] }}</span>
                @endif
                <span>{{ $laporan->kategori->nama_kategori }}</span>
            </p>
        </div>

        {{-- Dukungan (upvote) --}}
        <div style="display:flex;align-items:center;gap:10px">
            <form method="POST" action="{{ route('laporan.dukung', $laporan) }}">
                @csrf
                <button type="submit" class="rp-btn {{ $didukung ? 'on' : 'outline' }}"
                        @disabled($milikSendiri || $laporan->status === 'ditolak')>
                    ▲ {{ $didukung ? 'Didukung' : 'Dukung' }} · {{ $laporan->dukungans_count }}
                </button>
            </form>
        </div>
    </div>

    <div class="rp-grid-detail">
        <div class="rp-stack">
            <div class="rp-card">
                @if ($laporan->fotoUrl())
                    <img class="rp-foto-besar" src="{{ $laporan->fotoUrl() }}" alt="Foto bukti kerusakan">
                @else
                    <div class="rp-foto-kosong">Tidak ada foto bukti</div>
                @endif

                <p style="margin:16px 0">{{ $laporan->deskripsi }}</p>

                <dl class="rp-info">
                    <dt>Pelapor</dt><dd>{{ $laporan->user->nama }}</dd>
                    <dt>Dilaporkan</dt><dd>{{ $laporan->created_at->translatedFormat('d F Y, H:i') }} WITA</dd>
                    <dt>Dinas tujuan</dt><dd>{{ $laporan->dinas->nama_dinas ?? 'Belum didisposisikan' }}</dd>
                    <dt>Alamat</dt><dd>{{ $laporan->alamat_lokasi }}</dd>
                    <dt>Koordinat</dt><dd>{{ $laporan->latitude }}, {{ $laporan->longitude }}</dd>
                </dl>
            </div>

            <div class="rp-card">
                <h2>Lokasi di peta</h2>
                <div id="peta" class="rp-map small"></div>
            </div>

            <div class="rp-card" id="komentar">
                <h2>Diskusi ({{ $laporan->komentars->count() }})</h2>

                @forelse ($laporan->komentars as $k)
                    <div class="rp-komentar">
                        <div class="nama">
                            {{ $k->user->nama }}
                            @unless ($k->user->isWarga())
                                <span class="rp-role-tag">{{ $k->user->labelRole() }}</span>
                            @endunless
                            <span class="rp-small rp-muted" style="font-weight:400"> · {{ $k->created_at->diffForHumans() }}</span>
                        </div>
                        <div>{{ $k->isi_komentar }}</div>
                    </div>
                @empty
                    <p class="rp-muted" style="margin-bottom:12px">Belum ada komentar. Jadilah yang pertama.</p>
                @endforelse

                <form method="POST" action="{{ route('laporan.komentar', $laporan) }}" style="margin-top:14px">
                    @csrf
                    <div class="rp-field" style="margin-bottom:10px">
                        <textarea class="rp-textarea" name="isi_komentar" style="min-height:80px" placeholder="Tulis komentar atau pertanyaan..." maxlength="1000">{{ old('isi_komentar') }}</textarea>
                        @error('isi_komentar') <div class="rp-error">{{ $message }}</div> @enderror
                    </div>
                    <button class="rp-btn sm">Kirim komentar</button>
                </form>
            </div>
        </div>

        {{-- Kolom kanan: timeline status --}}
        <div class="rp-stack">
            <div class="rp-card">
                <h2>Status penanganan</h2>

                @if ($laporan->status === 'ditolak')
                    <div class="rp-alert error" style="margin-bottom:0">
                        <strong>Laporan ditolak.</strong><br>
                        {{ $laporan->alasan_ditolak ?? 'Tidak ada alasan yang dicantumkan.' }}
                    </div>
                @else
                    <div class="rp-steps">
                        @foreach ($alur as $i => $s)
                            <div class="rp-step {{ $i <= $idx ? 'done' : '' }} {{ $i === $idx ? 'now' : '' }}">
                                <div class="dot">{{ $i <= $idx ? '✓' : $i + 1 }}</div>
                                {{ \App\Models\Laporan::LABEL_STATUS[$s] }}
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="rp-card">
                <h2>Riwayat progres</h2>
                <div class="rp-log">
                    @foreach ($laporan->riwayat->reverse() as $r)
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
                    @endforeach

                    <div class="item">
                        <strong>Laporan dibuat</strong>
                        <span class="rp-small rp-muted"> · {{ $laporan->created_at->translatedFormat('d M Y, H:i') }}</span>
                        <div class="rp-small rp-muted">Menunggu verifikasi admin</div>
                    </div>
                </div>
            </div>

            @if ($laporan->status === 'selesai' && $fotoHasil)
                <div class="rp-card">
                    <h2>Hasil perbaikan</h2>
                    <img class="rp-foto-besar" src="{{ $fotoHasil->fotoUrl() }}" alt="Foto hasil perbaikan">
                </div>
            @endif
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
