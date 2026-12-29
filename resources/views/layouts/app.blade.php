<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FalaQ')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/falaq.css') }}">
</head>
<body>
    <nav class="navbar mb-5">
        <div class="container gap-3">
            <a class="navbar-brand me-auto" href="{{ route('eventos.index') }}">Fala<span>Q</span></a>
            @auth
                <span class="small text-secondary">{{ Auth::user()->name }}</span>
                @yield('navbar_item')
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light">Sair</button>
                </form>
            @else
                <a class="btn btn-link text-white" href="{{ route('login') }}">Entrar</a>
                <a class="btn btn-primary" href="{{ route('register') }}">Criar conta</a>
            @endauth
        </div>
    </nav>

    <div class="container pb-5">
        @if(session('sucesso'))
            <div class="alert alert-success border-0 shadow-sm mb-4">
                {{ session('sucesso') }}
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>