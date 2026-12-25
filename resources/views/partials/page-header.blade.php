{{-- Usage: @include('partials.page-header', ['title' => '...', 'description' => '...', 'eyebrow' => '...']) --}}
<header class="mb-6 border-b border-line pb-5">
    @isset($eyebrow)
        <p class="text-xs font-semibold uppercase tracking-wider text-ops">{{ $eyebrow }}</p>
    @endisset

    <h1 class="mt-1">{{ $title ?? '' }}</h1>

    @isset($description)
        <p class="mt-1 max-w-3xl text-sm text-ink-secondary">{{ $description }}</p>
    @endisset
</header>