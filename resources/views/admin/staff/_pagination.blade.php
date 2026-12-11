@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman staf" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:20px;padding-top:16px;border-top:1px solid var(--border-light);">
        <div style="font-size:12.5px;color:var(--muted);">
            Menampilkan <strong>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong> dari <strong>{{ $paginator->total() }}</strong> akun staf
        </div>

        <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
            @if ($paginator->onFirstPage())
                <span class="btn btn-outline btn-sm" aria-disabled="true" style="opacity:.5;cursor:not-allowed;">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn btn-outline btn-sm">Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="btn btn-outline btn-sm" aria-disabled="true" style="opacity:.6;cursor:default;">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="btn btn-primary btn-sm" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="btn btn-outline btn-sm">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn btn-outline btn-sm">Berikutnya</a>
            @else
                <span class="btn btn-outline btn-sm" aria-disabled="true" style="opacity:.5;cursor:not-allowed;">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
