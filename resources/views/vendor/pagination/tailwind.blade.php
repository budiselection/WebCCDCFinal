@if ($paginator->hasPages())
    <div class="flex justify-center space-x-2 mt-6">
        {{-- Tombol Previous --}}
        @if ($paginator->onFirstPage())
            <span class="px-3 py-1 bg-gray-200 text-gray-500 rounded">«</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded">«</a>
        @endif

        {{-- Nomor Halaman --}}
        @foreach ($elements as $element)
            {{-- Separator ("...") --}}
            @if (is_string($element))
                <span class="px-3 py-1 bg-gray-200 text-gray-500 rounded">{{ $element }}</span>
            @endif

            {{-- Link Halaman --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="px-3 py-1 bg-teal-600 text-white rounded">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Tombol Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded">»</a>
        @else
            <span class="px-3 py-1 bg-gray-200 text-gray-500 rounded">»</span>
        @endif
    </div>
@endif