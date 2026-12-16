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
            @auth
                <a href="{{ route('films.index') }}" class="logo">CINEMA</a>

                <nav aria-label="Navigation principale">
                    <x-nav-section title="Catalogue" :links="[
                        'films' => 'Films',
                        'genres' => 'Genres',
                        'distributeurs' => 'Distributeurs',
                    ]" />
                    <x-nav-section title="Personnel" :links="[
                        'personnes' => 'Personnes',
                        'fonctions' => 'Fonctions',
                        'employes' => 'Employés',
                    ]" />
                    <x-nav-section title="Programmation" :links="['seances' => 'Séances']" />
                </nav>

                <form class="account" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <span>{{ auth()->user()->name }}</span>
                    <x-action-button type="submit">Déconnexion</x-action-button>
                </form>
            @else
                <span class="logo">CINEMA</span>
            @endauth
        </div>
    </header>

    <main class="container">
        <x-flash-messages />
        @yield('content')
    </main>

</body>
</html>
