@extends('admin.layouts.master')

@section('title', 'Statistiques')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-8 rounded-[30px] shadow-lg border-l-8 border-green-500">
            <p class="text-gray-400 text-xs uppercase font-bold">Chiffre d'Affaire (articles livrés)</p>
            <h3 class="text-3xl font-black text-green-600">{{ number_format($totalCA, 0, '.', ' ') }} F</h3>
        </div>
        <div class="bg-white p-8 rounded-[30px] shadow-lg border-l-8 border-blue-500">
            <p class="text-gray-400 text-xs uppercase font-bold">Total Commandes</p>
            <h3 class="text-3xl font-black text-blue-600">{{ $nbCmd }}</h3>
        </div>
        <div class="bg-white p-8 rounded-[30px] shadow-lg border-l-8 border-orange-500">
            <p class="text-gray-400 text-xs uppercase font-bold">Livreurs Actifs</p>
            <h3 class="text-3xl font-black text-orange-600">{{ $nbLivreursActifs }}</h3>
        </div>
    </div>

    <div class="bg-white p-8 rounded-[30px] shadow-lg">
        <h2 class="text-2xl font-bold mb-6 uppercase">Historique des commandes</h2>
        <div class="overflow-x-auto"><table class="w-full text-left">
            <thead>
                <tr class="text-gray-400 text-xs uppercase border-b">
                    <th class="pb-4">Date</th>
                    <th class="pb-4">Adresse</th>
                    <th class="pb-4">Statut</th>
                    <th class="pb-4">Montant</th>
                </tr>
            </thead>
            <tbody>
                @forelse($commandes as $c)
                <tr class="border-b">
                    <td class="py-4 text-xs">{{ $c->created_at->format('d/m/Y H:i') }}</td>
                    <td class="py-4 font-bold">{{ \Illuminate\Support\Str::limit($c->shipping_address, 30) }}</td>
                    <td class="py-4 text-xs uppercase font-bold text-gray-500">{{ $c->status }}</td>
                    <td class="py-4 text-green-600 font-bold">{{ number_format($c->total_amount, 0, '.', ' ') }} F</td>
                </tr>
                @empty
                <tr><td colspan="4" class="py-10 text-center text-gray-400 italic">Aucune commande enregistrée pour l'instant.</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
@endsection
