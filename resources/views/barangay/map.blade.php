@extends('layouts.admin', ['active' => 'barangay-map'])

@section('title', 'Map')
@section('page-title', 'Map · Brgy. ' . $barangayName)
@section('page-subtitle', 'Every report in your barangay. Tap a pin to open its history.')

@section('head')
    <x-leaflet-css />
    <x-basemap-script />
@endsection

@section('content')
@php
    // Same pin colours as the City admin Overview (resolved reports stay on the map for context).
    $statusPins = ['pending' => '#ffffff', 'in_review' => '#111412', 'in_progress' => '#ffc414', 'resolved' => '#0f7a43'];
    $staffLabels = ['pending' => 'Pending review', 'in_review' => 'Verified', 'in_progress' => 'In progress', 'resolved' => 'Resolved'];
    $statusCounts = $pins->countBy('status');
@endphp

<div class="ov">
    <section class="ov-card bo-map-wrap" aria-label="Map of reports in your barangay">
        <div class="bo-map-bar">
            <ul class="bo-map-filters" aria-label="Show on the map">
                @foreach ($staffLabels as $status => $label)
                <li>
                    <label class="bo-map-chip">
                        <input type="checkbox" value="{{ $status }}" @checked($status !== 'resolved') data-map-status>
                        <span class="pf-dot" style="background: {{ $statusPins[$status] }}"></span>
                        {{ $label }} <strong>{{ $statusCounts[$status] ?? 0 }}</strong>
                    </label>
                </li>
                @endforeach
            </ul>
            <span class="small ov-muted" data-map-count aria-live="polite"></span>
        </div>

        @if ($pins->isEmpty())
        <p class="ov-empty bo-map-empty"><i class="bi bi-geo-alt" aria-hidden="true"></i>No reports from your barangay yet. Pins appear here when residents report a hazard.</p>
        @endif
        <div id="bo-map" class="bo-map" role="application" aria-label="Interactive map of your barangay's reports"></div>
    </section>
</div>
@endsection

@section('scripts')
<x-leaflet-js />
<script>
    (function () {
        if (!window.L) return;

        const pins = @json($pins);
        const colors = @json($statusPins);
        const bounds = @json($bounds);
        const cityBounds = L.latLngBounds([bounds.min_lat, bounds.min_lng], [bounds.max_lat, bounds.max_lng]);

        const map = L.map('bo-map', { center: [7.3072, 125.6841], zoom: 14, maxBounds: cityBounds.pad(0.08), maxBoundsViscosity: 1.0 });
        const street = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);
        if (window.cpBasemap) window.cpBasemap(map, street, 'bottomleft');

        const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        const layer = L.layerGroup().addTo(map);
        const countEl = document.querySelector('[data-map-count]');
        const toggles = [...document.querySelectorAll('[data-map-status]')];

        const markers = pins.map(p => {
            const marker = L.circleMarker([p.lat, p.lng], {
                radius: p.urgent ? 11 : 8,
                color: p.urgent ? '#b42318' : '#111412',
                weight: p.urgent ? 3 : 2,
                fillColor: colors[p.status] || '#b4b9b3',
                fillOpacity: 1
            });
            marker.bindPopup(
                '<strong>' + esc(p.categoryLabel) + '</strong>' + (p.urgent ? ' <span style="color:#b42318;font-weight:700">Urgent</span>' : '') +
                '<br>' + esc(p.ref) + ' · ' + esc(p.statusLabel) +
                (p.place ? '<br>' + esc(p.place) : '') +
                '<br><span style="color:#5c625d">' + esc(p.when) + ' ago</span>' +
                '<br><a href="' + esc(p.url) + '">Open history</a>'
            );
            return { p, marker };
        });

        function render() {
            const on = new Set(toggles.filter(t => t.checked).map(t => t.value));
            layer.clearLayers();
            const shown = markers.filter(m => on.has(m.p.status));
            shown.forEach(m => layer.addLayer(m.marker));
            countEl.textContent = shown.length + (shown.length === 1 ? ' report shown' : ' reports shown');
            return shown;
        }

        toggles.forEach(t => t.addEventListener('change', render));
        const shown = render();

        const fitTo = shown.length ? shown : markers;
        if (fitTo.length) {
            map.fitBounds(L.latLngBounds(fitTo.map(m => [m.p.lat, m.p.lng])).pad(0.2), { maxZoom: 17 });
        } else {
            map.fitBounds(cityBounds);
        }
        setTimeout(() => map.invalidateSize(), 150);
    })();
</script>
@endsection
