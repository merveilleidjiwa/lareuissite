@extends('admin.layouts.master')

@section('title', 'Liste des livreurs')

@section('content')
<script>
        function openLivreurModal(id, name, email, phone, photoIdUrl, photoSelfieUrl, statut, verifieLe, motif) {
            document.getElementById('modal_name').innerText = name;
            document.getElementById('modal_email').innerText = email;
            document.getElementById('modal_phone').innerText = phone;

            setModalPhoto('modal_photo_id', photoIdUrl);
            setModalPhoto('modal_photo_selfie', photoSelfieUrl);

            const validerForm = document.getElementById('modal_valider_form');
            const refuserForm = document.getElementById('modal_refuser_form');
            validerForm.action = '/admin/livreurs/valider/' + id;
            refuserForm.action = '/admin/livreurs/refuser/' + id;

            document.getElementById('modal_actions_attente').classList.toggle('hidden', statut !== 'en_attente');

            let note = '';
            if (verifieLe) note = 'Identité vérifiée le ' + verifieLe + '. Les documents ont été supprimés après vérification : ils ne sont pas conservés.';
            else if (statut === 'refuse') note = 'Candidature refusée' + (motif ? ' (' + motif + ')' : '') + '. Les documents ont été supprimés ; le livreur est invité à reprendre ses photos.';
            else if (statut !== 'en_attente') note = 'Les documents ne sont pas conservés après vérification.';
            const noteEl = document.getElementById('modal_note');
            noteEl.textContent = note;
            noteEl.classList.toggle('hidden', note === '');
            document.querySelectorAll('#modal_valider_form .verif').forEach(c => c.checked = false);
            document.getElementById('btn_valider').disabled = true;
            document.getElementById('btn_valider').classList.add('opacity-50');

            document.getElementById('livreurModal').classList.remove('hidden');
        }

        function setModalPhoto(elId, url) {
            const el = document.getElementById(elId);
            const noneEl = document.getElementById(elId + '_none');
            if (url) {
                el.src = url;
                el.classList.remove('hidden');
                noneEl.classList.add('hidden');
            } else {
                el.classList.add('hidden');
                noneEl.classList.remove('hidden');
            }
        }

        document.addEventListener('change', function (e) {
            if (!e.target.classList || !e.target.classList.contains('verif')) return;
            const tout = Array.from(document.querySelectorAll('#modal_valider_form .verif')).every(c => c.checked);
            const b = document.getElementById('btn_valider');
            b.disabled = !tout;
            b.classList.toggle('opacity-50', !tout);
        });

        function closeLivreurModal() {
            document.getElementById('livreurModal').classList.add('hidden');
        }
    </script>

