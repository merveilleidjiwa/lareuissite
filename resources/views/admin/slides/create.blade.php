@extends('admin.layouts.master')

@section('title', 'Ajouter un slide')

@section('content')
<form method="POST" action="{{ route('admin.slides.ajouter') }}" enctype="multipart/form-data" class="bg-white p-8 rounded-[24px] shadow-lg max-w-2xl space-y-6">
    @csrf
    @include('partials.image-upload', ['name' => 'image', 'label' => 'Image du slide', 'required' => true, 'hint' => 'Format paysage conseillé (ex. 1600 × 700 px).'])
    <div class="flex gap-3">
        <a href="{{ route('admin.slides.index') }}" class="px-6 py-4 rounded-xl bg-gray-100 text-gray-500 font-bold text-xs uppercase">Annuler</a>
        <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl uppercase text-xs tracking-widest">Enregistrer le slide</button>
    </div>
</form>
@endsection
