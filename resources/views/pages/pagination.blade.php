<nav aria-label="Page navigation" class="d-flex justify-content-end me-10">
    <ul class="pagination">
        <!-- Enlace a la primera página -->
        <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $paginator->url(1) }}" aria-label="First" onclick="loadPage('{{ $paginator->url(1) }}'); return false;">
                <i class="bi bi-chevron-double-left"></i>
            </a>
        </li>

        <!-- Enlace a la página anterior -->
        <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" aria-label="Previous" onclick="loadPage('{{ $paginator->previousPageUrl() }}'); return false;">
                <i class="bi bi-chevron-left"></i>
            </a>
        </li>

        <!-- Páginas numeradas -->
        @php
            $currentPage = $paginator->currentPage();
            $lastPage = $paginator->lastPage();
            $range = 2; // Cuántas páginas mostrar a cada lado de la página actual
        @endphp

        @for ($i = 1; $i <= $lastPage; $i++)
            @if ($i < $currentPage - $range || $i > $currentPage + $range)
                @if ($i == 1 || $i == $lastPage)
                    <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                        <a class="page-link" href="{{ $paginator->url($i) }}" onclick="loadPage('{{ $paginator->url($i) }}'); return false;">{{ $i }}</a>
                    </li>
                @elseif ($i == $currentPage - $range - 1 || $i == $currentPage + $range + 1)
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                @endif
            @else
                <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $paginator->url($i) }}" onclick="loadPage('{{ $paginator->url($i) }}'); return false;">{{ $i }}</a>
                </li>
            @endif
        @endfor

        <!-- Enlace a la página siguiente -->
        <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" aria-label="Next" onclick="loadPage('{{ $paginator->nextPageUrl() }}'); return false;">
                <i class="bi bi-chevron-right"></i>
            </a>
        </li>

        <!-- Enlace a la última página -->
        <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
            <a class="page-link" href="{{ $paginator->url($lastPage) }}" aria-label="Last" onclick="loadPage('{{ $paginator->url($lastPage) }}'); return false;">
                <i class="bi bi-chevron-double-right"></i>
            </a>
        </li>
    </ul>
</nav>
