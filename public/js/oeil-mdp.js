// Ajoute un œil (voir / cacher) à tous les champs mot de passe qui n'en ont pas déjà un.
(function () {
    const oeil = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>';

    document.querySelectorAll('input[type="password"]').forEach(function (champ) {
        if (champ.parentElement.querySelector('[onclick^="toggle"]')) return;

        const boite = document.createElement('div');
        boite.style.position = 'relative';
        // La largeur dans la grille doit suivre la boîte, pas le champ
        if (champ.classList.contains('md:col-span-2')) boite.classList.add('md:col-span-2');
        champ.parentNode.insertBefore(boite, champ);
        boite.appendChild(champ);
        champ.style.paddingRight = '44px';

        const bouton = document.createElement('button');
        bouton.type = 'button';
        bouton.style.cssText = 'position:absolute;right:6px;top:50%;transform:translateY(-50%);padding:8px;color:#9ca3af;background:none;border:0;cursor:pointer';
        const afficher = function (visible) {
            champ.type = visible ? 'text' : 'password';
            bouton.innerHTML = oeil + (visible ? '<path d="M4 4l16 16"/>' : '') + '</svg>';
            bouton.setAttribute('aria-label', visible ? 'Cacher le mot de passe' : 'Voir le mot de passe');
        };
        afficher(false);
        bouton.addEventListener('click', function () { afficher(champ.type === 'password'); });
        // On recache avant l'envoi
        if (champ.form) champ.form.addEventListener('submit', function () { afficher(false); });
        boite.appendChild(bouton);
    });
})();
