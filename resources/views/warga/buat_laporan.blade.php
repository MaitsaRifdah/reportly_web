@extends('layouts.app')
@section('title', 'Buat Laporan')
@section('content')
    <div class="rp-page-head">
        <div>
            <h1>Buat laporan baru</h1>
            <p>Semakin jelas foto dan lokasinya, semakin cepat laporan ditangani.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="rp-grid-2">
            {{-- Kolom kiri: data laporan --}}
            <div class="rp-card">
                <div class="rp-field">
                    <label for="judul">Judul laporan</label>
                    <input class="rp-input" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Lampu jalan mati di depan sekolah" maxlength="150" required>
                    @error('judul') <div class="rp-error">{{ $message }}</div> @enderror
                </div>

                <div class="rp-field">
                    <label for="kategori_id">Kategori fasilitas</label>
                    <select class="rp-select" id="kategori_id" name="kategori_id" required>
                        @foreach ($kategoris as $k)
                            <option value="{{ $k->id }}" @selected(old('kategori_id') == $k->id)>{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @error('kategori_id') <div class="rp-error">{{ $message }}</div> @enderror
                </div>

                <div class="rp-field">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea class="rp-textarea" id="deskripsi" name="deskripsi" placeholder="Jelaskan kondisi kerusakan" required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <div class="rp-error">{{ $message }}</div> @enderror
                </div>

                <div class="rp-field">
                    <label for="foto_bukti">Foto bukti</label>
                    <input class="rp-input" type="file" id="foto_bukti" name="foto_bukti" accept="image/png,image/jpeg,image/webp" required>
                    <div class="rp-hint">JPG, PNG, atau WEBP. Maksimal 4 MB.</div>
                    @error('foto_bukti') <div class="rp-error">{{ $message }}</div> @enderror
                    <img id="pratinjau" alt="Pratinjau foto" style="display:none;margin-top:12px;max-width:100%;max-height:220px;border-radius:12px;border:1px solid var(--rp-line)">
                </div>
            </div>

            {{-- Kolom kanan: peta --}}
            <div class="rp-card">
                <div class="rp-map-tools">
                    <label style="font-weight:700;font-size:13px;margin:0">Tandai lokasi di peta</label>
                    <button type="button" id="btn-gps" class="rp-btn outline sm">📍 Gunakan lokasi saya</button>
                </div>
                <div id="peta" class="rp-map"></div>
                <div class="rp-hint" id="info-peta" style="margin-bottom:14px">Klik peta atau geser pin untuk menandai titik kerusakan (wilayah Kota Makassar).</div>

                <div class="rp-field">
                    <label for="alamat_lokasi">Alamat lokasi</label>
                    <input class="rp-input" id="alamat_lokasi" name="alamat_lokasi" value="{{ old('alamat_lokasi') }}" placeholder="Terisi otomatis dari titik peta" required>
                    @error('alamat_lokasi') <div class="rp-error">{{ $message }}</div> @enderror
                </div>

                <div class="rp-row">
                    <div class="rp-field">
                        <label for="latitude">Latitude</label>
                        <input class="rp-input" id="latitude" name="latitude" value="{{ old('latitude') }}" readonly>
                    </div>
                    <div class="rp-field">
                        <label for="longitude">Longitude</label>
                        <input class="rp-input" id="longitude" name="longitude" value="{{ old('longitude') }}" readonly>
                    </div>
                </div>
                @error('latitude') <div class="rp-error" style="margin-top:-8px">{{ $message }}</div> @enderror
                @error('longitude') <div class="rp-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="rp-actions">
            <a href="{{ route('dashboard') }}" class="rp-btn outline">Batal</a>
            <button type="submit" class="rp-btn">Kirim Laporan</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const cfg = @json(config('reportly.peta'));
    Reportly.pilihLokasi({
        el: 'peta',
        center: cfg.center, zoom: cfg.zoom, bounds: cfg.bounds,
        latInput: 'latitude', lngInput: 'longitude', alamatInput: 'alamat_lokasi',
        statusEl: 'info-peta', gpsBtn: 'btn-gps',
        initial: [@json(old('latitude')), @json(old('longitude'))],
    });

    // Pratinjau foto
    const input = document.getElementById('foto_bukti');
    const img = document.getElementById('pratinjau');
    input.addEventListener('change', () => {
        const f = input.files[0];
        if (!f) { img.style.display = 'none'; return; }
        img.src = URL.createObjectURL(f);
        img.style.display = 'block';
    });
});
</script>
@endpush
