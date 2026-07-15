<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Backbone IP Manager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand d-flex align-items-center gap-2"
   href="{{ route('routers.index') }}">

    <img
        src="{{ asset('images/tunisie.png') }}"
        alt="Tunisie Telecom"
        style="height: 38px; width: 38px; object-fit: contain;">

    <span>Backbone IP Manager</span>

</a>
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbar">

            @auth

            <ul class="navbar-nav ms-auto">

                @if(Auth::user()->role === 'admin')

    <li class="nav-item">
        <a class="nav-link" href="{{ route('users.index') }}">
            Utilisateurs
        </a>
    </li>

@endif

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('routers.index') }}">
                        Routeurs
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('ip-blocks.index') }}">
                        Blocs IPv4
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('backbone-links.index') }}">
                        Liaisons Backbone
                    </a>
                </li>

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown">

                        {{ Auth::user()->name }}

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>

                            <form method="POST" action="{{ route('logout') }}">

                                @csrf

                                <button class="dropdown-item">

                                    Déconnexion

                                </button>

                            </form>

                        </li>

                    </ul>

                </li>

            </ul>

            @endauth

        </div>

    </div>

</nav>

<div class="container mt-4">

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
