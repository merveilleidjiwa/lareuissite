/* ==========================================================
   1. VARIABLES GLOBALES ET CONFIGURATION
   ========================================================== */
let produitsBase = [];
let cart = JSON.parse(localStorage.getItem('cart')) || [];
let categorieActuelle = 'Tout';
let rechercheActuelle = '';
let currentProductForModal = null;
let prixCalculeModal = 0;

// Coordonnées de la boutique (test : Stade de l'Amitié, Cotonou)
const BOUTIQUE_LAT = 6.386000;
const BOUTIQUE_LON = 2.379333;

/* ==========================================================
   2. MOTEUR DE CALCUL (GPS & LIVRAISON)
   ========================================================== */
let erreurPosition = null;

function positionClient() {
    return new Promise((resolve) => {
        erreurPosition = null;
        if (!navigator.geolocation) { erreurPosition = 'absent'; resolve(null); return; }
        const reussite = (pos) => resolve({ lat: pos.coords.latitude, lon: pos.coords.longitude });
        // 1) position précise (GPS du téléphone) ; 2) à défaut, position approximative par le réseau
        // (ordinateurs sans puce GPS)
        navigator.geolocation.getCurrentPosition(reussite, (e1) => {
            if (e1 && e1.code === 1) { erreurPosition = 'refusee'; resolve(null); return; }
            navigator.geolocation.getCurrentPosition(reussite, (e2) => {
                erreurPosition = (e2 && e2.code === 1) ? 'refusee' : 'indisponible';
                resolve(null);
            }, { enableHighAccuracy: false, timeout: 15000, maximumAge: 300000 });
        }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 });
    });
}

/* ==========================================================
   3. INJECTION AUTOMATIQUE DES MODALES (DESIGN CONSERVÉ)
   ========================================================== */
function injecterModalOptions() {
    if (!document.querySelector('script[src*="kkiapay"]')) {
        const kkiapayScript = document.createElement('script');
        kkiapayScript.src = "https://cdn.kkiapay.me/k.js";
        document.head.appendChild(kkiapayScript);
    }

    if (!document.getElementById('options-modal')) {
        const modalHTML = `
        <div id="options-modal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-[70] flex justify-center items-end sm:items-center hidden transition-all">
            <div class="bg-white w-full max-w-md sm:rounded-3xl rounded-t-3xl p-6 relative shadow-2xl animate-fade-up">
                <button onclick="closeOptionsModal()" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 rounded-full text-gray-500 hover:bg-red-100 hover:text-red-500 transition-colors flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
                <h2 id="modal-title" class="text-3xl font-display uppercase text-[#333333] mb-2 pr-8">Personnalisez</h2>
                <p id="modal-subtitle" class="text-sm text-[#27ae60] font-bold mb-6">Prix de base : <span id="modal-base-price"></span> FCFA</p>
                <div id="modal-dynamic-content" class="mb-8 space-y-5"></div>
                <div class="flex justify-between items-center border-t pt-4">
                    <div>
                        <span class="text-xs text-gray-500 uppercase font-bold block">Sous-total</span>
                        <span id="modal-calculated-price" class="text-2xl font-bold text-[#F9A825]">0 FCFA</span>
                    </div>
                    <button onclick="confirmAddToCart()" class="bg-[#27ae60] text-white font-bold py-3 px-8 rounded-full hover:bg-opacity-90 transition-all shadow-md flex items-center gap-2 uppercase tracking-wider">
                        <i class="fas fa-cart-plus"></i> Valider
                    </button>
                </div>
            </div>
        </div>`;
        document.body.insertAdjacentHTML('beforeend', modalHTML);
    }

    if (!document.getElementById('cart-modal')) {
        const cartModalHTML = `
        <div id="cart-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[60] flex justify-end hidden">
            <div class="bg-white w-full max-w-md h-full shadow-2xl flex flex-col">
                <div class="p-6 border-b flex justify-between items-center bg-[#f4fbf7]">
                    <h2 class="text-3xl font-display tracking-wider text-[#333333] flex items-center gap-3"><i class="fas fa-shopping-cart text-[#27ae60]"></i> Panier</h2>
                    <button onclick="closeCart()" class="p-2 text-gray-500 hover:bg-red-100 hover:text-red-500 rounded-full transition-colors"><i class="fas fa-times text-2xl"></i></button>
                </div>
                <div id="cart-items" class="flex-grow overflow-y-auto p-6"></div>
                <div id="checkout-area" class="p-6 border-t bg-white shadow-inner hidden">
                    <div class="flex justify-between items-center mb-6 text-lg"><span class="font-display text-2xl tracking-wider text-[#333333]">Total</span><span id="cart-total" class="font-bold text-[#27ae60] text-2xl">0 FCFA</span></div>
                    <button onclick="handleCheckout()" class="w-full bg-[#27ae60] text-white font-bold py-4 rounded-full hover:scale-[1.02] transition-all shadow-lg text-lg uppercase tracking-wider">Passer la Commande</button>
                </div>
            </div>
        </div>`;
        document.body.insertAdjacentHTML('beforeend', cartModalHTML);
    }
}

/* ==========================================================
   4. CHARGEMENT DU CATALOGUE & PROMOTIONS (FIXÉ)
   ========================================================== */
async function chargerProduits() {
    const allContainer = document.getElementById('all-products-container');
    const homeContainer = document.getElementById('home-products-container');
    const promoContainer = document.getElementById('promo-products-container');

    try {
        const response = await fetch('/get_produits');
        if (!response.ok) throw new Error("Fichier produits.json introuvable");
        const data = await response.json();

        data.forEach(p => { p.prix = Number(p.prix); }); // « 100.00 » → 100
        produitsBase = data.filter(p => p.valide === true || p.valide === undefined).map(p => ({
            ...p,
            // même règle que le serveur : promotion = en_promo + pourcentage_promo
            promo: (p.en_promo == 1 && Number(p.pourcentage_promo) > 0) ? { pourcentage: Number(p.pourcentage_promo), nom: p.nom_promo } : null
        }));

        if (allContainer) {
            // arrivée depuis un bouton de l'accueil : /produits?categorie=...
            const demandee = new URLSearchParams(location.search).get('categorie');
            if (demandee) {
                changerCategorie(demandee);
                document.querySelector('.cat-btn.active')?.scrollIntoView({ block: 'nearest', inline: 'center' });
            } else {
                appliquerFiltres();
            }
        }
        if (homeContainer) afficherProduits(produitsBase.slice(0, 8), homeContainer);
        
        //  Affichage des promotions
        if (promoContainer) {
            // ✅ On filtre avec la colonne MySQL 'en_promo' qui vaut 1
            const produitsEnPromo = produitsBase.filter(p => p.en_promo == 1 || p.en_promo == "1");
            
            if (produitsEnPromo.length === 0) {
                promoContainer.innerHTML = `
                    <div class="col-span-full text-center py-20 opacity-50">
                        <i class="fas fa-percentage text-5xl mb-4 text-gray-300"></i>
                        <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">Aucune promotion active pour le moment</p>
                    </div>`;
            } else {
                afficherProduits(produitsEnPromo, promoContainer);
            }
}
    } catch (error) {
        console.error("Erreur catalogue:", error);
    }
}



