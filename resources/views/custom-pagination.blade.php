{{-- resources/views/custom-pagination.blade.php --}}
@if ($paginator->hasPages())
    <div class="pagination-container">
        {{-- Pagination Info --}}
        <div class="pagination-info">
            @if ($paginator->firstItem())
                Showing <span class="highlight">{{ $paginator->firstItem() }}</span>
                to <span class="highlight">{{ $paginator->lastItem() }}</span>
                of <span class="highlight">{{ $paginator->total() }}</span> results
            @else
                <span class="highlight">{{ $paginator->total() }}</span> results
            @endif
        </div>

        {{-- Main Pagination --}}
        <nav aria-label="{{ __('Pagination Navigation') }}" role="navigation">
            <ul class="pagination">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                        <span class="page-link" aria-hidden="true">
                            <span class="sr-only">{{ __('pagination.previous') }}</span>
                            Previous
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"
                            aria-label="{{ __('pagination.previous') }}">
                            <span class="sr-only">{{ __('pagination.previous') }}</span>
                            Previous
                        </a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <li class="page-item disabled" aria-disabled="true"><span
                                class="page-link">{{ $element }}</span></li>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next"
                            aria-label="{{ __('pagination.next') }}">
                            <span class="sr-only">{{ __('pagination.next') }}</span>
                            Next
                        </a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                        <span class="page-link" aria-hidden="true">
                            <span class="sr-only">{{ __('pagination.next') }}</span>
                            Next
                        </span>
                    </li>
                @endif
            </ul>
        </nav>

        {{-- Advanced Features for Large Datasets --}}
        @if ($paginator->lastPage() > 10)
            <div class="advanced-pagination">
                {{-- Jump to Page --}}
                <div class="jump-to-page">
                    <label for="jumpToPage-{{ $paginator->getPageName() }}">Jump to page:</label>
                    <input type="number" id="jumpToPage-{{ $paginator->getPageName() }}" class="form-control"
                        min="1" max="{{ $paginator->lastPage() }}" value="{{ $paginator->currentPage() }}"
                        style="width: 80px; display: inline-block;">
                    <button type="button" class="btn btn-outline-primary btn-sm"
                        onclick="jumpToPage{{ $paginator->getPageName() }}(document.getElementById('jumpToPage-{{ $paginator->getPageName() }}').value)">
                        <i class="fas fa-arrow-right me-1"></i>Go
                    </button>
                    <small class="text-muted ms-2">of {{ $paginator->lastPage() }} pages</small>
                </div>
            </div>
        @endif

        {{-- Page Size Selector --}}
        <div class="page-size-selector">
            <label for="pageSize-{{ $paginator->getPageName() }}">Show:</label>
            <select id="pageSize-{{ $paginator->getPageName() }}" class="form-select"
                onchange="changePageSize{{ $paginator->getPageName() }}(this.value)"
                style="width: auto; display: inline-block;">
                @foreach ([12, 24, 48, 96] as $size)
                    <option value="{{ $size }}" {{ request('per_page', 12) == $size ? 'selected' : '' }}>
                        {{ $size }}
                    </option>
                @endforeach
            </select>
            <label>items per page</label>
        </div>

        {{-- Quick Navigation for First/Last --}}
        @if ($paginator->currentPage() > 3)
            <div class="quick-nav mt-3">
                <a href="{{ $paginator->url(1) }}" class="btn btn-outline-secondary btn-sm me-2">
                    <i class="fas fa-angle-double-left me-1"></i>First Page
                </a>
            </div>
        @endif

        @if ($paginator->currentPage() < $paginator->lastPage() - 2)
            <div class="quick-nav mt-3">
                <a href="{{ $paginator->url($paginator->lastPage()) }}" class="btn btn-outline-secondary btn-sm">
                    Last Page<i class="fas fa-angle-double-right ms-1"></i>
                </a>
            </div>
        @endif
    </div>

    {{-- JavaScript for Enhanced Functionality --}}
    <script>
        // Dynamic function names to avoid conflicts with multiple paginators
        window['jumpToPage{{ $paginator->getPageName() }}'] = function(page) {
            if (page < 1 || page > {{ $paginator->lastPage() }}) {
                alert('Please enter a valid page number between 1 and {{ $paginator->lastPage() }}');
                return;
            }

            const currentUrl = new URL(window.location);
            currentUrl.searchParams.set('{{ $paginator->getPageName() }}', page);

            // Add loading animation
            showPaginationLoading();

            window.location.href = currentUrl.toString();
        };

        window['changePageSize{{ $paginator->getPageName() }}'] = function(perPage) {
            const currentUrl = new URL(window.location);
            currentUrl.searchParams.set('per_page', perPage);
            currentUrl.searchParams.delete('{{ $paginator->getPageName() }}'); // Reset to first page

            // Add loading animation
            showPaginationLoading();

            window.location.href = currentUrl.toString();
        };

        function showPaginationLoading() {
            const container = document.querySelector('.pagination-container');
            if (container) {
                container.style.opacity = '0.6';
                container.style.pointerEvents = 'none';

                // Add loading indicator
                const loadingDiv = document.createElement('div');
                loadingDiv.className = 'pagination-loading';
                loadingDiv.innerHTML = 'Loading...';
                loadingDiv.style.position = 'absolute';
                loadingDiv.style.top = '50%';
                loadingDiv.style.left = '50%';
                loadingDiv.style.transform = 'translate(-50%, -50%)';
                loadingDiv.style.background = 'rgba(255, 255, 255, 0.9)';
                loadingDiv.style.padding = '10px 20px';
                loadingDiv.style.borderRadius = '8px';
                loadingDiv.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.15)';

                container.style.position = 'relative';
                container.appendChild(loadingDiv);
            }
        }

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.target.tagName.toLowerCase() !== 'input' && e.target.tagName.toLowerCase() !== 'textarea') {
                // Ctrl + Left Arrow: Previous page
                if (e.key === 'ArrowLeft' && e.ctrlKey) {
                    e.preventDefault();
                    const prevLink = document.querySelector(
                        '.pagination .page-link[rel="prev"]:not([aria-disabled="true"])');
                    if (prevLink) {
                        showPaginationLoading();
                        prevLink.click();
                    }
                }
                // Ctrl + Right Arrow: Next page
                else if (e.key === 'ArrowRight' && e.ctrlKey) {
                    e.preventDefault();
                    const nextLink = document.querySelector(
                        '.pagination .page-link[rel="next"]:not([aria-disabled="true"])');
                    if (nextLink) {
                        showPaginationLoading();
                        nextLink.click();
                    }
                }
                // Ctrl + Home: First page
                else if (e.key === 'Home' && e.ctrlKey) {
                    e.preventDefault();
                    const firstLink = document.querySelector('.quick-nav .btn[href*="page=1"]');
                    if (firstLink) {
                        showPaginationLoading();
                        firstLink.click();
                    }
                }
                // Ctrl + End: Last page
                else if (e.key === 'End' && e.ctrlKey) {
                    e.preventDefault();
                    const lastLink = document.querySelector(
                        '.quick-nav .btn[href*="page={{ $paginator->lastPage() }}"]');
                    if (lastLink) {
                        showPaginationLoading();
                        lastLink.click();
                    }
                }
            }
        });

        // Enter key support for jump to page input
        document.getElementById('jumpToPage-{{ $paginator->getPageName() }}')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                jumpToPage{{ $paginator->getPageName() }}(this.value);
            }
        });

        // Add smooth scroll to top when pagination is used
        document.querySelectorAll('.pagination .page-link').forEach(link => {
            link.addEventListener('click', function() {
                // Smooth scroll to top of the page
                setTimeout(() => {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                }, 100);
            });
        });

        // Remember scroll position
        window.addEventListener('beforeunload', function() {
            sessionStorage.setItem('scrollPosition', window.pageYOffset);
        });

        // Restore scroll position if coming back to same page
        window.addEventListener('load', function() {
            const scrollPosition = sessionStorage.getItem('scrollPosition');
            if (scrollPosition && window.location.search.includes('page=')) {
                window.scrollTo(0, parseInt(scrollPosition));
                sessionStorage.removeItem('scrollPosition');
            }
        });
    </script>
@endif
