@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
        <div class="flex-1 flex justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg border border-white/10 bg-slate-900 text-gray-500 cursor-not-allowed">
                    {!! __('pagination.previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg border border-white/10 bg-slate-900 text-gray-200 hover:bg-white/5">
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="ms-3 inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg border border-white/10 bg-slate-900 text-gray-200 hover:bg-white/5">
                    {!! __('pagination.next') !!}
                </a>
            @else
                <span class="ms-3 inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg border border-white/10 bg-slate-900 text-gray-500 cursor-not-allowed">
                    {!! __('pagination.next') !!}
                </span>
            @endif
        </div>

        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-gray-300">
                    {!! __('Showing') !!}
                    <span class="font-medium text-gray-100">{{ $paginator->firstItem() }}</span>
                    {!! __('to') !!}
                    <span class="font-medium text-gray-100">{{ $paginator->lastItem() }}</span>
                    {!! __('of') !!}
                    <span class="font-medium text-gray-100">{{ $paginator->total() }}</span>
                    {!! __('results') !!}
                </p>
            </div>

            <div>
                <span class="inline-flex items-center gap-1">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="@lang('pagination.previous')" class="inline-flex items-center px-3 py-2 rounded-lg border border-white/10 bg-slate-900 text-gray-500 cursor-not-allowed">
                            <span aria-hidden="true">&lsaquo;</span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')" class="inline-flex items-center px-3 py-2 rounded-lg border border-white/10 bg-slate-900 text-gray-200 hover:bg-white/5">
                            <span aria-hidden="true">&lsaquo;</span>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span aria-disabled="true" class="inline-flex items-center px-3 py-2 rounded-lg border border-white/10 bg-slate-900 text-gray-500">{{ $element }}</span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page" class="inline-flex items-center px-3 py-2 rounded-lg border border-yellow-400 bg-yellow-400 text-black font-semibold">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-white/10 bg-slate-900 text-gray-200 hover:bg-white/5" aria-label="@lang('Go to page :page', ['page' => $page])">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')" class="inline-flex items-center px-3 py-2 rounded-lg border border-white/10 bg-slate-900 text-gray-200 hover:bg-white/5">
                            <span aria-hidden="true">&rsaquo;</span>
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="@lang('pagination.next')" class="inline-flex items-center px-3 py-2 rounded-lg border border-white/10 bg-slate-900 text-gray-500 cursor-not-allowed">
                            <span aria-hidden="true">&rsaquo;</span>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
