<?php

namespace App\Http\Controllers;

use App\Models\KategoriFasilitas;
use App\Models\Laporan;
use App\Notifications\StatusLaporanUpdated;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /** Form buat laporan (warga). */
    public function create()
    {
        return view('warga.buat_laporan', [
            'kategoris' => KategoriFasilitas::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $b = config('reportly.peta.bounds');

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'exists:kategori_fasilitas,id'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'foto_bukti' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'alamat_lokasi' => ['required', 'string', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:'.$b['south'].','.$b['north']],
            'longitude' => ['required', 'numeric', 'between:'.$b['west'].','.$b['east']],
        ], [
            'foto_bukti.required' => 'Foto bukti kerusakan wajib diunggah.',
            'foto_bukti.max' => 'Ukuran foto maksimal 4 MB.',
            'latitude.required' => 'Tandai lokasi di peta terlebih dahulu.',
            'longitude.required' => 'Tandai lokasi di peta terlebih dahulu.',
            'latitude.between' => 'Lokasi harus berada di wilayah Kota Makassar.',
            'longitude.between' => 'Lokasi harus berada di wilayah Kota Makassar.',
        ]);

        $laporan = Laporan::create([
            'kode_tiket' => Laporan::buatKodeTiket(),
            'user_id' => $request->user()->id,
            'kategori_id' => $data['kategori_id'],
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'],
            'alamat_lokasi' => $data['alamat_lokasi'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'foto_bukti' => $request->file('foto_bukti')->store('laporan', 'public'),
            'status' => 'menunggu',
        ]);

        // Email konfirmasi. Gagal kirim email tidak boleh menggagalkan laporan.
        try {
            $request->user()->notify(new StatusLaporanUpdated(
                $laporan,
                'Laporan Anda sudah kami terima dan menunggu verifikasi admin. Kode tiket: '.$laporan->kode_tiket
            ));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('laporan.show', $laporan)
            ->with('success', 'Laporan terkirim! Simpan kode tiket '.$laporan->kode_tiket.' untuk melacak statusnya.');
    }

    /** Laporan milik sendiri + timeline status. */
    public function saya(Request $request)
    {
        $status = $request->query('status');

        $laporans = Laporan::with('kategori')
            ->withCount(['dukungans', 'komentars'])
            ->where('user_id', $request->user()->id)
            ->when(array_key_exists((string) $status, Laporan::LABEL_STATUS), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('warga.laporan_saya', ['laporans' => $laporans, 'status' => $status]);
    }

    /** Jelajahi laporan publik + peta sebaran. */
    public function jelajahi(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $kategori = $request->query('kategori');
        $status = $request->query('status');

        $query = Laporan::with('kategori')
            ->withCount(['dukungans', 'komentars'])
            ->where('status', '!=', 'ditolak')
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x
                ->where('judul', 'like', "%{$q}%")
                ->orWhere('alamat_lokasi', 'like', "%{$q}%")
                ->orWhere('kode_tiket', 'like', "%{$q}%")))
            ->when($kategori, fn ($w) => $w->where('kategori_id', $kategori))
            ->when(array_key_exists((string) $status, Laporan::LABEL_STATUS), fn ($w) => $w->where('status', $status));

        $penanda = (clone $query)->latest()->take(300)->get()->map(fn (Laporan $l) => [
            'id' => $l->id,
            'judul' => $l->judul,
            'kategori' => $l->kategori->nama_kategori,
            'status' => $l->status,
            'statusLabel' => $l->labelStatus(),
            'lat' => $l->latitude,
            'lng' => $l->longitude,
            'url' => route('laporan.show', $l),
        ])->values();

        return view('warga.jelajah', [
            'laporans' => $query->orderByDesc('dukungans_count')->latest()->paginate(9)->withQueryString(),
            'kategoris' => KategoriFasilitas::orderBy('nama_kategori')->get(),
            'penanda' => $penanda,
            'q' => $q,
            'kategoriDipilih' => $kategori,
            'status' => $status,
        ]);
    }

    public function show(Request $request, Laporan $laporan)
    {
        $user = $request->user();

        // Laporan ditolak hanya boleh dilihat pelapor & admin.
        if ($laporan->status === 'ditolak' && $laporan->user_id !== $user->id && ! $user->isAdmin()) {
            abort(404);
        }

        $laporan->load(['user', 'kategori', 'dinas', 'riwayat.petugas', 'komentars.user'])
            ->loadCount('dukungans');

        return view('warga.detail_laporan', [
            'laporan' => $laporan,
            'didukung' => $laporan->didukungOleh($user),
            'milikSendiri' => $laporan->user_id === $user->id,
        ]);
    }
}
