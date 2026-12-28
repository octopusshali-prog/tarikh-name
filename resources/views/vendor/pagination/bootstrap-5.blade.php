@if ($paginator->hasPages())
    <nav class="pagination-wrapper" dir="ltr">
        <ul class="pagination">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="pagination-item disabled">
                    <span class="pagination-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M15 18l-6-6 6-6"/>
                        </svg>
                    </span>
                </li>
            @else
                <li class="pagination-item">
                    <a class="pagination-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M15 18l-6-6 6-6"/>
                        </svg>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="pagination-item disabled">
                        <span class="pagination-link">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="pagination-item active">
                                <span class="pagination-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="pagination-item">
                                <a class="pagination-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="pagination-item">
                    <a class="pagination-link" href="{{ $paginator->nextPageUrl() }}" rel="next">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 18l6-6-6-6"/>
                        </svg>
                    </a>
                </li>
            @else
                <li class="pagination-item disabled">
                    <span class="pagination-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 18l6-6-6-6"/>
                        </svg>
                    </span>
                </li>
            @endif
        </ul>
    </nav>

    <style>
        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        .pagination {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0;
            gap: 0.5rem;
            align-items: center;
        }

        .pagination-item {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pagination-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            color: #6b7280;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .pagination-link:hover:not(.disabled) {
            background: #f9fafb;
            border-color: #d1d5db;
            color: #374151;
            transform: translateY(-1px);
        }

        .pagination-item.active .pagination-link {
            background: #3b82f6;
            border-color: #3b82f6;
            color: #ffffff;
            font-weight: 600;
        }

        .pagination-item.disabled .pagination-link {
            opacity: 0.5;
            cursor: not-allowed;
            background: #f3f4f6;
        }

        .pagination-item.disabled .pagination-link:hover {
            transform: none;
            background: #f3f4f6;
        }

        .pagination-link svg {
            stroke: currentColor;
        }

        /* حالت ریسپانسیو */
        @media (max-width: 640px) {
            .pagination {
                gap: 0.25rem;
            }

            .pagination-link {
                width: 2.25rem;
                height: 2.25rem;
                font-size: 0.8125rem;
            }
        }

        /* حالت دارک مود */
        @media (prefers-color-scheme: dark) {
            .pagination-link {
                background: #1f2937;
                border-color: #374151;
                color: #d1d5db;
            }

            .pagination-link:hover:not(.disabled) {
                background: #374151;
                border-color: #4b5563;
                color: #ffffff;
            }

            .pagination-item.active .pagination-link {
                background: #3b82f6;
                border-color: #3b82f6;
                color: #ffffff;
            }

            .pagination-item.disabled .pagination-link {
                background: #111827;
                border-color: #1f2937;
            }
        }
    </style>
@endif
