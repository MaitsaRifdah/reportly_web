<?php

namespace App\Http\Controllers;

use App\Models\DukunganLaporan;
use App\Models\KomentarLaporan;
use App\Models\Laporan;
use Illuminate\Http\Request;

class InteraksiController extends Controller
{
    /** Toggle dukungan (upvote): klik sekali = dukung, klik lagi = batal. */
    public function dukung(Request $request, Laporan $laporan)
    {
        $user = $request->user();

        if ($laporan->user_id === $user->id) {
            return back()->with('error', 'Anda tidak bisa mendukung laporan milik sendiri.');
        }

        if ($laporan->status === 'ditolak') {
            return back()->with('error', 'Laporan yang ditolak tidak dapat didukung.');
        }

        $dukungan = DukunganLaporan::where('laporan_id', $laporan->id)->where('user_id', $user->id)->first();

        if ($dukungan) {
            $dukungan->delete();

            return back()->with('success', 'Dukungan dibatalkan.');
        }

        DukunganLaporan::create(['laporan_id' => $laporan->id, 'user_id' => $user->id]);

        return back()->with('success', 'Terima kasih, dukunganmu tercatat!');
    }

    public function komentar(Request $request, Laporan $laporan)
    {
        $data = $request->validate([
            'isi_komentar' => ['required', 'string', 'max:1000'],
        ], [
            'isi_komentar.required' => 'Komentar tidak boleh kosong.',
        ]);

        KomentarLaporan::create([
            'laporan_id' => $laporan->id,
            'user_id' => $request->user()->id,
            'isi_komentar' => $data['isi_komentar'],
        ]);

        return redirect()->to(route('laporan.show', $laporan).'#komentar')->with('success', 'Komentar terkirim.');
    }
}
