{{-- Pagina Rapoarte (spec 3.8) --}}
@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', __('app.nav.reports'))

@section('content')
    <h1>{{ __('app.report_for', ['month' => Fmt::monthLabel($month)]) }}</h1>

    <section class="card">
        @include('partials.month-picker', ['route' => 'reports.index'])
    </section>

    {{-- Totalul veniturilor, totalul cheltuielilor și diferența lor --}}
    <div class="stats">
        <div class="stat">
            <div class="label">{{ __('app.total_income') }}</div>
            <div class="value amount-income" id="report-income">{{ Fmt::money($income) }}</div>
        </div>
        <div class="stat">
            <div class="label">{{ __('app.total_expense') }}</div>
            <div class="value amount-expense" id="report-expense">{{ Fmt::money($expense) }}</div>
        </div>
        <div class="stat">
            <div class="label">{{ __('app.difference') }}</div>
            <div class="value {{ $income - $expense < 0 ? 'negative' : '' }}" id="report-difference">{{ Fmt::money($income - $expense) }}</div>
        </div>
    </div>

    @if (! $hasTransactions)
        {{-- Spec 3.8: în locul tabelului și al graficelor --}}
        <p class="notice" id="no-month-transactions">{{ __('app.no_month_transactions') }}</p>
    @else
        <section class="card">
            <h2>{{ __('app.expenses_by_category') }}</h2>
            <div class="table-wrap">
                <table id="report-table">
                    <thead>
                    <tr>
                        <th>{{ __('app.category') }}</th>
                        <th class="num">{{ __('app.total') }}</th>
                        <th class="num">{{ __('app.percent_of_month') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($byCategory as $row)
                        <tr>
                            <td>{{ $row['name'] }}</td>
                            <td class="num">{{ Fmt::money($row['total']) }}</td>
                            <td class="num">{{ Fmt::percent($row['percent']) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <div class="charts">
            <section class="card">
                <h2>{{ __('app.chart_pie') }}</h2>
                <div class="chart-box"><canvas id="pie-chart" aria-label="{{ __('app.chart_pie') }}" role="img"></canvas></div>
            </section>
            <section class="card">
                <h2>{{ __('app.chart_bars') }}</h2>
                <div class="chart-box"><canvas id="bar-chart" aria-label="{{ __('app.chart_bars') }}" role="img"></canvas></div>
            </section>
        </div>
    @endif
@endsection

@if ($hasTransactions)
    @push('scripts')
        {{-- Chart.js 4.4.1 este inclus local în public/js (aplicația merge și fără internet). --}}
        <script src="{{ asset('js/chart.umd.js') }}"></script>
        <script>
            window.reportData = {
                locale: @json(app()->getLocale()),
                pie: {
                    labels: @json($byCategory->pluck('name')),
                    values: @json($byCategory->pluck('total')),
                },
                bars: {
                    labels: @json(collect($sixMonths)->pluck('label')),
                    income: @json(collect($sixMonths)->pluck('income')),
                    expense: @json(collect($sixMonths)->pluck('expense')),
                    incomeLabel: @json(__('app.total_income')),
                    expenseLabel: @json(__('app.total_expense')),
                },
            };
        </script>
        <script src="{{ asset('js/reports.js') }}"></script>
    @endpush
@endif
