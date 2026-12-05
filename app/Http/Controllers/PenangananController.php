<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\RiwayatProgres;
use App\Notifications\StatusLaporanUpdated;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/** D. Fitur Petugas Dinas: daftar tugas terdisposisi + pembaruan progres. */
class PenangananController extends Controller
{
    /** Daftar tugas terdisposisi ke dinas petugas, urut prioritas. */
    public function index(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->dinas_id, 403, 'Akun petugas belum terhubung ke dinas. Hubungi admin.');

        $filter = $request->query('filter', 'aktif');
        $status = match ($filter) {
            'selesai' => ['selesai'],
            'semua' => ['diverifikasi', 'diproses', 'selesai'],
            default => ['diverifikasi', 'diproses'],
        };

        $tugas = Laporan::with('kategori')
            ->where('dinas_id', $user->dinas_id)
            ->whereIn('status', $status)
            ->urutPrioritas()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.daftar_tugas', [
            'dinas' => $user->dinas,
            'tugas' => $tugas,
            'filter' => $filter,
        ]);
    }

    /** Form pembaruan progres + detail laporan. */
    public function edit(Laporan $laporan)
    {
        $this->pastikanMilikDinas($laporan);

        $laporan->load(['user', 'kategori', 'riwayat.petugas']);

        return view('petugas.form_progres', [
            'laporan' => $laporan,
            'opsiStatus' => $laporan->statusLanjutan(),
        ]);
    }

    /** Simpan progres: ubah status, catat riwayat, unggah bukti, kirim email ke pelapor. */
    public function update(Request $request, Laporan $laporan): RedirectResponse
    {
        $this->pastikanMilikDinas($laporan);

        $opsi = $laporan->statusLanjutan();
        if (empty($opsi)) {
            return redirect()->route('petugas.tugas.index')
                ->with('error', 'Laporan ini tidak dapat diperbarui lagi.');
        }

        $data = $request->validate([
            'status_baru' => ['required', 'in:'.implode(',', $opsi)],
            'catatan_progres' => ['required', 'string', 'max:1000'],
            'foto_penyelesaian' => ['required_if:status_baru,selesai', 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'catatan_progres.required' => 'Catatan tindakan wajib diisi.',
            'foto_penyelesaian.required_if' => 'Foto bukti wajib diunggah saat menyelesaikan laporan.',
            'foto_penyelesaian.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $path = $request->hasFile('foto_penyelesaian')
            ? $request->file('foto_penyelesaian')->store('progres', 'public')
            : null;

        DB::transaction(function () use ($laporan, $data, $path) {
            RiwayatProgres::create([
                'laporan_id' => $laporan->id,
                'petugas_id' => Auth::id(),
                'status_baru' => $data['status_baru'],
                'catatan_progres' => $data['catatan_progres'],
                'foto_penyelesaian' => $path,
            ]);

            $laporan->update(['status' => $data['status_baru']]);
        });

        // Kegagalan email tidak boleh membatalkan pembaruan progres.
        try {
            $laporan->user->notify(new StatusLaporanUpdated($laporan->fresh(), $data['catatan_progres']));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('petugas.tugas.index')
            ->with('success', "Progres laporan {$laporan->kode_tiket} berhasil disimpan.");
    }

    /** Petugas hanya boleh menyentuh laporan yang didisposisikan ke dinasnya. */
    private function pastikanMilikDinas(Laporan $laporan): void
    {
        $dinasId = Auth::user()->dinas_id;

        abort_unless($dinasId && $laporan->dinas_id === $dinasId, 403, 'Laporan ini bukan tugas dinas Anda.');
    }
}
