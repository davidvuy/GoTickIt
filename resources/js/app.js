// Service worker registreren (nodig om de app te kunnen installeren)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch((error) => {
            console.warn('Service worker kon niet starten', error);
        });
    });
}
