@extends('layouts.auth')
@section('title', 'Masuk')
@section('content')
    <h1>Masuk</h1>
    <p class="rp-muted" style="margin-bottom:20px">Gunakan akun Reportly kamu.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="rp-field">
            <label for="email">Email</label>
            <input class="rp-input" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email') <div class="rp-error">{{ $message }}</div> @enderror
        </div>
        <div class="rp-field">
            <label for="password">Kata sandi</label>
            <input class="rp-input" type="password" id="password" name="password" required>
        </div>
        <label class="rp-small" style="display:flex;gap:8px;align-items:center;margin-bottom:18px">
            <input type="checkbox" name="remember" value="1"> Ingat saya
        </label>
        <button class="rp-btn" style="width:100%">Masuk</button>
    </form>

    <p class="rp-small rp-muted" style="margin-top:18px;text-align:center">
        Belum punya akun? <a href="{{ route('register') }}" style="color:var(--rp-primary);font-weight:700">Daftar sebagai warga</a>
    </p>

    @endsection