/* ==========================================================
   5. FILTRAGE (RECHERCHE & CATÉGORIES)
   ========================================================== */
function changerCategorie(categorie) {
    categorieActuelle = categorie;
    const boutons = document.querySelectorAll('.cat-btn');
    boutons.forEach(btn => {
        if (btn.textContent.trim() === categorie) {
            btn.className = "cat-btn shrink-0 whitespace-nowrap active bg-[#27ae60] text-white px-5 py-2 rounded-full font-bold text-sm shadow-md transition-all";
        } else {
            btn.className = "cat-btn shrink-0 whitespace-nowrap bg-white text-gray-600 border border-gray-200 px-5 py-2 rounded-full font-bold text-sm hover:bg-gray-50 transition-all";
        }
    });
    appliquerFiltres();
}

function filtrerProduits() {
    rechercheActuelle = document.getElementById('search-bar').value.toLowerCase();
    appliquerFiltres();
}

function appliquerFiltres() {
    const container = document.getElementById('all-products-container');
    if (!container) return;
    let produitsFiltres = produitsBase;
    
    if (categorieActuelle !== 'Tout') { produitsFiltres = produitsFiltres.filter(p => p.categorie === categorieActuelle); }
    if (rechercheActuelle !== '') {
        produitsFiltres = produitsFiltres.filter(p => p.nom.toLowerCase().includes(rechercheActuelle) || p.description.toLowerCase().includes(rechercheActuelle));
    }
    if (produitsFiltres.length === 0) { container.innerHTML = `<p class="col-span-full text-center py-10 text-gray-500 text-xl">Aucun produit trouvé.</p>`; } 
    else { afficherProduits(produitsFiltres, container); }
}

/* ==========================================================
   6. AFFICHAGE DES CARTES PRODUITS (DESIGN D'ORIGINE)
   ========================================================== */
function afficherProduits(produits, container) {
    container.innerHTML = '';
    produits.forEach(product => {
        let borderClass = "border-gray-100"; 
        let promoBadge = "";
        let facturationSuffix = "";
        if (product.categorie !== 'Packs' && product.categorie !== 'Packs Sur Mesure' && product.categorie !== 'Packs Promo' && product.unite_mesure) {
            let uniteText = product.unite_mesure;
            if (uniteText === 'unite') {
                uniteText = product.quantite_mesure > 1 ? 'unités' : 'unité';
            }
            facturationSuffix = `<span class="text-[10px] text-gray-500 font-bold ml-1">(${product.quantite_mesure}${uniteText.includes('unité') ? ' ' + uniteText : uniteText})</span>`;
        }

        let priceHTML = `<div class="flex items-baseline flex-wrap"><span class="text-sm sm:text-lg whitespace-nowrap font-bold text-[#27ae60]">${product.prix} FCFA</span>${facturationSuffix}</div>`;

        if (product.en_promo == 1) {
            borderClass = "border-red-500 border-2"; 
            const prixPromo = Math.round(product.prix * (1 - (product.pourcentage_promo / 100)));
            promoBadge = `
                <div class="absolute top-2 right-2 bg-red-500 text-white font-bold text-xs py-1 px-2 rounded-full z-10">-${product.pourcentage_promo}%</div>
                <div class="hidden sm:block absolute top-2 left-2 bg-[#F9A825] text-white font-bold text-[10px] py-1 px-3 rounded-md z-10 uppercase">${product.nom_promo}</div>
            `;
            priceHTML = `
                <div class="flex flex-col">
                    <span class="text-xs line-through text-gray-400">${product.prix} FCFA</span>
                    <div class="flex items-baseline"><span class="text-sm sm:text-lg whitespace-nowrap font-bold text-red-500">${prixPromo} FCFA</span>${facturationSuffix}</div>
                </div>
            `;
        }

        let btnActionHTML = `
            <button onclick="openOptionsModal(${product.id})" class="w-full sm:w-auto shrink-0 whitespace-nowrap bg-[#27ae60] text-white font-bold py-2.5 px-4 rounded-xl hover:bg-opacity-90 transition-all shadow-md flex items-center justify-center gap-2 text-xs uppercase">
                <i class="fas fa-cart-plus"></i> Ajouter
            </button>`;

        let stockBanner = "";
        if (product.en_stock == 0 || product.en_stock === false) {
            stockBanner = `
                <div class="absolute top-2 left-2 bg-red-600 text-white font-bold text-[10px] px-2 py-1 rounded-full z-20 uppercase">Rupture</div>
            `;
            btnActionHTML = `
            <button onclick="openStockModal(${product.id})" class="bg-gray-400 text-white font-bold py-3 px-4 rounded-xl hover:bg-gray-500 transition-all shadow-md flex items-center gap-2 text-[10px] uppercase text-center w-full justify-center">
                <i class="fas fa-bell"></i> Notifier
            </button>`;
        }

        container.innerHTML += `
            <div class="group bg-white rounded-[20px] overflow-hidden flex flex-col shadow-sm hover:shadow-xl transition-all border ${borderClass} animate-fade-up relative w-full h-full">
                ${promoBadge}
                ${stockBanner}
                <div class="h-36 sm:h-48 w-full bg-gray-50 flex items-center justify-center overflow-hidden">
                    <img src="${product.image ? '/storage/' + product.image : '/logo-reussite.png'}" loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110" referrerpolicy="no-referrer">
                </div>
                <div class="p-3 sm:p-4 flex flex-col flex-grow">
                    <div class="hidden sm:flex items-center gap-2 mb-2">
                        <i class="fas fa-tag text-[#27ae60] text-[10px]"></i>
                        <span class="text-[10px] font-bold uppercase text-[#27ae60] tracking-widest">${product.categorie}</span>
                    </div>
                    <h3 class="text-sm sm:text-lg font-bold text-[#333333] uppercase mb-1 truncate">${product.nom}</h3>
                    <p class="hidden sm:block text-gray-500 text-xs mb-3 line-clamp-2 italic min-h-[2rem]">${product.description}</p>
                    <div class="flex flex-wrap justify-between items-end gap-2 mt-auto">
                        ${priceHTML}
                        ${btnActionHTML}
                    </div>
                </div>
            </div>`;
    });
}


    /* ==========================================================
   7. LOGIQUE DU POP-UP DE PERSONNALISATION
   ========================================================== */
