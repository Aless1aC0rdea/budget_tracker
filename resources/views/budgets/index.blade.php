{{-- Pagina Bugete (spec 3.7) --}}
@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', __('app.nav.budgets'))

@section('content')
    @php [$selY, $selM] = array_map('intval', explode('-', $month)); @endphp
    <h1>{{ __('app.budgets_for', ['month' => Fmt::monthLabel($month)]) }}</h1>

    <section class="card">
        @include('partials.month-picker', ['route' => 'budgets.index'])
    </section>

    {{-- Bugetele lunii: cheltuit, rămas, bara de progres cu procentul (verde / galben / roșu) --}}
    @if ($budgets->isEmpty())
        <p class="notice" id="no-budgets">{{ __('app.no_budgets', ['month' => Fmt::monthLabel($month)]) }}</p>
    @else
        <div class="budget-list" id="budget-list">
            @foreach ($budgets as $row)
                @php $b = $row['budget']; $s = $row['status']; @endphp
                <article class="budget" data-level="{{ $s['level'] }}" data-category="{{ $b->category->displayName() }}">
                    <h3>{{ $b->category->displayName() }}</h3>
                    <dl>
                        <dt>{{ __('app.limit') }}</dt><dd>{{ Fmt::money($b->amount) }}</dd>
                        <dt>{{ __('app.spent') }}</dt><dd>{{ Fmt::money($s['spent']) }}</dd>
                        <dt>{{ __('app.remaining') }}</dt><dd class="{{ $s['remaining'] < 0 ? 'negative' : '' }}">{{ Fmt::money($s['remaining']) }}</dd>
                    </dl>
                    <div class="bar bar-{{ $s['level'] }}" role="progressbar"
                         aria-valuenow="{{ round($s['percent'], 2) }}" aria-valuemin="0" aria-valuemax="100">
                        <span style="width: {{ min($s['percent'], 100) }}%"></span>
                    </div>
                    <div class="budget-percent">{{ Fmt::percent($s['percent'], 2) }}</div>
                    @if ($s['message'])
                        <p class="budget-msg msg-{{ $s['level'] }}">{{ $s['message'] }}</p>
                    @endif
                </article>
            @endforeach
        </div>
    @endif

    {{-- Stabilirea unui buget: categorie de cheltuieli + lună + sumă (1,00 – 999.999,99) --}}
    <section class="card" style="margin-top:20px">
        <h2>{{ __('app.set_budget') }}</h2>
        <form method="POST" action="{{ route('budgets.store') }}" novalidate id="budget-form" class="form-grid">
            @csrf
            <div class="field @error('category_id') has-error @enderror">
                <label for="budget-category">{{ __('app.category') }}</label>
                <select id="budget-category" name="category_id">
                    <option value="">{{ __('app.choose_category') }}</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected((string) old('category_id') === (string) $c->id)>{{ $c->displayName() }}</option>
                    @endforeach
                </select>
                @include('partials.error', ['field' => 'category_id'])
            </div>
            <div class="actions">
                <div class="field">
                    <label for="budget-month">{{ __('app.month') }}</label>
                    <select id="budget-month" name="month">
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" @selected((int) old('month', $selM) === $m)>{{ Fmt::monthName($m) }}</option>
                        @endfor
                    </select>
                </div>
                <div class="field">
                    <label for="budget-year">{{ __('app.year') }}</label>
                    <select id="budget-year" name="year">
                        @foreach ($years as $y)
                            <option value="{{ $y }}" @selected((int) old('year', $selY) === $y)>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="field @error('amount') has-error @enderror">
                <label for="budget-amount">{{ __('app.budget_amount') }}</label>
                <input type="text" inputmode="decimal" id="budget-amount" name="amount" value="{{ old('amount') }}">
                <p class="hint">{{ __('app.budget_replace_note') }}</p>
                @include('partials.error', ['field' => 'amount'])
            </div>
            <div class="actions">
                <button type="submit" class="btn" id="save-budget">{{ __('app.save') }}</button>
            </div>
        </form>
    </section>
@endsection
