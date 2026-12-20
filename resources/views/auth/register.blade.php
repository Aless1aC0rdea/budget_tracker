{{-- Pagina Înregistrare (spec 3.2) --}}
@extends('layouts.app')
@section('title', __('app.register_title'))
@section('container_class', 'narrow')

@section('content')
    <div class="card">
        <h1>{{ __('app.register_title') }}</h1>

        {{-- novalidate: validarea se face pe server, iar mesajele apar sub câmpuri (spec 3.1) --}}
        <form method="POST" action="{{ route('register') }}" class="form-grid" novalidate id="register-form">
            @csrf

            <div class="field @error('username') has-error @enderror">
                <label for="username">{{ __('app.username') }}</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username">
                <p class="hint">{{ __('app.username_hint') }}</p>
                @include('partials.error', ['field' => 'username'])
            </div>

            <div class="field @error('email') has-error @enderror">
                <label for="email">{{ __('app.email') }}</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email">
                @include('partials.error', ['field' => 'email'])
            </div>

            <div class="field @error('password') has-error @enderror">
                <label for="password">{{ __('app.password') }}</label>
                <input type="password" id="password" name="password" autocomplete="new-password">
                <p class="hint">{{ __('app.password_hint') }}</p>
                @include('partials.error', ['field' => 'password'])
            </div>

            <div class="field @error('password_confirmation') has-error @enderror">
                <label for="password_confirmation">{{ __('app.password_confirmation') }}</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                @include('partials.error', ['field' => 'password_confirmation'])
            </div>

            <div class="actions">
                <button type="submit" class="btn" id="register-button">{{ __('app.create_account') }}</button>
                <span class="muted">{{ __('app.have_account') }} <a href="{{ route('login') }}">{{ __('app.nav.login') }}</a></span>
            </div>
        </form>
    </div>
@endsection
