<div class="row g-3 mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-3">{{ $vehicle->plate_number }}</h4>
        <div class="mb-3">
            <span class="badge bg-primary fs-6">{{ $vehicle->vehicle_type }}</span>
        </div>
        <div class="list-group list-group-flush">
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-tachometer me-2'></i>Kapasitas Maksimal</div>
                    <div class="col-8 fw-semibold">{{ $vehicle->max_capacity_kg }} Kg</div>
                </div>
            </div>
        </div>
    </div>
</div>
