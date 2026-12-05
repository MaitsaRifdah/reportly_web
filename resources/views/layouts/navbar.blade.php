<div class="rp-topbar">
    <div class="who">
        <strong>{{ auth()->user()->nama }}</strong>
        <small>{{ auth()->user()->labelRole() }}</small>
    </div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="rp-btn outline sm">Keluar</button>
    </form>
</div>
