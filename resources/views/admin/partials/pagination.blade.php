@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Страницы списка">
        @if ($paginator->onFirstPage())
            <span>Назад</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">Назад</a>
        @endif
        <span>Страница {{ $paginator->currentPage() }} из {{ $paginator->lastPage() }}</span>
        @for ($page = max(1, $paginator->currentPage() - 2); $page <= min($paginator->lastPage(), $paginator->currentPage() + 2); $page++)
            @if ($page === $paginator->currentPage())
                <span class="page-number current" aria-current="page">{{ $page }}</span>
            @else
                <a class="page-number" href="{{ $paginator->url($page) }}" aria-label="Страница {{ $page }}">{{ $page }}</a>
            @endif
        @endfor
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Далее</a>
        @else
            <span>Далее</span>
        @endif
    </nav>
    <p class="page-summary">Записи {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} из {{ $paginator->total() }}</p>
@endif
