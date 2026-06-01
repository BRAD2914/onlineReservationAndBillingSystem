@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation">
        <ul class="pagination" style="display: flex; gap: 0.5rem; align-items: center; justify-content: center; margin: 0; padding: 0;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" style="list-style: none;">
                    <span class="page-link" style="padding: 0.5rem 0.75rem; font-size: 1.25rem; font-weight: 700; border: 2px solid #e2e8f0; border-radius: 0.5rem; color: #64748b; background: white; min-width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;">‹</span>
                </li>
            @else
                <li class="page-item" style="list-style: none;">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" style="padding: 0.5rem 0.75rem; font-size: 1.25rem; font-weight: 700; border: 2px solid #e2e8f0; border-radius: 0.5rem; color: #64748b; background: white; text-decoration: none; min-width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center; transition: all 0.3s;">‹</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true" style="list-style: none;">
                        <span class="page-link" style="padding: 0.5rem 0.75rem; font-size: 0.875rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; color: #64748b; background: white; min-width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page" style="list-style: none;">
                                <span class="page-link" style="padding: 0.5rem 0.75rem; font-size: 0.875rem; border: 2px solid #2d7a4f; border-radius: 0.5rem; color: white; background: linear-gradient(135deg, #2d7a4f 0%, #1e5a37 100%); font-weight: 600; min-width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item" style="list-style: none;">
                                <a class="page-link" href="{{ $url }}" style="padding: 0.5rem 0.75rem; font-size: 0.875rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; color: #64748b; background: white; text-decoration: none; min-width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center; transition: all 0.3s;">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item" style="list-style: none;">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" style="padding: 0.5rem 0.75rem; font-size: 1.25rem; font-weight: 700; border: 2px solid #e2e8f0; border-radius: 0.5rem; color: #64748b; background: white; text-decoration: none; min-width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center; transition: all 0.3s;">›</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" style="list-style: none;">
                    <span class="page-link" style="padding: 0.5rem 0.75rem; font-size: 1.25rem; font-weight: 700; border: 2px solid #e2e8f0; border-radius: 0.5rem; color: #64748b; background: white; min-width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;">›</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
