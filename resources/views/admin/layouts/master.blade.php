<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Réussite — Admin — @yield('title')</title>
    <script src="/tailwind.js"></script>
    <script>tailwind.config = { theme: { extend: { colors: { brand: { green: '#27ae60', dark: '#1d3b2a', light: '#f4fbf7', orange: '#F9A825' } } } } }</script>
    <link rel="stylesheet" href="/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Grand+Hotel&display=swap">
    <style>.font-brand { font-family: 'Grand Hotel', cursive; }</style>
    @stack('head')
</head>
<body class="bg-brand-light min-h-screen">
    <div class="flex flex-col md:flex-row">
        @include('admin.layouts.sidebar')

        <main class="flex-1 min-w-0 p-6">
            <div class="hidden md:flex sticky top-0 z-20 bg-brand-light items-center justify-between gap-4 -mx-6 -mt-6 px-6 py-4 mb-4 border-b">
                <h1 class="text-2xl font-bold text-gray-800">@yield('title')</h1>
                <div class="flex items-center gap-2 text-xl text-gray-600">
                    <a href="{{ url('/') }}" class="w-10 h-10 flex items-center justify-center rounded-full bg-white shadow hover:text-brand-green" aria-label="Accueil du site" title="Accueil du site"><i class="fas fa-house"></i></a>
                    <a href="{{ route('admin.profil') }}" class="w-10 h-10 flex items-center justify-center rounded-full bg-white shadow hover:text-brand-green" aria-label="Mon profil" title="{{ \App\Support\Acces::nom('admin') }}"><i class="fas fa-circle-user"></i></a>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>- {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="/js/notify.js"></script>
    @stack('scripts')
<script src="/js/oeil-mdp.js"></script>
</body>
</html>
