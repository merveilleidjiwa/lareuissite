<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'La Réussite - Agronomic Smart')</title>
    {{-- Tailwind et Font Awesome en LOCAL (public/) : le site ne dépend plus d'un CDN externe --}}
    <script src="/tailwind.js"></script>
    <script>tailwind.config = { theme: { extend: { colors: { brand: { green: '#27ae60', light: '#f4fbf7', orange: '#F9A825', dark: '#333333' } } } } }</script>
    <link rel="stylesheet" href="/css/all.min.css">
    <link rel="stylesheet" href="/style.css">
    @stack('head')
</head>
<body class="min-h-screen flex flex-col font-sans bg-[#f4fbf7] text-[#333333] @yield('body_class')">

    @include('partials.header')

    @yield('content')

    @include('partials.footer')

    <script src="/js/notify.js"></script>
    <script>
    window.KKIAPAY_CONFIG = {
        publicKey: @json(config('services.kkiapay.public_key')),
        sandbox: @json((bool) config('services.kkiapay.sandbox'))
    };
</script>
<script src="/script.js?v={{ filemtime(public_path('script.js')) }}"></script>
    @stack('scripts')
    @hasSection('body_class')
        <script src="/js/page-loader.js"></script>
    @endif
<script src="/js/oeil-mdp.js"></script>
</body>
</html>
