<footer class="border-t border-slate-100 bg-slate-50">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-6 py-10 sm:flex-row">
        <p class="text-sm text-slate-500">
            &copy; {{ now()->year }} {{ config('app.name') }}. All rights reserved.
        </p>
        <nav class="flex items-center gap-6">
            <a href="#features" class="text-sm text-slate-500 transition-colors hover:text-brand">Features</a>
            <a href="#about" class="text-sm text-slate-500 transition-colors hover:text-brand">About</a>
            <a href="#contact" class="text-sm text-slate-500 transition-colors hover:text-brand">Contact</a>
        </nav>
    </div>
</footer>
