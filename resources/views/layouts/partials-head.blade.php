{{-- Shared <head> contents + window.RT bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Restaurante — Cardápio & Delivery</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors restaurant/react src/data + stores).
    window.RT = {
        categories: @json(\App\Support\RtData::categories()),
        menu: @json(\App\Support\RtData::menu()),
        orders: @json(\App\Support\RtData::orders()),
        statusMeta: @json(\App\Support\RtData::statusMeta()),
        user: @json(session('user')),
    };
</script>
@stack('head')
