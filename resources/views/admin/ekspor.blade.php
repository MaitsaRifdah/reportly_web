@extends('layouts.app')
@section('title', 'Ekspor Laporan')
@section('content')
    <div class="rp-page-head">
        <div><h1>Ekspor rekap laporan</h1><p>Unduh rekapitulasi pengaduan berdasarkan periode atau kategori.</p></div>
        <span class="rp-demo">Mode demo · file belum dibuat</span>
    </div>

    <div class="rp-card" style="max-width:560px">
        <form method="POST" action="{{ route('admin.ekspor.unduh') }}">
            @csrf
            <div class="rp-row">
                <div class="rp-field"><label for="dari">Dari tanggal</label><input class="rp-input" type="date" id="dari" name="dari"></div>
                <div class="rp-field"><label for="sampai">Sampai tanggal</label><input class="rp-input" type="date" id="sampai" name="sampai"></div>
            </div>
            <div class="rp-field">
                <label for="kategori">Kategori</label>
                <select class="rp-select" id="kategori" name="kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($kategoris as $k) <option>{{ $k }}</option> @endforeach
                </select>
            </div>
            <div class="rp-actions" style="justify-content:flex-start">
                <button class="rp-btn" name="format" value="pdf">Unduh PDF</button>
                <button class="rp-btn outline" name="format" value="excel">Unduh Excel</button>
            </div>
        </form>
    </div>
@endsection
