// ============================================================
// RuangHadir — Google Maps integration.
// Renders office locations and employee positions on a map.
// The Maps JavaScript API is loaded in the layout <head> only when
// config('services.google_maps.key') is present. When the key is
// missing, the [data-map] element keeps its textual fallback.
// ============================================================

const maps = new WeakMap();

function markerIcon(color) {
    if (!window.google || !window.google.maps) return undefined;
    return {
        path: window.google.maps.SymbolPath.BACKWARD_CLOSED_ARROW,
        fillColor: color || '#642F3B',
        fillOpacity: 1,
        strokeColor: '#ffffff',
        strokeWeight: 1,
        scale: 6,
    };
}

function parseMarkers(raw) {
    if (!raw) return [];
    try {
        const parsed = JSON.parse(raw);
        return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
        return [];
    }
}

function initOne(el) {
    if (!window.google || !window.google.maps) return;
    if (maps.has(el)) return; // already initialized

    const lat = parseFloat(el.dataset.lat);
    const lng = parseFloat(el.dataset.lng);
    if (Number.isNaN(lat) || Number.isNaN(lng)) return;

    const zoom = parseInt(el.dataset.zoom || '16', 10);
    const center = { lat, lng };

    const map = new window.google.maps.Map(el, {
        center,
        zoom,
        mapTypeControl: false,
        streetViewControl: false,
        fullscreenControl: true,
        clickableIcons: false,
    });

    const fallback = el.parentElement ? el.parentElement.querySelector('.map-fallback') : null;
    if (fallback) fallback.style.display = 'none';

    // Office / center marker
    new window.google.maps.Marker({
        position: center,
        map,
        title: el.dataset.title || 'Lokasi Kantor',
        icon: markerIcon('#642F3B'),
    });

    // Geofence radius circle
    const radius = parseFloat(el.dataset.radius);
    if (!Number.isNaN(radius) && radius > 0) {
        new window.google.maps.Circle({
            map,
            center,
            radius,
            fillColor: '#642F3B',
            fillOpacity: 0.08,
            strokeColor: '#642F3B',
            strokeOpacity: 0.4,
            strokeWeight: 1,
        });
    }

    // Additional markers (e.g. employee check-in / check-out points)
    parseMarkers(el.dataset.markers).forEach((m) => {
        const mlat = parseFloat(m.lat);
        const mlng = parseFloat(m.lng);
        if (Number.isNaN(mlat) || Number.isNaN(mlng)) return;
        new window.google.maps.Marker({
            position: { lat: mlat, lng: mlng },
            map,
            title: m.title || '',
            icon: markerIcon(m.color || '#1A73E8'),
        });
    });

    // Click-to-set coordinates (office location form)
    if (el.dataset.clickable === '1') {
        const latInput = el.dataset.latInput ? document.querySelector(el.dataset.latInput) : null;
        const lngInput = el.dataset.lngInput ? document.querySelector(el.dataset.lngInput) : null;
        map.addListener('click', (e) => {
            if (!e.latLng) return;
            const la = e.latLng.lat();
            const ln = e.latLng.lng();
            if (latInput) latInput.value = la.toFixed(7);
            if (lngInput) lngInput.value = ln.toFixed(7);
            map.setCenter({ lat: la, lng: ln });
        });
    }

    maps.set(el, { map });
}

function initMaps() {
    document.querySelectorAll('[data-map]').forEach(initOne);
}

// Employee live position (attendance page). Called from attendance.js.
function setEmployeePosition(lat, lng, accuracy) {
    const el = document.getElementById('attendance-map');
    if (!el || !window.google || !window.google.maps) return;
    const entry = maps.get(el);
    if (!entry) return;
    const { map } = entry;

    if (entry.employeeMarker) entry.employeeMarker.setMap(null);
    if (entry.accuracyCircle) entry.accuracyCircle.setMap(null);

    const pos = { lat, lng };
    entry.employeeMarker = new window.google.maps.Marker({
        position: pos,
        map,
        title: 'Posisi Anda',
        icon: markerIcon('#1A73E8'),
        zIndex: 10,
    });

    if (accuracy && accuracy > 0) {
        entry.accuracyCircle = new window.google.maps.Circle({
            map,
            center: pos,
            radius: accuracy,
            fillColor: '#1A73E8',
            fillOpacity: 0.12,
            strokeColor: '#1A73E8',
            strokeOpacity: 0.5,
            strokeWeight: 1,
        });
    }

    map.setCenter(pos);
}

window.RuangHadirMaps = { initMaps, setEmployeePosition };

window.addEventListener('ruanghadir-maps-ready', initMaps);
if (window.google && window.google.maps) {
    initMaps();
} else if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        if (window.google && window.google.maps) initMaps();
    });
} else if (window.google && window.google.maps) {
    initMaps();
}