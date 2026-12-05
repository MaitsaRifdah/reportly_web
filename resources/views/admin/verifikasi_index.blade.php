@extends('layouts.app')
@section('title', 'Verifikasi')
@section('content')
    <div class="rp-page-head">
        <div>
            <h1>Verifikasi laporan</h1>
            <p>Periksa laporan masuk, tentukan prioritas, lalu disposisikan ke dinas.</p>
        </div>
    </div>

    <div class="rp-tabs">
        <a href="{{ route('admin.verifikasi.index') }}" class="{{ ! $status ? 'active' : '' }}">Semua</a>
        @foreach (\App\Models\Laporan::LABEL_STATUS as $key => $label)
            <a href="{{ route('admin.verifikasi.index', ['status' => $key]) }}" class="{{ $status === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="rp-card">
        <div class="rp-scroll">
            <table class="rp-table">
                <thead>
                    <tr><th>Kode</th><th>Laporan</th><th>Kategori</th><th>Dinas</th><th>Prioritas</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($laporans as $l)
                    @php $prio = $l->prioritas ?? 'sedang'; @endphp
                    <tr>
                        <td class="rp-small rp-muted">{{ $l->kode_tiket }}</td>
                        <td>
                            <strong>{{ $l->judul }}</strong>
                            <div class="rp-small rp-muted">{{ $l->user->nama ?? 'Warga' }} · {{ $l->created_at->format('d M Y, H:i') }}</div>
                        </td>
                        <td>{{ $l->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $l->dinas->nama_dinas ?? 'Belum didisposisi' }}</td>
                        <td>
                            @if ($l->prioritas)
                                <span class="rp-badge b-{{ $prio }}">{{ ucfirst($prio) }}</span>
                            @else
                                <span class="rp-small rp-muted">-</span>
                            @endif
                        </td>
                        <td><x-status-badge :status="$l->status" /></td>
                        <td><a href="{{ route('admin.verifikasi.show', $l->id) }}" class="rp-btn outline sm">Periksa</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="rp-empty">Tidak ada laporan pada status ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection