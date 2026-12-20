{{-- Pagina Autentificare (spec 3.3) --}}
@extends('layouts.app')
@section('title', __('app.login_title'))
@section('container_class', 'narrow')

@section('content')
    <div class="card">
        <h1>{{ __('app.login_title') }}</h1>

        {{-- Spec 3.3: date greșite -> „Username sau parolă incorectă” (fără să spună care e greșit) --}}
        @error('login')
            <div class="flash flash-error" role="alert" id="login-error">{{ $message }}</div>
        @enderror

        <form method="POST" action="{{ route('login') }}" class="form-grid" novalidate id="login-form">
            @csrf

            <div class="field @error('username') has-error @enderror">
                <label for="username">{{ __('app.username') }}</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username">
                @include('partials.error', ['field' => 'username'])
            </div>

            <div class="field @error('password') has-error @enderror">
                <label for="password">{{ __('app.password') }}</label>
                <input type="password" id="password" name="password" autocomplete="current-password">
                @include('partials.error', ['field' => 'password'])
            </div>

            <div class="actions">
                <button type="submit" class="btn" id="login-button">{{ __('app.login_button') }}</button>
                <span class="muted">{{ __('app.no_account') }} <a href="{{ route('register') }}">{{ __('app.nav.register') }}</a></span>
            </div>
        </form>
    </div>
@endsection
