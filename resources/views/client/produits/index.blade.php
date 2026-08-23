<?php
if (!isset($is_connected)) $is_connected = false;
if (!isset($user_nom)) $user_nom = '';
if (!isset($initiale)) $initiale = '';
if (!isset($erreur)) $erreur = '';
if (!isset($message)) $message = '';
if (!isset($success)) $success = '';
?>
<?php
$erreur = '';
$message = '';
$success = '';
?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue - La Réussite</title>
    <script src="/tailwind.js"></script>
    <script>tailwind.config = { theme: { extend: { colors: { brand: { green: '#27ae60', light: '#f4fbf7', orange: '#F9A825', dark: '#333333' } } } } }</script>
    <link rel="stylesheet" href="/css/all.min.css">
    <link rel="stylesheet" href="/style.css">
</head>
    <script>
        var isConnected = <?php echo $is_connected ? 'true' : 'false'; ?>;
        var userInitial = "<?php echo $initiale; ?>";
    </script>
<script src="/script.js"></script>
<body class="min-h-screen flex flex-col font-sans bg-[#f4fbf7] text-[#333333]">

    @include('partials.header')

    <main class="flex-grow w-full max-w-[1200px] mx-auto px-4 py-10">
        <div class="mb-12 max-w-4xl mx-auto">
            <div class="relative mb-6 shadow-sm">
                <input type="text" id="search-bar" onkeyup="filtrerProduits()" placeholder="Rechercher un produit (ex: Pintade, Jus, Pack...)" class="w-full p-4 pl-12 border border-gray-200 rounded-full focus:outline-none focus:border-[#27ae60] text-lg">
                <i class="fas fa-search absolute left-5 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
            </div>

            <div class="flex flex-wrap justify-center gap-3" id="category-filters">
                <button onclick="changerCategorie('Tout')" class="cat-btn active bg-[#27ae60] text-white px-5 py-2 rounded-full font-bold text-sm shadow-md">Tout</button>
                @if(isset($categories))
                    @foreach($categories as $cat)
                        @if($cat->name === 'Packs')
                            <button onclick="changerCategorie('{{ $cat->name }}')" class="cat-btn bg-white text-[#F9A825] border border-[#F9A825] px-5 py-2 rounded-full font-bold text-sm hover:bg-yellow-50"><i class="fas fa-gift mr-1"></i> Packs</button>
                        @else
                            <button onclick="changerCategorie('{{ $cat->name }}')" class="cat-btn bg-white text-gray-600 border px-5 py-2 rounded-full font-bold text-sm hover:bg-gray-50">{{ $cat->name }}</button>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>

        <div id="all-products-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10"></div>
    </main>

    @include('partials.footer')

    <script src="/script.js"></script>
</body>
</html>