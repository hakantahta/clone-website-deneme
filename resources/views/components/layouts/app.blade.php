@props([
    'title' => config('app.name'),
    'metaDescription' => null,
    'metaKeywords' => null,
    'ogImage' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title }}</title>

        @if ($metaDescription)
            <meta name="description" content="{{ $metaDescription }}">
        @endif
        @if ($metaKeywords)
            <meta name="keywords" content="{{ $metaKeywords }}">
        @endif

        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

        {{-- Open Graph / Twitter --}}
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:title" content="{{ $title }}">
        @if ($metaDescription)
            <meta property="og:description" content="{{ $metaDescription }}">
        @endif
        @if ($ogImage)
            <meta property="og:image" content="{{ asset($ogImage) }}">
            <meta name="twitter:card" content="summary_large_image">
            <meta name="twitter:image" content="{{ asset($ogImage) }}">
        @endif

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen flex flex-col bg-white text-ink antialiased">
        <x-sections.header />

        <main class="flex-1">
            {{ $slot }}
        </main>

        <x-sections.footer />
    </body>
</html>
