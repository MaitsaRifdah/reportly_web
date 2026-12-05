<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Support\DummyPemda;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Satu URL /dashboard, tampilan menyesuaikan peran pengguna. */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return $this->admin();
        }

        if ($user->isPetugas()) {
            return $this->petugas($user);
        }

        return $this->warga($request);
    }

    private function petugas($user)
    {
        abort_unless($user->dinas_id, 403, 'Akun petugas belum terhubung ke dinas. Hubungi admin.');

        $jumlah = Laporan::where('dinas_id', $user->dinas_id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stat = [];
        foreach (['diverifikasi', 'diproses', 'selesai'] as $status) {
            $stat[$status] = (int) ($jumlah[$status] ?? 0);
        }

        $tugasPrioritas = Laporan::with('kategori')
            ->where('dinas_id', $user->dinas_id)
            ->whereIn('status', ['diverifikasi', 'diproses'])
            ->urutPrioritas()
            ->limit(5)
            ->get();

        return view('petugas.dashboard', [
            'dinas' => $user->dinas,
            'stat' => $stat,
            'tugasPrioritas' => $tugasPrioritas,
        ]);
    }

    private function warga(Request $request)
    {
        $user = $request->user();

        $hitung = Laporan::where('user_id', $user->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statistik = [];
        foreach (Laporan::ALUR as $status) {
            $statistik[$status] = (int) ($hitung[$status] ?? 0);
        }

        $terbaru = Laporan::with('kategori')
            ->withCount(['dukungans', 'komentars'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(4)
            ->get();

        return view('warga.dashboard', [
            'statistik' => $statistik,
            'ditolak' => (int) ($hitung['ditolak'] ?? 0),
            'total' => (int) $hitung->sum(),
            'terbaru' => $terbaru,
        ]);
    }

    /** DUMMY: data ilustrasi dari App\Support\DummyPemda */
    private function admin()
    {
        $penanda = collect(DummyPemda::laporan())->map(fn ($l) => [
            'id' => $l['id'],
            'judul' => $l['judul'],
            'kategori' => $l['kategori'],
            'status' => $l['status'],
            'statusLabel' => Laporan::LABEL_STATUS[$l['status']],
            'lat' => $l['lat'],
            'lng' => $l['lng'],
            'url' => route('admin.verifikasi.show', $l['id']),
        ])->values();

        return view('admin.dashboard', [
            'statistik' => DummyPemda::statistik(),
            'persenSelesai' => DummyPemda::persenSelesai(),
            'perKategori' => DummyPemda::perKategori(),
            'perKecamatan' => DummyPemda::perKecamatan(),
            'perluVerifikasi' => collect(DummyPemda::laporan())->where('status', 'menunggu')->values(),
            'penanda' => $penanda,
        ]);
    }
}
