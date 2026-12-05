@php
    $user = auth()->user();

    if ($user->isAdmin()) {
        $menu = [
            ['Dashboard', route('dashboard'), request()->routeIs('dashboard')],
            ['Verifikasi', route('admin.verifikasi.index'), request()->routeIs('admin.verifikasi.*')],
            ['Data Master', route('admin.master.kategori'), request()->routeIs('admin.master.*')],
            ['Ekspor Laporan', route('admin.ekspor'), request()->routeIs('admin.ekspor*')],
            ['Jelajahi Laporan', route('laporan.jelajahi'), request()->routeIs('laporan.jelajahi', 'laporan.show')],
        ];
    } elseif ($user->isPetugas()) {
        $menu = [
            ['Dashboard', route('dashboard'), request()->routeIs('dashboard')],
            ['Daftar Tugas', route('petugas.tugas.index'), request()->routeIs('petugas.tugas.*')],
            ['Jelajahi Laporan', route('laporan.jelajahi'), request()->routeIs('laporan.jelajahi', 'laporan.show')],
        ];
    } else {
        $menu = [
            ['Dashboard', route('dashboard'), request()->routeIs('dashboard')],
            ['Buat Laporan', route('laporan.create'), request()->routeIs('laporan.create')],
            ['Laporan Saya', route('laporan.saya'), request()->routeIs('laporan.saya')],
            ['Jelajahi Laporan', route('laporan.jelajahi'), request()->routeIs('laporan.jelajahi', 'laporan.show')],
        ];
    }
@endphp
<aside class="rp-sidebar">
    <a href="{{ route('dashboard') }}" class="rp-brand"><x-logo /> Reportly</a>
    <nav class="rp-menu">
        @foreach ($menu as [$label, $url, $aktif])
            <a href="{{ $url }}" class="{{ $aktif ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </nav>
</aside>
