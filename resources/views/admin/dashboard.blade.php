@extends('admin.layouts.master')

@section('title', 'Tableau de bord')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white p-6 rounded-[30px] shadow-lg border-b-[8px] border-green-500 text-center">
            <div class="w-14 h-14 bg-green-50 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-carrot text-2xl"></i>
            </div>
            <p class="text-3xl font-black text-gray-800">{{ $stats['produits'] }}</p>
            <h3 class="font-bold text-gray-400 uppercase text-[10px] tracking-widest mt-1">Produits</h3>
        </div>
        <div class="bg-white p-6 rounded-[30px] shadow-lg border-b-[8px] border-orange-500 text-center">
            <div class="w-14 h-14 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-truck-loading text-2xl"></i>
            </div>
            <p class="text-3xl font-black text-gray-800">{{ $stats['commandes'] }}</p>
            <h3 class="font-bold text-gray-400 uppercase text-[10px] tracking-widest mt-1">Commandes</h3>
        </div>
        <div class="bg-white p-6 rounded-[30px] shadow-lg border-b-[8px] border-blue-500 text-center">
            <div class="w-14 h-14 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-users text-2xl"></i>
            </div>
            <p class="text-3xl font-black text-gray-800">{{ $stats['clients'] }}</p>
            <h3 class="font-bold text-gray-400 uppercase text-[10px] tracking-widest mt-1">Clients</h3>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <a href="{{ route('admin.produits.index') }}" class="group bg-white p-6 rounded-[30px] shadow-lg hover:shadow-2xl transition-all border-b-[8px] border-green-500 text-center">
            <div class="w-14 h-14 bg-green-50 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 group-hover:bg-green-500 group-hover:text-white transition-all">
                <i class="fas fa-boxes text-2xl"></i>
            </div>
            <h3 class="font-black text-gray-800 uppercase text-[10px] tracking-widest">Produits</h3>
        </a>

        <a href="{{ route('admin.slides.index') }}" class="group bg-white p-6 rounded-[30px] shadow-lg hover:shadow-2xl transition-all border-b-[8px] border-indigo-500 text-center">
            <div class="w-14 h-14 bg-indigo-50 text-indigo-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 group-hover:bg-indigo-500 group-hover:text-white transition-all">
                <i class="fas fa-images text-2xl"></i>
            </div>
            <h3 class="font-black text-gray-800 uppercase text-[10px] tracking-widest">Gérer Slides</h3>
        </a>

        <a href="{{ route('admin.livreurs.index') }}" class="group bg-white p-6 rounded-[30px] shadow-lg hover:shadow-2xl transition-all border-b-[8px] border-orange-500 text-center">
            <div class="w-14 h-14 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 group-hover:bg-orange-500 group-hover:text-white transition-all">
                <i class="fas fa-motorcycle text-2xl"></i>
            </div>
            <h3 class="font-black text-gray-800 uppercase text-[10px] tracking-widest">Livreurs</h3>
        </a>

        <a href="{{ route('admin.promos.index') }}" class="group bg-white p-6 rounded-[30px] shadow-lg hover:shadow-2xl transition-all border-b-[8px] border-red-500 text-center">
            <div class="w-14 h-14 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 group-hover:bg-red-500 group-hover:text-white transition-all">
                <i class="fas fa-fire text-2xl"></i>
            </div>
            <h3 class="font-black text-gray-800 uppercase text-[10px] tracking-widest">Promos</h3>
        </a>

        <a href="{{ route('admin.stats') }}" class="group bg-white p-6 rounded-[30px] shadow-lg hover:shadow-2xl transition-all border-b-[8px] border-blue-500 text-center">
            <div class="w-14 h-14 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 group-hover:bg-blue-500 group-hover:text-white transition-all">
                <i class="fas fa-chart-pie text-2xl"></i>
            </div>
            <h3 class="font-black text-gray-800 uppercase text-[10px] tracking-widest">Stats</h3>
        </a>
    </div>

    <div class="mt-10 bg-white p-6 rounded-[30px] shadow-lg border-t-4 border-gray-200">
        <p class="text-sm text-gray-400 italic">Le suivi des commandes en temps réel n'est pas encore branché sur de vraies commandes (aucun tunnel d'achat client n'existe pour l'instant côté site). À construire quand la prise de commande sera prête.</p>
    </div>
@endsection
