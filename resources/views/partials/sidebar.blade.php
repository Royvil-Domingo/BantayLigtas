@php
    // Items with a 'route' are live links. Items without one are planned modules.
    // When a module ships, add its route name here and it becomes a real link.
    $navigation = [
        'Overview' => [
            ['label' => 'Dashboard', 'route' => 'dashboard'],
        ],
        'Response Management' => [
            ['label' => 'Incidents'],
            ['label' => 'Response Operations'],
            ['label' => 'Teams and Volunteers'],
        ],
        'Evacuation' => [
            ['label' => 'Evacuation Centers'],
            ['label' => 'Households'],
        ],
        'Relief Management' => [
            ['label' => 'Inventory'],
            ['label' => 'Distribution'],
        ],
        'Monitoring' => [
            ['label' => 'Reports'],
        ],
        'Administration' => [
            ['label' => 'Personnel'],
            ['label' => 'Activity Logs'],
            ['label' => 'Settings'],
        ],
    ];
@endphp

{{-- Backdrop: shown only while the mobile drawer is open --}}
<div data-nav-backdrop hidden aria-hidden="true"
     class="fixed inset-0 z-30 bg-navy-900/60 lg:hidden"></div>

<aside id="app-sidebar" data-nav-sidebar data-open="false" data-surface="dark" aria-label="Sidebar"
       class="fixed inset-y-0 left-0 z-40 flex h-dvh w-72 max-w-[85vw] -translate-x-full flex-col bg-navy-900 text-navy-100 transition-transform duration-200 ease-out data-[open=true]:translate-x-0 lg:w-64 lg:translate-x-0">

    {{-- Brand --}}
    <div class="flex h-14 shrink-0 items-center justify-between border-b border-navy-700 px-4">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-md">
            <span aria-hidden="true"
                  class="grid size-8 place-items-center rounded-md bg-ops text-xs font-bold tracking-wide text-white">BL</span>
            <span class="leading-tight">
                <span class="block text-sm font-semibold text-white">BantayLigtas</span>
                <span class="block text-xs text-navy-300">Disaster Operations</span>
            </span>
        </a>

        <button type="button" data-nav-close aria-label="Close navigation menu"
                class="grid size-9 place-items-center rounded-md text-navy-200 hover:bg-navy-800 hover:text-white lg:hidden">
            <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" class="size-5" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>
    </div>

    {{-- Navigation (scrolls independently on short viewports) --}}
    <nav aria-label="Main navigation" class="flex-1 space-y-6 overflow-y-auto overscroll-contain px-3 py-4">
        @foreach ($navigation as $group => $items)
            <div>
                <p id="nav-group-{{ $loop->index }}"
                   class="px-3 text-xs font-semibold uppercase tracking-wider text-navy-300">{{ $group }}</p>

                <ul role="list" aria-labelledby="nav-group-{{ $loop->index }}" class="mt-2 space-y-1">
                    @foreach ($items as $item)
                        <li>
                            @if (isset($item['route']) && Route::has($item['route']))
                                @php($active = request()->routeIs($item['route']))
                                <a href="{{ route($item['route']) }}"
                                   @if ($active) aria-current="page" @endif
                                   class="flex items-center rounded-md px-3 py-2 text-sm font-medium {{ $active ? 'bg-navy-800 text-white shadow-[inset_3px_0_0_var(--color-focus-on-dark)]' : 'text-navy-100 hover:bg-navy-800 hover:text-white' }}">
                                    {{ $item['label'] }}
                                </a>
                            @else
                                {{-- Planned module: not a link, not focusable --}}
                                <span class="flex cursor-default items-center justify-between gap-2 rounded-md px-3 py-2 text-sm text-navy-300">
                                    <span>{{ $item['label'] }}</span>
                                    <span class="shrink-0 rounded-sm border border-navy-600 px-1.5 py-0.5 text-[0.6875rem] font-medium uppercase tracking-wide text-navy-200">
                                        Planned<span class="sr-only"> (not yet available)</span>
                                    </span>
                                </span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    {{-- Development-preview indicator --}}
    <div class="shrink-0 border-t border-navy-700 p-4 text-xs">
        <p class="flex items-center gap-2 font-medium text-white">
            <span aria-hidden="true" class="size-2 rounded-full bg-alert"></span>
            Development preview
        </p>
        <p class="mt-1 text-navy-300">Modules marked &ldquo;Planned&rdquo; are not yet available.</p>
    </div>
</aside>