<header class="sticky top-0 z-20 flex h-14 shrink-0 items-center gap-3 border-b border-line bg-surface px-4 sm:px-6 lg:px-8">
    {{-- Mobile drawer toggle --}}
    <button type="button" data-nav-toggle aria-controls="app-sidebar" aria-expanded="false"
            aria-label="Navigation menu"
            class="-ml-2 grid size-10 place-items-center rounded-md text-ink-secondary hover:bg-surface-muted lg:hidden">
        <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" class="size-5" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    {{-- Workspace / page context --}}
    <p class="min-w-0 flex-1 truncate text-sm">
        <span class="text-ink-muted">Operations</span>
        <span aria-hidden="true" class="mx-1 text-line-strong">/</span>
        <span class="font-medium text-ink">@yield('title', 'Overview')</span>
    </p>

    {{-- Notification placeholder: static, not focusable, not a working feature --}}
    <span title="Notifications are not available in this preview"
          class="grid size-9 shrink-0 cursor-default place-items-center rounded-md border border-dashed border-line-strong text-ink-muted">
        <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" class="size-5" fill="none"
             stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 9a6 6 0 1 1 12 0c0 5 2 6 2 6H4s2-1 2-6Z" />
            <path d="M10 19a2 2 0 0 0 4 0" />
        </svg>
        <span class="sr-only">Notifications (not available in this preview)</span>
    </span>

    {{-- Profile placeholder: no authentication yet, so no user data --}}
    <div class="flex shrink-0 items-center gap-2">
        <span aria-hidden="true"
              class="grid size-8 place-items-center rounded-md border border-dashed border-line-strong text-xs font-semibold text-ink-muted">?</span>
        <div class="hidden leading-tight sm:block">
            <p class="text-sm font-medium text-ink">Preview mode</p>
            <p class="text-xs text-ink-muted">Sign-in not yet available</p>
        </div>
    </div>
</header>