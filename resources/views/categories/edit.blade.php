{{-- Redenumirea unei categorii (spec 3.6: aceleași reguli ca adăugarea) --}}
@extends('layouts.app')
@section('title', __('app.rename_category'))
@section('container_class', 'narrow')

@section('content')
    <div class="card">
        <h1>{{ __('app.rename_category') }}</h1>
        <p class="muted">{{ __('app.type') }}: {{ __('app.'.$category->type) }}</p>
        <form method="POST" action="{{ route('categories.update', $category->id) }}" novalidate id="rename-form" class="form-grid">
            @csrf
            @method('PUT')
            <div class="field @error('name') has-error @enderror">
                <label for="name">{{ __('app.name') }}</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->displayName()) }}">
                @include('partials.error', ['field' => 'name'])
            </div>
            <div class="actions">
                <button type="submit" class="btn" id="save-category">{{ __('app.save') }}</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">{{ __('app.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
