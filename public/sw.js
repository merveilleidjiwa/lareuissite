/* Service worker des notifications : obligatoire pour en afficher sur Android. Aucun cache. */
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', e => e.waitUntil(self.clients.claim()));
self.addEventListener('notificationclick', e => {
    e.notification.close();
    const url = (e.notification.data && e.notification.data.url) || '/';
    e.waitUntil(self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then(liste => {
        const ouverte = liste.find(c => c.url === url);
        return ouverte ? ouverte.focus() : self.clients.openWindow(url);
    }));
});
