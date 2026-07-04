{{--
    Sticky navigation header.
    Demonstrates the canonical Alpine.js patterns for this project:
    - x-data for local state (scrolled + mobile menu)
    - x-init with a scroll listener → :class binding
    - x-show + long-form x-transition + x-cloak for the mobile drawer
--}}
<header
    x-data="{ scrolled: false, mobileOpen: false }"
    x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 24)"
    :class="scrolled ? 'bg-white/90 backdrop-blur-md shadow-sm' : 'bg-transparent'"
    class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
>
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
        <a href="{{ route('home') }}" class="text-lg font-semibold tracking-tight text-ink">
            {{ config('app.name') }}
        </a>

        {{-- Desktop links --}}
        <div class="hidden items-center gap-8 md:flex">
            <a href="#features" class="text-sm text-slate-600 transition-colors hover:text-brand">Features</a>
            <a href="#about" class="text-sm text-slate-600 transition-colors hover:text-brand">About</a>
            <a href="#contact" class="text-sm text-slate-600 transition-colors hover:text-brand">Contact</a>
            <x-ui.button href="#contact">Get started</x-ui.button>
        </div>

        {{-- Mobile toggle --}}
        <button
            type="button"
            @click="mobileOpen = ! mobileOpen"
            class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-ink md:hidden"
            aria-label="Toggle navigation"
        >
            <svg x-show="! mobileOpen" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg x-show="mobileOpen" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </nav>

    {{-- Mobile drawer --}}
    <div
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-t border-slate-100 bg-white md:hidden"
    >
        <div class="space-y-1 px-6 py-4">
            <a href="#features" @click="mobileOpen = false" class="block py-2 text-slate-700 hover:text-brand">Features</a>
            <a href="#about" @click="mobileOpen = false" class="block py-2 text-slate-700 hover:text-brand">About</a>
            <a href="#contact" @click="mobileOpen = false" class="block py-2 text-slate-700 hover:text-brand">Contact</a>
        </div>
    </div>
</header>
