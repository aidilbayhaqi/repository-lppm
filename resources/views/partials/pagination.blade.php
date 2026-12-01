@if ($paginator->hasPages())
    <nav class="pager" role="navigation" aria-label="Navigasi halaman">
        <p class="pager-summary">
            @if ($paginator->firstItem())
                Menampilkan <strong>{{ number_format($paginator->firstItem(), 0, ',', '.') }}&ndash;{{ number_format($paginator->lastItem(), 0, ',', '.') }}</strong> dari <strong>{{ number_format($paginator->total(), 0, ',', '.') }}</strong>
            @else
                {{ number_format($paginator->count(), 0, ',', '.') }} data
            @endif
        </p>
        <ul class="pager-pages">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="pager-step" aria-disabled="true">Sebelumnya</span>
                @else
                    <a class="pager-step" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
                @endif
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="pager-gap" aria-hidden="true">&hellip;</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span class="pager-page is-current" aria-current="page">{{ $page }}</span>
                            @else
                                <a class="pager-page" href="{{ $url }}" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a class="pager-step" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
                @else
                    <span class="pager-step" aria-disabled="true">Berikutnya</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
