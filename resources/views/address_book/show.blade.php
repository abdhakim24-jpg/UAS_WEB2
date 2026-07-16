<div class="row g-3 mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-3">{{ $address->contact_name }}</h4>
        <div class="list-group list-group-flush">
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-phone me-2'></i>Telepon</div>
                    <div class="col-8 fw-semibold">{{ $address->phone }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-map-pin me-2'></i>Alamat Lengkap</div>
                    <div class="col-8 fw-semibold">{{ $address->full_address }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
