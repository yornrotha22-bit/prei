@php
    $statePath = $getStatePath();
    $dataPath = \Illuminate\Support\Str::beforeLast($statePath, '.');
@endphp

<div
    x-data="destinationMapPicker(@js($dataPath.'.latitude'), @js($dataPath.'.longitude'))"
    x-init="initialize($refs.map)"
    class="space-y-2"
>
    <div x-ref="map" id="destination-map-{{ \Illuminate\Support\Str::slug($getStatePath()) }}" style="height: 20rem; width: 100%;" class="w-full overflow-hidden rounded-xl border border-gray-300 dark:border-gray-700"></div>
    <p class="text-sm text-gray-500">{{ __('admin.destination.map') }}</p>
</div>

@script
<script>
    Alpine.data('destinationMapPicker', (latitudePath, longitudePath) => {
        return {
            latitude: null,
            longitude: null,
            map: null,
            marker: null,
            async initialize(element) {
                await this.loadLeaflet();

                this.latitude = this.$wire.get(latitudePath);
                this.longitude = this.$wire.get(longitudePath);

                const defaultCenter = [12.5657, 104.9910];
                const initialCenter = this.coordinatesAreValid() ? [Number(this.latitude), Number(this.longitude)] : defaultCenter;

                this.map = L.map(element).setView(initialCenter, this.coordinatesAreValid() ? 12 : 7);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors',
                }).addTo(this.map);

                this.marker = L.circleMarker(initialCenter, {
                    radius: 8,
                    color: '#ffffff',
                    weight: 3,
                    fillColor: '#1f4d3a',
                    fillOpacity: 1,
                });

                if (this.coordinatesAreValid()) {
                    this.marker.addTo(this.map);
                }

                this.map.on('click', (event) => {
                    this.latitude = event.latlng.lat.toFixed(7);
                    this.longitude = event.latlng.lng.toFixed(7);
                    this.syncWire();
                    this.marker.setLatLng(event.latlng).addTo(this.map);
                });

                window.setTimeout(() => this.map.invalidateSize(), 250);
            },
            loadLeaflet() {
                window.leafletLoader ??= new Promise((resolve) => {
                    if (window.L) {
                        resolve();

                        return;
                    }

                    const stylesheet = document.createElement('link');
                    stylesheet.rel = 'stylesheet';
                    stylesheet.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                    stylesheet.crossOrigin = '';
                    document.head.appendChild(stylesheet);

                    const script = document.createElement('script');
                    script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                    script.crossOrigin = '';
                    script.onload = () => resolve();
                    document.head.appendChild(script);
                });

                return window.leafletLoader;
            },
            syncWire() {
                if (this.latitude !== null && String(this.$wire.get(latitudePath) ?? '') !== String(this.latitude)) {
                    this.$wire.set(latitudePath, this.latitude);
                }

                if (this.longitude !== null && String(this.$wire.get(longitudePath) ?? '') !== String(this.longitude)) {
                    this.$wire.set(longitudePath, this.longitude);
                }
            },
            coordinatesAreValid() {
                return Number.isFinite(Number(this.latitude)) && Number.isFinite(Number(this.longitude)) && this.latitude !== null && this.longitude !== null;
            },
            syncMarker() {
                if (!this.map || !this.coordinatesAreValid()) {
                    return;
                }

                const position = [Number(this.latitude), Number(this.longitude)];
                this.marker.setLatLng(position).addTo(this.map);
                this.map.panTo(position);
            },
        };
    });
</script>
@endscript