function openOptionsModal(productId) {
    console.log("Clic détecté pour le produit : " + productId);

    // 🔍 2. RECHERCHE DU PRODUIT
    currentProductForModal = produitsBase.find(p => p.id == productId);
    if (!currentProductForModal) return;

    // 💰 3. CALCUL DU PRIX (Promo ou Normal)
    let prixDeBaseAffichage = currentProductForModal.prix;
    if (currentProductForModal.promo) { 
        prixDeBaseAffichage = Math.round(currentProductForModal.prix * (1 - (currentProductForModal.promo.pourcentage / 100))); 
    }

    // 📝 4. MISE À JOUR DU TEXTE DANS LA MODALE
    document.getElementById('modal-title').innerText = currentProductForModal.nom;
    document.getElementById('modal-base-price').innerText = prixDeBaseAffichage;
    const content = document.getElementById('modal-dynamic-content');

    // 🥩 5. LOGIQUE DYNAMIQUE (Viande / Poisson / Standard)
    if (currentProductForModal.categorie === 'Viandes et Poissons' && currentProductForModal.sous_categorie === 'viande') {
        content.innerHTML = `
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                <p class="font-bold text-sm mb-3 text-[#333333]">Préparation :</p>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer font-medium"><input type="radio" name="etat" value="vivant" onchange="buildViandeOptions()" class="w-5 h-5 accent-[#27ae60]" checked> Vivant</label>
                    <label class="flex items-center gap-2 cursor-pointer font-medium"><input type="radio" name="etat" value="abattu" onchange="buildViandeOptions()" class="w-5 h-5 accent-[#27ae60]"> Abattu / Nettoyé</label>
                </div>
            </div>
            <div id="viande-sub-options" class="space-y-4 mt-4"></div>`;
        buildViandeOptions();
    } else if (currentProductForModal.categorie === 'Viandes et Poissons' && currentProductForModal.sous_categorie === 'poisson') {
        content.innerHTML = `
            <div><label class="text-sm font-bold block mb-2 text-[#333333]">Poids (Kg)</label><input type="number" id="opt_poids" value="1" min="0.5" step="0.5" oninput="calculateModalPrice()" class="w-full p-4 border border-gray-300 rounded-xl bg-gray-50 text-lg focus:border-[#27ae60]"></div>
            <div class="mt-4"><label class="text-sm font-bold block mb-2 text-[#333333]">Nettoyage / Découpe</label><input type="text" id="opt_decoupe" placeholder="Ex: Entier nettoyé" class="w-full p-4 border border-gray-300 rounded-xl bg-gray-50 focus:border-[#27ae60]"></div>`;
        calculateModalPrice();
    } else {
        content.innerHTML = `
            <div>
                <label class="text-sm font-bold block mb-2 text-[#333333]">Quantité</label>
                <div class="flex items-center gap-4">
                    <button onclick="document.getElementById('opt_qty').stepDown(); calculateModalPrice();" class="w-12 h-12 rounded-full bg-gray-200 font-bold text-xl hover:bg-gray-300 transition-colors">-</button>
                    <input type="number" id="opt_qty" value="1" min="1" oninput="calculateModalPrice()" class="w-20 p-3 border border-gray-300 rounded-xl bg-gray-50 text-xl text-center font-bold focus:border-[#27ae60] focus:outline-none">
                    <button onclick="document.getElementById('opt_qty').stepUp(); calculateModalPrice();" class="w-12 h-12 rounded-full bg-gray-200 font-bold text-xl hover:bg-gray-300 transition-colors">+</button>
                </div>
            </div>`;
        calculateModalPrice();
    }

    // 🎥 6. AFFICHAGE
    document.getElementById('options-modal').classList.remove('hidden');
}

function buildViandeOptions() {
    const etat = document.querySelector('input[name="etat"]:checked').value;
    const sub = document.getElementById('viande-sub-options');
    let coefPromo = currentProductForModal.promo ? 1 - (currentProductForModal.promo.pourcentage / 100) : 1;

    if (etat === 'vivant') {
        const prixM = Math.round((currentProductForModal.tarifs?.male || 0) * coefPromo);
        const prixF = Math.round((currentProductForModal.tarifs?.femelle || 0) * coefPromo);
        sub.innerHTML = `
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-blue-50 p-4 rounded-xl border border-blue-200"><label class="text-sm font-bold text-blue-900 block mb-1">Mâle(s)</label><span class="text-xs text-blue-700 block mb-3 font-bold">${prixM} FCFA/tête</span><input type="number" id="opt_males" value="0" min="0" oninput="calculateModalPrice()" class="w-full p-3 border border-blue-300 rounded-lg text-center font-bold text-lg"></div>
                <div class="bg-pink-50 p-4 rounded-xl border border-pink-200"><label class="text-sm font-bold text-pink-900 block mb-1">Femelle(s)</label><span class="text-xs text-pink-700 block mb-3 font-bold">${prixF} FCFA/tête</span><input type="number" id="opt_femelles" value="0" min="0" oninput="calculateModalPrice()" class="w-full p-3 border border-pink-300 rounded-lg text-center font-bold text-lg"></div>
            </div>`;
    } else {
        const prixAbattu = Math.round((currentProductForModal.tarifs?.abattu || currentProductForModal.prix) * coefPromo);
        sub.innerHTML = `
            <div class="mb-4"><label class="text-sm font-bold block mb-1 text-[#333333]">Poids (Kg)</label><span class="text-xs text-gray-500 block mb-2 font-bold">${prixAbattu} FCFA / Kg</span><input type="number" id="opt_poids" value="1" min="0.5" step="0.5" oninput="calculateModalPrice()" class="w-full p-4 border border-gray-300 rounded-xl bg-white text-lg"></div>
            <div><label class="text-sm font-bold block mb-1 text-[#333333]">Découpe</label><input type="text" id="opt_decoupe" placeholder="Ex: Entier, coupé en 4..." class="w-full p-4 border border-gray-300 rounded-xl bg-white"></div>`;
    }
    calculateModalPrice();
}

function calculateModalPrice() {
    prixCalculeModal = 0;
    let coefPromo = currentProductForModal.promo ? 1 - (currentProductForModal.promo.pourcentage / 100) : 1;

    if (currentProductForModal.categorie === 'Viandes et Poissons' && currentProductForModal.sous_categorie === 'viande') {
        if (document.querySelector('input[name="etat"]:checked').value === 'vivant') {
            const m = parseInt(document.getElementById('opt_males').value) || 0;
            const f = parseInt(document.getElementById('opt_femelles').value) || 0;
            prixCalculeModal = (m * Math.round((currentProductForModal.tarifs?.male||0)*coefPromo)) + (f * Math.round((currentProductForModal.tarifs?.femelle||0)*coefPromo));
        } else {
            const kg = parseFloat(document.getElementById('opt_poids').value) || 0;
            prixCalculeModal = kg * Math.round((currentProductForModal.tarifs?.abattu || currentProductForModal.prix)*coefPromo);
        }
    } else if (currentProductForModal.categorie === 'Viandes et Poissons' && currentProductForModal.sous_categorie === 'poisson') {
        const kg = parseFloat(document.getElementById('opt_poids').value) || 0;
        prixCalculeModal = kg * Math.round(currentProductForModal.prix * coefPromo);
    } else {
        const qty = parseInt(document.getElementById('opt_qty').value) || 0;
        prixCalculeModal = qty * Math.round(currentProductForModal.prix * coefPromo);
    }
    document.getElementById('modal-calculated-price').innerText = prixCalculeModal + " FCFA";
}

