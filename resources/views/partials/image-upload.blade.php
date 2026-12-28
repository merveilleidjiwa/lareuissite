{{-- Zone de dépôt d'image : aperçu, glisser-déposer, retrait.
     Paramètres : name, label, required (bool), actuelle (URL de l'image existante), hint --}}
@php $uid = 'up'.\Illuminate\Support\Str::random(6); $actuelle = $actuelle ?? null; @endphp
<div>
    <label class="text-[10px] font-bold uppercase text-gray-400 mb-2 block">{{ $label }}@if(!empty($required)) <span class="text-red-400">*</span>@endif</label>
    <div id="{{ $uid }}" data-actuelle="{{ $actuelle }}" class="relative border-2 border-dashed border-green-200 rounded-[25px] text-center hover:bg-green-50 hover:border-green-400 transition-all cursor-pointer bg-gray-50 overflow-hidden min-h-[190px] flex flex-col items-center justify-center">
        <div data-vide class="flex flex-col items-center p-6 {{ $actuelle ? 'hidden' : '' }}">
            <div class="w-14 h-14 rounded-full bg-green-100 text-green-500 flex items-center justify-center mb-3"><i class="fas fa-cloud-upload-alt text-2xl"></i></div>
            <p class="text-sm font-semibold text-gray-600">Cliquez ou glissez une photo ici</p>
            <p class="text-[11px] text-gray-400 mt-1">JPG, PNG ou WebP — 5 Mo maximum</p>
        </div>
        <div data-apercu class="absolute inset-0 bg-white {{ $actuelle ? '' : 'hidden' }}">
            <img data-img src="{{ $actuelle }}" alt="" class="w-full h-full object-cover">
            <span data-nom class="absolute bottom-3 left-3 bg-black/60 text-white text-[10px] font-bold px-3 py-1 rounded-full max-w-[75%] truncate">{{ $actuelle ? 'Image actuelle' : '' }}</span>
            <button type="button" data-retirer class="absolute top-3 right-3 bg-red-500 text-white w-9 h-9 rounded-full shadow-lg flex items-center justify-center hover:scale-110 transition-transform z-20" title="Retirer"><i class="fas fa-times"></i></button>
        </div>
        <input type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" @if(!empty($required)) required @endif class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
    </div>
    <p class="text-[11px] text-gray-400 mt-2">{{ $hint ?? 'Au moins 800 px de large pour une image nette.' }}</p>
</div>
<script>
    (function () {
        const zone = document.getElementById('{{ $uid }}');
        const input = zone.querySelector('input[type=file]');
        const vide = zone.querySelector('[data-vide]'), apercu = zone.querySelector('[data-apercu]');
        const img = zone.querySelector('[data-img]'), nom = zone.querySelector('[data-nom]');
        const actuelle = zone.dataset.actuelle;
        function montrer(src, texte) { img.src = src; nom.textContent = texte; apercu.classList.remove('hidden'); vide.classList.add('hidden'); }
        function reinitialiser() {
            input.value = '';
            if (actuelle) { montrer(actuelle, 'Image actuelle'); }
            else { apercu.classList.add('hidden'); vide.classList.remove('hidden'); img.removeAttribute('src'); }
        }
        input.addEventListener('change', function () {
            const f = input.files[0];
            if (!f) { reinitialiser(); return; }
            if (f.size > 5 * 1024 * 1024) { alert('Cette image dépasse 5 Mo. Choisissez-en une plus légère.'); reinitialiser(); return; }
            const lecteur = new FileReader();
            lecteur.onload = e => montrer(e.target.result, f.name + ' (' + Math.round(f.size / 1024) + ' Ko)');
            lecteur.readAsDataURL(f);
        });
        zone.querySelector('[data-retirer]').addEventListener('click', function (e) { e.preventDefault(); reinitialiser(); });
        ['dragenter', 'dragover'].forEach(ev => zone.addEventListener(ev, () => zone.classList.add('bg-green-50', 'border-green-400')));
        ['dragleave', 'drop'].forEach(ev => zone.addEventListener(ev, () => zone.classList.remove('bg-green-50', 'border-green-400')));
    })();
</script>
