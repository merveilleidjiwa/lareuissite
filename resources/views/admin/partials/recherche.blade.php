<form method="GET" class="flex gap-2 mb-4">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $aide }}" class="flex-1 min-w-0 p-3 border rounded-xl bg-white text-sm">
    <button type="submit" class="px-4 rounded-xl bg-[#27ae60] text-white" aria-label="Rechercher"><i class="fas fa-magnifying-glass"></i></button>
    @if(request('q'))
        <a href="{{ url()->current() }}" class="px-4 flex items-center rounded-xl bg-gray-200 text-gray-600" aria-label="Effacer la recherche"><i class="fas fa-xmark"></i></a>
    @endif
</form>
