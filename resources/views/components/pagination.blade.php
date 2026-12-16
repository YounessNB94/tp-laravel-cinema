@props(['paginator'])

@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="pagination-disabled">Précédent</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">
                Précédent
            </a>
        @endif

        <span>
            Page {{ $paginator->currentPage() }}
            sur {{ $paginator->lastPage() }}
        </span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">
                Suivant
            </a>
        @else
            <span class="pagination-disabled">Suivant</span>
        @endif
    </nav>
@endif
