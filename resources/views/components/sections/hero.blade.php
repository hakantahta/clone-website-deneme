@props([
    'heading' => 'Reverse-engineer any website into clean Laravel Blade.',
    'subheading' => 'Point the /clone-website skill at a URL and rebuild it pixel-perfect with Blade, Tailwind CSS v4, and Alpine.js.',
])

<section class="relative overflow-hidden pt-32 pb-20 sm:pt-40 sm:pb-28">
    <div class="pointer-events-none absolute -top-24 left-1/2 h-[420px] w-[420px] -translate-x-1/2 rounded-full bg-brand/10 blur-[120px]"></div>

    <div class="relative mx-auto max-w-4xl px-6 text-center">
        <span class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-medium tracking-wide text-slate-600">
            Laravel · Blade · Tailwind v4 · Alpine.js
        </span>

        <h1 class="mt-6 text-4xl font-bold tracking-tight text-ink sm:text-5xl md:text-6xl">
            {{ $heading }}
        </h1>

        <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-slate-600">
            {{ $subheading }}
        </p>

        <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
            <x-ui.button href="#features" class="w-full sm:w-auto">
                Explore features
                <x-icons.arrow-right class="h-4 w-4" />
            </x-ui.button>
            <x-ui.button href="#about" variant="secondary" class="w-full sm:w-auto">
                Learn more
            </x-ui.button>
        </div>
    </div>
</section>
