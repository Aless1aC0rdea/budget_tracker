<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · {{ __('app.app_name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
{{-- Spec 3.1: meniul de navigare și, în dreapta, username-ul, comutatorul de limbă și „Deconectare”. --}}
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('login') }}">{{ __('app.app_name') }}</a>

        <nav aria-label="{{ __('app.nav.menu') }}" style="flex:1 1 auto">
            <ul class="nav" id="main-nav">
                @auth
                    {{-- Ordinea din spec 3.1: Panou, Tranzacții, Categorii, Bugete, Rapoarte, Help --}}
                    <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">{{ __('app.nav.dashboard') }}</a></li>
                    <li><a href="{{ route('transactions.index') }}" class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}">{{ __('app.nav.transactions') }}</a></li>
                    <li><a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">{{ __('app.nav.categories') }}</a></li>
                    <li><a href="{{ route('budgets.index') }}" class="{{ request()->routeIs('budgets.*') ? 'active' : '' }}">{{ __('app.nav.budgets') }}</a></li>
                    <li><a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">{{ __('app.nav.reports') }}</a></li>
                    <li><a href="{{ route('help') }}" class="{{ request()->routeIs('help') ? 'active' : '' }}">{{ __('app.nav.help') }}</a></li>
                @else
                    {{-- Neautentificat: doar Înregistrare, Autentificare și Help --}}
                    <li><a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">{{ __('app.nav.register') }}</a></li>
                    <li><a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">{{ __('app.nav.login') }}</a></li>
                    <li><a href="{{ route('help') }}" class="{{ request()->routeIs('help') ? 'active' : '' }}">{{ __('app.nav.help') }}</a></li>
                @endauth
            </ul>
        </nav>

        <div class="user-area">
            @auth
                <span class="username" id="current-user">{{ auth()->user()->username }}</span>
            @endauth

            {{-- Spec 3.10: comutatorul RO / EN --}}
            <div class="lang-switch" role="group" aria-label="{{ __('app.nav.language') }}">
                <a href="{{ route('language', 'ro') }}" id="lang-ro" class="{{ app()->getLocale() === 'ro' ? 'active' : '' }}" lang="ro">RO</a>
                <a href="{{ route('language', 'en') }}" id="lang-en" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}" lang="en">EN</a>
            </div>

            @auth
                <form method="POST" action="{{ route('logout') }}" class="logout-form">
                    @csrf
                    <button type="submit" class="btn-logout" id="logout-button">{{ __('app.nav.logout') }}</button>
                </form>
            @endauth
        </div>
    </div>
</header>

<main class="container @yield('container_class')">
    @if (session('success'))
        <div class="flash flash-success" role="status" id="flash-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="flash flash-error" role="alert" id="flash-error">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
