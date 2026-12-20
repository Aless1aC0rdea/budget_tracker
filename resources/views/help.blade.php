{{-- Pagina Help (spec 3.9): o secțiune pentru fiecare pagină 3.2–3.8, accesibilă cu și fără autentificare --}}
@extends('layouts.app')
@section('title', __('app.help_title'))

@section('content')
    <h1>{{ __('app.help_title') }}</h1>
    <p class="muted">{{ __('app.help_intro') }}</p>

    <ul class="help-toc">
        @foreach ($sections as $key => $section)
            <li><a href="#help-{{ $key }}" class="btn btn-secondary btn-small">{{ $section['title'] }}</a></li>
        @endforeach
    </ul>

    @foreach ($sections as $key => $section)
        <section class="card help-section" id="help-{{ $key }}">
            <h2>{{ $section['title'] }}</h2>
            <ol>
                @foreach ($section['steps'] as $step)
                    <li>{{ $step }}</li>
                @endforeach
            </ol>
        </section>
    @endforeach

    <p class="muted">{{ __('help.language_note') }}</p>
@endsection
