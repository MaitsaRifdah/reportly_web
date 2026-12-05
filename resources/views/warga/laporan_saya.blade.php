@extends('layouts.app')
@section('title', 'Laporan Saya')
@section('content')
    <div class="rp-page-head">
        <div>
            <h1>Laporan saya</h1>
            <p>Lacak status setiap laporan yang kamu kirim.</p>
        </div>
        <a href="{{ route('laporan.create') }}" class="rp-btn">+ Buat Laporan</a>
    </div>

    <div class="rp-tabs">
        <a href="{{ route('laporan.saya') }}" class="{{ ! $status ? 'active' : '' }}">Semua</a>
        @foreach (\App\Models\Laporan::LABEL_STATUS as $key => $label)
            <a href="{{ route('laporan.saya', ['status' => $key]) }}" class="{{ $status === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    @if ($laporans->count())
        <div class="rp-grid-cards">
            @foreach ($laporans as $l)
                <x-laporan-card :laporan="$l" />
            @endforeach
        </div>
        <div class="rp-pagination">{{ $laporans->links() }}</div>
    @else
        <div class="rp-card rp-empty">
            Belum ada laporan{{ $status ? ' dengan status ini' : '' }}.<br><br>
            <a href="{{ route('laporan.create') }}" class="rp-btn">Buat laporan</a>
        </div>
    @endif
@endsection
