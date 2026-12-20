{{-- Pagina Categorii (spec 3.6) --}}
@extends('layouts.app')
@section('title', __('app.nav.categories'))

@section('content')
    <h1>{{ __('app.nav.categories') }}</h1>

    {{-- Adăugare: Nume (2–30 caractere) și Tip --}}
    <section class="card">
        <h2>{{ __('app.add_category') }}</h2>
        <form method="POST" action="{{ route('categories.store') }}" novalidate id="category-form" class="form-grid">
            @csrf
            <div class="field @error('name') has-error @enderror">
                <label for="name">{{ __('app.name') }}</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}">
                @include('partials.error', ['field' => 'name'])
            </div>
            <fieldset class="field @error('type') has-error @enderror" style="border:0;padding:0;margin:0">
                <legend class="label">{{ __('app.type') }}</legend>
                <div class="radio-row">
                    <label><input type="radio" name="type" value="expense" id="cat-type-expense" @checked(old('type') === 'expense')> {{ __('app.expense') }}</label>
                    <label><input type="radio" name="type" value="income" id="cat-type-income" @checked(old('type') === 'income')> {{ __('app.income') }}</label>
                </div>
                @include('partials.error', ['field' => 'type'])
            </fieldset>
            <div class="actions">
                <button type="submit" class="btn" id="add-category">{{ __('app.add') }}</button>
            </div>
        </form>
    </section>

    @foreach (['expense' => $expense, 'income' => $income] as $type => $list)
        <section class="card">
            <h2>{{ __('app.'.$type.'_categories') }}</h2>
            <div class="table-wrap">
                <table id="categories-{{ $type }}">
                    <thead>
                    <tr><th>{{ __('app.name') }}</th><th>{{ __('app.actions') }}</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($list as $c)
                        <tr data-id="{{ $c->id }}">
                            <td>
                                {{ $c->displayName() }}
                                @if ($c->system_key) <span class="muted">· {{ __('app.predefined') }}</span> @endif
                            </td>
                            <td class="actions-cell">
                                <a href="{{ route('categories.edit', $c->id) }}" class="btn btn-secondary btn-small">{{ __('app.rename') }}</a>
                                <a href="{{ route('categories.delete', $c->id) }}" class="btn btn-danger btn-small">{{ __('app.delete') }}</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endforeach
@endsection
