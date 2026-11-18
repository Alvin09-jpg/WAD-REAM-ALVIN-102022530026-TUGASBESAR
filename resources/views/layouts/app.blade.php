<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Toko</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="container py-4">

    @auth
    <div class="mb-4" style="display:flex; flex-wrap:wrap; align-items:center; gap:0.5rem;">
        <a href="{{ route('form') }}"
           class="btn btn-sm {{ request()->routeIs('form') ? 'btn-primary' : 'btn-outline-primary' }}">Form Input</a>
        <a href="{{ route('profil.index') }}"
           class="btn btn-sm {{ request()->routeIs('profil.*') ? 'btn-primary' : 'btn-outline-primary' }}">Daftar Profil</a>
        <a href="{{ route('alamat.index') }}"
           class="btn btn-sm {{ request()->routeIs('alamat.*') ? 'btn-primary' : 'btn-outline-primary' }}">Daftar Alamat</a>

        <span style="margin-left:auto;">Halo, <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-sm btn-danger">Logout</button>
        </form>
    </div>
    @endauth

    @if (session('sukses'))
        <div class="mb-3" style="background:#d1fae5; padding:12px 16px; border-radius:8px;">
            {{ session('sukses') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-3" style="background:#fee2e2; padding:12px 16px; border-radius:8px;">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-3" style="background:#fee2e2; padding:12px 16px; border-radius:8px;">
            @foreach ($errors->all() as $pesan)
                <div>{{ $pesan }}</div>
            @endforeach
        </div>
    @endif

    @yield('isi')

</body>
</html>
