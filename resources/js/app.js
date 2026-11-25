import './bootstrap';
import Swal from 'sweetalert2';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const root = document.documentElement;

function applyThemeToggle() {
    const button = document.querySelector('[data-theme-toggle]');
    if (!button) return;

    const isDark = () => root.classList.contains('dark');

    const sync = () => {
        button.setAttribute('aria-pressed', isDark() ? 'true' : 'false');
        button.setAttribute(
            'aria-label',
            isDark() ? 'Aktifkan tema terang' : 'Aktifkan tema gelap',
        );
    };

    sync();

    button.addEventListener('click', () => {
        root.classList.toggle('dark');
        try {
            localStorage.setItem('absenku-theme', isDark() ? 'dark' : 'light');
        } catch (error) {
            // localStorage can be unavailable in private mode.
        }
        sync();
    });
}

function setupSidebar() {
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openButton = document.querySelector('[data-sidebar-toggle]');
    const closeButton = document.querySelector('[data-sidebar-close]');

    if (!sidebar || !backdrop || !openButton) return;

    const open = () => {
        sidebar.classList.add('is-open');
        backdrop.hidden = false;
        openButton.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
        closeButton?.focus();
    };

    const close = () => {
        sidebar.classList.remove('is-open');
        backdrop.hidden = true;
        openButton.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    };

    openButton.addEventListener('click', open);
    backdrop.addEventListener('click', close);
    closeButton?.addEventListener('click', close);

    sidebar.querySelectorAll('a[href]').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 1024) close();
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && sidebar.classList.contains('is-open')) {
            close();
            openButton.focus();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) close();
    });
}

function setupUserMenu() {
    const menu = document.querySelector('.user-menu');
    if (!menu) return;

    document.addEventListener('click', (event) => {
        if (menu.open && !menu.contains(event.target)) menu.open = false;
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menu.open) {
            menu.open = false;
            menu.querySelector('summary')?.focus();
        }
    });
}

function setupRoleCombobox() {
    const select = document.querySelector('[data-role-select]');
    const wrapper = document.querySelector('[data-role-custom-wrap]');
    const custom = document.querySelector('[data-role-custom]');
    const nameInput = document.querySelector('[data-role-name]');
    const adminCheckbox = document.querySelector('[data-admin-checkbox]');
    const checkboxes = Array.from(document.querySelectorAll('[data-permission-checkbox]'));

    if (!select || !wrapper || !custom || !nameInput) return;

    const syncName = () => {
        const option = select.options[select.selectedIndex];
        nameInput.value = select.value === '__custom__'
            ? custom.value.trim()
            : (option?.textContent.trim() ?? '');
    };

    const syncFromRole = () => {
        const isCustom = select.value === '__custom__';
        const option = select.options[select.selectedIndex];

        wrapper.style.display = isCustom ? '' : 'none';
        custom.required = isCustom;

        let permissions = [];
        try {
            permissions = JSON.parse(option?.dataset.permissions ?? '[]');
        } catch (error) {
            permissions = [];
        }

        checkboxes.forEach((checkbox) => {
            checkbox.checked = permissions.includes('*') || permissions.includes(checkbox.value);
        });

        if (adminCheckbox) {
            adminCheckbox.checked = option?.dataset.admin === '1';
        }

        syncName();
    };

    select.addEventListener('change', syncFromRole);
    custom.addEventListener('input', syncName);
    syncFromRole();
}

