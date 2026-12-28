/* Notifications de La Réussite : bulle à l'écran + notification de l'appareil (avec son son habituel). */
(function () {
    const possible = window.isSecureContext && 'Notification' in window && 'serviceWorker' in navigator;
    if (possible) navigator.serviceWorker.register('/sw.js').catch(() => {});

    function coupees() { try { return localStorage.getItem('notif') === 'off'; } catch (e) { return false; } }
    function regler(active) { try { localStorage.setItem('notif', active ? 'on' : 'off'); } catch (e) {} }

    function afficherSysteme(message, type) {
        if (!possible || Notification.permission !== 'granted' || coupees()) return;
        navigator.serviceWorker.ready.then(reg => reg.showNotification('La Réussite', {
            body: message,
            icon: '/logo-reussite.png',
            tag: 'reussite-' + Date.now(),
            vibrate: type === 'urgent' ? [300, 150, 300, 150, 300] : [200],
            requireInteraction: type === 'urgent',
            data: { url: location.href }
        })).catch(() => {});
    }

    window.toast = function (message, type) {
        let zone = document.getElementById('zone-toasts');
        if (!zone) {
            zone = document.createElement('div');
            zone.id = 'zone-toasts';
            zone.style.cssText = 'position:fixed;top:16px;right:16px;z-index:9999;display:flex;flex-direction:column;gap:8px;max-width:340px';
            document.body.appendChild(zone);
        }
        const t = document.createElement('div');
        const couleur = type === 'urgent' ? '#e67e22' : (type === 'ok' ? '#27ae60' : '#2c3e50');
        t.style.cssText = 'background:' + couleur + ';color:#fff;padding:12px 16px;border-radius:14px;font:600 13px system-ui,sans-serif;box-shadow:0 10px 25px rgba(0,0,0,.25)';
        t.textContent = message;
        zone.appendChild(t);
        setTimeout(() => t.remove(), 8000);
    };

    window.notifier = function (message, options) {
        const type = (options && options.type) || 'info';
        window.toast(message, type);
        afficherSysteme(message, type);
    };

    /**
     * Avec un élément (pages profil) : un interrupteur.
     * Sans argument : petite question en bas de page, seulement si la personne n'a encore rien répondu.
     */
    window.proposerNotifications = function (conteneur) {
        if (conteneur) return interrupteur(conteneur);
        if (!possible || Notification.permission !== 'default' || coupees()) return;
        try { if (sessionStorage.getItem('notif_plus_tard')) return; } catch (e) {}

        const boite = document.createElement('div');
        boite.style.cssText = 'position:fixed;left:12px;right:12px;bottom:12px;z-index:9998;max-width:360px;margin:0 auto;display:flex;align-items:center;gap:8px;background:#333;color:#fff;padding:10px 14px;border-radius:999px;font:600 13px system-ui,sans-serif;box-shadow:0 8px 24px rgba(0,0,0,.35)';
        boite.innerHTML = '<span style="flex:1">🔔 Activer les alertes ?</span>'
            + '<button type="button" style="background:#27ae60;border-radius:999px;padding:7px 14px;font-weight:700">Activer</button>'
            + '<button type="button" aria-label="Plus tard" style="padding:4px 6px">✕</button>';
        const [oui, non] = boite.querySelectorAll('button');
        oui.onclick = () => { regler(true); Notification.requestPermission().then(() => boite.remove()); };
        non.onclick = () => { try { sessionStorage.setItem('notif_plus_tard', '1'); } catch (e) {} boite.remove(); };
        document.body.appendChild(boite);
    };

    function interrupteur(zone) {
        if (!document.getElementById('style-bascule')) {
            const st = document.createElement('style');
            st.id = 'style-bascule';
            st.textContent = '.bascule{appearance:none;-webkit-appearance:none;flex:none;width:46px;height:26px;border-radius:99px;background:#9ca3af;position:relative;cursor:pointer;transition:background .2s}'
                + '.bascule::after{content:"";position:absolute;top:3px;left:3px;width:20px;height:20px;border-radius:50%;background:#fff;transition:left .2s}'
                + '.bascule:checked{background:#27ae60}.bascule:checked::after{left:23px}.bascule:disabled{opacity:.5;cursor:not-allowed}';
            document.head.appendChild(st);
        }
        zone.innerHTML = '<label style="display:flex;justify-content:space-between;align-items:center;gap:12px;font-weight:700;font-size:14px;cursor:pointer">'
            + '<span><i class="fas fa-bell" style="margin-right:8px"></i>Notifications</span>'
            + '<input type="checkbox" role="switch" class="bascule"></label>'
            + '<p style="font-size:12px;opacity:.7;margin-top:6px"></p>';
        const caseNotif = zone.querySelector('input'), aide = zone.querySelector('p');

        function dessiner() {
            const etat = possible ? Notification.permission : 'impossible';
            caseNotif.checked = etat === 'granted' && !coupees();
            caseNotif.disabled = etat === 'denied' || etat === 'impossible';
            aide.textContent = etat === 'denied' ? 'Bloquées : icône à gauche de l\'adresse → Notifications → Autoriser.'
                : (etat === 'impossible' ? 'Indisponibles sur ce navigateur.' : '');
        }
        caseNotif.addEventListener('change', async () => {
            regler(caseNotif.checked);
            if (caseNotif.checked) {
                if (Notification.permission === 'default') await Notification.requestPermission();
                window.notifier('Notifications activées.', { type: 'ok' });
            }
            dessiner();
        });
        document.addEventListener('visibilitychange', dessiner);
        dessiner();
    }
})();
