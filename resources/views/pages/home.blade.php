{{--
    A page template. Pages wrap themselves in a layout component and compose
    <x-sections.*> pieces. Register the route in routes/web.php:
        Route::view('/', 'pages.home')->name('home');
--}}
<x-layouts.app
    title="{{ config('app.name') }} — Laravel Blade Website Cloner"
    meta-description="A template for reverse-engineering any website into clean Laravel Blade, Tailwind CSS v4, and Alpine.js."
>
    <x-sections.hero />

    {{-- Features — demonstrates x-intersect scroll reveal --}}
    <section id="features" class="mx-auto max-w-7xl px-6 py-20 sm:py-28">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold tracking-tight text-ink sm:text-4xl">Built the way you build.</h2>
            <p class="mt-4 text-slate-600">Every cloned section is a Blade component, styled with Tailwind, made interactive with Alpine.</p>
        </div>

        <div class="mt-16 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['title' => 'Blade components', 'body' => 'Reusable, anonymous components in resources/views/components — no JSX, no build step.'],
                ['title' => 'Tailwind CSS v4', 'body' => 'CSS-first @theme design tokens extracted from the target site. No config file.'],
                ['title' => 'Alpine.js', 'body' => 'All interactivity — dropdowns, modals, tabs, accordions — with a few directives.'],
            ] as $index => $feature)
                <div
                    x-data="{ shown: false }"
                    x-intersect.once="shown = true"
                    :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                    style="transition-delay: {{ $index * 100 }}ms"
                    class="rounded-2xl border border-slate-100 bg-white p-8 shadow-sm transition-all duration-500 ease-out hover:border-brand"
                >
                    <h3 class="text-lg font-semibold text-ink">{{ $feature['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $feature['body'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- About --}}
    <section id="about" class="bg-slate-50">
        <div class="mx-auto max-w-3xl px-6 py-20 text-center sm:py-28">
            <h2 class="text-3xl font-bold tracking-tight text-ink sm:text-4xl">Replace this with the real clone.</h2>
            <p class="mt-4 text-slate-600">
                This home page is a starter that demonstrates the layout → sections → components composition and the
                Alpine.js conventions. Run <code class="rounded bg-white px-1.5 py-0.5 text-brand">/clone-website &lt;url&gt;</code>
                to generate the real pages and sections.
            </p>
        </div>
    </section>

    {{-- Contact --}}
    <section id="contact" class="mx-auto max-w-3xl px-6 py-20 text-center sm:py-28">
        <h2 class="text-3xl font-bold tracking-tight text-ink sm:text-4xl">Get started</h2>
        <p class="mt-4 text-slate-600">Open your AI agent and point it at a URL.</p>
        <div class="mt-8 flex justify-center">
            <x-ui.button href="https://laravel.com/docs">
                Read the Laravel docs
                <x-icons.arrow-right class="h-4 w-4" />
            </x-ui.button>
        </div>
    </section>
</x-layouts.app>