function setupBranchMap() {
    const container = document.getElementById('branch-map');
    if (! container) return;

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const savedLat = parseFloat(latInput.value);
    const savedLng = parseFloat(lngInput.value);
    const start = Number.isFinite(savedLat) && Number.isFinite(savedLng)
        ? [savedLat, savedLng]
        : [-6.2088, 106.8456];

    const map = L.map(container).setView(start, savedLat ? 16 : 5);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19,
    }).addTo(map);

    const icon = L.divIcon({
        className: 'branch-map-pin',
        html: '<span style="display:block;width:20px;height:20px;border-radius:50%;background:var(--primary);border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.35);"></span>',
        iconSize: [26, 26],
        iconAnchor: [13, 13],
    });

    const marker = L.marker(start, { draggable: true, icon }).addTo(map);

    const sync = () => {
        const point = marker.getLatLng();
        latInput.value = point.lat.toFixed(7);
        lngInput.value = point.lng.toFixed(7);
    };

    const place = (lat, lng, zoom) => {
        marker.setLatLng([lat, lng]);
        map.setView([lat, lng], zoom ?? map.getZoom());
        sync();
    };

    window.absenkuPlaceOnMap = place;

    map.on('click', (event) => marker.setLatLng(event.latlng));
    marker.on('dragend', sync);

    [latInput, lngInput].forEach((input) => {
        input.addEventListener('change', () => {
            const lat = parseFloat(latInput.value);
            const lng = parseFloat(lngInput.value);
            if (Number.isFinite(lat) && Number.isFinite(lng)) place(lat, lng, 16);
        });
    });

    document.getElementById('branch-locate')?.addEventListener('click', () => {
        if (! navigator.geolocation) return;
        navigator.geolocation.getCurrentPosition(
            (position) => place(position.coords.latitude, position.coords.longitude, 16),
            () => alert('Lokasi tidak bisa diambil. Anda tetap bisa menentukan titik dengan mengklik peta.'),
        );
    });

    sync();
    setTimeout(() => map.invalidateSize(), 150);
}

function setupGeocode() {
    const wrapper = document.querySelector('[data-geocode-wrap]');
    if (! wrapper) return;

    const input = wrapper.querySelector('[data-geocode-input]');
    const list = wrapper.querySelector('[data-geocode-list]');
    const endpoint = wrapper.dataset.geocodeUrl;
    let timer;

    const hide = () => {
        list.hidden = true;
        list.replaceChildren();
    };

    const choose = (item) => {
        input.value = item.label;
        if (typeof window.absenkuPlaceOnMap === 'function') {
            window.absenkuPlaceOnMap(item.lat, item.lng, 16);
        }
        hide();
    };

    input.addEventListener('input', () => {
        clearTimeout(timer);
        const query = input.value.trim();

        if (query.length < 2) {
            hide();
            return;
        }

        timer = setTimeout(async () => {
            try {
                const response = await fetch(`${endpoint}?q=${encodeURIComponent(query)}`, {
                    headers: { Accept: 'application/json' },
                });

                if (! response.ok) {
                    hide();
                    return;
                }

                const results = await response.json();
                list.replaceChildren();

                if (! results.length) {
                    hide();
                    return;
                }

                results.forEach((item) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'geocode-item';
                    button.textContent = item.label;
                    button.addEventListener('click', () => choose(item));
                    list.appendChild(button);
                });

                list.hidden = false;
            } catch (error) {
                hide();
            }
        }, 350);
    });

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') hide();
    });

    document.addEventListener('click', (event) => {
        if (! wrapper.contains(event.target)) hide();
    });
}

function setupScopeSelect() {
    const select = document.querySelector('[data-scope-select]');
    if (! select) return;

    const targets = Array.from(document.querySelectorAll('[data-scope-target]'));

    const sync = () => {
        targets.forEach((target) => {
            const active = target.dataset.scopeTarget === select.value;
            target.style.display = active ? '' : 'none';
            const input = target.querySelector('[data-scope-input]');
            if (input) input.disabled = ! active;
        });
    };

    select.addEventListener('change', sync);
    sync();
}

function setupRupiahInputs() {
    document.querySelectorAll('[data-rupiah-wrap]').forEach((wrapper) => {
        const display = wrapper.querySelector('[data-rupiah-display]');
        const hidden = wrapper.querySelector('[data-rupiah-value]');

        if (! display || ! hidden) return;

        const format = () => {
            const digits = display.value.replace(/\D/g, '');
            hidden.value = digits;
            display.value = digits ? Number(digits).toLocaleString('id-ID') : '';
        };

        display.addEventListener('input', format);
        display.addEventListener('blur', format);
        format();
    });
}

let cameraStream = null;

function bukaKamera() {
    const modal = document.getElementById('camera-modal');
    const video = document.getElementById('camera-video');
    if (! modal || ! video) return;

    if (! modal.dataset.bound) {
        modal.addEventListener('close', () => {
            cameraStream?.getTracks().forEach((track) => track.stop());
            cameraStream = null;
            video.srcObject = null;
        });
        modal.dataset.bound = '1';
    }

    modal.showModal();

    if (! navigator.mediaDevices?.getUserMedia) {
        document.getElementById('camera-info').textContent = 'Browser tidak mendukung kamera.';
        return;
    }

    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false })
        .then((stream) => {
            cameraStream = stream;
            video.srcObject = stream;
            video.play();
            document.getElementById('camera-capture').disabled = false;
            document.getElementById('camera-info').textContent = 'Kamera aktif. Arahkan wajah Anda lalu tekan Ambil foto.';
        })
        .catch(() => {
            document.getElementById('camera-info').textContent = 'Akses kamera ditolak. Izinkan kamera di browser Anda.';
        });
}

