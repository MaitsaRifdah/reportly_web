@extends('layouts.app')
@section('title', 'Periksa Laporan')
@section('content')
    <div class="rp-page-head">
        <div>
            <h1>Periksa laporan · {{ $l->kode_tiket }}</h1>
            <p>Tinjau detail laporan warga, tentukan prioritas dan dinas tujuan, atau perbarui status penanganan.</p>
        </div>
        <a href="{{ route('admin.verifikasi.index') }}" class="rp-btn outline sm">Kembali</a>
    </div>

    <div style="display:grid;grid-template-columns:1.2fr 1fr;gap:20px;align-items:start">
        {{-- Detail Laporan Warga --}}
        <div class="rp-card" style="padding:20px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
                <span class="rp-small rp-muted">{{ $l->kategori->nama_kategori ?? '-' }}</span>
                <x-status-badge :status="$l->status" />
            </div>

            <h2 style="margin-bottom:8px">{{ $l->judul }}</h2>
            <p class="rp-small rp-muted" style="margin-bottom:16px">
                Dilaporkan oleh <strong>{{ $l->user->nama ?? 'Warga' }}</strong> · {{ $l->created_at->format('d M Y, H:i') }}
            </p>

            @if ($l->foto_bukti)
                <div style="margin-bottom:16px">
                    <img src="{{ asset('storage/' . $l->foto_bukti) }}" alt="Foto bukti" style="width:100%;max-height:320px;object-fit:cover;border-radius:10px;border:1px solid var(--rp-line)">
                </div>
            @endif

            <div class="rp-field">
                <label>Deskripsi kerusakan</label>
                <p style="white-space:pre-line">{{ $l->deskripsi }}</p>
            </div>

            <div class="rp-field" style="margin-bottom:0">
                <label>Alamat / Lokasi</label>
                <p>{{ $l->alamat_lokasi }}</p>
                @if ($l->latitude && $l->longitude)
                    <div class="rp-small rp-muted">Koordinat: {{ $l->latitude }}, {{ $l->longitude }}</div>
                @endif
            </div>
        </div>

        {{-- Form Verifikasi, Disposisi, & Pembaruan Status Admin Pemda --}}
        <div class="rp-card" style="padding:20px">
            <h3 style="margin-bottom:14px">Tindakan & Status Laporan</h3>

            @php
                $defaultAksi = match ($l->status) {
                    'diproses' => 'diproses',
                    'selesai' => 'selesai',
                    'ditolak' => 'tolak',
                    default => 'verifikasi',
                };
            @endphp

            <form method="POST" action="{{ route('admin.verifikasi.update', $l->id) }}">
                @csrf

                <div class="rp-field">
                    <label for="aksi">Keputusan / Status</label>
                    <select class="rp-input" id="aksi" name="aksi" required>
                        <option value="verifikasi" {{ old('aksi', $defaultAksi) === 'verifikasi' ? 'selected' : '' }}>Verifikasi & Disposisikan ke Dinas</option>
                        <option value="diproses" {{ old('aksi', $defaultAksi) === 'diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                        <option value="selesai" {{ old('aksi', $defaultAksi) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="tolak" {{ old('aksi', $defaultAksi) === 'tolak' ? 'selected' : '' }}>Tolak Laporan</option>
                    </select>
                    @error('aksi') <div class="rp-error">{{ $message }}</div> @enderror
                </div>

                <div class="rp-field">
                    <label for="prioritas">Tingkat Prioritas (wajib saat verifikasi)</label>
                    <select class="rp-input" id="prioritas" name="prioritas">
                        <option value="">-- Pilih Prioritas --</option>
                        <option value="rendah" {{ old('prioritas', $l->prioritas) === 'rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="sedang" {{ old('prioritas', $l->prioritas) === 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="tinggi" {{ old('prioritas', $l->prioritas) === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                    </select>
                    @error('prioritas') <div class="rp-error">{{ $message }}</div> @enderror
                </div>

                <div class="rp-field">
                    <label for="dinas">Dinas Tujuan Disposisi (wajib saat verifikasi)</label>
                    <select class="rp-input" id="dinas" name="dinas">
                        <option value="">-- Pilih Dinas --</option>
                        @foreach ($dinas as $d)
                            <option value="{{ $d->id }}" {{ (string) old('dinas', $l->dinas_id) === (string) $d->id ? 'selected' : '' }}>
                                {{ $d->nama_dinas }}
                            </option>
                        @endforeach
                    </select>
                    @error('dinas') <div class="rp-error">{{ $message }}</div> @enderror
                </div>

                <div class="rp-field">
                    <label for="catatan_progres">Catatan Penanganan / Progres (opsional)</label>
                    <textarea class="rp-input" id="catatan_progres" name="catatan_progres" rows="2" placeholder="Contoh: Tim teknis sudah turun ke lokasi untuk perbaikan...">{{ old('catatan_progres') }}</textarea>
                    @error('catatan_progres') <div class="rp-error">{{ $message }}</div> @enderror
                </div>

                <div class="rp-field">
                    <label for="alasan_ditolak">Alasan Penolakan (wajib jika ditolak)</label>
                    <textarea class="rp-input" id="alasan_ditolak" name="alasan_ditolak" rows="3" placeholder="Tuliskan alasan jika laporan ditolak...">{{ old('alasan_ditolak', $l->alasan_ditolak ?? $l->catatan_admin) }}</textarea>
                    @error('alasan_ditolak') <div class="rp-error">{{ $message }}</div> @enderror
                </div>

                <button class="rp-btn" style="width:100%">Simpan Perubahan</button>
            </form>
        </div>
    </div>
@endsection