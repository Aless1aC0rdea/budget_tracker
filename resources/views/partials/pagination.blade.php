{{-- Paginarea listei de tranzacții (spec 3.5: 20 de rânduri pe pagină). --}}
@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Paginare">
        <span>
            @if ($paginator->onFirstPage())
                <span class="btn btn-secondary btn-small" aria-disabled="true" style="opacity:.5">{{ __('app.previous') }}</span>
            @else
                <a class="btn btn-secondary btn-small" id="page-prev" href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ __('app.previous') }}</a>
            @endif
        </span>
        <span class="muted" id="page-info">{{ __('app.page_of', ['current' => $paginator->currentPage(), 'last' => $paginator->lastPage()]) }}</span>
        <span>
            @if ($paginator->hasMorePages())
                <a class="btn btn-secondary btn-small" id="page-next" href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('app.next') }}</a>
            @else
                <span class="btn btn-secondary btn-small" aria-disabled="true" style="opacity:.5">{{ __('app.next') }}</span>
            @endif
        </span>
    </nav>
@endif
