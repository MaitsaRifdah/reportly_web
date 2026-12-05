<?php

namespace App\Http\Controllers;

use App\Models\Dinas;
use App\Models\KategoriFasilitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class MasterDataController extends Controller
{
    /* ===================== KATEGORI FASILITAS ===================== */
    public function kategori()
    {
        $hasDinasCol = Schema::hasColumn('kategori_fasilitas', 'dinas_default_id')
            || Schema::hasColumn('kategori_fasilitas', 'dinas_id');

        $query = KategoriFasilitas::withCount('laporans')->orderBy('nama_kategori');
        if ($hasDinasCol) {
            $query->with('dinas');
        }

        return view('admin.master_kategori', [
            'kategoris' => $query->get(),
            'dinasList' => Dinas::orderBy('nama_dinas')->get(),
            'hasDinasCol' => $hasDinasCol,
        ]);
    }

    public function kategoriStore(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori_fasilitas,nama_kategori'],
            'dinas_id' => ['nullable', 'exists:dinas,id'],
        ]);

        $payload = ['nama_kategori' => $data['nama_kategori']];

        if (Schema::hasColumn('kategori_fasilitas', 'dinas_default_id')) {
            $payload['dinas_default_id'] = $data['dinas_id'] ?? null;
        } elseif (Schema::hasColumn('kategori_fasilitas', 'dinas_id')) {
            $payload['dinas_id'] = $data['dinas_id'] ?? null;
        }

        KategoriFasilitas::create($payload);

        return back()->with('success', 'Kategori fasilitas berhasil ditambahkan.');
    }

    public function kategoriUpdate(Request $request, int $id)
    {
        $kategori = KategoriFasilitas::findOrFail($id);

        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', Rule::unique('kategori_fasilitas', 'nama_kategori')->ignore($kategori->id)],
            'dinas_id' => ['nullable', 'exists:dinas,id'],
        ]);

        $kategori->nama_kategori = $data['nama_kategori'];

        if (Schema::hasColumn('kategori_fasilitas', 'dinas_default_id')) {
            $kategori->dinas_default_id = $data['dinas_id'] ?? null;
        } elseif (Schema::hasColumn('kategori_fasilitas', 'dinas_id')) {
            $kategori->dinas_id = $data['dinas_id'] ?? null;
        }

        $kategori->save();

        return back()->with('success', 'Kategori fasilitas berhasil diperbarui.');
    }

    public function kategoriDestroy(int $id)
    {
        $kategori = KategoriFasilitas::withCount('laporans')->findOrFail($id);

        if ($kategori->laporans_count > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh laporan warga.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori fasilitas berhasil dihapus.');
    }

    /* ===================== DINAS ===================== */
    public function dinas()
    {
        $dinasList = Dinas::withCount(['laporans', 'petugas'])
            ->orderBy('nama_dinas')
            ->get();

        return view('admin.master_dinas', [
            'dinasList' => $dinasList,
            'hasKontak' => Schema::hasColumn('dinas', 'kontak'),
            'hasDeskripsi' => Schema::hasColumn('dinas', 'deskripsi'),
        ]);
    }

    public function dinasStore(Request $request)
    {
        $data = $request->validate([
            'nama_dinas' => ['required', 'string', 'max:150', 'unique:dinas,nama_dinas'],
            'kontak' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        $payload = ['nama_dinas' => $data['nama_dinas']];
        if (Schema::hasColumn('dinas', 'kontak')) {
            $payload['kontak'] = $data['kontak'] ?? null;
        }
        if (Schema::hasColumn('dinas', 'deskripsi')) {
            $payload['deskripsi'] = $data['deskripsi'] ?? null;
        }

        Dinas::create($payload);

        return back()->with('success', 'Data dinas berhasil ditambahkan.');
    }

    public function dinasUpdate(Request $request, int $id)
    {
        $dinas = Dinas::findOrFail($id);

        $data = $request->validate([
            'nama_dinas' => ['required', 'string', 'max:150', Rule::unique('dinas', 'nama_dinas')->ignore($dinas->id)],
            'kontak' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        $dinas->nama_dinas = $data['nama_dinas'];
        if (Schema::hasColumn('dinas', 'kontak')) {
            $dinas->kontak = $data['kontak'] ?? null;
        }
        if (Schema::hasColumn('dinas', 'deskripsi')) {
            $dinas->deskripsi = $data['deskripsi'] ?? null;
        }
        $dinas->save();

        return back()->with('success', 'Data dinas berhasil diperbarui.');
    }

    public function dinasDestroy(int $id)
    {
        $dinas = Dinas::withCount(['laporans', 'petugas'])->findOrFail($id);

        if ($dinas->laporans_count > 0 || $dinas->petugas_count > 0) {
            return back()->with('error', 'Dinas tidak dapat dihapus karena masih memiliki petugas atau laporan terkait.');
        }

        $dinas->delete();

        return back()->with('success', 'Data dinas berhasil dihapus.');
    }

    /* ===================== PENGGUNA & PETUGAS ===================== */
    public function user(Request $request)
    {
        $role = $request->query('role');

        $users = User::with('dinas')
            ->when(in_array($role, ['warga', 'petugas', 'admin'], true), fn ($q) => $q->where('role', $role))
            ->latest()
            ->get();

        return view('admin.master_user', [
            'users' => $users,
            'dinasList' => Dinas::orderBy('nama_dinas')->get(),
            'role' => $role,
        ]);
    }

    public function userStore(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:warga,petugas,admin'],
            'dinas_id' => ['required_if:role,petugas', 'nullable', 'exists:dinas,id'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'dinas_id.required_if' => 'Pilih dinas untuk akun petugas.',
        ]);

        User::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
            'role' => $data['role'],
            'dinas_id' => $data['role'] === 'petugas' ? $data['dinas_id'] : null,
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function userUpdate(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:warga,petugas,admin'],
            'dinas_id' => ['required_if:role,petugas', 'nullable', 'exists:dinas,id'],
            'password' => ['nullable', 'string', 'min:8'],
        ], [
            'dinas_id.required_if' => 'Pilih dinas untuk akun petugas.',
        ]);

        $user->nama = $data['nama'];
        $user->email = $data['email'];
        $user->no_hp = $data['no_hp'] ?? null;
        $user->role = $data['role'];
        $user->dinas_id = $data['role'] === 'petugas' ? $data['dinas_id'] : null;

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function userDestroy(Request $request, int $id)
    {
        if ($request->user()->id === $id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri yang sedang digunakan.');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }
}