{{-- Map / Satellite switch for any Leaflet map. Include in <head>; call after the street layer exists:
     window.cpBasemap(map, streetLayer[, position]). Satellite = Esri World Imagery plus Esri road and place labels
     (attribution required). The choice is remembered on this device. --}}
<script>
    window.cpBasemap = function(map, streetLayer, position) {
        if (!window.L || !map || !streetLayer) return;
        var KEY = 'cp_basemap';
        var esri = 'https://server.arcgisonline.com/ArcGIS/rest/services/';
        var opts = { maxZoom: 19, maxNativeZoom: 18 };
        var satellite = L.layerGroup([
            L.tileLayer(esri + 'World_Imagery/MapServer/tile/{z}/{y}/{x}', Object.assign({
                attribution: 'Imagery &copy; Esri, Maxar, Earthstar Geographics'
            }, opts)),
            L.tileLayer(esri + 'Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', opts),
            L.tileLayer(esri + 'Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', opts)
        ]);

        var current = 'map';
        var buttons = {};

        function use(mode) {
            if (mode === current) return;
            if (mode === 'satellite') {
                map.removeLayer(streetLayer);
                satellite.addTo(map);
            } else {
                map.removeLayer(satellite);
                streetLayer.addTo(map);
            }
            current = mode;
            Object.keys(buttons).forEach(function(k) {
                buttons[k].setAttribute('aria-pressed', k === mode ? 'true' : 'false');
            });
            map.getContainer().classList.toggle('is-satellite', mode === 'satellite');
            try { localStorage.setItem(KEY, mode); } catch (e) {}
        }

        var Switch = L.Control.extend({
            options: { position: position || 'topright' },
            onAdd: function() {
                var box = L.DomUtil.create('div', 'cp-basemap');
                box.setAttribute('role', 'group');
                box.setAttribute('aria-label', 'Map style');
                [['map', 'Map', 'bi-map'], ['satellite', 'Satellite', 'bi-globe-asia-australia']].forEach(function(b) {
                    var btn = L.DomUtil.create('button', '', box);
                    btn.type = 'button';
                    btn.innerHTML = '<i class="bi ' + b[2] + '" aria-hidden="true"></i><span>' + b[1] + '</span>';
                    btn.setAttribute('aria-pressed', b[0] === 'map' ? 'true' : 'false');
                    btn.addEventListener('click', function() { use(b[0]); });
                    buttons[b[0]] = btn;
                });
                L.DomEvent.disableClickPropagation(box);
                L.DomEvent.disableScrollPropagation(box);
                return box;
            }
        });
        new Switch().addTo(map);

        try {
            if (localStorage.getItem(KEY) === 'satellite') use('satellite');
        } catch (e) {}
    };
</script>
