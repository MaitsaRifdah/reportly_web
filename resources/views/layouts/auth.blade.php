<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
</head>
<body class="rp">
<div class="rp-auth">
    <div class="rp-card">
        <a href="{{ route('home') }}" class="rp-brand" style="padding-left:0"><x-logo /> Reportly</a>
        @yield('content')
    </div>
</div>
</body>
</html>
