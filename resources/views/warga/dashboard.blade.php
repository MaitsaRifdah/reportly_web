@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="rp-page-head">
        <div>
            <h1>Halo, {{ auth()->user()->nama }}</h1>
            <p>Pantau laporan kamu di sini. Total {{ $total }} laporan.</p>
        </div>
        <a href="{{ route('laporan.create') }}" class="rp-btn">+ Buat Laporan</a>
    </div>

    <div class="rp-grid-4" style="margin-bottom:22px">
        @foreach ($statistik as $status => $jumlah)
            <a href="{{ route('laporan.saya', ['status' => $status]) }}" class="rp-stat">
                <x-status-badge :status="$status" />
                <div class="num">{{ $jumlah }}</div>
            </a>
        @endforeach
    </div>

    @if ($ditolak > 0)
        <div class="rp-alert error">
            {{ $ditolak }} laporanmu ditolak admin.
            <a href="{{ route('laporan.saya', ['status' => 'ditolak']) }}" style="font-weight:700;text-decoration:underline">Lihat alasannya</a>
        </div>
    @endif

    <div class="rp-card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
            <h2 style="margin:0">Laporan terbaru</h2>
            <a href="{{ route('laporan.saya') }}" class="rp-btn outline sm">Lihat semua</a>
        </div>

        @forelse ($terbaru as $l)
            <a href="{{ route('laporan.show', $l) }}" style="display:flex;justify-content:space-between;gap:12px;align-items:center;padding:12px 0;border-bottom:1px solid var(--rp-line)">
                <div>
                    <div style="font-weight:700">{{ $l->judul }}</div>
                    <div class="rp-small rp-muted">{{ $l->kategori->nama_kategori }} · {{ $l->created_at->translatedFormat('d M Y') }}</div>
                </div>
                <x-status-badge :status="$l->status" />
            </a>
        @empty
            <div class="rp-empty">
                Kamu belum membuat laporan.<br><br>
                <a href="{{ route('laporan.create') }}" class="rp-btn">Buat laporan pertama</a>
            </div>
        @endforelse
    </div>
@endsection
