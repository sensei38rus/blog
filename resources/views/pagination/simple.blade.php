@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="Постраничная навигация">
        <div>
            @if ($paginator->onFirstPage())
                <span>← Назад</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev">← Назад</a>
            @endif
        </div>

        <div class="pages">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span>{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="current">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        <div>
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next">Вперёд →</a>
            @else
                <span>Вперёд →</span>
            @endif
        </div>
    </nav>
@endif
