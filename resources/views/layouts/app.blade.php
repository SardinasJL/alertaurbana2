<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <!--- Animaciones (efectos de transición) --->
    <style>
        /* Contenedor general */
        .page-transition {
            position: relative;
            overflow: hidden;
            animation: slideIn 0.5s ease-in-out;
        }

        /* Animación para entrar */
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Animación para salir */
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(-100%);
                opacity: 0;
            }
        }
    </style>
    <!--- Navbar --->
    <style>
        a.active {
            border-bottom: 3px solid #0d6efd;
        }

        @media (max-width: 768px) {
            a.active {
                border-bottom: none;
                border-left: 3px solid #0d6efd;
                padding-left: 4px;
            }
        }
    </style>

</head>
<body>
<div id="app">
    <nav class="navbar navbar-expand-md shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                {{ config('app.name', 'Laravel') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <!-- Left Side Of Navbar -->
                <ul class="navbar-nav me-auto">
                    @can("alerta.index")
                        <li class="nav-item">
                            <a class="nav-link {{Request::is("alertas*")?"active":""}}"
                               href="{{route("alertas.index")}}"
                            >Alertas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{Request::is("misalertas*")?"active":""}}"
                               href="{{route("alertas.misalertas")}}"
                            >Mis alertas</a>
                        </li>
                    @endcan
                    @can("estado.index")
                        <li class="nav-item">
                            <a class="nav-link {{Request::is("estados*")?"active":""}}"
                               href="{{route("estados.index")}}"
                            >Estados</a>
                        </li>
                    @endcan
                    @can("user.index")
                        <li class="nav-item">
                            <a class="nav-link {{Request::is("users*")?"active":""}}" href="{{route("users.index")}}"
                            >Users</a>
                        </li>
                    @endcan
                    @can("role.index")
                        <li class="nav-item">
                            <a class="nav-link {{Request::is("roles*")?"active":""}}" href="{{route("roles.index")}}"
                            >Roles</a>
                        </li>
                    @endcan
                </ul>

                <!-- Right Side Of Navbar -->
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <div class="nav-link">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="theme-switcher">
                                <label class="form-check-label" for="theme-switcher" id="labelTheme"></label>
                            </div>
                        </div>
                    </li>

                    <!-- Authentication Links -->
                    @guest
                        @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                            </li>
                        @endif

                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                               data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                {{ Auth::user()->name }}
                            </a>

                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="page-transition">
            @yield('content')
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
@yield('script')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const themeSwitcher = document.getElementById("theme-switcher");
        const htmlElement = document.documentElement;
        const labelTheme = document.getElementById("labelTheme");
        const savedTheme = localStorage.getItem("theme") || "light";
        const nameTheme = localStorage.getItem("themeName") || "☀️";
        htmlElement.setAttribute("data-bs-theme", savedTheme);
        labelTheme.innerHTML = nameTheme;
        themeSwitcher.checked = savedTheme === "dark";
        themeSwitcher.addEventListener("change", () => {
            const newTheme = themeSwitcher.checked ? "dark" : "light";
            const newThemeName = themeSwitcher.checked ? "🌚" : "☀️";
            htmlElement.setAttribute("data-bs-theme", newTheme);
            labelTheme.innerHTML = newThemeName;
            localStorage.setItem("theme", newTheme);
            localStorage.setItem("themeName", newThemeName);
        });
    });
</script>
</body>
</html>
