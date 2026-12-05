@extends('layouts.app')
@section('title', 'Data Master · Dinas')
@section('content')
    <div class="rp-page-head">
        <div>
            <h1>Data master</h1>
            <p>Kelola kategori fasilitas, dinas, dan akun petugas.</p>
        </div>
    </div>

    <div class="rp-tabs">
        <a href="{{ route('admin.master.kategori') }}">Kategori Fasilitas</a>
        <a href="{{ route('admin.master.dinas') }}" class="active">Dinas</a>
        <a href="{{ route('admin.master.user') }}">Pengguna & Petugas</a>
    </div>

    {{-- Form Tambah Dinas --}}
    <div class="rp-card" style="padding:20px;margin-bottom:20px">
        <h3 style="margin-bottom:12px">Tambah dinas</h3>
        <form method="POST" action="{{ route('admin.master.dinas.store') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
            @csrf
            <div class="rp-field" style="flex:1;min-width:240px;margin-bottom:0">
                <label for="nama_dinas">Nama dinas</label>
                <input class="rp-input" id="nama_dinas" name="nama_dinas" value="{{ old('nama_dinas') }}" placeholder="Contoh: Dinas Lingkungan Hidup" required>
            </div>
            @if ($hasKontak)
                <div class="rp-field" style="flex:1;min-width:180px;margin-bottom:0">
                    <label for="kontak">Kontak (opsional)</label>
                    <input class="rp-input" id="kontak" name="kontak" value="{{ old('kontak') }}" placeholder="0411-xxxxxx">
                </div>
            @endif
            <button class="rp-btn">+ Tambah</button>
        </form>
        @error('nama_dinas') <div class="rp-error" style="margin-top:6px">{{ $message }}</div> @enderror
    </div>

    {{-- Tabel Daftar Dinas --}}
    <div class="rp-card">
        <div class="rp-scroll">
            <table class="rp-table">
                <thead>
                    <tr>
                        <th>Nama Dinas</th>
                        @if ($hasKontak) <th>Kontak</th> @endif
                        <th>Jumlah Petugas</th>
                        <th>Total Laporan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($dinasList as $d)
                    <tr>
                        <td><strong>{{ $d->nama_dinas }}</strong></td>
                        @if ($hasKontak) <td>{{ $d->kontak ?? '-' }}</td> @endif
                        <td>{{ $d->petugas_count }}</td>
                        <td>{{ $d->laporans_count }}</td>
                        <td>
                            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                                <button type="button" class="rp-btn outline sm" onclick="toggleEdit('edit-dinas-{{ $d->id }}')">Ubah</button>
                                <form method="POST" action="{{ route('admin.master.dinas.destroy', $d->id) }}" onsubmit="return confirm('Hapus dinas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rp-btn outline sm" style="color:#b91c1c;border-color:#fecaca">Hapus</button>
                                </form>
                            </div>

                            <form id="edit-dinas-{{ $d->id }}" method="POST" action="{{ route('admin.master.dinas.update', $d->id) }}" style="display:none;margin-top:10px;padding-top:10px;border-top:1px solid var(--rp-line);gap:8px;flex-wrap:wrap">
                                @csrf
                                @method('PUT')
                                <input class="rp-input" name="nama_dinas" value="{{ $d->nama_dinas }}" style="max-width:240px" required>
                                @if ($hasKontak)
                                    <input class="rp-input" name="kontak" value="{{ $d->kontak }}" placeholder="Kontak" style="max-width:180px">
                                @endif
                                <button class="rp-btn sm">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="rp-empty">Belum ada data dinas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function toggleEdit(id) {
            const el = document.getElementById(id);
            el.style.display = el.style.display === 'none' ? 'flex' : 'none';
        }
    </script>
@endsection