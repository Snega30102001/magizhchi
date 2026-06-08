{{--Full page Edited by Uma --}}
<div>
    @if ($paginator->hasPages())
        <nav>
            <ul class="pagination">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true"><span class="page-link">&lsaquo;</span></li>
                @else
                    <li class="page-item">
                        <button class="page-link" wire:click="previousPage" wire:loading.attr="disabled" rel="prev">&lsaquo;</button>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @php
                    $start = 1;
                    $end = $paginator->lastPage();
                    $current = $paginator->currentPage();
                @endphp

                {{-- Always show first 2 --}}
                @for ($i = 1; $i <= min(2, $end); $i++)
                    <li class="page-item {{ $current == $i ? 'active' : '' }}">
                        <button class="page-link" wire:click="gotoPage({{ $i }})">{{ $i }}</button>
                    </li>
                @endfor

                {{-- Show dots if needed --}}
                @if ($current > 4)
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                @endif

                {{-- Show current -1, current, current +1 --}}
                @for ($i = max(3, $current - 1); $i <= min($end - 2, $current + 1); $i++)
                    @if ($i > 2 && $i < $end - 1)
                        <li class="page-item {{ $current == $i ? 'active' : '' }}">
                            <button class="page-link" wire:click="gotoPage({{ $i }})">{{ $i }}</button>
                        </li>
                    @endif
                @endfor

                {{-- Show dots before last 2 if needed --}}
                @if ($current < $end - 3)
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                @endif

                {{-- Always show last 2 --}}
                @for ($i = max($end - 1, 3); $i <= $end; $i++)
                    @if ($i > 2)
                        <li class="page-item {{ $current == $i ? 'active' : '' }}">
                            <button class="page-link" wire:click="gotoPage({{ $i }})">{{ $i }}</button>
                        </li>
                    @endif
                @endfor

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <button class="page-link" wire:click="nextPage" wire:loading.attr="disabled" rel="next">&rsaquo;</button>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true"><span class="page-link">&rsaquo;</span></li>
                @endif
            </ul>
        </nav>
    @endif
</div>