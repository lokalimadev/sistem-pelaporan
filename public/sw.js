self.addEventListener('push', function (e) {
    if (!(self.Notification && self.Notification.permission === 'granted')) {
        return;
    }

    if (e.data) {
        var msg = e.data.json();
        e.waitUntil(self.registration.showNotification(msg.title, {
            body: msg.body,
            icon: msg.icon || 'https://cdn-icons-png.flaticon.com/512/3063/3063822.png',
            actions: msg.actions || [],
            data: { url: msg.url }
        }));
    }
});

self.addEventListener('notificationclick', function(event) {
    event.notification.close();
    
    // Buka URL yang dikirim lewat data
    if (event.notification.data && event.notification.data.url) {
        event.waitUntil(
            clients.openWindow(event.notification.data.url)
        );
    }
});
