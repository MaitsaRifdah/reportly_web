@extends('layouts.app')
@section('title', 'Daftar Tugas')
@section('content')
    <div class="rp-page-head">
        <div>
            <h1>Daftar Tugas</h1>
            <p>Laporan terdisposisi ke {{ $dinas->nama_dinas ?? 'dinas Anda' }}, diurutkan berdasarkan prioritas.</p>
        </div>
    </div>

    <div class="rp-tabs">
        <a href="{{ route('petugas.tugas.index', ['filter' => 'aktif']) }}" class="{{ $filter === 'aktif' ? 'active' : '' }}">Aktif</a>
        <a href="{{ route('petugas.tugas.index', ['filter' => 'selesai']) }}" class="{{ $filter === 'selesai' ? 'active' : '' }}">Selesai</a>
        <a href="{{ route('petugas.tugas.index', ['filter' => 'semua']) }}" class="{{ $filter === 'semua' ? 'active' : '' }}">Semua</a>
    </div>

    <div class="rp-card">
        <div class="rp-scroll">
            <table class="rp-table">
                <thead><tr><th>Laporan</th><th>Kategori</th><th>Prioritas</th><th>Status</th><th>Masuk</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($tugas as $t)
                    <tr>
                        <td><strong>{{ $t->judul }}</strong><br><span class="rp-small rp-muted">{{ $t->kode_tiket }}</span></td>
                        <td>{{ $t->kategori->nama_kategori }}</td>
                        <td>
                            @if ($t->prioritas)
                                <span class="rp-badge b-{{ $t->prioritas }}">{{ \App\Models\Laporan::LABEL_PRIORITAS[$t->prioritas] }}</span>
                            @else - @endif
                        </td>
                        <td><x-status-badge :status="$t->status" /></td>
                        <td class="rp-muted">{{ $t->created_at->translatedFormat('d M Y') }}</td>
                        <td>
                            <a href="{{ route('petugas.tugas.edit', $t) }}" class="rp-btn outline sm">{{ $t->status === 'selesai' ? 'Lihat' : 'Tangani' }}</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="rp-empty">Tidak ada tugas pada filter ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="rp-pagination">{{ $tugas->links() }}</div>
    </div>
@endsection
