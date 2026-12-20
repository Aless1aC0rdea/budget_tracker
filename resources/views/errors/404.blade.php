@extends('layouts.app')
@section('title', '404')
@section('content')
    <div class="card">
        <h1>404</h1>
        <p>{{ __('app.not_found') }}</p>
    </div>
@endsection
