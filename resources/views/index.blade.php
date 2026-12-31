@extends('layouts.site')

@section('title', 'La Réussite - Agronomic Smart')

@section('content')
    <main class="flex-grow w-full">
        <section class="relative h-[34vh] min-h-[260px] bg-black overflow-hidden flex items-center justify-center">
            <div id="hero-carousel" class="absolute inset-0 w-full h-full z-0"></div>
            
            <!-- Flèches de navigation Carrousel -->
            <button onclick="prevSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 z-20 bg-white/20 hover:bg-white/50 text-white w-12 h-12 rounded-full hidden sm:flex items-center justify-center backdrop-blur-md transition-all">
                <i class="fas fa-chevron-left text-xl"></i>
            </button>
            <button onclick="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 z-20 bg-white/20 hover:bg-white/50 text-white w-12 h-12 rounded-full hidden sm:flex items-center justify-center backdrop-blur-md transition-all">
                <i class="fas fa-chevron-right text-xl"></i>
            </button>

            <div class="relative z-10 text-center px-4 py-4 sm:py-6 mx-3 bg-black/50 rounded-3xl backdrop-blur-sm border border-white/10 animate-fade-up">
                <h1 class="text-2xl sm:text-4xl md:text-5xl font-display text-white font-black drop-shadow-2xl">On prépare après votre commande</h1>
                <a href="{{ url('produits') }}" class="inline-block mt-3 bg-[#F9A825] text-[#333333] font-bold py-2.5 px-6 rounded-full text-sm uppercase hover:bg-white transition-all">Voir le catalogue</a>
            </div>
        </section>

        <!-- Accès livreur -->
        <div class="w-full bg-[#27ae60] text-white shadow-md">
            <div class="max-w-[1200px] mx-auto flex justify-between items-center gap-3 px-4 font-bold text-base sm:text-lg">
                <a href="{{ route('postuler_livreur') }}" class="py-4 whitespace-nowrap"><i class="fas fa-motorcycle mr-2"></i>Devenir livreur</a>
                <a href="{{ route('livreur.login') }}" class="py-4 whitespace-nowrap">Espace livreur<i class="fas fa-sign-in-alt ml-2"></i></a>
            </div>
        </div>

        <section class="max-w-[1200px] mx-auto px-4 py-6">
            <div class="flex gap-3 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden -mx-4 px-4 pb-3 mb-2 sm:justify-center sm:flex-wrap">
                @foreach($categories as $cat)
                    <a href="{{ url('produits') }}?categorie={{ urlencode($cat->name) }}" class="shrink-0 whitespace-nowrap bg-white text-gray-600 border border-gray-200 px-5 py-2 rounded-full font-bold text-sm hover:border-[#27ae60] hover:text-[#27ae60]">{{ $cat->name }}</a>
                @endforeach
            </div>
            <h2 class="text-2xl sm:text-4xl font-display text-center text-[#333333] mb-5 sm:mb-8">Nos produits</h2>
            <div id="home-products-container" class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-6"></div>
            <div class="text-center mt-8">
                <a href="{{ url('produits') }}" class="inline-block border-2 border-[#27ae60] text-[#27ae60] font-bold py-3 px-8 rounded-full hover:bg-[#27ae60] hover:text-white transition-colors uppercase">Voir tout le catalogue</a>
            </div>
        </section>

        <section class="max-w-[1000px] mx-auto px-4 pb-4">
            <h2 class="text-xl sm:text-3xl font-display text-center text-[#333333] mb-4">Comment ça marche</h2>
            <ol class="grid md:grid-cols-3 gap-3">
                @foreach([['Vous commandez', 'Choisissez vos produits et le lieu de livraison.'], ['Nous préparons', 'Vos produits sont préparés après votre commande.'], ['Nous livrons', 'Donnez votre code au livreur après réception.']] as $n => [$titre, $texte])
                    <li class="flex gap-3 items-start bg-white rounded-2xl p-4 shadow-sm">
                        <span class="w-9 h-9 shrink-0 rounded-full bg-[#27ae60] text-white font-black flex items-center justify-center">{{ $n + 1 }}</span>
                        <span><b class="block text-[#333333]">{{ $titre }}</b><span class="text-xs text-gray-500">{{ $texte }}</span></span>
                    </li>
                @endforeach
            </ol>
        </section>
    </main>

    <script>
        // 2. Logique du carrousel
        const carouselImages = [
            @if(isset($slides) && count($slides) > 0)
                @foreach($slides as $slide)
                    { pc: "{{ asset('storage/'.$slide->image) }}", tel: @json($slide->imageMobile() ? asset('storage/'.$slide->imageMobile()) : null) },
                @endforeach
            @else
                ...["/hero1.jpg", "/hero2.jpg", "/hero3.jpg", "/hero4.jpg", "/hero5.jpg"].map(pc => ({ pc, tel: null }))
            @endif
        ];
        const carousel = document.getElementById('hero-carousel');
        const dotsContainer = document.getElementById('carousel-dots');
        
        carouselImages.forEach((img, i) => {
            // le navigateur ne télécharge que l'image adaptée à l'écran
            const source = img.tel ? `<source media="(max-width: 640px)" srcset="${img.tel}">` : '';
            const image = (classes) => `<picture>${source}<img src="${img.pc}" alt="" class="absolute inset-0 w-full h-full ${classes}"></picture>`;
            const opacityClass = i === 0 ? 'opacity-100' : 'opacity-0';
            
            const slideHTML = `
                <div id="slide-${i}" class="absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out ${opacityClass}">
                    ${image('object-cover blur-3xl opacity-50 scale-110')}
                    ${image('object-contain drop-shadow-2xl')}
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