function closeOptionsModal() { document.getElementById('options-modal').classList.add('hidden'); currentProductForModal = null; }

/* ==========================================================
   8. GESTION DU PANIER (AJOUT & AFFICHAGE)
   ========================================================== */
function confirmAddToCart() {
    if (prixCalculeModal <= 0) { alert("Veuillez sélectionner une quantité valide."); return; }
    let detailsText = ""; let quantiteLogique = 1; let optionsPanier = null;

    if (currentProductForModal.categorie === 'Viandes et Poissons' && currentProductForModal.sous_categorie === 'viande') {
        if (document.querySelector('input[name="etat"]:checked').value === 'vivant') {
            const m = parseInt(document.getElementById('opt_males').value) || 0; 
            const f = parseInt(document.getElementById('opt_femelles').value) || 0;
            detailsText = `Vivant (${m} Mâle(s), ${f} Femelle(s))`; quantiteLogique = m + f;
            optionsPanier = { type: 'viande_vivant', males: m, femelles: f };
        } else {
            const kg = parseFloat(document.getElementById('opt_poids').value) || 0; 
            const dec = document.getElementById('opt_decoupe').value || 'Entier';
            detailsText = `Abattu (${kg} kg) - Découpe: ${dec}`; quantiteLogique = 1; 
            optionsPanier = { type: 'viande_abattu', kg: kg, decoupe: dec };
        }
    } else if (currentProductForModal.categorie === 'Viandes et Poissons' && currentProductForModal.sous_categorie === 'poisson') {
        const kg = parseFloat(document.getElementById('opt_poids').value) || 0; 
        const dec = document.getElementById('opt_decoupe').value || 'Entier';
        detailsText = `${kg} kg - Découpe: ${dec}`; quantiteLogique = 1;
        optionsPanier = { type: 'poisson', kg: kg, decoupe: dec };
    } else {
        quantiteLogique = parseInt(document.getElementById('opt_qty').value) || 1; 
        detailsText = `Quantité: x${quantiteLogique}`;
        optionsPanier = { type: 'standard', qty: quantiteLogique };
    }

    cart.push({ 
        id_unique: Date.now().toString(), 
        product: currentProductForModal, 
        quantity: quantiteLogique, 
        custom_price: prixCalculeModal, 
        details: detailsText,
        options: optionsPanier
    });
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartUI();
    closeOptionsModal();
}

function removeFromCart(id) { 
    cart = cart.filter(i => i.id_unique !== id); 
    localStorage.setItem('cart', JSON.stringify(cart)); 
    updateCartUI(); 
}

function toggleCart() { document.getElementById('cart-modal').classList.toggle('hidden'); renderPanier(); }
function closeCart() { document.getElementById('cart-modal').classList.add('hidden'); }

/* ==========================================================
   9. INTERFACE DU PANIER ET SUIVI DE COMMANDE
   ========================================================== */
/* La commande suivie appartient à un compte : rien ne s'affiche si ce client n'est pas connecté. */
function clientConnecte() { return (typeof clientId !== 'undefined') ? clientId : null; }

function oublierCommandeActive() {
    ['commande_active_id', 'commande_active_statut', 'commande_active_info', 'commande_active_client']
        .forEach(cle => localStorage.removeItem(cle));
}

function idCommandeVisible() {
    const c = clientConnecte();
    return (c && localStorage.getItem('commande_active_client') === String(c)) ? localStorage.getItem('commande_active_id') : null;
}

function infoCommandeActive() {
    try { return JSON.parse(localStorage.getItem('commande_active_info')) || null; } catch (e) { return null; }
}

function renderPanier() {
    const container = document.getElementById('cart-items');
    const badge = document.getElementById('cart-count');
    const checkoutArea = document.getElementById('checkout-area');
    const idEnCours = idCommandeVisible();
    const statutActuel = localStorage.getItem('commande_active_statut') || 'En attente';
    const info = infoCommandeActive();

    if (idEnCours && cart.length === 0) {
        if (badge) {
            badge.innerHTML = '<i class="fas fa-bell animate-swing text-[10px]"></i>';
            badge.style.backgroundColor = "#F9A825";
            badge.classList.remove('hidden');
        }
        if (checkoutArea) checkoutArea.classList.add('hidden');

        const termine = (statutActuel === 'Livré' || statutActuel === 'Annulée');
        if (statutActuel === 'Livré') {
            container.innerHTML = `
                <div class="p-8 text-center space-y-4 animate-fade-up">
                    <div class="text-6xl mb-4">✅</div>
                    <h2 class="font-black text-[#27ae60] uppercase text-sm tracking-widest">Commande reçue !</h2>
                    <p class="text-[11px] text-gray-500 italic">Merci pour votre confiance.</p>
                    <button onclick="reinitialiserTout()" class="w-full bg-[#333] text-white py-4 rounded-xl font-bold uppercase text-[10px] mt-4 shadow-lg">Nouvelle commande</button>
                </div>`;
        } else if (statutActuel === 'Annulée') {
            container.innerHTML = `
                <div class="p-8 text-center space-y-4 animate-fade-up">
                    <div class="text-6xl mb-4">🚫</div>
                    <h2 class="font-black text-red-500 uppercase text-sm tracking-widest">Commande annulée</h2>
                    <button onclick="reinitialiserTout()" class="w-full bg-[#333] text-white py-4 rounded-xl font-bold uppercase text-[10px] mt-4 shadow-lg">Nouvelle commande</button>
                </div>`;
        } else {
            const label = (info && info.label) ? info.label : 'Commande reçue — en attente de prise en charge';
            const enRoute = statutActuel === 'En cours de livraison';
            const code = (info && info.code)
                ? `<div class="bg-green-50 border border-green-200 rounded-2xl p-4">
                       <p class="text-[10px] font-bold text-gray-500 uppercase mb-1">Code à donner au livreur à la réception</p>
                       <p class="text-3xl font-black tracking-[0.3em] text-[#27ae60]">${info.code}</p>
                   </div>` : '';
            const annuler = (info && info.annulable)
                ? `<button onclick="annulerCommandeActive(${info.id})" class="text-red-500 text-[11px] font-bold uppercase underline">Annuler ma commande</button>` : '';
            container.innerHTML = `
                <div class="p-8 text-center space-y-6">
                    <div class="text-5xl text-[#27ae60] ${enRoute ? 'animate-bounce' : ''}"><i class="fas ${enRoute ? 'fa-motorcycle' : 'fa-box-open'}"></i></div>
                    <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-[30px] p-6">
                        <p class="text-[10px] font-bold text-gray-400 uppercase mb-2">Suivi de votre commande</p>
                        <p class="text-base font-black text-[#27ae60] uppercase ${termine ? '' : 'animate-pulse'}">${label}</p>
                    </div>
                    ${code}
                    ${(info && info.facture) ? `<div class="flex gap-2">
                        <a href="${info.facture}" target="_blank" class="flex-1 bg-[#27ae60] text-white py-3 rounded-xl font-bold uppercase text-[11px] text-center"><i class="fas fa-file-invoice mr-2"></i>Voir la facture</a>
                        <a href="${info.pdf}" aria-label="Télécharger la facture" class="w-12 flex items-center justify-center bg-gray-800 text-white rounded-xl"><i class="fas fa-download"></i></a>
                    </div>` : ''}
                    ${annuler}
                </div>`;
        }
    } else {
        updateCartUI();
    }
}

