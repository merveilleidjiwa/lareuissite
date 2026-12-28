<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Réussite — Admin — @yield('title')</title>
    <script src="/tailwind.js"></script>
    <script>tailwind.config = { theme: { extend: { colors: { brand: { green: '#27ae60', dark: '#1d3b2a', light: '#f4fbf7', orange: '#F9A825' } } } } }</script>
    <link rel="stylesheet" href="/css/all.min.css">
    @stack('head')
</head>
<body class="bg-brand-light min-h-screen">
    <div class="flex flex-col md:flex-row">
        @include('admin.layouts.sidebar')

        <main class="flex-1 min-w-0 p-6">
            <div class="flex items-center justify-between flex-wrap gap-4 mb-6">
                <h1 class="text-2xl font-bold text-gray-800">@yield('title')</h1>
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.profil') }}" class="text-sm font-bold text-gray-600 hover:text-brand-green"><i class="fas fa-user-circle"></i> {{ \App\Support\Acces::nom('admin') }}</a>
                    <a href="{{ url('/') }}" class="text-sm font-bold text-brand-orange hover:underline">
                        <i class="fas fa-arrow-left"></i> Retour au site
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-bold text-red-500 hover:underline"><i class="fas fa-sign-out-alt"></i> Déconnexion</button>
                    </form>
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
</body>
</html>
