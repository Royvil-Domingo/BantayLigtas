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

    <x-ui.page-header
        eyebrow="Operational overview"
        title="Dashboard"
        description="A single view of preparedness, response, evacuation, and relief operations. Operational summaries will appear here as modules are built."
    />

    <x-ui.alert variant="warning" title="Development preview" :announce="false" class="mb-6">
        <p class="mt-1">
            BantayLigtas is under development. This dashboard shows no incident, evacuation, inventory, or
            distribution data yet.
        </p>
    </x-ui.alert>

    <section aria-labelledby="readiness-title" class="mb-8">
        <h2 id="readiness-title" class="mb-3">System readiness</h2>

        <x-ui.table caption="Status of BantayLigtas foundation components">
            <x-slot:head>
                <tr>
                    <th scope="col" class="px-4 py-2 font-semibold">Component</th>
                    <th scope="col" class="px-4 py-2 font-semibold">Status</th>
                </tr>
            </x-slot:head>
            @foreach ($foundation as $row)
                <tr>
                    <th scope="row" class="px-4 py-3 font-medium text-ink">{{ $row['name'] }}</th>
                    <td class="px-4 py-3">
                        @if ($row['status'] === 'Available')
                            <x-ui.badge variant="success">Available</x-ui.badge>
                        @else
                            <x-ui.badge variant="neutral">Planned</x-ui.badge>
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-ui.table>
    </section>

    <section aria-labelledby="modules-title">
        <h2 id="modules-title" class="mb-1">Planned modules</h2>
        <p class="mb-3 text-sm text-ink-secondary">These modules are not yet available.</p>

        <ul role="list" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($modules as $module)
                <li>
                    <x-ui.card>
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="text-base">{{ $module['name'] }}</h3>
                            <x-ui.badge variant="neutral" size="sm" class="shrink-0">Planned</x-ui.badge>
                        </div>
                        <p class="mt-2 text-sm text-ink-secondary">{{ $module['purpose'] }}</p>
                    </x-ui.card>
                </li>
            @endforeach
        </ul>
    </section>
@endsection