async function annulerCommandeActive(id) {
    if (!confirm('Annuler cette commande ?')) return;
    const res = await appelJson('/commandes/' + id + '/annuler', {});
    if (res.ok) { if (typeof toast === 'function') toast(res.data.message || 'Commande annulée.', 'ok'); }
    else { alert((res.data && res.data.message) || "Annulation impossible."); }
    suivreCommande();
}

function updateCartUI() {
    const container = document.getElementById('cart-items');
    const badge = document.getElementById('cart-count');
    const totalEl = document.getElementById('cart-total');
    const checkoutArea = document.getElementById('checkout-area');
    if(!container) return;

    if (cart.length === 0) {
        container.innerHTML = `<div class="text-center py-20 opacity-30"><i class="fas fa-shopping-basket text-5xl mb-4"></i><p>Panier vide</p></div>`;
        if(badge) badge.classList.add('hidden');
        if(checkoutArea) checkoutArea.classList.add('hidden');
    } else {
        if(badge) {
            badge.classList.remove('hidden');
            badge.innerText = cart.length;
            badge.style.backgroundColor = "#27ae60";
        }
        if(checkoutArea) checkoutArea.classList.remove('hidden');
        
        container.innerHTML = '';
        let total = 0;
        cart.forEach(item => {
            total += item.custom_price;
            container.innerHTML += `
                <div class="flex gap-4 border-b border-gray-100 pb-4 mb-4 relative">
                    <img src="${item.product.image ? '/storage/' + item.product.image : '/logo-reussite.png'}" class="w-16 h-16 rounded-xl object-cover">
                    <div class="pr-8">
                        <h4 class="font-bold text-sm">${item.product.nom}</h4>
                        <p class="text-[10px] text-[#27ae60] font-bold uppercase">${item.details}</p>
                        <p class="font-black text-[#F9A825]">${item.custom_price} F</p>
                    </div>
                    <button onclick="removeFromCart('${item.id_unique}')" class="absolute top-0 right-0 text-red-200 hover:text-red-500"><i class="fas fa-trash-alt"></i></button>
                </div>`;
        });
        if(totalEl) totalEl.innerText = total + ' FCFA';
    }
}

/* ==========================================================
   10. PAIEMENT ET FINALISATION
   ========================================================== */
async function verifierSessionClient() {
    try {
        const r = await fetch('/get_user_info', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } });
        const u = await r.json();
        return !u.error;
    } catch (e) { return false; }
}

let positionCourante = null;

function chargerLeaflet() {
    if (window.L) return Promise.resolve();
    const css = document.createElement('link');
    css.rel = 'stylesheet';
    css.href = '/vendor/leaflet/leaflet.css';
    document.head.appendChild(css);
    return new Promise((ok, ko) => {
        const js = document.createElement('script');
        js.src = '/vendor/leaflet/leaflet.js';
        js.onload = ok;
        js.onerror = () => { js.remove(); ko(); };
        document.head.appendChild(js);
    });
}

/* Écran « Où livrer ? » : une épingle + un repère. Renvoie {lat, lon, repere}, ou null si fermé. */
async function choisirLieu() {
    try { await chargerLeaflet(); }
    catch (e) { alert("La carte n'a pas pu se charger. Vérifiez votre connexion et réessayez."); return null; }

    return new Promise((resolve) => {
        document.body.insertAdjacentHTML('beforeend', `
        <div id="lieu-modal" class="fixed inset-0 bg-black/70 z-[100] flex justify-center items-end sm:items-center">
            <div class="bg-white w-full max-w-md rounded-t-3xl sm:rounded-3xl p-4 shadow-2xl">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="font-black uppercase text-[#333]">Où livrer ?</h3>
                    <button type="button" id="lieu-fermer" class="text-2xl text-gray-400 px-2" aria-label="Fermer">&times;</button>
                </div>
                <p class="text-xs text-gray-500 mb-2">Touchez la carte pour poser l'épingle à l'endroit de la livraison.</p>
                <div id="lieu-carte" class="relative z-0 w-full rounded-2xl" style="height:42vh"></div>
                <button type="button" id="lieu-moi" class="w-full mt-2 border border-[#27ae60] text-[#27ae60] py-2 rounded-xl font-bold text-xs uppercase"><i class="fas fa-location-arrow mr-2"></i>Je suis sur place : ma position</button>
                <input id="lieu-repere" maxlength="150" placeholder="Repère : quartier, portail, à côté de…" class="w-full mt-2 p-3 border border-gray-200 rounded-xl text-base">
                <button type="button" id="lieu-ok" class="w-full mt-2 bg-[#27ae60] text-white py-3 rounded-xl font-bold uppercase text-sm">Valider ce lieu</button>
            </div>
        </div>`);
        const el = (id) => document.getElementById(id);
        const carte = L.map('lieu-carte').setView([BOUTIQUE_LAT, BOUTIQUE_LON], 12);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap' }).addTo(carte);
        const icone = L.divIcon({ className: '', html: '<div style="font-size:34px;line-height:1">📍</div>', iconSize: [34, 34], iconAnchor: [17, 32] });

        let epingle = null;
        const poser = (lat, lon) => {
            if (epingle) epingle.setLatLng([lat, lon]);
            else {
                epingle = L.marker([lat, lon], { icon: icone, draggable: true }).addTo(carte);
            }
        };
        carte.on('click', (ev) => poser(ev.latlng.lat, ev.latlng.lng));
        if (positionCourante) { poser(positionCourante.lat, positionCourante.lon); carte.setView([positionCourante.lat, positionCourante.lon], 16); el('lieu-repere').value = positionCourante.repere; }

        const fermer = (valeur) => { carte.remove(); el('lieu-modal').remove(); resolve(valeur); };
        el('lieu-fermer').onclick = () => fermer(null);
        el('lieu-moi').onclick = async () => {
            el('lieu-moi').disabled = true;
            const p = await positionClient();
            if (!el('lieu-modal')) return;
            el('lieu-moi').disabled = false;
            if (!p) { alert("Position introuvable. Vérifiez que la localisation est activée et autorisée, ou posez l'épingle vous-même."); return; }
            poser(p.lat, p.lon);
            carte.setView([p.lat, p.lon], 16);
        };
        el('lieu-ok').onclick = () => {
            if (!epingle) { alert("Touchez la carte pour poser l'épingle."); return; }
            const repere = el('lieu-repere').value.trim();
            if (repere.length < 3) { alert('Ajoutez un repère pour aider le livreur.'); return; }
            const point = epingle.getLatLng().wrap();
            fermer({ lat: point.lat, lon: point.lng, repere: repere });
        };
    });
}
let estimationCourante = null;
let contexteKkiapay = null;
let ecouteursKkiapay = false;

