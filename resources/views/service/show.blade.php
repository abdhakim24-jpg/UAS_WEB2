<div class="row g-3 mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-3">{{ $service->service_name }}</h4>
        <div class="list-group list-group-flush">
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-money me-2'></i>Harga Dasar</div>
                    <div class="col-8 fw-semibold">Rp {{ number_format($service->base_price, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-time me-2'></i>Estimasi Waktu</div>
                    <div class="col-8 fw-semibold">{{ $service->estimated_days }} Hari</div>
                </div>
            </div>
        </div>
    </div>
</div>
