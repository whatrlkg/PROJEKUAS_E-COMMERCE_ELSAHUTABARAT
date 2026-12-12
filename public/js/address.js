
/* =========================================
   ELIVTA - ADDRESS FORM
   Wilayah bertingkat + Leaflet Map
========================================= */

(() => {
    const modal = document.getElementById('address-modal');
    const form = document.getElementById('address-form');

    if (!modal || !form) return;

    const $ = (id) => document.getElementById(id);

    const province = $('address-province');
    const city = $('address-city');
    const district = $('address-district');
    const village = $('address-village');
    const postal = $('address-postal-code');

    const latitude = $('address-latitude');
    const longitude = $('address-longitude');

    const mapStatus = $('address-map-status');
    const mapSearch = $('address-map-search');

    if (!province || !city || !district || !village || !postal) {
        console.error('Elemen dropdown alamat belum lengkap.');
        return;
    }

    // Endpoint lokal CodeIgniter, bukan URL Wilayah.id langsung.
    // Format endpoint:
    // /wilayah/provinces
    // /wilayah/regencies/12
    // /wilayah/districts/1201
    // /wilayah/villages/120101
    const WILAYAH_URL = `${window.location.origin}/wilayah`;

    const fields = [
        'label',
        'recipient',
        'phone',
        'address',
        'note'
    ];

    let map = null;
    let marker = null;
    let previousFocus = null;
    let editingData = null;

    // =====================================
    // DROPDOWN WILAYAH
    // =====================================

    async function getRegions(level, code = '') {
        let url = `${WILAYAH_URL}/${encodeURIComponent(level)}`;

        if (code) {
            url += `/${encodeURIComponent(code)}`;
        }

        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error(
                `Gagal memuat ${level}. HTTP ${response.status}`
            );
        }

        const result = await response.json();

        if (!Array.isArray(result.data)) {
            throw new Error(
                `Format data ${level} tidak sesuai.`
            );
        }

        return result.data;
    }

    function resetSelect(element, placeholder) {
        if (!element) return;

        element.innerHTML = '';

        const option = document.createElement('option');
        option.value = '';
        option.textContent = placeholder;

        element.appendChild(option);
        element.disabled = true;
    }

    // Value berisi NAMA wilayah untuk disimpan ke database.
    // Kode wilayah disimpan di data-code untuk mengambil data berikutnya.
    function fillSelect(element, items, placeholder) {
        resetSelect(element, placeholder);

        items.forEach((item) => {
            const option = document.createElement('option');

            option.value = item.name;
            option.textContent = item.name;
            option.dataset.code = item.code;
            option.dataset.name = item.name;

            element.appendChild(option);
        });

        element.disabled = false;
    }

    function selectedCode(element) {
        const option = element.options[element.selectedIndex];
        return option ? option.dataset.code || '' : '';
    }

    function selectedName(element) {
        const option = element.options[element.selectedIndex];
        return option ? option.dataset.name || '' : '';
    }

    async function loadProvinces() {
        resetSelect(province, 'Memuat provinsi...');

        try {
            const data = await getRegions('provinces');

            fillSelect(
                province,
                data,
                'Pilih provinsi'
            );
        } catch (error) {
            console.error('Gagal memuat provinsi:', error);
            resetSelect(province, 'Gagal memuat provinsi');
            throw error;
        }
    }

    province.addEventListener('change', async () => {
        resetSelect(city, 'Memuat kota/kabupaten...');
        resetSelect(district, 'Pilih kota dahulu');
        resetSelect(village, 'Pilih kecamatan dahulu');

        postal.value = '';

        const code = selectedCode(province);

        if (!code) {
            resetSelect(city, 'Pilih provinsi dahulu');
            return;
        }

        try {
            const data = await getRegions('regencies', code);

            fillSelect(
                city,
                data,
                'Pilih kota/kabupaten'
            );
        } catch (error) {
            console.error('Gagal memuat kota:', error);
            resetSelect(city, 'Gagal memuat kota');
        }
    });

    city.addEventListener('change', async () => {
        resetSelect(district, 'Memuat kecamatan...');
        resetSelect(village, 'Pilih kecamatan dahulu');

        postal.value = '';

        const code = selectedCode(city);

        if (!code) {
            resetSelect(district, 'Pilih kota dahulu');
            return;
        }

        try {
            const data = await getRegions('districts', code);

            fillSelect(
                district,
                data,
                'Pilih kecamatan'
            );
        } catch (error) {
            console.error('Gagal memuat kecamatan:', error);
            resetSelect(district, 'Gagal memuat kecamatan');
        }
    });

    district.addEventListener('change', async () => {
        resetSelect(village, 'Memuat kelurahan/desa...');

        const code = selectedCode(district);

        if (!code) {
            resetSelect(village, 'Pilih kecamatan dahulu');
            return;
        }

        try {
            const data = await getRegions('villages', code);

            fillSelect(
                village,
                data,
                'Pilih kelurahan/desa'
            );
        } catch (error) {
            console.error('Gagal memuat kelurahan:', error);
            resetSelect(village, 'Gagal memuat kelurahan');
        }
    });

    // =====================================
    // PETA LEAFLET
    // =====================================

    function updateCoordinates(lat, lng) {
        if (latitude) {
            latitude.value = Number(lat).toFixed(7);
        }

        if (longitude) {
            longitude.value = Number(lng).toFixed(7);
        }

        if (mapStatus) {
            mapStatus.textContent =
                `Lokasi dipilih: ${Number(lat).toFixed(6)}, ${Number(lng).toFixed(6)}`;
        }
    }

    function setMarker(lat, lng, zoom = 17) {
        if (!map || !window.L) return;

        const position = [
            Number(lat),
            Number(lng)
        ];

        if (!marker) {
            marker = L.marker(position, {
                draggable: true
            }).addTo(map);

            marker.on('dragend', () => {
                const point = marker.getLatLng();

                updateCoordinates(
                    point.lat,
                    point.lng
                );
            });
        } else {
            marker.setLatLng(position);
        }

        map.setView(position, zoom);
        updateCoordinates(lat, lng);
    }

    function clearMarker() {
        if (map && marker) {
            map.removeLayer(marker);
        }

        marker = null;

        if (latitude) latitude.value = '';
        if (longitude) longitude.value = '';
    }

    function initializeMap() {
        const mapElement = $('address-map');

        if (!mapElement || !window.L) {
            if (mapStatus) {
                mapStatus.textContent =
                    'Peta belum berhasil dimuat. Periksa library Leaflet.';
            }

            return;
        }

        if (!map) {
            map = L.map(mapElement).setView(
                [3.5952, 98.6722],
                13
            );

            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
                {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }
            ).addTo(map);

            map.on('click', (event) => {
                setMarker(
                    event.latlng.lat,
                    event.latlng.lng
                );
            });
        }

        setTimeout(() => {
            if (!map) return;

            map.invalidateSize();

            if (
                editingData &&
                editingData.latitude &&
                editingData.longitude
            ) {
                setMarker(
                    Number(editingData.latitude),
                    Number(editingData.longitude)
                );
            } else {
                map.setView([3.5952, 98.6722], 13);
            }
        }, 250);
    }

    // =====================================
    // CARI LOKASI DI PETA
    // =====================================

    async function searchLocation() {
        if (!mapSearch) return;

        const query = mapSearch.value.trim();

        if (!query) {
            alert('Masukkan nama jalan atau lokasi yang ingin dicari.');
            return;
        }

        const button = $('address-map-search-btn');

        if (button) {
            button.disabled = true;
            button.textContent = 'Mencari...';
        }

        try {
            const params = new URLSearchParams({
                q: query,
                format: 'jsonv2',
                limit: '1',
                countrycodes: 'id'
            });

            const response = await fetch(
                `https://nominatim.openstreetmap.org/search?${params}`
            );

            if (!response.ok) {
                throw new Error('Pencarian lokasi gagal.');
            }

            const results = await response.json();

            if (!results.length) {
                alert('Lokasi tidak ditemukan. Coba kata kunci lain.');
                return;
            }

            const lat = Number(results[0].lat);
            const lng = Number(results[0].lon);

            setMarker(lat, lng);

            await fillPostalFromCoordinates(lat, lng);

        } catch (error) {
            console.error('Pencarian lokasi gagal:', error);

            alert(
                'Tidak dapat mencari lokasi. Periksa koneksi internet.'
            );
        } finally {
            if (button) {
                button.disabled = false;
                button.textContent = 'Cari';
            }
        }
    }

    $('address-map-search-btn')?.addEventListener(
        'click',
        searchLocation
    );

    mapSearch?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            searchLocation();
        }
    });

    // =====================================
    // GUNAKAN LOKASI SAYA
    // =====================================

    $('address-use-location')?.addEventListener('click', () => {
        if (!navigator.geolocation) {
            alert('Browser tidak mendukung fitur lokasi.');
            return;
        }

        if (mapStatus) {
            mapStatus.textContent =
                'Sedang mengambil lokasi kamu...';
        }

        navigator.geolocation.getCurrentPosition(
            async (position) => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                setMarker(lat, lng);

                await fillPostalFromCoordinates(lat, lng);
            },
            (error) => {
                console.error('Lokasi gagal diakses:', error);

                alert(
                    'Lokasi tidak dapat diakses. Izinkan akses lokasi dan gunakan localhost atau HTTPS.'
                );

                if (mapStatus) {
                    mapStatus.textContent =
                        'Gagal mendapatkan lokasi.';
                }
            },
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    });

    // =====================================
    // KODE POS DARI PETA
    // =====================================

    async function fillPostalFromCoordinates(lat, lng) {
        try {
            const params = new URLSearchParams({
                lat: lat,
                lon: lng,
                format: 'jsonv2',
                addressdetails: '1'
            });

            const response = await fetch(
                `https://nominatim.openstreetmap.org/reverse?${params}`
            );

            if (!response.ok) return;

            const result = await response.json();

            if (result.address?.postcode && !postal.value) {
                const code = result.address.postcode.replace(/\D/g, '');

                if (/^\d{5}$/.test(code)) {
                    postal.value = code;
                }
            }
        } catch (error) {
            console.warn(
                'Kode pos tidak berhasil ditemukan:',
                error
            );
        }
    }

    // =====================================
    // EDIT: PILIH WILAYAH BERDASARKAN NAMA
    // =====================================

    async function selectByName(element, name) {
        if (!name || !element) return false;

        const normalized = String(name).toLowerCase().trim();

        const option = Array.from(element.options).find((item) => {
            return (
                item.dataset.name?.toLowerCase().trim() === normalized ||
                item.textContent.toLowerCase().trim() === normalized
            );
        });

        if (!option) return false;

        element.value = option.value;
        return true;
    }

    async function restoreRegions(data) {
        await loadProvinces();

        const provinceFound = await selectByName(
            province,
            data.province
        );

        if (!provinceFound) return;

        const cities = await getRegions(
            'regencies',
            selectedCode(province)
        );

        fillSelect(
            city,
            cities,
            'Pilih kota/kabupaten'
        );

        const cityFound = await selectByName(
            city,
            data.city
        );

        if (!cityFound) return;

        const districts = await getRegions(
            'districts',
            selectedCode(city)
        );

        fillSelect(
            district,
            districts,
            'Pilih kecamatan'
        );

        const districtFound = await selectByName(
            district,
            data.district
        );

        if (!districtFound) return;

        const villages = await getRegions(
            'villages',
            selectedCode(district)
        );

        fillSelect(
            village,
            villages,
            'Pilih kelurahan/desa'
        );

        await selectByName(
            village,
            data.village
        );
    }

    // =====================================
    // BUKA MODAL
    // =====================================

    async function openForm(data = null) {
        previousFocus = document.activeElement;
        editingData = data;

        form.reset();

        form.action = data
            ? `${form.dataset.newUrl}/${data.id}`
            : form.dataset.newUrl;

        const title = $('address-form-title');

        if (title) {
            title.textContent = data
                ? 'Ubah Alamat'
                : 'Tambah Alamat Baru';
        }

        resetSelect(province, 'Memuat provinsi...');
        resetSelect(city, 'Pilih provinsi dahulu');
        resetSelect(district, 'Pilih kota dahulu');
        resetSelect(village, 'Pilih kecamatan dahulu');

        if (data) {
            fields.forEach((name) => {
                if (form.elements[name]) {
                    form.elements[name].value = data[name] ?? '';
                }
            });

            if (form.elements.is_default) {
                form.elements.is_default.checked =
                    Number(data.is_default) === 1;
            }

            postal.value = data.postal_code ?? '';
        }

        if (latitude) latitude.value = '';
        if (longitude) longitude.value = '';

        if (mapSearch) {
            mapSearch.value = '';
        }

        if (mapStatus) {
            mapStatus.textContent =
                'Klik peta untuk menentukan lokasi alamat.';
        }

        // Bersihkan titik sebelumnya ketika menambah alamat baru.
        if (!data) {
            clearMarker();
        }

        modal.hidden = false;
        document.body.classList.add('address-modal-open');

        try {
            if (data) {
                await restoreRegions(data);
            } else {
                await loadProvinces();
            }
        } catch (error) {
            console.error('Gagal memuat pilihan wilayah:', error);
        }

        initializeMap();

        modal.querySelector(
            'input[name="recipient"]'
        )?.focus();
    }

    // =====================================
    // TUTUP MODAL
    // =====================================

    function closeForm() {
        modal.hidden = true;
        document.body.classList.remove('address-modal-open');

        editingData = null;

        if (previousFocus?.focus) {
            previousFocus.focus();
        }
    }

    // =====================================
    // EVENT TOMBOL
    // =====================================

    document.querySelectorAll('[data-add-address]').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            openForm();
        });
    });

    document.querySelectorAll('[data-edit]').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();

            try {
                const data = JSON.parse(button.dataset.edit);
                openForm(data);
            } catch (error) {
                console.error('Data alamat tidak valid:', error);
            }
        });
    });

    modal.querySelectorAll('[data-close]').forEach((button) => {
        button.addEventListener('click', closeForm);
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeForm();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.hidden) {
            closeForm();
        }
    });

})();