function lignesPanier() {
    return cart.map(i => ({ product_id: i.product.id, options: i.options }));
}

function lireXsrf() {
    return decodeURIComponent(((document.cookie.split('; ').find(c => c.startsWith('XSRF-TOKEN=')) || '').split('=').slice(1).join('=')) || '');
}

async function appelJson(url, corps) {
    try {
        const r = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-XSRF-TOKEN': lireXsrf() },
            body: JSON.stringify(corps)
        });
        let data = {};
        try { data = await r.json(); } catch (e) {}
        return { ok: r.ok, status: r.status, data: data };
    } catch (e) {
        return { ok: false, status: 0, data: {} };
    }
}

function messageErreur(res) {
    const d = res.data || {};
    return d.message || (d.errors ? Object.values(d.errors).flat().join(' ') : (res.status ? 'erreur ' + res.status : 'serveur injoignable'));
}

async function handleCheckout() {
    if (cart.length === 0) return;
    if (typeof isConnected === 'undefined' || isConnected === false) { window.location.href = '/connexion'; return; }
    if (!(await verifierSessionClient())) {
        window.location.href = '/connexion?compte=client';
        return;
    }
    if (cart.some(i => !i.options)) {
        cart = []; localStorage.setItem('cart', '[]'); updateCartUI();
        alert("Votre panier datait d'une ancienne version du site : il a été vidé. Merci de le recomposer.");
        return;
    }

    // 1. Lieu de livraison choisi sur la carte, AVANT le paiement
    const lieu = await choisirLieu();
    if (!lieu) return;
    positionCourante = lieu;

    // 2. Montants exacts calculés par le serveur
    const res = await appelJson('/commande/estimation', {
        lignes: lignesPanier(),
        latitude: positionCourante ? positionCourante.lat : null,
        longitude: positionCourante ? positionCourante.lon : null
    });
    if (!res.ok) { alert(messageErreur(res)); return; }
    estimationCourante = res.data;
    const e = estimationCourante;
    const libelleLivraison = e.position ? `Livraison (${e.distance} km)` : 'Livraison';

    const ancien = document.getElementById('payment-choice-modal');
    if (ancien) ancien.remove();
    document.body.insertAdjacentHTML('beforeend', `
        <div id="payment-choice-modal" class="fixed inset-0 bg-black/70 backdrop-blur-sm z-[100] flex justify-center items-center p-4">
            <div class="bg-white w-full max-w-sm rounded-[30px] p-8 shadow-2xl relative">
                <button onclick="fermerChoixPaiement()" class="absolute top-4 right-5 text-gray-400 hover:text-red-500 text-2xl">&times;</button>
                <h3 class="text-lg font-black uppercase text-center mb-4 text-[#333]">Finaliser la commande</h3>
                <div class="text-sm bg-gray-50 rounded-2xl p-4 mb-4 space-y-2">
                    <div class="flex justify-between"><span>Articles</span><b>${e.sous_total} F</b></div>
                    <div class="flex justify-between"><span>${libelleLivraison}</span><b>${e.position ? e.frais + ' F' : 'prix du livreur'}</b></div>
                    <div class="flex justify-between border-t pt-2 mt-2 text-base"><span class="font-bold">Total</span><b class="text-[#27ae60]">${e.total} F</b></div>
                </div>
                <div class="text-[12px] bg-green-50 border border-green-200 rounded-2xl p-4 mb-5 space-y-1 text-left">
                    <p><i class="fas fa-mobile-alt text-green-600 mr-1"></i> <b>Maintenant, en ligne :</b> ${e.a_payer_en_ligne} F (les articles)</p>
                    <p><i class="fas fa-motorcycle text-green-600 mr-1"></i> <b>Au livreur, en espèces :</b> ${e.position ? e.livraison_en_especes + ' F (sa livraison)' : 'sa livraison, au prix qu\'il fixera'}</p>
                </div>
                <label class="flex gap-2 items-start text-[12px] mb-4 cursor-pointer">
                    <input type="checkbox" id="accord-remboursement" class="mt-1 w-4 h-4 shrink-0">
                    <span>J'accepte : je peux annuler tant que la préparation n'a pas commencé. Pour un remboursement, je fais ma réclamation depuis la page <a href="/contact" target="_blank" class="underline font-bold">Contact</a>.</span>
                </label>
                <button onclick="lancerPaiementMobileMoney()" class="w-full bg-[#27ae60] text-white py-4 rounded-xl font-bold uppercase text-xs mb-3 shadow-lg"><i class="fas fa-mobile-alt mr-2"></i> Payer les articles (${e.a_payer_en_ligne} F)</button>
                ${(typeof paiementLivraison !== 'undefined' && paiementLivraison && e.paiement_livraison_possible)
                    ? `<button onclick="accordDonne() && finaliserLaCommande('livraison')" class="w-full bg-[#333] text-white py-4 rounded-xl font-bold uppercase text-xs shadow-lg"><i class="fas fa-hand-holding-usd mr-2"></i> Tout payer à la livraison</button>` : ''}
            </div>
        </div>`);
}

function fermerChoixPaiement() {
    const m = document.getElementById('payment-choice-modal');
    if (m) m.remove();
}

function accordDonne() {
    const c = document.getElementById('accord-remboursement');
    if (c && c.checked) return true;
    alert("Cochez la case d'accord avant de continuer.");
    return false;
}

function lancerPaiementMobileMoney() {
    if (!accordDonne()) return;
    const e = estimationCourante;
    if (!e) return;
    fermerChoixPaiement();
    contexteKkiapay = { envoye: false };

    if (!ecouteursKkiapay) {
        // Seul le signal « success » de Kkiapay compte : fermer la fenêtre ne vaut PAS paiement.
        addKkiapayListener('success', (response) => {
            const widget = document.querySelector('iframe[src*="kkiapay"]');
            if (widget) widget.remove();
            if (contexteKkiapay && !contexteKkiapay.envoye) {
                contexteKkiapay.envoye = true;
                finaliserLaCommande('mobile_money', response.transactionId);
            }
        });
        addKkiapayListener('failed', () => {
            if (typeof toast === 'function') toast("Paiement échoué : aucune commande n'a été enregistrée.", 'urgent');
        });
        ecouteursKkiapay = true;
    }
    if (!window.KKIAPAY_CONFIG || !window.KKIAPAY_CONFIG.publicKey) {
        console.error("Configuration publique Kkiapay absente.");
        alert("Configuration du paiement indisponible. Contactez l'administrateur.");
        return;
    }


    openKkiapayWidget({
        amount: e.a_payer_en_ligne,
        position: "center",
        data: "Commande La Réussite",
        key: window.KKIAPAY_CONFIG.publicKey,
        sandbox: window.KKIAPAY_CONFIG.sandbox
    });
}

