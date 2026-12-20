{{-- Confirmarea ștergerii (spec 3.5): „Sigur ștergeți tranzacția?” – Da / Nu --}}
@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', __('app.delete'))
@section('container_class', 'narrow')

@section('content')
    <div class="card">
        <h1 id="delete-question">{{ __('app.delete_transaction_question') }}</h1>
        <p>
            {{ Fmt::date($transaction->date) }} · {{ __('app.'.$transaction->type) }} ·
            {{ $transaction->category->displayName() }} · <strong>{{ Fmt::money($transaction->amount) }}</strong>
            @if ($transaction->description) <br><span class="muted">{{ $transaction->description }}</span> @endif
        </p>
        <div class="actions">
            {{-- Da: tranzacția dispare din listă și soldul se recalculează --}}
            <form method="POST" action="{{ route('transactions.destroy', $transaction->id) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" id="confirm-yes">{{ __('app.yes') }}</button>
            </form>
            {{-- Nu: lista rămâne neschimbată --}}
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary" id="confirm-no">{{ __('app.no') }}</a>
        </div>
    </div>
@endsection
