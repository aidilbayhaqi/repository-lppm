@if ($paginator->hasPages())
    <nav class="pager pager--compact" aria-label="Halaman riwayat">
        <ul class="pager-pages">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="pager-step" aria-disabled="true">Sebelumnya</span>
                @else
                    <a class="pager-step" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
                @endif
            </li>
            <li><span class="pager-position">{{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span></li>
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
