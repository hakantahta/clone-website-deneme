{{--
    Icon components hold the target site's real inline SVGs.
    Callers style them by passing utility classes: <x-icons.arrow-right class="h-5 w-5 text-brand" />
--}}
<svg {{ $attributes->merge(['class' => 'h-5 w-5', 'fill' => 'none', 'stroke' => 'currentColor', 'viewBox' => '0 0 24 24']) }} aria-hidden="true">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
</svg>
