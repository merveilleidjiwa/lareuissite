@extends('admin.layouts.master')

@section('title', 'Tarifs de livraison')

@section('content')
<div class="grid lg:grid-cols-2 gap-6 max-w-5xl">
    <form method="POST" action="{{ route('admin.livraison.tarif') }}" class="bg-white p-8 rounded-[24px] shadow-lg space-y-5 border-t-8 border-blue-500">
        @csrf
        <h2 class="text-sm font-bold uppercase tracking-wider text-blue-500">Prix au kilomètre</h2>
        <div>
            <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">FCFA par km</label>
            <input type="number" name="prix_km" min="0" required value="{{ old('prix_km', $prixKm) }}" class="w-full p-3 border rounded-xl font-black text-lg bg-gray-50">
        </div>
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl uppercase text-xs tracking-widest">Enregistrer</button>
    </form>

    <section class="bg-white p-8 rounded-[24px] shadow-lg space-y-3 text-sm text-gray-600">
        <h2 class="text-sm font-bold uppercase tracking-wider text-green-600">Comment les frais sont calculés</h2>
        <ul class="space-y-2 list-disc pl-5">
            <li>Moins de <b>1 km</b> : forfait de <b>100 F</b>.</li>
            <li>À partir de 1 km : <b>distance × prix au km</b>, avec un minimum de <b>100 F</b>.</li>
            <li>Le résultat est arrondi à la <b>cinquantaine</b> la plus proche.</li>
            <li>Client qui ne partage pas sa position : le <b>livreur fixe le prix</b> à l'arrivée.</li>
        </ul>
        <p class="text-xs text-gray-400 pt-2">Les frais de livraison reviennent entièrement au livreur : il les encaisse en espèces auprès du client. Les articles sont payés en ligne à la boutique.</p>
    </section>
</div>
@endsection
