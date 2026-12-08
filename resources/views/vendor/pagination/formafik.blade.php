@if ($paginator->hasPages())
    <nav class="ff-pagination" role="navigation" aria-label="Navigasi halaman">
        <div class="ff-pagination-info">
            Menampilkan <strong class="tabular">{{ $paginator->firstItem() }}</strong>&ndash;<strong class="tabular">{{ $paginator->lastItem() }}</strong>
            dari <strong class="tabular">{{ $paginator->total() }}</strong> data
        </div>

        <ul class="ff-pagination-list">
            @if ($paginator->onFirstPage())
                <li class="ff-page-item is-disabled" aria-disabled="true">
                    <span class="ff-page-link">&lsaquo; Sebelumnya</span>
                </li>
            @else
                <li class="ff-page-item">
                    <a class="ff-page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo; Sebelumnya</a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="ff-page-item is-disabled" aria-disabled="true">
                        <span class="ff-page-link">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="ff-page-item is-active" aria-current="page">
                                <span class="ff-page-link tabular">{{ $page }}</span>
                            </li>
                        @else
                            <li class="ff-page-item">
                                <a class="ff-page-link tabular" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li class="ff-page-item">
                    <a class="ff-page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya &rsaquo;</a>
                </li>
            @else
                <li class="ff-page-item is-disabled" aria-disabled="true">
                    <span class="ff-page-link">Berikutnya &rsaquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
