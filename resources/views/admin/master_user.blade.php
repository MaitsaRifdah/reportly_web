@extends('layouts.app')
@section('title', 'Data Master · Pengguna & Petugas')
@section('content')
    <div class="rp-page-head">
        <div>
            <h1>Data master</h1>
            <p>Kelola kategori fasilitas, dinas, dan akun petugas.</p>
        </div>
    </div>

    <div class="rp-tabs">
        <a href="{{ route('admin.master.kategori') }}">Kategori Fasilitas</a>
        <a href="{{ route('admin.master.dinas') }}">Dinas</a>
        <a href="{{ route('admin.master.user') }}" class="active">Pengguna & Petugas</a>
    </div>

    {{-- Form Tambah Akun Petugas / Admin --}}
    <div class="rp-card" style="padding:20px;margin-bottom:20px">
        <h3 style="margin-bottom:12px">Tambah akun petugas / pengguna</h3>
        <form method="POST" action="{{ route('admin.master.user.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px;align-items:end">
            @csrf
            <div class="rp-field" style="margin-bottom:0">
                <label>Nama lengkap</label>
                <input class="rp-input" name="nama" value="{{ old('nama') }}" required>
            </div>
            <div class="rp-field" style="margin-bottom:0">
                <label>Email</label>
                <input class="rp-input" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="rp-field" style="margin-bottom:0">
                <label>No. HP (opsional)</label>
                <input class="rp-input" name="no_hp" value="{{ old('no_hp') }}">
            </div>
            <div class="rp-field" style="margin-bottom:0">
                <label>Peran (Role)</label>
                <select class="rp-input" name="role" required>
                    <option value="petugas" {{ old('role') === 'petugas' ? 'selected' : '' }}>Petugas Dinas</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin Pemda</option>
                    <option value="warga" {{ old('role') === 'warga' ? 'selected' : '' }}>Warga</option>
                </select>
            </div>
            <div class="rp-field" style="margin-bottom:0">
                <label>Dinas (khusus Petugas)</label>
                <select class="rp-input" name="dinas_id">
                    <option value="">-- Pilih Dinas --</option>
                    @foreach ($dinasList as $d)
                        <option value="{{ $d->id }}" {{ (string) old('dinas_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->nama_dinas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="rp-field" style="margin-bottom:0">
                <label>Kata sandi (min. 8 karakter)</label>
                <input class="rp-input" type="password" name="password" required>
            </div>
            <div>
                <button class="rp-btn" style="width:100%">+ Tambah Akun</button>
            </div>
        </form>
        @if ($errors->any())
            <div class="rp-error" style="margin-top:8px">{{ $errors->first() }}</div>
        @endif
    </div>

    {{-- Filter Peran --}}
    <div class="rp-tabs" style="margin-bottom:14px">
        <a href="{{ route('admin.master.user') }}" class="{{ ! $role ? 'active' : '' }}">Semua</a>
        <a href="{{ route('admin.master.user', ['role' => 'petugas']) }}" class="{{ $role === 'petugas' ? 'active' : '' }}">Petugas</a>
        <a href="{{ route('admin.master.user', ['role' => 'admin']) }}" class="{{ $role === 'admin' ? 'active' : '' }}">Admin</a>
        <a href="{{ route('admin.master.user', ['role' => 'warga']) }}" class="{{ $role === 'warga' ? 'active' : '' }}">Warga</a>
    </div>

    {{-- Tabel Pengguna --}}
    <div class="rp-card">
        <div class="rp-scroll">
            <table class="rp-table">
                <thead>
                    <tr>
                        <th>Nama & Email</th>
                        <th>No. HP</th>
                        <th>Peran</th>
                        <th>Dinas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>
                            <strong>{{ $u->nama }}</strong>
                            <div class="rp-small rp-muted">{{ $u->email }}</div>
                        </td>
                        <td>{{ $u->no_hp ?? '-' }}</td>
                        <td><span class="rp-badge">{{ ucfirst($u->role) }}</span></td>
                        <td>{{ $u->dinas->nama_dinas ?? '-' }}</td>
                        <td>
                            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                                <button type="button" class="rp-btn outline sm" onclick="toggleEdit('edit-user-{{ $u->id }}')">Ubah</button>
                                @if (auth()->id() !== $u->id)
                                    <form method="POST" action="{{ route('admin.master.user.destroy', $u->id) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rp-btn outline sm" style="color:#b91c1c;border-color:#fecaca">Hapus</button>
                                    </form>
                                @endif
                            </div>

                            <form id="edit-user-{{ $u->id }}" method="POST" action="{{ route('admin.master.user.update', $u->id) }}" style="display:none;margin-top:10px;padding-top:10px;border-top:1px solid var(--rp-line);gap:8px;flex-wrap:wrap">
                                @csrf
                                @method('PUT')
                                <input class="rp-input" name="nama" value="{{ $u->nama }}" style="max-width:170px" required>
                                <input class="rp-input" type="email" name="email" value="{{ $u->email }}" style="max-width:190px" required>
                                <input class="rp-input" name="no_hp" value="{{ $u->no_hp }}" placeholder="No. HP" style="max-width:130px">
                                <select class="rp-input" name="role" style="max-width:130px">
                                    <option value="warga" {{ $u->role === 'warga' ? 'selected' : '' }}>Warga</option>
                                    <option value="petugas" {{ $u->role === 'petugas' ? 'selected' : '' }}>Petugas</option>
                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                <select class="rp-input" name="dinas_id" style="max-width:180px">
                                    <option value="">-- Tanpa Dinas --</option>
                                    @foreach ($dinasList as $d)
                                        <option value="{{ $d->id }}" {{ (string) $u->dinas_id === (string) $d->id ? 'selected' : '' }}>{{ $d->nama_dinas }}</option>
                                    @endforeach
                                </select>
                                <input class="rp-input" type="password" name="password" placeholder="Password baru (opsional)" style="max-width:180px">
                                <button class="rp-btn sm">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="rp-empty">Tidak ada data pengguna.</td></tr>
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