function tutupKamera() {
    cameraStream?.getTracks().forEach((track) => track.stop());
    cameraStream = null;

    const video = document.getElementById('camera-video');
    if (video) video.srcObject = null;

    const modal = document.getElementById('camera-modal');
    if (modal?.open) modal.close();
}

function ambilFotoKamera() {
    const video = document.getElementById('camera-video');
    const canvas = document.getElementById('camera-canvas');
    if (! video?.videoWidth || ! canvas) return;

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);

    canvas.toBlob((blob) => {
        if (! blob) return;

        const file = new File([blob], 'absen-'.concat(Date.now(), '.jpg'), { type: 'image/jpeg' });
        const root = document.querySelector('[wire\\:id]');

        if (! window.Livewire || ! root) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Upload kamera tidak tersedia.' });
            return;
        }

        const component = window.Livewire.find(root.getAttribute('wire:id'));

        component.upload(
            'photo',
            file,
            () => tutupKamera(),
            () => Swal.fire({ icon: 'error', title: 'Gagal', text: 'Foto gagal diunggah. Coba lagi.' }),
        );
    }, 'image/jpeg', 0.85);
}

document.addEventListener('livewire:init', () => {
    window.Livewire.on('absenku-error', ({ message }) => {
        Swal.fire({
            icon: 'warning',
            title: 'Belum bisa absen',
            text: message,
            confirmButtonText: 'Mengerti',
            buttonsStyling: false,
            customClass: { confirmButton: 'btn btn-primary' },
        });
    });
});

function setupFlashAlerts() {
    const success = document.querySelector('[data-swal-success]');
    if (success) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: success.dataset.swalSuccess,
            timer: 2800,
            showConfirmButton: false,
            buttonsStyling: false,
        });
    }

    const errorBox = document.querySelector('[data-swal-errors]');
    if (errorBox) {
        try {
            const errors = JSON.parse(errorBox.dataset.swalErrors);
            Swal.fire({
                icon: 'error',
                title: 'Periksa kembali isian',
                text: errors.join('\n'),
                confirmButtonText: 'Mengerti',
                buttonsStyling: false,
                customClass: { confirmButton: 'btn btn-primary' },
            });
        } catch (error) {
            // Ignore malformed flash data.
        }
    }
}

function setupSweetAlertValidation() {
    document.querySelectorAll('form').forEach((form) => form.setAttribute('novalidate', ''));

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (! (form instanceof HTMLFormElement) || form.hasAttribute('data-no-swal')) return;

        const fields = Array.from(form.querySelectorAll('[required], [data-swal-required]'));
        const empty = fields.find((field) => {
            if (field.type === 'hidden' || field.disabled) return false;
            if (field.type === 'checkbox' || field.type === 'radio') return ! field.checked;

            return ! String(field.value ?? '').trim();
        });

        if (! empty) return;

        event.preventDefault();

        const label = empty.dataset.swalLabel
            ?? form.querySelector(`label[for="${CSS.escape(empty.id)}"]`)?.textContent.trim()
            ?? empty.closest('.field')?.querySelector('.field-label')?.textContent.trim()
            ?? 'Field';

        Swal.fire({
            icon: 'warning',
            title: 'Isian belum lengkap',
            text: `${label.trim()} wajib diisi.`,
            confirmButtonText: 'Mengerti',
            buttonsStyling: false,
            customClass: { confirmButton: 'btn btn-primary' },
        });

        empty.focus();
    });
}

Object.assign(window, { bukaKamera, tutupKamera, ambilFotoKamera });

document.addEventListener('DOMContentLoaded', () => {
    applyThemeToggle();
    setupSidebar();
    setupUserMenu();
    setupRoleCombobox();
    setupScopeSelect();
    setupRupiahInputs();
    setupSweetAlertValidation();
    setupFlashAlerts();
    setupBranchMap();
    setupGeocode();
});