@include('admin.partials.recherche', ['aide' => 'Nom, téléphone ou email'])
<div class="bg-white rounded-[24px] shadow-lg overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 border-b">
        <div><h2 class="font-bold text-gray-800">Livreurs</h2><p class="text-xs text-gray-400">{{ $livreurs->total() }} inscrit(s)</p></div>

    </div>
    @php
        $badges = [
            'en_attente' => ['bg-red-100 text-red-600', 'En attente'],
            'actif' => ['bg-green-100 text-green-700', 'Actif'],
            'refuse' => ['bg-gray-200 text-gray-500', 'Refusé'],
            'suspendu' => ['bg-orange-100 text-orange-600', 'Suspendu'],
        ];
    @endphp
    <div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-400">
            <tr>
                <th class="px-6 py-3 text-left">Livreur</th>
                <th class="px-4 py-3 text-left">Contact</th>
                <th class="px-4 py-3 text-left">Statut</th>
                <th class="px-4 py-3 text-left">Inscrit le</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($livreurs as $livreur)
                @php [$classe, $libelle] = $badges[$livreur->statut] ?? $badges['actif']; @endphp
                <tr class="hover:bg-orange-50/50 {{ $livreur->statut === 'en_attente' ? 'bg-red-50/40' : '' }}">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-orange-500 text-white flex items-center justify-center font-black">{{ strtoupper(mb_substr($livreur->name, 0, 1)) }}</div>
                            <span class="font-bold text-gray-800">{{ $livreur->name }}</span>
                            @if($livreur->statut === 'actif' && !$livreur->disponible)<span class="text-[10px] font-bold bg-gray-200 text-gray-500 px-2 py-0.5 rounded-full">Hors service</span>@endif
                        </div>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-600">{{ $livreur->phone }}<br><span class="text-gray-400">{{ $livreur->email }}</span></td>
                    <td class="px-4 py-3"><span class="text-[10px] font-bold uppercase px-3 py-1 rounded-full {{ $classe }}">{{ $libelle }}</span></td>
                    <td class="px-4 py-3 text-xs text-gray-500">{{ $livreur->created_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-3">
                        <div class="flex items-center justify-end gap-1">
                            <button type="button" onclick="openLivreurModal({{ $livreur->id }}, '{{ addslashes($livreur->name) }}', '{{ addslashes($livreur->email) }}', '{{ addslashes($livreur->phone) }}', {{ $livreur->photo_id ? "'".route('admin.livreurs.document', [$livreur->id, 'photo_id'])."'" : 'null' }}, {{ $livreur->photo_selfie ? "'".route('admin.livreurs.document', [$livreur->id, 'photo_selfie'])."'" : 'null' }}, '{{ $livreur->statut }}', '{{ $livreur->identite_verifiee_at?->format('d/m/Y') }}', '{{ addslashes($livreur->motif_refus ?? '') }}')" class="text-[11px] font-bold uppercase px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100"><i class="fas fa-eye mr-1"></i> Dossier</button>
                            @if($livreur->statut !== 'en_attente')
                                <form method="POST" action="{{ route('admin.livreurs.statut', $livreur->id) }}">@csrf
                                    <button type="submit" class="text-[11px] font-bold uppercase px-3 py-2 rounded-lg {{ $livreur->statut === 'actif' ? 'text-orange-600 hover:bg-orange-50' : 'text-green-600 hover:bg-green-50' }}">{{ $livreur->statut === 'actif' ? 'Suspendre' : 'Réactiver' }}</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.livreurs.supprimer', $livreur->id) }}" onsubmit="return confirm('Supprimer définitivement ce livreur ?');">@csrf @method('DELETE')
                                <button type="submit" class="w-9 h-9 rounded-lg text-red-400 hover:bg-red-50 hover:text-red-600" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-14 text-center text-gray-400 italic">Aucun livreur pour l'instant.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="px-6">{{ $livreurs->links('admin.partials.pagination') }}</div>
</div>

<!-- Modal des Détails du Livreur -->
    <div id="livreurModal" class="fixed inset-0 bg-black/70 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm overflow-y-auto">
        <div class="bg-white rounded-[30px] p-8 w-full max-w-3xl shadow-2xl relative my-8">
            <button onclick="closeLivreurModal()" class="absolute top-4 right-4 bg-gray-100 hover:bg-gray-200 text-gray-700 w-10 h-10 rounded-full flex items-center justify-center transition-colors">
                <i class="fas fa-times"></i>
            </button>

            <h3 class="text-2xl font-bold mb-6 text-orange-600 uppercase border-b pb-4"><i class="fas fa-id-card mr-2"></i> Dossier Livreur</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase mb-1">Nom Complet</p>
                    <p id="modal_name" class="font-black text-gray-800 text-lg mb-4"></p>

                    <p class="text-xs font-bold text-gray-400 uppercase mb-1">Téléphone</p>
                    <p id="modal_phone" class="font-bold text-gray-700 mb-4"></p>

                    <p class="text-xs font-bold text-gray-400 uppercase mb-1">Email</p>
                    <p id="modal_email" class="font-bold text-gray-700"></p>
                </div>

                <div class="space-y-6">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase mb-2">Pièce d'Identité</p>
                        <div class="bg-gray-100 rounded-xl overflow-hidden border-2 border-dashed border-gray-300 flex items-center justify-center" style="min-height: 150px;">
                            <img id="modal_photo_id" src="" alt="Pièce d'identité" class="w-full object-contain hidden max-h-[300px]">
                            <p id="modal_photo_id_none" class="text-gray-400 text-xs italic p-4">Aucun document (supprimé ou non fourni)</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase mb-2">Selfie + Pièce</p>
                        <div class="bg-gray-100 rounded-xl overflow-hidden border-2 border-dashed border-gray-300 flex items-center justify-center" style="min-height: 150px;">
                            <img id="modal_photo_selfie" src="" alt="Selfie" class="w-full object-contain hidden max-h-[300px]">
                            <p id="modal_photo_selfie_none" class="text-gray-400 text-xs italic p-4">Aucun document (supprimé ou non fourni)</p>
                        </div>
                    </div>
                </div>
            </div>

            <p id="modal_note" class="hidden bg-blue-50 border border-blue-200 text-blue-800 text-xs font-semibold rounded-xl p-3 mb-6"></p>

            <div id="modal_actions_attente" class="hidden border-t pt-6 space-y-5">
                <form id="modal_valider_form" method="POST" action="" class="bg-green-50 border border-green-200 rounded-2xl p-4 space-y-2">
                    @csrf
                    <p class="text-xs font-bold uppercase text-green-700">Avant de valider, vérifiez :</p>
                    <label class="flex items-start gap-2 text-sm"><input type="checkbox" name="verif_lisible" value="1" class="verif mt-1 accent-green-600"> La pièce d'identité est lisible, valide et non expirée</label>
                    <label class="flex items-start gap-2 text-sm"><input type="checkbox" name="verif_nom" value="1" class="verif mt-1 accent-green-600"> Le nom sur la pièce correspond au nom de l'inscription</label>
                    <label class="flex items-start gap-2 text-sm"><input type="checkbox" name="verif_visage" value="1" class="verif mt-1 accent-green-600"> Le visage du selfie est bien celui de la pièce</label>
                    <label class="flex items-start gap-2 text-sm"><input type="checkbox" name="verif_appel" value="1" class="verif mt-1 accent-green-600"> J'ai joint la personne par téléphone sur le numéro indiqué</label>
                    <button type="submit" id="btn_valider" disabled class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl uppercase text-xs opacity-50 mt-2">Valider ce livreur (les documents seront supprimés)</button>
                </form>
                <form id="modal_refuser_form" method="POST" action="" class="bg-red-50 border border-red-200 rounded-2xl p-4 space-y-3">
                    @csrf
                    <p class="text-xs font-bold uppercase text-red-700">Ou refuser et demander de nouvelles photos :</p>
                    <select name="motif" required class="w-full p-3 border rounded-xl bg-white text-sm">
                        <option value="">— Motif du refus —</option>
                        @foreach($motifs as $cle => $libelle)
                            <option value="{{ $cle }}">{{ $libelle }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="precision" maxlength="150" placeholder="Précision (facultatif)" class="w-full p-3 border rounded-xl bg-white text-sm">
                    <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-xl uppercase text-xs">Refuser (documents supprimés)</button>
                </form>
            </div>
        </div>
    </div>
@endsection
