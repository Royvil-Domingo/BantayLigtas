@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $foundation = [
            ['name' => 'Application shell and navigation', 'status' => 'Available'],
            ['name' => 'Design system', 'status' => 'Available'],
            ['name' => 'Operational modules', 'status' => 'Planned'],
            ['name' => 'Authentication and access control', 'status' => 'Planned'],
        ];

        $modules = [
            ['name' => 'Incidents', 'purpose' => 'Log and track reported hazards and emergencies.'],
            ['name' => 'Response Operations', 'purpose' => 'Coordinate response activities for active incidents.'],
            ['name' => 'Teams and Volunteers', 'purpose' => 'Organize responders and volunteer groups.'],
            ['name' => 'Evacuation Centers', 'purpose' => 'Manage evacuation center capacity and status.'],
            ['name' => 'Households', 'purpose' => 'Register affected households for evacuation and relief.'],
            ['name' => 'Inventory', 'purpose' => 'Track relief goods and supplies.'],
            ['name' => 'Distribution', 'purpose' => 'Record relief distribution to households.'],
            ['name' => 'Reports', 'purpose' => 'Summarize operations for monitoring and review.'],
        ];
    @endphp

    @include('partials.page-header', [
        'eyebrow' => 'Operational overview',
        'title' => 'Dashboard',
        'description' => 'A single view of preparedness, response, evacuation, and relief operations. Operational summaries will appear here as modules are built.',
    ])

    <section aria-labelledby="preview-notice-title"
             class="mb-6 rounded-md border border-warning-border bg-warning-subtle px-4 py-3 text-sm text-warning-text">
        <h2 id="preview-notice-title" class="text-sm font-semibold text-warning-text">Development preview</h2>
        <p class="mt-1">
            BantayLigtas is under development. This dashboard shows no incident, evacuation, inventory, or
            distribution data yet.
        </p>
    </section>

    <section aria-labelledby="readiness-title" class="mb-8">
        <h2 id="readiness-title" class="mb-3">System readiness</h2>

        <div class="overflow-x-auto rounded-md border border-line bg-surface">
            <table class="w-full text-left text-sm">
                <caption class="sr-only">Status of BantayLigtas foundation components</caption>
                <thead class="border-b border-line bg-surface-muted text-xs uppercase tracking-wide text-ink-secondary">
                    <tr>
                        <th scope="col" class="px-4 py-2 font-semibold">Component</th>
                        <th scope="col" class="px-4 py-2 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($foundation as $row)
                        <tr>
                            <th scope="row" class="px-4 py-3 font-medium text-ink">{{ $row['name'] }}</th>
                            <td class="px-4 py-3">
                                @if ($row['status'] === 'Available')
                                    <span class="inline-flex rounded-sm border border-success-border bg-success-subtle px-2 py-0.5 text-xs font-medium text-success-text">Available</span>
                                @else
                                    <span class="inline-flex rounded-sm border border-line-strong bg-surface-muted px-2 py-0.5 text-xs font-medium text-ink-secondary">Planned</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section aria-labelledby="modules-title">
        <h2 id="modules-title" class="mb-1">Planned modules</h2>
        <p class="mb-3 text-sm text-ink-secondary">These modules are not yet available.</p>

        <ul role="list" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($modules as $module)
                <li class="rounded-md border border-line bg-surface p-4">
                    <div class="flex items-start justify-between gap-2">
                        <h3 class="text-base">{{ $module['name'] }}</h3>
                        <span class="shrink-0 rounded-sm border border-line-strong bg-surface-muted px-1.5 py-0.5 text-[0.6875rem] font-medium uppercase tracking-wide text-ink-secondary">Planned</span>
                    </div>
                    <p class="mt-2 text-sm text-ink-secondary">{{ $module['purpose'] }}</p>
                </li>
            @endforeach
        </ul>
    </section>
@endsection