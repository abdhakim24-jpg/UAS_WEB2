<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg p-4">
                <h4 class="card-title border-bottom pb-2 mb-4">Laporkan Kendala Pengiriman</h4>
                
                <form action="{{ route('complaint.store') }}" method="post" enctype="multipart/form-data" data-parsley-validate>
                    @csrf
                    
                    <div class="mb-3">
                        <label for="shipment_id" class="form-label required">Nomor Resi / Pengiriman</label>
                        <select class="form-select select2 @error('shipment_id') is-invalid @enderror" id="shipment_id" name="shipment_id" required>
                            <option value="">-- Pilih Resi Anda --</option>
                            @foreach($shipments as $shipment)
                                <option value="{{ $shipment->id }}" @selected(old('shipment_id') == $shipment->id) data-insurance="{{ $shipment->has_insurance ? '1' : '0' }}">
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

                    <div id="claim_section" class="bg-light p-3 rounded mb-4 border" style="display: none;">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-shield-check"></i> Pengajuan Klaim Asuransi</h6>
                        <p class="small text-muted">Resi ini terlindungi asuransi. Jika paket rusak atau hilang, Anda dapat mengajukan klaim.</p>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="is_claim" name="is_claim" value="1" {{ old('is_claim') ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="is_claim">Ya, Saya ingin mengajukan klaim</label>
                        </div>

                        <div id="claim_fields" style="display: none;">
                            <div class="mb-3">
                                <label for="claim_amount" class="form-label required">Nominal Klaim (Rp)</label>
                                <input type="number" class="form-control @error('claim_amount') is-invalid @enderror" id="claim_amount" name="claim_amount" value="{{ old('claim_amount') }}">
                            </div>
                            <div class="mb-3">
                                <label for="evidence" class="form-label required">Unggah Bukti (Foto Kerusakan/Kehilangan)</label>
                                <input type="file" class="form-control @error('evidence') is-invalid @enderror" id="evidence" name="evidence" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('complaint.index') }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Kirim Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const shipmentSelect = document.getElementById('shipment_id');
            const claimSection = document.getElementById('claim_section');
            const isClaim = document.getElementById('is_claim');
            const claimFields = document.getElementById('claim_fields');
            const claimAmount = document.getElementById('claim_amount');
            const evidence = document.getElementById('evidence');

            function toggleShipment() {
                const selected = shipmentSelect.options[shipmentSelect.selectedIndex];
                const hasInsurance = selected ? selected.getAttribute('data-insurance') === '1' : false;
                
                if (hasInsurance) {
                    claimSection.style.display = 'block';
                } else {
                    claimSection.style.display = 'none';
                    isClaim.checked = false;
                    toggleClaim();
                }
            }

            function toggleClaim() {
                if (isClaim.checked) {
                    claimFields.style.display = 'block';
                    claimAmount.setAttribute('required', 'required');
                    evidence.setAttribute('required', 'required');
                } else {
                    claimFields.style.display = 'none';
                    claimAmount.removeAttribute('required');
                    evidence.removeAttribute('required');
                }
            }

            if(shipmentSelect) {
                shipmentSelect.addEventListener('change', toggleShipment);
                toggleShipment();
            }
            if(isClaim) {
                isClaim.addEventListener('change', toggleClaim);
                toggleClaim();
            }
        });
    </script>
    @endpush
</x-app>
