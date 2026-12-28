@extends('layouts.site')

@section('title', 'La Réussite - Agronomic Smart')

@section('content')
    <main class="flex-grow w-full">
        <section class="relative h-[60vh] min-h-[400px] bg-black overflow-hidden flex items-center justify-center">
            <div id="hero-carousel" class="absolute inset-0 w-full h-full z-0"></div>
            
            <!-- Flèches de navigation Carrousel -->
            <button onclick="prevSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 z-20 bg-white/20 hover:bg-white/50 text-white w-12 h-12 rounded-full hidden sm:flex items-center justify-center backdrop-blur-md transition-all">
                <i class="fas fa-chevron-left text-xl"></i>
            </button>
            <button onclick="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 z-20 bg-white/20 hover:bg-white/50 text-white w-12 h-12 rounded-full hidden sm:flex items-center justify-center backdrop-blur-md transition-all">
                <i class="fas fa-chevron-right text-xl"></i>
            </button>

            <div class="relative z-10 text-center px-4 animate-fade-up bg-black/40 mx-3 p-5 sm:p-10 rounded-3xl backdrop-blur-sm border border-white/10">
                <h1 class="text-3xl sm:text-5xl md:text-7xl font-display text-white mb-6 tracking-wider shadow-black drop-shadow-2xl uppercase font-black">De la ferme à l'assiette</h1>
                <p class="text-base sm:text-xl text-white mb-6 sm:mb-10 max-w-2xl mx-auto font-medium drop-shadow-md">Produits locaux ultra-frais, viandes préparées sur mesure et livraison rapide à Parakou.</p>
                <a href="{{ url('produits') }}" class="bg-[#F9A825] text-[#333333] font-bold py-4 px-10 rounded-full text-lg uppercase tracking-wider hover:bg-white hover:text-[#27ae60] transition-all shadow-xl transform hover:scale-105 inline-block">Voir le Catalogue</a>
            </div>
        </section>

        <!-- Accès livreur -->
        <div class="w-full bg-[#27ae60] pt-5 pb-10 px-4 shadow-md text-white text-center">
            <p class="font-black uppercase tracking-wider text-sm mb-3"><i class="fas fa-motorcycle mr-2"></i>Livrez avec La Réussite</p>
            <div class="flex flex-col sm:flex-row justify-center gap-3 max-w-xl mx-auto">
                <a href="{{ route('postuler_livreur') }}" class="flex-1 bg-[#F9A825] text-[#333333] font-black uppercase text-sm py-4 rounded-full shadow-lg">Devenir livreur</a>
                <a href="{{ route('livreur.login') }}" class="flex-1 bg-white text-[#27ae60] font-black uppercase text-sm py-4 rounded-full shadow-lg">Espace livreur <i class="fas fa-sign-in-alt ml-1"></i></a>
            </div>
        </div>

        <section class="bg-white border-b border-gray-200 shadow-sm py-6 relative z-20 -mt-6 mx-4 md:mx-auto max-w-[1000px] rounded-2xl">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center divide-y md:divide-y-0 md:divide-x divide-gray-100">
                <div class="p-2">
                    <i class="fas fa-temperature-low text-3xl text-blue-500 mb-2"></i>
                    <h4 class="font-bold text-[#333333]">100% Ultra-Frais</h4>
                    <p class="text-xs text-gray-500 mt-1">Zéro congélation, préparé à la commande.</p>
                </div>
                <div class="p-2">
                    <i class="fas fa-shield-alt text-3xl text-green-500 mb-2"></i>
                    <h4 class="font-bold text-[#333333]">Hygiène Garantie</h4>
                    <p class="text-xs text-gray-500 mt-1">Traitement rigoureux et sûr.</p>
                </div>
                <div class="p-2">
                    <i class="fas fa-motorcycle text-3xl text-[#F9A825] mb-2"></i>
                    <h4 class="font-bold text-[#333333]">Livraison Rapide</h4>
                    <p class="text-xs text-gray-500 mt-1">Directement au bureau ou à domicile.</p>
                </div>
            </div>
        </section>

        <section class="max-w-[1200px] mx-auto px-4 py-16">
            <h2 class="text-4xl font-display text-center text-[#333333] mb-10 tracking-wider">Nos Coups de Cœur ❤️</h2>
            <div id="home-products-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10"></div>
            <div class="text-center mt-12">
                <a href="{{ url('produits') }}" class="inline-block border-2 border-[#27ae60] text-[#27ae60] font-bold py-3 px-8 rounded-full hover:bg-[#27ae60] hover:text-white transition-colors uppercase tracking-wider">Voir tout le catalogue</a>
            </div>
        </section>
    </main>

    <script>
        // 2. Logique du carrousel
        const carouselImages = [
            @if(isset($slides) && count($slides) > 0)
                @foreach($slides as $slide)
                    "{{ asset('storage/'.$slide->image) }}",
                @endforeach
            @else
                "/hero1.jpg", "/hero2.jpg", "/hero3.jpg", "/hero4.jpg", "/hero5.jpg"
            @endif
        ];
        const carousel = document.getElementById('hero-carousel');
        const dotsContainer = document.getElementById('carousel-dots');
        
        carouselImages.forEach((img, i) => {
            const opacityClass = i === 0 ? 'opacity-100' : 'opacity-0';
            
            const slideHTML = `
                <div id="slide-${i}" class="absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out ${opacityClass}">
                    <img src="${img}" class="absolute inset-0 w-full h-full object-cover blur-3xl opacity-50 scale-110">
                    <img src="${img}" class="absolute inset-0 w-full h-full object-contain drop-shadow-2xl">
                </div>
            `;
            carousel.innerHTML += slideHTML;
            
            const dotClass = i === 0 ? 'bg-[#27ae60] w-6' : 'bg-white/50 w-3 hover:bg-white';
            if (dotsContainer) {
                dotsContainer.innerHTML += `<button id="dot-${i}" onclick="goToSlide(${i})" class="h-3 rounded-full transition-all duration-300 ${dotClass}"></button>`;
            }
        });

        let currentSlide = 0;
        let slideInterval;

        function updateSlide(newIndex) {
            const oldSlide = document.getElementById(`slide-${currentSlide}`);
            const oldDot = document.getElementById(`dot-${currentSlide}`);
            if(oldSlide) oldSlide.classList.replace('opacity-100', 'opacity-0');
            if(oldDot) {
                oldDot.classList.replace('bg-[#27ae60]', 'bg-white/50');
                oldDot.classList.replace('w-6', 'w-3');
            }
            
            currentSlide = newIndex;
            
            const nextSlide = document.getElementById(`slide-${currentSlide}`);
            const nextDot = document.getElementById(`dot-${currentSlide}`);
            if(nextSlide) nextSlide.classList.replace('opacity-0', 'opacity-100');
            if(nextDot) {
                nextDot.classList.replace('bg-white/50', 'bg-[#27ae60]');
                nextDot.classList.replace('hover:bg-white', 'bg-[#27ae60]'); // fallback
                nextDot.classList.replace('w-3', 'w-6');
            }
        }

        function nextSlide() {
            updateSlide((currentSlide + 1) % carouselImages.length);
            resetInterval();
        }

        function prevSlide() {
            updateSlide((currentSlide - 1 + carouselImages.length) % carouselImages.length);
            resetInterval();
        }

        function goToSlide(index) {
            if (index !== currentSlide) {
                updateSlide(index);
                resetInterval();
            }
        }

        function startInterval() {
            slideInterval = setInterval(() => {
                updateSlide((currentSlide + 1) % carouselImages.length);
            }, 5000);
        }

        function resetInterval() {
            clearInterval(slideInterval);
            startInterval();
        }

        startInterval();
    </script>
    
    
@endsection
