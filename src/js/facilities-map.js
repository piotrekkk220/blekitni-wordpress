import defaultLocations from '../../assets/blocks/facilities-map/locations.json';
import { readPrivacy, savePrivacy } from './privacy-preferences';
if (window.L)
  document.querySelectorAll('[data-facilities-map]').forEach((element) => {
    let locations;
    try {
      locations = element.dataset.locations ? JSON.parse(element.dataset.locations) : defaultLocations;
    } catch {
      return;
    }
    if (!Array.isArray(locations) || !locations.length) return;
    let map;
    const start = () => {
      if (map) return;
      element.replaceChildren();
      map = window.L.map(element, { scrollWheelZoom: false, zoomControl: true });
      window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution:
          '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
      }).addTo(map);
      const bounds = [];
      locations.forEach((location, index) => {
        const lat = Number(location.lat),
          lng = Number(location.lng);
        if (!Number.isFinite(lat) || !Number.isFinite(lng) || Math.abs(lat) > 90 || Math.abs(lng) > 180)
          return;
        const popup = document.createElement('div'),
          title = document.createElement('strong'),
          link = document.createElement('a');
        title.textContent = location.name;
        link.textContent = location.address;
        try {
          const url = new URL(location.googleMapsUrl);
          if (['http:', 'https:'].includes(url.protocol)) link.href = url.href;
        } catch {
          /* Invalid links remain plain text. */
        }
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        link.className = 'facilities-map-link';
        popup.append(title, document.createElement('br'), link);
        const icon = window.L.divIcon({
          className: 'facilities-map-marker',
          html: '<span>' + (index + 1) + '</span>',
          iconSize: [34, 34],
          iconAnchor: [17, 34],
          popupAnchor: [0, -34],
        });
        window.L.marker([lat, lng], { icon }).addTo(map).bindPopup(popup);
        bounds.push([lat, lng]);
      });
      if (bounds.length) map.fitBounds(bounds, { padding: [32, 32], maxZoom: 13 });
      setTimeout(() => map.invalidateSize(), 100);
    };
    const stop = () => {
      if (map) {
        map.remove();
        map = null;
      }
      element.replaceChildren();
      const panel = document.createElement('div'),
        text = document.createElement('p'),
        button = document.createElement('button');
      panel.className = 'map-consent';
      text.textContent =
        'Mapa pochodzi z OpenStreetMap. Jej włączenie połączy przeglądarkę z serwerami dostawcy mapy. Zgodę możesz wycofać w ustawieniach ciasteczek.';
      button.type = 'button';
      button.textContent = 'Zgadzam się - włącz mapę';
      button.addEventListener('click', () => {
        if (savePrivacy(true)) start();
        else
          text.textContent =
            'Ustawienia zgody nie są jeszcze dostępne. Spróbuj ponownie po załadowaniu strony.';
      });
      panel.append(text, button);
      element.append(panel);
    };
    document.addEventListener('blekitni:privacy', (event) => (event.detail.externalMedia ? start() : stop()));
    if (readPrivacy().externalMedia) start();
    else stop();
  });
