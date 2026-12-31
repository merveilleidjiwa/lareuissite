@extends('admin.layouts.master')

@section('title', 'Ajouter un slide')

@section('content')
<form method="POST" action="{{ route('admin.slides.ajouter') }}" enctype="multipart/form-data" class="bg-white p-8 rounded-[24px] shadow-lg max-w-2xl space-y-6">
    @csrf
    @include('partials.image-upload', ['name' => 'image', 'label' => 'Image pour PC', 'required' => true, 'hint' => 'Taille conseillée : 1600 × 320 px. Sujet au centre, sans texte.'])
    @include('partials.image-upload', ['name' => 'image_mobile', 'label' => 'Image pour téléphone (facultative)', 'hint' => 'Taille conseillée : 800 × 600 px. Sans elle, l\'image PC est utilisée.'])
    <div class="flex gap-3">
        <a href="{{ route('admin.slides.index') }}" class="px-6 py-4 rounded-xl bg-gray-100 text-gray-500 font-bold text-xs uppercase">Annuler</a>
        <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl uppercase text-xs tracking-widest">Enregistrer le slide</button>
    </div>
</form>
@endsection
