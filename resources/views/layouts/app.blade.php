<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Cinema')</title>

    <link rel="stylesheet" href="{{ asset('css/cinema.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="navbar-container">
            <a href="{{ route('films.index') }}" class="logo">
                CINEMA
            </a>

            @auth
                <nav aria-label="Navigation principale">
                    <a href="{{ route('films.index') }}"
                       class="{{ request()->routeIs('films.*') ? 'active' : '' }}">
                        Films
                    </a>
                    <a href="{{ route('seances.index') }}"
                       class="{{ request()->routeIs('seances.*') ? 'active' : '' }}">
                        Séances
                    </a>
                </nav>

                <form class="account" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <span>{{ auth()->user()->name }}</span>
                    <button type="submit">Déconnexion</button>
                </form>
            @endauth
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

</body>
</html>
