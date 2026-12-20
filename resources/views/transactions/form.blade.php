{{-- Formularul de tranzacție (spec 3.5), folosit la adăugare și la editare. --}}
@php
    $editing = $transaction !== null;
    // Valorile afișate: cele introduse anterior (după o eroare), altfel cele ale tranzacției,
    // altfel valorile implicite (Dată = data curentă).
    $type = old('type', $transaction?->type);
    $amount = old('amount', $transaction ? number_format((float) $transaction->amount, 2, app()->getLocale() === 'en' ? '.' : ',', '') : '');
    $date = old('date', $transaction?->date?->format('Y-m-d') ?? now()->format('Y-m-d'));
    $categoryId = (string) old('category_id', $transaction?->category_id);
    $description = old('description', $transaction?->description);
@endphp
@extends('layouts.app')
@section('title', $editing ? __('app.edit_transaction') : __('app.new_transaction'))
@section('container_class', 'narrow')

@section('content')
    <div class="card">
        <h1>{{ $editing ? __('app.edit_transaction') : __('app.new_transaction') }}</h1>

        <form method="POST" novalidate id="transaction-form" class="form-grid"
              action="{{ $editing ? route('transactions.update', $transaction->id) : route('transactions.store') }}">
            @csrf
            @if ($editing) @method('PUT') @endif

            {{-- Tip: butoane radio, Venit sau Cheltuială --}}
            <fieldset class="field @error('type') has-error @enderror" style="border:0;padding:0;margin:0">
                <legend class="label">{{ __('app.type') }}</legend>
                <div class="radio-row">
                    <label><input type="radio" name="type" value="income" id="type-income" @checked($type === 'income')> {{ __('app.income') }}</label>
                    <label><input type="radio" name="type" value="expense" id="type-expense" @checked($type === 'expense')> {{ __('app.expense') }}</label>
                </div>
                @include('partials.error', ['field' => 'type'])
            </fieldset>

            <div class="field @error('amount') has-error @enderror">
                <label for="amount">{{ __('app.amount') }}</label>
                <input type="text" inputmode="decimal" id="amount" name="amount" value="{{ $amount }}">
                <p class="hint">{{ __('app.amount_hint') }}</p>
                @include('partials.error', ['field' => 'amount'])
            </div>

            <div class="field @error('date') has-error @enderror">
                <label for="date">{{ __('app.date') }}</label>
                <input type="date" id="date" name="date" value="{{ $date }}" max="{{ now()->format('Y-m-d') }}">
                @include('partials.error', ['field' => 'date'])
            </div>

            {{-- Categorie: lista conține doar categoriile tipului ales (filtrată de public/js/app.js) --}}
            <div class="field @error('category_id') has-error @enderror">
                <label for="category_id">{{ __('app.category') }}</label>
                <select id="category_id" name="category_id" data-filter-by-type>
                    <option value="">{{ __('app.choose_category') }}</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" data-type="{{ $c->type }}" @selected($categoryId === (string) $c->id)>{{ $c->displayName() }}</option>
                    @endforeach
                </select>
                @include('partials.error', ['field' => 'category_id'])
            </div>

            <div class="field @error('description') has-error @enderror">
                <label for="description">{{ __('app.description') }}</label>
                <input type="text" id="description" name="description" value="{{ $description }}">
                <p class="hint">{{ __('app.description_hint') }}</p>
                @include('partials.error', ['field' => 'description'])
            </div>

            <div class="actions">
                <button type="submit" class="btn" id="save-transaction">{{ __('app.save') }}</button>
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary" id="cancel">{{ __('app.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
