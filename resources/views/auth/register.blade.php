@extends('layouts.auth')
@section('title', 'Daftar')
@section('content')
    <h1>Daftar akun warga</h1>
    <p class="rp-muted" style="margin-bottom:20px">Gratis, cukup dengan akun warga.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="rp-field">
            <label for="nama">Nama lengkap</label>
            <input class="rp-input" id="nama" name="nama" value="{{ old('nama') }}" required autofocus>
            @error('nama') <div class="rp-error">{{ $message }}</div> @enderror
        </div>
        <div class="rp-field">
            <label for="email">Email</label>
            <input class="rp-input" type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email') <div class="rp-error">{{ $message }}</div> @enderror
        </div>
        <div class="rp-field">
            <label for="no_hp">No. HP (opsional)</label>
            <input class="rp-input" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" inputmode="tel">
            @error('no_hp') <div class="rp-error">{{ $message }}</div> @enderror
        </div>
        <div class="rp-field">
            <label for="password">Kata sandi</label>
            <input class="rp-input" type="password" id="password" name="password" required>
            <div class="rp-hint">Minimal 8 karakter.</div>
            @error('password') <div class="rp-error">{{ $message }}</div> @enderror
        </div>
        <div class="rp-field">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input class="rp-input" type="password" id="password_confirmation" name="password_confirmation" required>
        </div>
        <button class="rp-btn" style="width:100%">Daftar</button>
    </form>

    <p class="rp-small rp-muted" style="margin-top:18px;text-align:center">
        Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--rp-primary);font-weight:700">Masuk</a>
    </p>
@endsection
