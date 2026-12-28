<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reprendre mes photos — Livreur La Réussite</title>
    <script src="/tailwind.js"></script>
    <link rel="stylesheet" href="/css/all.min.css">
    <link rel="stylesheet" href="/style.css">
</head>
<body class="bg-gray-900 text-white min-h-screen">
    @include('client.dashboard._livreur_entete', ['page' => 'profil'])
    <main class="p-4 max-w-2xl mx-auto space-y-5 pb-16">
        <section class="bg-gray-800 rounded-[26px] p-6 border-t-4 border-red-400">
            <h2 class="text-xl font-black mb-2"><i class="fas fa-camera text-red-400 mr-2"></i> Reprenez vos photos</h2>
            <p class="text-sm text-gray-300">Nous sommes désolés : nous n'avons pas pu vérifier votre identité avec les photos envoyées.</p>
            @if($livreur->motif_refus)<p class="text-sm mt-2"><b>Motif :</b> {{ $livreur->motif_refus }}</p>@endif
            <p class="text-xs text-gray-500 mt-3">Vos anciennes photos ont été supprimées. Les nouvelles ne servent qu'à la vérification et seront supprimées dès qu'elle est faite.</p>
        </section>

        @if($errors->any())
            <div class="bg-red-500/20 text-red-300 p-3 rounded-xl text-sm font-bold space-y-1">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
        @endif

        <form method="POST" action="{{ route('livreur.documents.store') }}" enctype="multipart/form-data" class="bg-white text-gray-800 rounded-[26px] p-6 space-y-6">
            @csrf
            @include('partials.image-upload', ['name' => 'photo_id', 'label' => "Pièce d'identité", 'required' => true, 'hint' => 'Photo nette, texte lisible, pièce entière.'])
            @include('partials.image-upload', ['name' => 'photo_selfie', 'label' => 'Selfie avec la pièce', 'required' => true, 'hint' => 'Votre visage et la pièce visibles ensemble, bien éclairés.'])
            <button type="submit" class="w-full bg-[#27ae60] hover:bg-green-600 text-white font-black py-4 rounded-xl uppercase text-xs tracking-widest">Envoyer mes nouvelles photos</button>
        </form>
    </main>
</body>
</html>
