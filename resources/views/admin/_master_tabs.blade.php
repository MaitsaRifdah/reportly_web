<div class="rp-tabs">
    <a href="{{ route('admin.master.kategori') }}" class="{{ request()->routeIs('admin.master.kategori') ? 'active' : '' }}">Kategori Fasilitas</a>
    <a href="{{ route('admin.master.dinas') }}" class="{{ request()->routeIs('admin.master.dinas') ? 'active' : '' }}">Dinas</a>
    <a href="{{ route('admin.master.user') }}" class="{{ request()->routeIs('admin.master.user') ? 'active' : '' }}">Pengguna & Petugas</a>
</div>
