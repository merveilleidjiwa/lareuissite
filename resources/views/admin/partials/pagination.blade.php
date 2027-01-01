@if($paginator->total() > 0)
    <p class="text-center text-xs text-gray-500 pt-3">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} sur {{ $paginator->total() }} · reste {{ $paginator->total() - $paginator->lastItem() }}</p>
@endif
@if($paginator->hasPages())
    @php $btn = 'px-4 py-2 rounded-xl text-xs font-bold uppercase'; @endphp
    <div class="flex items-center justify-between gap-2 py-4">
        @if($paginator->onFirstPage())
            <span class="{{ $btn }} bg-gray-100 text-gray-300">‹ Précédent</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="{{ $btn }} bg-[#27ae60] text-white">‹ Précédent</a>
        @endif
        <span class="text-xs text-gray-500 text-center">Page {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="{{ $btn }} bg-[#27ae60] text-white">Suivant ›</a>
        @else
            <span class="{{ $btn }} bg-gray-100 text-gray-300">Suivant ›</span>
        @endif
    </div>
@endif
