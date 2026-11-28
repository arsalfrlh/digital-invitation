
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

export function initializeMap() {

    const mapElement = document.getElementById('invitation-map');

    if (!mapElement) return;

    const latitudeValue = mapElement.dataset.latitude?.trim();
    const longitudeValue = mapElement.dataset.longitude?.trim();

    // Jika koordinat belum dimasukkan, tampilkan placeholder.
    if (!latitudeValue || !longitudeValue) {
        return;
    }

    const latitude = Number(latitudeValue);
    const longitude = Number(longitudeValue);

    // Validasi koordinat.
    if (
        !Number.isFinite(latitude) ||
        !Number.isFinite(longitude) ||
        latitude < -90 ||
        latitude > 90 ||
        longitude < -180 ||
        longitude > 180
    ) {

        console.error('Koordinat lokasi tidak valid.');

        return;

    }

    // Hapus placeholder.
    mapElement.innerHTML = '';

    // Inisialisasi map.
    const map = L.map(mapElement, {
        center: [latitude, longitude],
        zoom: 17,
        scrollWheelZoom: false
    });

    // OpenStreetMap tile layer.
    L.tileLayer(
        'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            maxZoom: 19,

            attribution:
                '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }
    ).addTo(map);

    // Custom marker.
    const customIcon = L.divIcon({

        className: 'custom-map-marker',

        html: '<span></span>',

        iconSize: [23, 23],

        iconAnchor: [11, 11]

    });

    // Lokasi rumah.
    const marker = L.marker(
        [latitude, longitude],
        {
            icon: customIcon
        }
    ).addTo(map);

    marker.bindPopup(`
        <strong>Rumah Bapak Soleh</strong><br>
        Tasyakuran Khitan Diandra Darmawansa
    `);

    // Update tombol petunjuk arah menggunakan koordinat.
    const directionsButton = document.querySelector(
        '[data-directions-link]'
    );

    if (directionsButton) {

        const destination = `${latitude},${longitude}`;

        directionsButton.href =
            `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(destination)}`;

    }

    // Perbaiki ukuran map setelah rendering.
    setTimeout(() => {

        map.invalidateSize();

    }, 300);

}
