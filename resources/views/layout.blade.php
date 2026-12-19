<!doctype html>
<html lang="sl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Gasilska garaža</title>
    <link rel="icon" href="{{ asset('znak.svg') }}">
    <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>
<body>
<header>
    <div class="wrap bar">
        <a class="brand" href="{{ route('dashboard') }}"><img src="{{ asset('znak.svg') }}" width="38" height="38" alt="">Gasilska garaža</a>
        <nav aria-label="Glavni meni">
            <a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif><x-icon name="home"/>Pregled</a>
            <a href="{{ route('vehicles.index') }}" @if(request()->routeIs('vehicles.*')) aria-current="page" @endif><x-icon name="truck"/>Vozila</a>
            <a href="{{ route('services.index') }}" @if(request()->routeIs('services.*')) aria-current="page" @endif><x-icon name="wrench"/>Servisi</a>
        </nav>
        <a class="button primary new" href="{{ route('services.create') }}"><x-icon name="plus"/>Nov servis</a>
    </div>
</header>
<main class="wrap">
    @if(session('success')) <p class="notice" role="status">{{ session('success') }}</p> @endif
    @if(session('error')) <p class="notice error" role="alert">{{ session('error') }}</p> @endif
    @if($errors->any())
        <div class="notice error" role="alert">
            <strong>Preveri vnesene podatke.</strong>
            <ul>@foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>
<footer class="wrap">Gasilska garaža <span>·</span> Evidenca vozil in servisov</footer>
</body>
</html>
