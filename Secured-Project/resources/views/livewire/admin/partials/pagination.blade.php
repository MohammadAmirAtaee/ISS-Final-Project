@if ($paginator->hasPages())
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; padding:16px 4px; flex-wrap:wrap;">
        <span style="color:var(--muted); font-size:13px;">
            نمایش {{ $paginator->firstItem() ?? 0 }} تا {{ $paginator->lastItem() ?? 0 }} از {{ $paginator->total() }}
        </span>

        <nav role="navigation" aria-label="صفحه‌بندی" style="display:flex; align-items:center; gap:8px;">
            <button
                type="button"
                wire:click="previousPage('{{ $paginator->getPageName() }}')"
                wire:loading.attr="disabled"
                @disabled($paginator->onFirstPage())
                style="padding:8px 14px; border:1px solid var(--line-strong); border-radius:8px; background:#fff; color:var(--text);"
            >
                قبلی
            </button>

            <span style="color:var(--muted); font-size:13px;">
                صفحه {{ $paginator->currentPage() }} از {{ $paginator->lastPage() }}
            </span>

            <button
                type="button"
                wire:click="nextPage('{{ $paginator->getPageName() }}')"
                wire:loading.attr="disabled"
                @disabled($paginator->onLastPage())
                style="padding:8px 14px; border:1px solid var(--line-strong); border-radius:8px; background:#fff; color:var(--text);"
            >
                بعدی
            </button>
        </nav>
    </div>
@endif
