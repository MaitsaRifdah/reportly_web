/**
 * Peta interaktif Reportly (Leaflet via CDN -> variabel global `L`).
 * Dibatasi untuk wilayah Kota Makassar.
 *
 *   Reportly.pilihLokasi({...})  -> peta untuk menandai lokasi (form buat laporan)
 *   Reportly.petaSebaran({...})  -> peta berisi banyak penanda (jelajahi / admin)
 *   Reportly.petaSatuTitik({...})-> peta kecil 1 titik (halaman detail)
 */
const WARNA_STATUS = {
    menunggu: '#e0a800',
    diverifikasi: '#2f6fd1',
    diproses: '#7a4fd6',
    selesai: '#1f9d55',
    ditolak: '#c0392b',
};

function buatPeta(el, cfg) {
    const b = cfg.bounds;
    const batas = L.latLngBounds([b.south, b.west], [b.north, b.east]);
    const peta = L.map(el, {
        center: cfg.center,
        zoom: cfg.zoom,
        minZoom: 11,
        maxBounds: batas.pad(0.1),
        maxBoundsViscosity: 0.8,
    });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(peta);
    return { peta, batas };
}

function ikonPin(warna = '#0b6e5f') {
    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="32" height="40" viewBox="0 0 26 30">
        <path d="M13 0C5.8 0 0 5.4 0 12.3 0 21 13 30 13 30s13-9 13-17.7C26 5.4 20.2 0 13 0z" fill="${warna}"/>
        <circle cx="13" cy="12" r="4.5" fill="#fff"/></svg>`;
    return L.divIcon({ html: svg, className: 'rp-marker-pin', iconSize: [32, 40], iconAnchor: [16, 40], popupAnchor: [0, -36] });
}

function esc(t) {
    const d = document.createElement('div');
    d.textContent = t ?? '';
    return d.innerHTML;
}

/* ---------- 1. Pilih lokasi (form buat laporan) ---------- */
function pilihLokasi(o) {
    const { peta, batas } = buatPeta(o.el, o);
    const $lat = document.getElementById(o.latInput);
    const $lng = document.getElementById(o.lngInput);
    const $alamat = document.getElementById(o.alamatInput);
    const $status = o.statusEl ? document.getElementById(o.statusEl) : null;
    let marker = null;
    let reqId = 0;

    const info = (t) => { if ($status) $status.textContent = t; };

    async function isiAlamat(lat, lng) {
        const id = ++reqId;
        info('Mencari alamat...');
        try {
            const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&accept-language=id&zoom=18&lat=${lat}&lon=${lng}`;
            const res = await fetch(url, { headers: { Accept: 'application/json' } });
            const data = await res.json();
            if (id !== reqId) return;
            if (data && data.display_name) {
                $alamat.value = data.display_name;
                info('Alamat terisi otomatis. Boleh kamu ubah bila kurang tepat.');
            } else {
                info('Alamat tidak ditemukan, silakan isi manual.');
            }
        } catch (e) {
            info('Gagal mengambil alamat otomatis, silakan isi manual.');
        }
    }

    function taruh(lat, lng, cariAlamat = true) {
        if (!batas.contains([lat, lng])) {
            info('Lokasi di luar wilayah Kota Makassar. Pilih titik di dalam kota.');
            return;
        }
        $lat.value = lat.toFixed(8);
        $lng.value = lng.toFixed(8);
        if (!marker) {
            marker = L.marker([lat, lng], { draggable: true, icon: ikonPin() }).addTo(peta);
            marker.on('dragend', () => {
                const p = marker.getLatLng();
                taruh(p.lat, p.lng);
            });
        } else {
            marker.setLatLng([lat, lng]);
        }
        if (cariAlamat) isiAlamat(lat, lng);
    }

    peta.on('click', (e) => taruh(e.latlng.lat, e.latlng.lng));

    if (o.initial && o.initial[0] && o.initial[1]) {
        taruh(parseFloat(o.initial[0]), parseFloat(o.initial[1]), false);
        peta.setView([o.initial[0], o.initial[1]], 16);
    }

    // Tombol "Gunakan lokasi saya"
    const tombol = o.gpsBtn ? document.getElementById(o.gpsBtn) : null;
    if (tombol) {
        tombol.addEventListener('click', () => {
            if (!navigator.geolocation) return info('Peramban tidak mendukung GPS.');
            info('Mengambil lokasi GPS...');
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const { latitude, longitude } = pos.coords;
                    if (!batas.contains([latitude, longitude])) {
                        return info('Lokasimu berada di luar Kota Makassar. Tandai titik secara manual di peta.');
                    }
                    taruh(latitude, longitude);
                    peta.setView([latitude, longitude], 17);
                },
                () => info('Izin lokasi ditolak. Tandai titik secara manual di peta.'),
                { enableHighAccuracy: true, timeout: 10000 }
            );
        });
    }

    // Perbaiki ukuran peta bila ditampilkan di dalam kartu
    setTimeout(() => peta.invalidateSize(), 200);
    return peta;
}

/* ---------- 2. Peta sebaran banyak laporan ---------- */
function petaSebaran(o) {
    const { peta } = buatPeta(o.el, o);
    const grup = L.featureGroup().addTo(peta);

    (o.markers || []).forEach((m) => {
        const warna = WARNA_STATUS[m.status] || '#0b6e5f';
        const c = L.circleMarker([m.lat, m.lng], {
            radius: 9, color: '#fff', weight: 2, fillColor: warna, fillOpacity: 0.95,
        }).addTo(grup);
        c.bindPopup(
            `<strong>${esc(m.judul)}</strong><br>` +
            `<span style="color:#5a6762;font-size:12px">${esc(m.kategori)} &middot; ${esc(m.statusLabel)}</span><br>` +
            `<a href="${esc(m.url)}" style="color:#0b6e5f;font-weight:700">Lihat detail &rarr;</a>`
        );
    });

    if (grup.getLayers().length > 1) {
        peta.fitBounds(grup.getBounds().pad(0.15));
    } else if (grup.getLayers().length === 1) {
        peta.setView(grup.getBounds().getCenter(), 15);
    }
    setTimeout(() => peta.invalidateSize(), 200);
    return peta;
}

/* ---------- 3. Peta satu titik (detail laporan) ---------- */
function petaSatuTitik(o) {
    const { peta } = buatPeta(o.el, o);
    L.marker([o.lat, o.lng], { icon: ikonPin(WARNA_STATUS[o.status] || '#0b6e5f') }).addTo(peta);
    peta.setView([o.lat, o.lng], 16);
    setTimeout(() => peta.invalidateSize(), 200);
    return peta;
}

window.Reportly = { pilihLokasi, petaSebaran, petaSatuTitik, WARNA_STATUS };
