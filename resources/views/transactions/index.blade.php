{{-- Pagina Tranzacții (spec 3.5): filtre, listă paginată, acțiuni pe rând. --}}
@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', __('app.nav.transactions'))

@section('content')
    <div class="page-head">
        <h1>{{ __('app.nav.transactions') }}</h1>
        <a href="{{ route('transactions.create') }}" class="btn" id="add-transaction">{{ __('app.add_transaction') }}</a>
    </div>

    {{-- Filtrele de deasupra listei; se combină între ele --}}
    <section class="card">
        <h2>{{ __('app.filters') }}</h2>
        <form method="GET" action="{{ route('transactions.index') }}" class="filters" id="filters-form">
            <div class="field">
                <label for="filter-from">{{ __('app.from') }}</label>
                <input type="date" id="filter-from" name="from" value="{{ request('from') }}">
            </div>
            <div class="field">
                <label for="filter-to">{{ __('app.to') }}</label>
                <input type="date" id="filter-to" name="to" value="{{ request('to') }}">
            </div>
            <div class="field">
                <label for="filter-category">{{ __('app.category') }}</label>
                <select id="filter-category" name="category_id">
                    <option value="">{{ __('app.all') }}</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected((string) request('category_id') === (string) $c->id)>
                            {{ $c->displayName() }} ({{ __('app.'.$c->type) }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="filter-type">{{ __('app.type') }}</label>
                <select id="filter-type" name="type">
                    <option value="">{{ __('app.all') }}</option>
                    <option value="income" @selected(request('type') === 'income')>{{ __('app.income') }}</option>
                    <option value="expense" @selected(request('type') === 'expense')>{{ __('app.expense') }}</option>
                </select>
            </div>
            <div class="field">
                <label for="filter-q">{{ __('app.search') }}</label>
                <input type="text" id="filter-q" name="q" value="{{ request('q') }}">
            </div>
            <div class="actions">
                <button type="submit" class="btn" id="apply-filters">{{ __('app.apply_filters') }}</button>
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary" id="reset-filters">{{ __('app.reset_filters') }}</a>
            </div>
        </form>
        @if ($invalidPeriod)
            <p class="field-error" id="invalid-period" role="alert">{{ __('app.invalid_period') }}</p>
        @endif
    </section>

    @if ($transactions->isEmpty())
        {{-- Spec 3.5: niciun rând pentru filtrele alese --}}
        <p class="notice" id="no-results">
            {{ $hasFilters && ! $invalidPeriod ? __('app.no_results') : __('app.no_transactions_yet') }}
        </p>
    @else
        <div class="table-wrap">
            {{-- Coloanele din spec 3.5: Dată, Tip, Categorie, Descriere, Sumă --}}
            <table id="transactions-table">
                <thead>
                <tr>
                    <th>{{ __('app.date') }}</th>
                    <th>{{ __('app.type') }}</th>
                    <th>{{ __('app.category') }}</th>
                    <th>{{ __('app.description') }}</th>
                    <th class="num">{{ __('app.amount') }}</th>
                    <th>{{ __('app.actions') }}</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($transactions as $t)
                    <tr data-id="{{ $t->id }}">
                        <td>{{ Fmt::date($t->date) }}</td>
                        <td><span class="badge {{ $t->isExpense() ? 'badge-expense' : '' }}">{{ __('app.'.$t->type) }}</span></td>
                        <td>{{ $t->category->displayName() }}</td>
                        <td>{{ $t->description }}</td>
                        <td class="num {{ $t->isExpense() ? 'amount-expense' : 'amount-income' }}">{{ Fmt::money($t->amount) }}</td>
                        <td class="actions-cell">
                            <a href="{{ route('transactions.edit', $t->id) }}" class="btn btn-secondary btn-small">{{ __('app.edit') }}</a>
                            <a href="{{ route('transactions.delete', $t->id) }}" class="btn btn-danger btn-small">{{ __('app.delete') }}</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $transactions->links('partials.pagination') }}
    @endif
@endsection
