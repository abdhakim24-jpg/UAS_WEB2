<x-app title="{{ $title }}">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white border-bottom pt-4 pb-3">
            <h5 class="card-title fw-bold mb-0"><i class="bi bi-map"></i> Peta Rute Kurir (Manifest Harian)</h5>
        </div>
        <div class="card-body p-0">
            <div id="map" style="height: 600px; width: 100%; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;"></div>
        </div>
    </div>

    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data from controller
            const shipments = @json($shipments);

            // Default center (Jakarta) if no shipments
            let centerLat = -6.200000;
            let centerLng = 106.816666;

            if (shipments.length > 0) {
                centerLat = parseFloat(shipments[0].receiver_address_book.latitude);
                centerLng = parseFloat(shipments[0].receiver_address_book.longitude);
            }

            const map = L.map('map').setView([centerLat, centerLng], 12);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const bounds = [];

            shipments.forEach(function(shipment) {
                const lat = parseFloat(shipment.receiver_address_book.latitude);
                const lng = parseFloat(shipment.receiver_address_book.longitude);
                
                if (!isNaN(lat) && !isNaN(lng)) {
                    bounds.push([lat, lng]);
                    
                    const marker = L.marker([lat, lng]).addTo(map);
                    
                    const popupContent = `
                        <div style="min-width: 200px;">
                            <h6 class="fw-bold border-bottom pb-1 mb-2">${shipment.tracking_number}</h6>
                            <p class="mb-1 small"><strong>Penerima:</strong> ${shipment.receiver_address_book.contact_name}</p>
                            <p class="mb-1 small"><strong>Telepon:</strong> ${shipment.receiver_address_book.phone}</p>
                            <p class="mb-1 small"><strong>Alamat:</strong> ${shipment.receiver_address_book.full_address}</p>
                            <p class="mb-0 mt-2 text-primary fw-bold small"><i class="bi bi-box-seam"></i> ${shipment.current_status}</p>
                        </div>
                    `;
                    
                    marker.bindPopup(popupContent);
                }
            });

            // Adjust map view to fit all markers
            if (bounds.length > 0) {
                map.fitBounds(bounds);
            }
        });
    </script>
    @endpush
</x-app>
