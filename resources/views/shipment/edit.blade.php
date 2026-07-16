<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="card shadow-lg p-3">
        <form action="{{ route('shipment.update', $shipment) }}" method="post" class="form">
            @csrf
            @method('put')
            <div class="mb-4">
                <h5>Update Status Pengiriman: <span class="badge bg-secondary">{{ $shipment->tracking_number }}</span></h5>
            </div>
            <div class="mb-3">
                <label for="current_status" class="form-label required">Status Saat Ini</label>
                <select class="form-select @error('current_status') is-invalid @enderror" id="current_status" name="current_status" required>
                    <option value="Pending" @selected(old('current_status', $shipment->current_status) == 'Pending')>Pending</option>
                    <option value="Processing" @selected(old('current_status', $shipment->current_status) == 'Processing')>Processing</option>
                    <option value="In Transit" @selected(old('current_status', $shipment->current_status) == 'In Transit')>In Transit</option>
                    <option value="Delivered" @selected(old('current_status', $shipment->current_status) == 'Delivered')>Delivered</option>
                    <option value="Cancelled" @selected(old('current_status', $shipment->current_status) == 'Cancelled')>Cancelled</option>
                </select>
                @error('current_status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="text-end">
                <a href="{{ route('shipment.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Status</button>
            </div>
        </form>
    </div>
</x-app>
