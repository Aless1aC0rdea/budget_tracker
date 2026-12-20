{{-- Ștergerea unei categorii fără tranzacții, după confirmare (spec 3.6) --}}
@extends('layouts.app')
@section('title', __('app.delete'))
@section('container_class', 'narrow')

@section('content')
    <div class="card">
        <h1 id="delete-question">{{ __('app.delete_category_question', ['name' => $category->displayName()]) }}</h1>
        <div class="actions">
            <form method="POST" action="{{ route('categories.destroy', $category->id) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" id="confirm-yes">{{ __('app.yes') }}</button>
            </form>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary" id="confirm-no">{{ __('app.no') }}</a>
        </div>
    </div>
@endsection
