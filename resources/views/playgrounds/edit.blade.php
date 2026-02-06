@extends('layouts.app')

@section('content')
    <div style="max-width:720px;margin:0 auto;">
        <h1 class="text-title" style="margin-bottom:var(--space-2);">Edit Playground</h1>
        <p class="text-caption" style="font-size:0.9375rem;margin-bottom:var(--space-6);">
            Perbarui informasi playground Anda. Sesuaikan juga lokasi playground langsung dari peta jika diperlukan.
        </p>

        <form id="edit-playground-form" method="POST" action="{{ route('owner.playgrounds.update', $playground) }}" class="card" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('playgrounds._form', ['playground' => $playground])

            <div style="margin-top:1rem;display:flex;flex-direction:column;gap:0.5rem;">
                <label class="form-label" for="location-search-input">Cari Lokasi / Search Address</label>
                <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                    <input id="location-search-input" type="text" class="form-control" placeholder="Masukkan alamat atau nama tempat (mis. mall, taman kota, dst.)" style="flex:1;min-width:200px;">
                    <button id="location-search-button" type="button" class="btn btn-outline">Cari</button>
                </div>
                <p style="font-size:0.8rem;color:#6b7280;margin-top:0.25rem;">
                    Geser marker pada peta ke lokasi playground yang tepat. Koordinat latitude dan longitude akan terisi otomatis.
                </p>
                <div id="playground-location-map" style="width:100%;height:320px;border-radius:var(--radius-md);border:2px solid var(--color-border);margin-top:var(--space-2);"></div>
            </div>
        </form>

        <div style="margin-top:1rem;display:flex;justify-content:space-between;gap:0.5rem;">
            <a href="{{ route('owner.playgrounds.index') }}" class="btn btn-outline">Kembali</a>
            <div style="display:flex;gap:0.5rem;">
                <form method="POST" action="{{ route('owner.playgrounds.destroy', $playground) }}" style="display:inline;" onsubmit="return confirm('Hapus playground ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
                <button type="submit" form="edit-playground-form" class="btn btn-primary">Update</button>
            </div>
        </div>
    </div>
@endsection

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mapEl = document.getElementById('playground-location-map');
            if (!mapEl) return;

            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            const addressInput = document.getElementById('address');
            const searchInput = document.getElementById('location-search-input');
            const searchButton = document.getElementById('location-search-button');

            const defaultCenter = [-2.5489, 118.0149]; // Indonesia
            const hasInitial = latInput.value && lngInput.value;
            const initialLat = hasInitial ? parseFloat(latInput.value) : defaultCenter[0];
            const initialLng = hasInitial ? parseFloat(lngInput.value) : defaultCenter[1];

            const map = L.map(mapEl).setView([initialLat, initialLng], hasInitial ? 15 : 5);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            let marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);

            function updateInputsFromMarker(lat, lng, options = { updateAddress: true }) {
                latInput.value = lat.toFixed(7);
                lngInput.value = lng.toFixed(7);

                if (options.updateAddress && addressInput) {
                    fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data && data.display_name) {
                                addressInput.value = data.display_name;
                            }
                        })
                        .catch(() => {
                            // diamkan saja jika gagal reverse geocode
                        });
                }
            }

            marker.on('dragend', (event) => {
                const position = event.target.getLatLng();
                updateInputsFromMarker(position.lat, position.lng);
            });

            map.on('click', (event) => {
                const { lat, lng } = event.latlng;
                marker.setLatLng([lat, lng]);
                updateInputsFromMarker(lat, lng);
            });

            function searchAddress() {
                const query = searchInput.value.trim();
                if (!query) return;

                fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(results => {
                        if (!Array.isArray(results) || results.length === 0) {
                            return;
                        }
                        const result = results[0];
                        const lat = parseFloat(result.lat);
                        const lng = parseFloat(result.lon);

                        map.setView([lat, lng], 15);
                        marker.setLatLng([lat, lng]);
                        updateInputsFromMarker(lat, lng, { updateAddress: true });
                    })
                    .catch(() => {
                        // diamkan saja jika gagal mencari alamat
                    });
            }

            if (searchButton) {
                searchButton.addEventListener('click', (event) => {
                    event.preventDefault();
                    searchAddress();
                });
            }

            if (searchInput) {
                searchInput.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        searchAddress();
                    }
                });
            }
        });
    </script>
@endpush
