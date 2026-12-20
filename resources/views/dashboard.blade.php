{{-- Pagina Panou (spec 3.4). Elementele apar în ordinea din specificație. --}}
@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', __('app.nav.dashboard'))

@section('content')
    <h1>{{ __('app.nav.dashboard') }}</h1>

    <div class="stats">
        {{-- 1. Soldul curent; negativ = roșu, cu semnul minus --}}
        <div class="stat stat-main">
            <div class="label">{{ __('app.balance') }}</div>
            <div class="value {{ $balance < 0 ? 'negative' : '' }}" id="balance">{{ Fmt::money($balance) }}</div>
        </div>
        {{-- 2. Totalurile lunii calendaristice curente --}}
        <div class="stat">
            <div class="label">{{ __('app.month_income', ['month' => Fmt::monthLabel($month)]) }}</div>
            <div class="value amount-income" id="month-income">{{ Fmt::money($monthIncome) }}</div>
        </div>
        <div class="stat">
            <div class="label">{{ __('app.month_expense', ['month' => Fmt::monthLabel($month)]) }}</div>
            <div class="value amount-expense" id="month-expense">{{ Fmt::money($monthExpense) }}</div>
        </div>
    </div>

    {{-- 3. Avertizările de buget depășit (spec 3.7) --}}
    @if ($overBudgets->isNotEmpty())
        <section class="card" id="budget-alerts">
            <h2>{{ __('app.budget_alerts') }}</h2>
            <ul class="alerts">
                @foreach ($overBudgets as $row)
                    <li><strong>{{ $row['budget']->category->displayName() }}</strong>: {{ $row['status']['message'] }}</li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- 4. Ultimele 5 tranzacții, cea mai recentă prima --}}
    <section class="card">
        <h2>{{ __('app.latest') }}</h2>
        @if ($latest->isEmpty())
            <p class="notice" id="no-transactions">{{ __('app.no_transactions_yet') }}</p>
        @else
            <div class="table-wrap">
                <table id="latest-transactions">
                    <thead>
                    <tr>
                        <th>{{ __('app.date') }}</th>
                        <th>{{ __('app.type') }}</th>
                        <th>{{ __('app.category') }}</th>
                        <th>{{ __('app.description') }}</th>
                        <th class="num">{{ __('app.amount') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($latest as $t)
                        <tr>
                            <td>{{ Fmt::date($t->date) }}</td>
                            <td><span class="badge {{ $t->isExpense() ? 'badge-expense' : '' }}">{{ __('app.'.$t->type) }}</span></td>
                            <td>{{ $t->category->displayName() }}</td>
                            <td>{{ $t->description }}</td>
                            <td class="num {{ $t->isExpense() ? 'amount-expense' : 'amount-income' }}">{{ Fmt::money($t->amount) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    {{-- 5. Butonul „Adaugă tranzacție” (spec 3.11: adăugarea din Panou în cel mult 3 clicuri) --}}
    <a href="{{ route('transactions.create') }}" class="btn" id="add-transaction">{{ __('app.add_transaction') }}</a>
@endsection
