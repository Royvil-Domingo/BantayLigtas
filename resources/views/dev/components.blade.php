@extends('layouts.app')

@section('title', 'Component gallery')

@section('content')
    <x-ui.alert variant="warning" title="Local development only" :announce="false" class="mb-6">
        This gallery is available only in the local environment and uses fake examples.
    </x-ui.alert>

    <x-ui.page-header
        eyebrow="UI previews"
        title="Component gallery"
        description="A local-only preview of the reusable interface components. All labels and rows are examples."
    >
        <x-slot:actions>
            <x-ui.button href="#gallery" variant="secondary" size="sm">Jump to examples</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <div id="gallery" class="space-y-8">
        <section aria-labelledby="badges-title">
            <h2 id="badges-title" class="mb-3">Badges</h2>
            <x-ui.card>
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-3">
                        @foreach (['neutral', 'success', 'warning', 'danger', 'info', 'ops'] as $variant)
                            <x-ui.badge :variant="$variant">{{ ucfirst($variant) }}</x-ui.badge>
                        @endforeach
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        @foreach (['neutral', 'success', 'warning', 'danger', 'info', 'ops'] as $variant)
                            <x-ui.badge :variant="$variant" size="sm">{{ ucfirst($variant) }}</x-ui.badge>
                        @endforeach
                    </div>
                </div>
            </x-ui.card>
        </section>

        <section aria-labelledby="cards-title">
            <h2 id="cards-title" class="mb-3">Cards</h2>
            <div class="grid gap-4 md:grid-cols-2">
                <x-ui.card>
                    <p class="font-medium text-ink">A card without named sections</p>
                    <p class="mt-1 text-sm text-ink-secondary">Fake card body content.</p>
                </x-ui.card>
                <x-ui.card>
                    <x-slot:header>
                        <p class="font-semibold text-ink">Fake card header</p>
                    </x-slot:header>
                    <p class="text-sm text-ink-secondary">Fake card body content.</p>
                    <x-slot:footer>
                        <p class="text-sm text-ink-muted">Fake card footer</p>
                    </x-slot:footer>
                </x-ui.card>
            </div>
        </section>

        <section aria-labelledby="alerts-title">
            <h2 id="alerts-title" class="mb-3">Alerts</h2>
            <div class="space-y-3">
                <x-ui.alert variant="success" title="Success">Fake success message.</x-ui.alert>
                <x-ui.alert variant="info" title="Information">Fake information message.</x-ui.alert>
                <x-ui.alert variant="warning" title="Warning">Fake warning message.</x-ui.alert>
                <x-ui.alert variant="danger" title="Error">Fake error message.</x-ui.alert>
                <x-ui.alert variant="info" title="No announcement" :announce="false">
                    This example has no role attribute.
                </x-ui.alert>
            </div>
        </section>

        <section aria-labelledby="buttons-title">
            <h2 id="buttons-title" class="mb-3">Buttons</h2>
            <x-ui.card>
                <div class="space-y-4">
                    @foreach (['primary', 'secondary', 'danger', 'ghost'] as $variant)
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="w-24 text-sm font-medium capitalize text-ink-secondary">{{ $variant }}</span>
                            @foreach (['md', 'sm'] as $size)
                                <x-ui.button :variant="$variant" :size="$size" href="#gallery">
                                    {{ ucfirst($size) }} link
                                </x-ui.button>
                                <x-ui.button :variant="$variant" :size="$size" disabled>
                                    {{ ucfirst($size) }} disabled
                                </x-ui.button>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        </section>

        <section aria-labelledby="table-title">
            <h2 id="table-title" class="mb-3">Table</h2>
            <x-ui.table caption="Fake component gallery sample rows">
                <x-slot:head>
                    <tr>
                        <th scope="col" class="px-4 py-2 font-semibold">Example</th>
                        <th scope="col" class="px-4 py-2 font-semibold">Label</th>
                    </tr>
                </x-slot:head>
                <tr>
                    <th scope="row" class="px-4 py-3 font-medium text-ink">Sample row 1</th>
                    <td class="px-4 py-3">Fake label A</td>
                </tr>
                <tr>
                    <th scope="row" class="px-4 py-3 font-medium text-ink">Sample row 2</th>
                    <td class="px-4 py-3">Fake label B</td>
                </tr>
            </x-ui.table>
        </section>

        <section aria-labelledby="empty-state-title">
            <h2 id="empty-state-title" class="mb-3">Empty states</h2>
            <div class="grid gap-4 md:grid-cols-2">
                <x-ui.empty-state title="No example items" description="This space contains no sample items." />
                <x-ui.empty-state title="No example items" description="A fake action can go here.">
                    <x-ui.button href="#gallery" variant="secondary" size="sm">Fake action</x-ui.button>
                </x-ui.empty-state>
            </div>
        </section>

        <section aria-labelledby="inputs-title">
            <h2 id="inputs-title" class="mb-3">Form inputs</h2>
            <x-ui.card>
                <div class="grid gap-5 md:grid-cols-2">
                    <x-form.input name="fake_name" label="Fake name" />
                    <x-form.input name="fake_hint" label="Example with hint" hint="Fake helper text." />
                    <x-form.input name="fake_required" label="Required example" required />
                    <x-form.input name="fake_error" label="Example with error" :error="'Fake validation message.'" />
                    <x-form.input name="fake_password" label="Fake password" type="password" value="not-rendered" />
                </div>
            </x-ui.card>
        </section>
    </div>
@endsection