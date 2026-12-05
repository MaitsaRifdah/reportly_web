<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
    @stack('head')
</head>
<body class="rp">
<div class="rp-shell">
    @include('layouts.sidebar')

    <div class="rp-main">
        @include('layouts.navbar')

        <main class="rp-content">
            @if (session('success'))
                <div class="rp-alert success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="rp-alert error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
