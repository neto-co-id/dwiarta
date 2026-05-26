<!DOCTYPE html>
<html lang="id" class="bg-ink">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $settings->get('brand_name', 'Dwiarta')) — {{ $settings->get('brand_tagline', 'Studio Editor') }}</title>

    <meta name="description" content="@yield('meta_description', $settings->get('meta_description'))">
    <meta name="keywords" content="{{ $settings->get('meta_keywords') }}">

    @php
        $favicon = $settings->get('brand_icon');
    @endphp
    @if($favicon)
        <link rel="icon" type="image/png" href="{{ \Illuminate\Support\Facades\Storage::url($favicon) }}">
    @else
        <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='22' fill='%230a0a0a'/%3E%3Ctext x='50' y='66' font-family='Georgia,serif' font-size='56' fill='%23c9a063' text-anchor='middle' font-style='italic'%3Ed%3C/text%3E%3C/svg%3E">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="min-h-screen antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-bone focus:text-ink focus:px-4 focus:py-2 focus:rounded">Lompat ke konten</a>

    @include('partials.header')

    <main id="main" class="relative">
        @yield('content')
    </main>

    @include('partials.footer')

    <a
        href="{{ 'https://wa.me/' . preg_replace('/\D+/', '', (string) $settings->get('contact_wa', '')) }}"
        target="_blank" rel="noopener"
        class="fixed bottom-6 right-6 z-40 flex items-center gap-2 rounded-full bg-gold text-ink px-5 py-3 text-sm font-medium shadow-2xl shadow-black/60 hover:bg-bone hover:scale-105 transition"
        aria-label="Chat di WhatsApp"
    >
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M.057 24l1.687-6.163A11.867 11.867 0 010 11.86C0 5.323 5.351 0 11.892 0c3.18 0 6.167 1.236 8.413 3.484a11.78 11.78 0 013.49 8.394c-.003 6.537-5.354 11.86-11.892 11.86a11.93 11.93 0 01-5.687-1.443L.057 24zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.149-.173.198-.297.297-.495.099-.198.05-.371-.025-.52-.075-.149-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.71.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
        </svg>
        <span class="hidden sm:inline">Chat WhatsApp</span>
    </a>

    @stack('scripts')
</body>
</html>
