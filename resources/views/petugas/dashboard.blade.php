@extends('layouts.app')
@section('title', 'Dashboard Petugas')
@section('content')
    <div class="rp-page-head">
        <div>
            <h1>Dashboard Petugas Dinas</h1>
            <p>{{ $dinas->nama_dinas ?? 'Dinas' }} · ringkasan tugas terdisposisi</p>
        </div>
        <a href="{{ route('petugas.tugas.index') }}" class="rp-btn">Lihat Semua Tugas</a>
    </div>

    <div class="rp-grid-4" style="grid-template-columns:repeat(3,1fr);margin-bottom:22px">
        @foreach ($stat as $status => $jumlah)
            <a href="{{ route('petugas.tugas.index', ['filter' => $status === 'selesai' ? 'selesai' : 'aktif']) }}" class="rp-stat">
                <x-status-badge :status="$status" />
                <div class="num">{{ $jumlah }}</div>
            </a>
        @endforeach
    </div>

    <div class="rp-card">
        <h2>Tugas prioritas</h2>
        <div class="rp-scroll">
            <table class="rp-table">
                <thead><tr><th>Laporan</th><th>Kategori</th><th>Prioritas</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($tugasPrioritas as $t)
                    <tr>
                        <td><strong>{{ $t->judul }}</strong><br><span class="rp-small rp-muted">{{ $t->kode_tiket }}</span></td>
                        <td>{{ $t->kategori->nama_kategori }}</td>
                        <td>
                            @if ($t->prioritas)
                                <span class="rp-badge b-{{ $t->prioritas }}">{{ \App\Models\Laporan::LABEL_PRIORITAS[$t->prioritas] }}</span>
                            @else - @endif
                        </td>
                        <td><x-status-badge :status="$t->status" /></td>
                        <td><a href="{{ route('petugas.tugas.edit', $t) }}" class="rp-btn outline sm">Tangani</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="rp-empty">Belum ada tugas aktif.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
