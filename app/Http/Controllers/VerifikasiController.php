<?php

namespace App\Http\Controllers;

use App\Models\Dinas;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $data = Laporan::with(['user', 'kategori', 'dinas'])
            ->when(array_key_exists((string) $status, Laporan::LABEL_STATUS), fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        return view('admin.verifikasi_index', [
            'laporans' => $data,
            'status' => $status,
        ]);
    }

    public function show(int $id)
    {
        $laporan = Laporan::with(['user', 'kategori', 'dinas', 'riwayat.petugas'])
            ->findOrFail($id);

        return view('admin.verifikasi_show', [
            'l' => $laporan,
            'dinas' => Dinas::orderBy('nama_dinas')->get(),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $laporan = Laporan::findOrFail($id);

        $data = $request->validate([
            'aksi' => ['required', 'in:verifikasi,diproses,selesai,tolak'],
            'prioritas' => ['required_if:aksi,verifikasi', 'nullable', 'in:rendah,sedang,tinggi'],
            'dinas' => ['required_if:aksi,verifikasi', 'nullable'],
            'alasan_ditolak' => ['required_if:aksi,tolak', 'nullable', 'string', 'max:500'],
            'catatan_progres' => ['nullable', 'string', 'max:500'],
        ], [
            'prioritas.required_if' => 'Pilih tingkat prioritas.',
            'dinas.required_if' => 'Pilih dinas tujuan disposisi.',
            'alasan_ditolak.required_if' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($data['aksi'] === 'tolak') {
            $laporan->status = 'ditolak';

            if (Schema::hasColumn('laporans', 'alasan_ditolak')) {
                $laporan->alasan_ditolak = $data['alasan_ditolak'];
            } elseif (Schema::hasColumn('laporans', 'catatan_admin')) {
                $laporan->catatan_admin = $data['alasan_ditolak'];
            }

            $pesan = 'Laporan ditandai ditolak.';
        } else {
            $statusMap = [
                'verifikasi' => 'diverifikasi',
                'diproses' => 'diproses',
                'selesai' => 'selesai',
            ];

            $laporan->status = $statusMap[$data['aksi']];

            if (! empty($data['dinas'])) {
                $dinasObj = is_numeric($data['dinas'])
                    ? Dinas::find($data['dinas'])
                    : Dinas::where('nama_dinas', $data['dinas'])->first();

                if ($dinasObj && Schema::hasColumn('laporans', 'dinas_id')) {
                    $laporan->dinas_id = $dinasObj->id;
                }
            }

            if (! empty($data['prioritas']) && Schema::hasColumn('laporans', 'prioritas')) {
                $laporan->prioritas = $data['prioritas'];
            }

            if (! empty($data['catatan_progres']) && Schema::hasColumn('laporans', 'catatan_admin')) {
                $laporan->catatan_admin = $data['catatan_progres'];
            }

            $pesanMap = [
                'verifikasi' => 'Laporan diverifikasi dan didisposisikan.',
                'diproses' => 'Status laporan diperbarui menjadi Sedang Diproses.',
                'selesai' => 'Status laporan diperbarui menjadi Selesai.',
            ];

            $pesan = $pesanMap[$data['aksi']];
        }

        $laporan->save();

        // Simpan ke riwayat progres menyesuaikan kolom tabel riwayat_progres
        $riwayatClass = class_exists(\App\Models\RiwayatProgresLaporan::class)
            ? \App\Models\RiwayatProgresLaporan::class
            : (class_exists(\App\Models\RiwayatProgres::class) ? \App\Models\RiwayatProgres::class : null);

        if ($riwayatClass) {
            $riwayat = new $riwayatClass();
            $table = $riwayat->getTable();

            if (Schema::hasTable($table)) {
                $riwayat->laporan_id = $laporan->id;

                if (Schema::hasColumn($table, 'petugas_id')) {
                    $riwayat->petugas_id = $request->user()->id;
                } elseif (Schema::hasColumn($table, 'user_id')) {
                    $riwayat->user_id = $request->user()->id;
                }

                if (Schema::hasColumn($table, 'status')) {
                    $riwayat->status = $laporan->status;
                } elseif (Schema::hasColumn($table, 'status_baru')) {
                    $riwayat->status_baru = $laporan->status;
                }

                $teksKeterangan = $data['aksi'] === 'tolak'
                    ? $data['alasan_ditolak']
                    : ($data['catatan_progres'] ?: $pesan);

                if (Schema::hasColumn($table, 'catatan')) {
                    $riwayat->catatan = $teksKeterangan;
                } elseif (Schema::hasColumn($table, 'keterangan')) {
                    $riwayat->keterangan = $teksKeterangan;
                }

                $riwayat->save();
            }
        }

        return redirect()->route('admin.verifikasi.index')
            ->with('success', $pesan);
    }
}