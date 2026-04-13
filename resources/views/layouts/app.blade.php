<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'CRM Lite') }}</title>
    @php
        try {
            $settings = \App\Models\Setting::getSettings();
        } catch (\Exception $e) {
            $settings = null;
        }
    @endphp
    @if($settings && $settings->logo)
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $settings->logo) }}">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; }
        .card { margin-bottom: 1rem; }
        .table-responsive { overflow-x: auto; }
        @media (max-width: 767.98px) {
            .desktop-only { display: none !important; }
        }
        @media (min-width: 768px) {
            .mobile-only { display: none !important; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                @if($settings && $settings->logo)
                <img src="{{ asset('storage/' . $settings->logo) }}" alt="Logo" height="30" class="d-inline-block align-text-top me-2">
                @endif
                {{ $settings->company_name ?? 'CRM Lite' }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                        @if(Auth::user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}">Usuarios</a></li>
                        @endif
                        <li class="nav-item"><a class="nav-link" href="{{ route('companies.index') }}">Empresas</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('contacts.index') }}">Contactos</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('leads.index') }}">Leads</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('activities.index') }}">Actividades</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('visacuotas.index') }}">VisaCuotas</a></li>
                        @if(Auth::user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('settings.edit') }}">Configuración</a></li>
                        @endif
                    @endauth
                </ul>
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Perfil</a></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Cerrar sesión</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @include('partials.alerts')
            {{ $slot ?? '' }}
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
