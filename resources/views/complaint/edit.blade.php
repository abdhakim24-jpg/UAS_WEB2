<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg p-4">
                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-ticket-detailed"></i> Detail Keluhan</h5>
                <div class="bg-light p-3 rounded mb-4">
                    <div class="row">
                        <div class="col-sm-3 text-muted">No. Resi</div>
                        <div class="col-sm-9 fw-bold">{{ $complaint->shipment->tracking_number }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-sm-3 text-muted">Pelapor</div>
                        <div class="col-sm-9">{{ $complaint->user->name }} ({{ $complaint->user->email }})</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-sm-3 text-muted">Waktu Lapor</div>
                        <div class="col-sm-9">{{ $complaint->created_at->format('d F Y, H:i') }}</div>
                    </div>
                </div>

                <h5 class="fw-bold border-bottom pb-2 mb-3">{{ $complaint->subject }}</h5>
                <p style="white-space: pre-wrap;">{{ $complaint->description }}</p>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Tindak Lanjut & Update Status</h5>
                <form action="{{ route('complaint.update', $complaint) }}" method="post">
                    @csrf
                    @method('put')
                    <div class="mb-4">
                        <label class="form-label">Ubah Status Tiket</label>
                        <select name="status" class="form-select form-select-lg @error('status') is-invalid @enderror" required>
                            <option value="Open" @selected($complaint->status == 'Open')>Open (Belum ditangani)</option>
                            <option value="Investigating" @selected($complaint->status == 'Investigating')>Investigating (Sedang Diperiksa)</option>
                            <option value="Closed" @selected($complaint->status == 'Closed')>Closed (Selesai)</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="text-end">
                        <a href="{{ route('complaint.index') }}" class="btn btn-secondary me-2">Kembali</a>
                        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app>
