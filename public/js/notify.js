/* Notifications de La Réussite : bulle à l'écran + son (généré, aucun fichier audio). */
(function () {
    let ctx = null;

    function debloquer() {
        try {
            ctx = ctx || new (window.AudioContext || window.webkitAudioContext)();
            if (ctx.state === 'suspended') ctx.resume();
            const invite = document.getElementById('invite-son');
            if (invite && ctx.state === 'running') invite.remove();
        } catch (e) {}
    }
    // Les navigateurs n'autorisent le son qu'après un premier clic ou une touche sur la page.
    ['click', 'keydown', 'touchstart'].forEach(ev => document.addEventListener(ev, debloquer, { passive: true }));

    window.bip = function (type) {
        try { if (localStorage.getItem('son_alertes') === 'off') return; } catch (e) {}
        debloquer();
        if (!ctx || ctx.state !== 'running') return;
        const notes = type === 'urgent' ? [880, 1175, 880, 1175, 880] : [660, 880];
        let t = ctx.currentTime;
        notes.forEach(freq => {
            const o = ctx.createOscillator(), g = ctx.createGain();
            o.type = 'sine'; o.frequency.value = freq;
            o.connect(g); g.connect(ctx.destination);
            g.gain.setValueAtTime(0.0001, t);
            g.gain.exponentialRampToValueAtTime(0.4, t + 0.02);
            g.gain.exponentialRampToValueAtTime(0.0001, t + 0.22);
            o.start(t); o.stop(t + 0.25);
            t += 0.27;
        });
    };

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
        const o = Object.assign({ son: true, type: 'info' }, options || {});
        window.toast(message, o.type);
        if (o.son) window.bip(o.type);
    };

    /** À appeler sur les pages « temps réel » : propose d'activer le son tant qu'il est bloqué. */
    window.inviterAuSon = function () {
        if (ctx && ctx.state === 'running') return;
        if (document.getElementById('invite-son')) return;
        const b = document.createElement('div');
        b.id = 'invite-son';
        b.textContent = '🔇 Cliquez n\'importe où sur la page pour activer le son des alertes';
        b.style.cssText = 'position:fixed;bottom:16px;left:16px;z-index:9999;background:#333;color:#fff;padding:10px 14px;border-radius:999px;font:600 12px system-ui,sans-serif;box-shadow:0 8px 20px rgba(0,0,0,.3)';
        document.body.appendChild(b);
    };
})();
