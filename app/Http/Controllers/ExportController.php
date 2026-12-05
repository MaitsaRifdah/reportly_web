<?php

namespace App\Http\Controllers;

use App\Support\DummyPemda;
use Illuminate\Http\Request;

/** DUMMY - belum menghasilkan file PDF/Excel sungguhan. */
class ExportController extends Controller
{
    public function index()
    {
        return view('admin.ekspor', ['kategoris' => array_keys(DummyPemda::perKategori())]);
    }

    public function unduh(Request $request)
    {
        $request->validate(['format' => ['required', 'in:pdf,excel']]);

        return back()->with('success', 'MODE DEMO: ekspor '.strtoupper($request->format).' belum dibuat. Nanti diisi dengan DomPDF / Laravel Excel.');
    }
}
