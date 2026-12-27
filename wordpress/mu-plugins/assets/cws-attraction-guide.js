document.querySelectorAll('.cws-ag [data-address]').forEach((button) => {
    const status = button.nextElementSibling;
    button.hidden = false;
    button.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(button.dataset.address);
            status.textContent = button.dataset.success;
        } catch {
            status.textContent = button.dataset.failure;
        }
    });
});

document.querySelectorAll('[data-attraction-map]').forEach((container) => {
    const details = container.closest('details');
    const status = container.querySelector('[role="status"]');
    let map;
    details.addEventListener('toggle', () => {
        if (!details.open) return;
        if (map) {
            map.invalidateSize();
            return;
        }
        if (!window.L) {
            status.textContent = container.dataset.mapUnavailable;
            return;
        }

        const points = JSON.parse(container.dataset.attractionMap);
        const canvas = document.createElement('div');
        canvas.className = 'cws-ag-map-canvas';
        canvas.setAttribute('role', 'region');
        canvas.setAttribute('aria-label', details.querySelector('summary').textContent.trim());
        container.prepend(canvas);

        // Fit neighbouring destinations without rounding down a whole zoom level.
        const regional = container.hasAttribute('data-regional-map');
        map = L.map(canvas, { scrollWheelZoom: false, maxZoom: 19, zoomSnap: regional ? 0.1 : 1 });
        const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a>',
            referrerPolicy: 'strict-origin-when-cross-origin',
        }).addTo(map);

        let hasTiles = false;
        tiles.on('tileload', () => {
            hasTiles = true;
            status.textContent = '';
        });
        tiles.on('tileerror', () => {
            if (!hasTiles) status.textContent = container.dataset.mapUnavailable;
        });

        // Leave room for the zoom buttons and two lines of attribution on narrow regional maps.
        const width = map.getSize().x;
        const defaultPadding = Number(container.dataset.mapPaddingY) || (regional && width < 280 ? 56 : 22);
        const compactPadding = Number(container.dataset.mapCompactPaddingY);
        const paddingY = width < 480 ? compactPadding || defaultPadding : defaultPadding;
        map.fitBounds(points.map(({ lat, lon }) => [lat, lon]), { padding: [22, paddingY], maxZoom: 16 });
        // Point paired pins away from one another when the initial overview is tight.
        const positions = points.map(({ lat, lon }) => map.latLngToLayerPoint([lat, lon]));

        points.forEach(({ lat, lon, name, label, kind }, index) => {
            const here = positions[index];
            const near = regional && positions.find((point, i) => i !== index && here.distanceTo(point) < 21);
            const above = near && here.y < near.y;
            const icon = L.divIcon({
                className: ['cws-ag-pin', kind === 'entry' ? 'cws-ag-pin-entry' : '',
                    near ? (above ? 'cws-ag-above' : 'cws-ag-below') : ''].join(' '),
                iconSize: [17, 17],
                iconAnchor: near ? [8, above ? 20 : -3] : null,
                popupAnchor: [0, above ? -12 : 0],
            });
            const popup = document.createElement('div');
            popup.textContent = name + ' · ' + label;
            L.marker([lat, lon], { icon, title: name, alt: name }).addTo(map).bindPopup(popup);
        });
    });
});
