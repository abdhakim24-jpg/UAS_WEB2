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
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="card-title mb-0">Detail Pengiriman</h5>
            <div>
                <a href="{{ route('shipment.label', $shipment) }}" target="_blank" class="btn btn-secondary me-2">
                    <i class="bi bi-printer"></i> Cetak Label
                </a>
                <a href="{{ route('shipment.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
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

        <div class="mt-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2">Riwayat Pelacakan</h6>
            <div class="table-responsive mb-4">
                <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th>Lokasi</th>
                            <th>Pembaruan Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shipment->trackingHistories()->latest('recorded_at')->get() as $history)
                            <tr>
                                <td>{{ $history->recorded_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $history->status }}</span>
                                </td>
                                <td>{{ $history->location }}</td>
                                <td>{{ $history->updater->name ?? 'Sistem' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada riwayat</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(in_array(Auth::user()->role, ['Superadmin', 'Admin']))
            <div class="card bg-light border-0 shadow-none">
                <div class="card-body p-3">
                    <h6 class="fw-bold mb-3">Tambah Riwayat Pelacakan</h6>
                    <form action="{{ route('shipment.tracking.store', $shipment) }}" method="post">
                        @csrf
                        <div class="row g-2">
                            <div class="col-md-3">
                                <label class="form-label small">Status</label>
                                <select class="form-select form-select-sm" name="status" required>
                                    <option value="Pending">Pending</option>
                                    <option value="Processing">Processing</option>
                                    <option value="In Transit">In Transit</option>
                                    <option value="Delivered">Delivered</option>
                                    <option value="Cancelled">Cancelled</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small">Lokasi</label>
                                <input type="text" class="form-control form-control-sm" name="location" required placeholder="Contoh: Gudang Jakarta">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Waktu</label>
                                <input type="datetime-local" class="form-control form-control-sm" name="recorded_at" required value="{{ date('Y-m-d\TH:i') }}">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary btn-sm w-100">Simpan</button>
                            </div>
                            <div class="col-12 mt-2">
                                <input type="text" class="form-control form-control-sm" name="proof_of_delivery" placeholder="Catatan tambahan / Bukti (opsional)">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