async function finaliserLaCommande(mode, transactionId) {
    const e = estimationCourante;
    if (!e) { alert("La session de commande a expiré, merci de recommencer."); return; }
    fermerChoixPaiement();

    const commandeID = Date.now().toString();
    const payeEnLigne = (mode === 'mobile_money');

    const res = await appelJson('/sauvegarder_commande', {
        reference: commandeID,
        lignes: lignesPanier(),
        latitude: positionCourante ? positionCourante.lat : null,
        longitude: positionCourante ? positionCourante.lon : null,
        repere: positionCourante ? positionCourante.repere : null,
        mode: mode,
        transaction_id: payeEnLigne ? (transactionId || null) : null,
        total_attendu: e.total
    });

    const enregistree = res.ok;
    if (!enregistree) {
        if (payeEnLigne) {
            alert("Votre paiement est bien passé mais la commande n'a PAS été enregistrée sur le site (" + messageErreur(res) + "). Envoyez le message WhatsApp qui va s'ouvrir, avec la référence #" + commandeID + ", pour que la boutique traite votre commande.");
        } else {
            alert("Votre commande n'a pas pu être enregistrée (" + messageErreur(res) + "). Rien n'a été envoyé ni payé.");
            return;
        }
    }

    const rep = res.data || {};
    const totalFinal = rep.total || e.total;

    if (enregistree) {
        localStorage.setItem('commande_active_id', commandeID);
        localStorage.setItem('commande_active_statut', 'En attente');
        localStorage.setItem('commande_active_client', String(clientConnecte()));
        localStorage.removeItem('commande_active_info');
    }

    let entete = payeEnLigne ? `✅ *COMMANDE PAYÉE (KKIAPAY)*` : `🧾 *BON DE COMMANDE*`;
    let message = `${entete}\n`;
    message += `🆔 Commande : #${rep.id || commandeID}\n`;
    message += `🛒 Articles : ${e.sous_total} F\n`;
    message += `🛵 Livraison ${e.position ? '(' + e.distance + ' km) : ' + e.frais + ' F' : ': prix fixé par le livreur'} — à remettre en espèces au livreur\n`;
    message += `💰 *TOTAL : ${totalFinal} FCFA*\n\n`;
    message += payeEnLigne ? `📍 Articles payés par Mobile Money (${e.a_payer_en_ligne} F)${rep.a_verifier ? ' (⚠️ paiement à vérifier)' : ''}` : `📍 Articles + livraison à payer en espèces à la livraison`;

    cart = [];
    localStorage.removeItem('cart');

    const whatsappUrl = `https://wa.me/2290167424373?text=${encodeURIComponent(message)}`;
    if (payeEnLigne) {
        // Après paiement en ligne : un bouton cliqué par l'utilisateur évite le blocage des fenêtres.
        document.body.insertAdjacentHTML('beforeend', `
        <div id="whatsapp-modal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-[110] flex justify-center items-center p-4">
            <div class="bg-white w-full max-w-sm rounded-[30px] p-8 text-center shadow-2xl border-t-8 border-[#25D366]">
                <div class="text-6xl mb-4">✅</div>
                <h3 class="text-xl font-black uppercase mb-2 text-[#333]">Paiement réussi !</h3>
                <p class="text-sm text-gray-600 mb-6">Cliquez pour confirmer votre commande via WhatsApp</p>
                <a href="${whatsappUrl}" target="_blank" onclick="document.getElementById('whatsapp-modal').remove(); setTimeout(()=>location.reload(), 300);" class="block w-full bg-[#25D366] text-white py-4 rounded-xl font-bold uppercase text-sm shadow-lg">
                    <i class="fab fa-whatsapp mr-2"></i> Ouvrir WhatsApp
                </a>
                <button onclick="document.getElementById('whatsapp-modal').remove(); location.reload();" class="mt-4 text-xs text-gray-400 font-bold uppercase">Fermer</button>
            </div>
        </div>`);
    } else {
        window.open(whatsappUrl, '_blank');
        setTimeout(() => { location.reload(); }, 500);
    }
}



/* ==========================================================
   11. INITIALISATION ET SURVEILLANCE LIVE
   ========================================================== */
function reinitialiserTout() {
    localStorage.clear();
    location.reload();
}

document.addEventListener('DOMContentLoaded', () => {
    injecterNavigation();
    injecterModalOptions();
    chargerProduits();
    renderPanier();
    if(typeof marquerPageActive === 'function') marquerPageActive();
    if(typeof injecterBulleWhatsApp === 'function') injecterBulleWhatsApp();
    if(typeof activerMenuMobile === 'function') activerMenuMobile();
});

