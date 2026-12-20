{{-- Alegerea lunii și a anului (bugete, rapoarte). $route = ruta formularului, $month = AAAA-LL. --}}
@php [$selY, $selM] = array_map('intval', explode('-', $month)); @endphp
<form method="GET" action="{{ route($route) }}" class="actions" id="month-picker">
    <div class="field">
        <label for="pick-month">{{ __('app.month') }}</label>
        <select id="pick-month" name="month">
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" @selected($m === $selM)>{{ \App\Support\Fmt::monthName($m) }}</option>
            @endfor
        </select>
    </div>
    <div class="field">
        <label for="pick-year">{{ __('app.year') }}</label>
        <select id="pick-year" name="year">
            @foreach ($years as $y)
                <option value="{{ $y }}" @selected($y === $selY)>{{ $y }}</option>
            @endforeach
            @unless (in_array($selY, $years, true))
                <option value="{{ $selY }}" selected>{{ $selY }}</option>
            @endunless
        </select>
    </div>
    <div class="field">
        <span class="label">&nbsp;</span>
        <button type="submit" class="btn btn-secondary" id="show-month">{{ __('app.show') }}</button>
    </div>
</form>
