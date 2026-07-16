<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg p-4">
                <h4 class="card-title border-bottom pb-2 mb-4">Laporkan Kendala Pengiriman</h4>
                
                <form action="{{ route('complaint.store') }}" method="post" data-parsley-validate>
                    @csrf
                    
                    <div class="mb-3">
                        <label for="shipment_id" class="form-label required">Nomor Resi / Pengiriman</label>
                        <select class="form-select select2 @error('shipment_id') is-invalid @enderror" id="shipment_id" name="shipment_id" required>
                            <option value="">-- Pilih Resi Anda --</option>
                            @foreach($shipments as $shipment)
                                <option value="{{ $shipment->id }}" @selected(old('shipment_id') == $shipment->id)>
                                    {{ $shipment->tracking_number }} - {{ $shipment->receiver_name }} ({{ $shipment->current_status }})
                                </option>
                            @endforeach
                        </select>
                        @error('shipment_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label required">Subjek Keluhan</label>
                        <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" required placeholder="Contoh: Barang rusak saat diterima">
                        @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="description" class="form-label required">Detail Kendala</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required placeholder="Jelaskan kendala Anda secara rinci...">{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="text-end">
                        <a href="{{ route('complaint.index') }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Kirim Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app>
