@extends('layouts.app')
@section('title', 'Data Master · Kategori')
@section('content')
    <div class="rp-page-head">
        <div>
            <h1>Data master</h1>
            <p>Kelola kategori fasilitas, dinas, dan akun petugas.</p>
        </div>
    </div>

    <div class="rp-tabs">
        <a href="{{ route('admin.master.kategori') }}" class="active">Kategori Fasilitas</a>
        <a href="{{ route('admin.master.dinas') }}">Dinas</a>
        <a href="{{ route('admin.master.user') }}">Pengguna & Petugas</a>
    </div>

    {{-- Form Tambah Kategori --}}
    <div class="rp-card" style="padding:20px;margin-bottom:20px">
        <h3 style="margin-bottom:12px">Tambah kategori fasilitas</h3>
        <form method="POST" action="{{ route('admin.master.kategori.store') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
            @csrf
            <div class="rp-field" style="flex:1;min-width:220px;margin-bottom:0">
                <label for="nama_kategori">Nama kategori</label>
                <input class="rp-input" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" placeholder="Contoh: Jembatan Rusak" required>
            </div>
            @if ($hasDinasCol)
                <div class="rp-field" style="flex:1;min-width:220px;margin-bottom:0">
                    <label for="dinas_id">Dinas default (opsional)</label>
                    <select class="rp-input" id="dinas_id" name="dinas_id">
                        <option value="">-- Tidak ditentukan --</option>
                        @foreach ($dinasList as $d)
                            <option value="{{ $d->id }}" {{ (string) old('dinas_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->nama_dinas }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <button class="rp-btn">+ Tambah</button>
        </form>
        @error('nama_kategori') <div class="rp-error" style="margin-top:6px">{{ $message }}</div> @enderror
    </div>

    {{-- Tabel Daftar Kategori --}}
    <div class="rp-card">
        <div class="rp-scroll">
            <table class="rp-table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        @if ($hasDinasCol) <th>Dinas default</th> @endif
                        <th>Total laporan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($kategoris as $k)
                    <tr>
                        <td><strong>{{ $k->nama_kategori }}</strong></td>
                        @if ($hasDinasCol)
                            <td>{{ $k->dinas->nama_dinas ?? '-' }}</td>
                        @endif
                        <td>{{ $k->laporans_count }}</td>
                        <td>
                            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                                <button type="button" class="rp-btn outline sm" onclick="toggleEdit('edit-kat-{{ $k->id }}')">Ubah</button>
                                <form method="POST" action="{{ route('admin.master.kategori.destroy', $k->id) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rp-btn outline sm" style="color:#b91c1c;border-color:#fecaca">Hapus</button>
                                </form>
                            </div>

                            {{-- Form Ubah Inline --}}
                            <form id="edit-kat-{{ $k->id }}" method="POST" action="{{ route('admin.master.kategori.update', $k->id) }}" style="display:none;margin-top:10px;padding-top:10px;border-top:1px solid var(--rp-line);gap:8px;flex-wrap:wrap">
                                @csrf
                                @method('PUT')
                                <input class="rp-input" name="nama_kategori" value="{{ $k->nama_kategori }}" style="max-width:220px" required>
                                @if ($hasDinasCol)
                                    @php $currentDinas = $k->dinas_default_id ?? $k->dinas_id; @endphp
                                    <select class="rp-input" name="dinas_id" style="max-width:220px">
                                        <option value="">-- Tidak ditentukan --</option>
                                        @foreach ($dinasList as $d)
                                            <option value="{{ $d->id }}" {{ (string) $currentDinas === (string) $d->id ? 'selected' : '' }}>{{ $d->nama_dinas }}</option>
                                        @endforeach
                                    </select>
                                @endif
                                <button class="rp-btn sm">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="rp-empty">Belum ada data kategori fasilitas.</td></tr>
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