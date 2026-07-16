<div class="row g-3 mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-3">{{ $branch->branch_name }}</h4>
        <div class="mb-3">
            <span class="badge bg-secondary fs-6">{{ strtoupper($branch->branch_type) }}</span>
        </div>
        <div class="list-group list-group-flush">
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-map me-2'></i>Kota</div>
                    <div class="col-8 fw-semibold">{{ $branch->city }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-home me-2'></i>Alamat</div>
                    <div class="col-8 fw-semibold">{{ $branch->address }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