async function suivreCommande() {
    if (!clientConnecte()) return;
    const ref = localStorage.getItem('commande_active_id');
    if (!ref) return;
    try {
        const res = await fetch('/mes_commandes/etat', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;
        const data = await res.json();
        const cmd = (data.commandes || []).find(c => c.reference === ref);
        if (!cmd) { // commande d'un autre compte resté sur cet appareil
            oublierCommandeActive();
            renderPanier();
            return;
        }
        const nouveauProprietaire = localStorage.getItem('commande_active_client') !== String(clientConnecte());
        localStorage.setItem('commande_active_client', String(clientConnecte()));

        const avant = localStorage.getItem('commande_active_info');
        const apres = JSON.stringify(cmd);
        if (avant === apres && !nouveauProprietaire) return;

        const ancienStatut = localStorage.getItem('commande_active_statut');
        localStorage.setItem('commande_active_info', apres);
        localStorage.setItem('commande_active_statut', cmd.status);
        if (cmd.status !== ancienStatut && typeof notifier === 'function') {
            notifier(cmd.label + (cmd.code && cmd.status === 'En cours de livraison' ? ' — code : ' + cmd.code : ''), { type: cmd.status === 'Livré' ? 'ok' : 'info' });
        }
        renderPanier();
    } catch (e) {}
}
setInterval(suivreCommande, 5000);
document.addEventListener('DOMContentLoaded', suivreCommande);


function injecterNavigation() {
    const navContainer = document.querySelector('nav');
    if (!navContainer) return;

    // 1. Détecter la page actuelle
    const path = window.location.pathname;

    // 2. Définir les onglets
    const liens = [
        { nom: 'Accueil', url: '/' },
        { nom: 'Produits', url: '/produits' },
        { nom: 'Promos', url: '/promos', special: 'text-red-500 animate-pulse' },
        { nom: 'À Propos', url: '/apropos' },
        { nom: 'Contact', url: '/contact' }
    ];

    // 3. Construire le HTML des onglets
    let htmlContent = '';
    liens.forEach(lien => {
        const estCourant = (path === lien.url);
        let classes;
        if (lien.special) {
            // Promos : toujours rouge, sur toutes les pages
            classes = 'text-red-500 hover:text-red-700 animate-pulse' + (estCourant ? ' border-b-2 border-red-500' : '');
        } else {
            classes = estCourant ? 'text-[#27ae60] border-b-2 border-[#27ae60]' : 'text-gray-600 hover:text-[#27ae60]';
        }
        htmlContent += `<a href="${lien.url}" class="whitespace-nowrap pb-1 transition-all font-bold ${classes}">${lien.nom}</a>`;
    });

    // 4. Ajouter le SÉPARATEUR pour éloigner la zone de connexion
    htmlContent += `<div class="h-6 w-[1px] bg-gray-200 mx-1 xl:mx-6 hidden md:block"></div>`;

    // 5. Zone de connexion (en utilisant la variable isConnected qu'on a créée)
    const roleActif = (typeof userRole !== 'undefined') ? userRole : '';
    if (typeof isConnected !== 'undefined' && isConnected && (roleActif === 'livreur' || roleActif === 'admin')) {
        const cible = roleActif === 'admin' ? '/admin' : '/livreur';
        const libelle = roleActif === 'admin' ? 'Espace Admin' : 'Espace Livreur';
        htmlContent += `
            <a href="${cible}" class="flex items-center gap-3 bg-gray-50 px-3 py-1 rounded-full border border-gray-100">
                <div class="w-8 h-8 bg-[#27ae60] text-white rounded-full flex items-center justify-center font-black shadow-sm text-xs">${userInitial || 'U'}</div>
                <span class="text-[10px] font-bold text-gray-400 uppercase hidden sm:block">${libelle}</span>
            </a>`;
    } else if (typeof isConnected !== 'undefined' && isConnected) {
        // Menu si connecté (avec l'initiale)
        htmlContent += `
            <div class="flex items-center gap-3 bg-gray-50 px-3 py-1 rounded-full border border-gray-100 cursor-pointer" onclick="openProfile()">
                <div class="w-9 h-9 bg-[#27ae60] text-white rounded-full flex items-center justify-center shadow-sm">
                    <i class="fas fa-user"></i>
                </div>
                <span id="nav-prenom" class="text-sm font-bold text-gray-700 normal-case max-w-[8rem] truncate"></span>
                <i class="fas fa-chevron-down text-[10px] text-gray-500"></i>
            </div>`;
    } else {
        // Boutons Inscription et Connexion ÉLOIGNÉS
        htmlContent += `
            <div class="flex items-center gap-6">
                <a href="/inscription" class="text-gray-400 hover:text-gray-800 transition-colors lowercase italic text-xs">S'inscrire</a>
                <a href="/connexion" class="bg-[#27ae60] text-white px-8 py-2.5 rounded-full shadow-lg hover:scale-105 transition-all text-xs font-bold uppercase tracking-widest">Connexion</a>
            </div>`;
    }

    navContainer.innerHTML = htmlContent;
    // textContent : un prénom saisi par un client ne doit jamais être lu comme du code
    const prenom = document.getElementById('nav-prenom');
    if (prenom) prenom.textContent = (typeof userName !== 'undefined' && userName) || 'Mon compte';
    navContainer.className = "hidden lg:flex items-center gap-4 xl:gap-8 font-bold text-sm uppercase";
}



/* ==========================================================
   12. Gerer le profil utilisateur et les commandes en cours (BASIQUE)
   ========================================================== */


   async function openProfile() {
    const drawer = document.getElementById('profile-drawer');
    const overlay = document.getElementById('profile-overlay');
    
    // 1. Affichage du panneau
    drawer.classList.remove('translate-x-full');
    overlay.classList.remove('hidden');

    // 2. Récupération des infos via un petit fichier PHP
    try {
        const response = await fetch('/get_user_info');
        const user = await response.json();

        if(user.error) {
            window.location.href = '/connexion';
            return;
        }

        // 3. Mise à jour du design
        document.getElementById('prof-nom').innerText = user.nom;
        document.getElementById('prof-email').innerText = user.email;
        document.getElementById('prof-tel').innerText = user.telephone || 'Non renseigné';
        document.getElementById('prof-initial').innerText = user.nom.charAt(0).toUpperCase();
        
    } catch (error) {
        console.error("Erreur profil:", error);
    }
}

function closeProfile() {
    const drawer = document.getElementById('profile-drawer');
    if (drawer) {
        drawer.classList.add('translate-x-full');
    }
    document.getElementById('profile-overlay').classList.add('hidden');
}

/* ==========================================================
   14. MODALE DE RUPTURE DE STOCK
   ========================================================== */
function openStockModal(productId) {
    const product = produitsBase.find(p => p.id == productId);
    if (!product) return;

    const modalHTML = `
    <div id="stock-notify-modal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-[200] flex justify-center items-center p-4">
        <div class="bg-white w-full max-w-sm rounded-[30px] p-8 shadow-2xl border-t-8 border-red-500 relative">
            <button onclick="document.getElementById('stock-notify-modal').remove()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 text-2xl">&times;</button>
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-red-100 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl shadow-inner"><i class="fas fa-bell"></i></div>
                <h3 class="text-lg font-black uppercase text-gray-800 tracking-widest">Rupture de Stock</h3>
                <p class="text-xs text-gray-500 mt-2 font-medium">Vous souhaitez être alerté du retour de <strong class="text-[#27ae60]">${product.nom}</strong> ?</p>
            </div>
            
            <form onsubmit="event.preventDefault(); alert('Votre demande a bien été enregistrée ! Nous vous contacterons dès que le produit sera disponible.'); document.getElementById('stock-notify-modal').remove();" class="space-y-4">
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Email</label>
                    <input type="email" placeholder="votre@email.com" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:border-[#27ae60] focus:ring-2 focus:ring-[#27ae60]/20 text-sm">
                </div>
                <div class="text-center text-[10px] font-bold text-gray-400 uppercase">OU</div>
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Téléphone (WhatsApp)</label>
                    <input type="tel" placeholder="+229 XX XX XX XX" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:border-[#27ae60] focus:ring-2 focus:ring-[#27ae60]/20 text-sm">
                </div>
                <button type="submit" class="w-full bg-[#27ae60] hover:bg-[#219653] text-white py-4 rounded-xl font-bold uppercase text-xs shadow-lg transition-colors mt-2">M'avertir de la disponibilité</button>
            </form>
        </div>
    </div>`;
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}