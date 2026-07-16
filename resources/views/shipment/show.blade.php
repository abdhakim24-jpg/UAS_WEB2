<div class="row g-3 mb-4">
    <div class="col-12">
        <h5 class="fw-bold mb-1">Resi: <span class="text-primary">{{ $shipment->tracking_number }}</span></h5>
        <div class="mb-3">
            @if($shipment->current_status == 'Pending')
                <span class="badge bg-warning text-dark">{{ $shipment->current_status }}</span>
            @elseif($shipment->current_status == 'Delivered')
                <span class="badge bg-success">{{ $shipment->current_status }}</span>
            @elseif($shipment->current_status == 'Cancelled')
                <span class="badge bg-danger">{{ $shipment->current_status }}</span>
            @else
                <span class="badge bg-info text-dark">{{ $shipment->current_status }}</span>
            @endif
        </div>
        
        <div class="row mb-3">
            <div class="col-6">
                <h6 class="text-muted mb-1">Pengirim</h6>
                <div class="fw-semibold">{{ $shipment->sender->name }}</div>
                <small class="text-muted">{{ $shipment->sender->email }}</small>
            </div>
            <div class="col-6">
                <h6 class="text-muted mb-1">Penerima</h6>
                <div class="fw-semibold">{{ $shipment->receiver->name }}</div>
                <small class="text-muted">{{ $shipment->receiver->email }}</small>
            </div>
        </div>

        <div class="list-group list-group-flush border-top pt-2">
            <div class="list-group-item px-0 border-0 py-1">
                <div class="row">
                    <div class="col-5 text-muted">Cabang Asal</div>
                    <div class="col-7 fw-semibold">{{ $shipment->originBranch->branch_name }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0 py-1">
                <div class="row">
                    <div class="col-5 text-muted">Layanan</div>
                    <div class="col-7 fw-semibold">{{ $shipment->service->service_name }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0 py-1">
                <div class="row">
                    <div class="col-5 text-muted">Berat</div>
                    <div class="col-7 fw-semibold">{{ $shipment->weight_kg }} Kg</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0 py-1">
                <div class="row">
                    <div class="col-5 text-muted">Total Biaya</div>
                    <div class="col-7 fw-bold text-success">Rp {{ number_format($shipment->total_cost, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0 py-1">
                <div class="row">
                    <div class="col-5 text-muted">Dibuat Pada</div>
                    <div class="col-7 fw-semibold">{{ $shipment->created_at->format('d M Y H:i') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
