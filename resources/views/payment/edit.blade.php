<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg p-3">
                <form action="{{ route('payment.update', $payment) }}" method="post" class="form">
                    @csrf
                    @method('put')
                    <div class="mb-4 text-center border-bottom pb-3">
                        <h4 class="fw-bold mb-1">Konfirmasi Pembayaran</h4>
                        <h5 class="text-primary mb-0">Resi: {{ $payment->shipment->tracking_number }}</h5>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 border-end">
                            <h6 class="text-muted mb-2">Detail Pengirim</h6>
                            <div class="fw-semibold">{{ $payment->shipment->sender->name }}</div>
                            <div class="small text-muted">{{ $payment->shipment->sender->email }}</div>
                            <div class="small text-muted mt-2">Layanan: {{ $payment->shipment->service->service_name }}</div>
                            <div class="small text-muted">Berat: {{ $payment->shipment->weight_kg }} Kg</div>
                        </div>
                        <div class="col-md-6 ps-md-4">
                            <h6 class="text-muted mb-2">Total Tagihan Awal</h6>
                            <h3 class="fw-bold text-dark" id="display-total-cost">Rp {{ number_format($payment->shipment->total_cost, 0, ',', '.') }}</h3>
                            <input type="hidden" id="base_cost" value="{{ $payment->shipment->total_cost }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="promo_id" class="form-label">Gunakan Kode Promo (Opsional)</label>
                        <select class="form-select @error('promo_id') is-invalid @enderror" id="promo_id" name="promo_id">
                            <option value="" data-discount="0">-- Tanpa Promo --</option>
                            @foreach($promos as $promo)
                                <option value="{{ $promo->id }}" data-discount="{{ $promo->discount_amount }}" @selected(old('promo_id', $payment->promo_id) == $promo->id)>
                                    {{ $promo->code }} (Diskon Rp {{ number_format($promo->discount_amount, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        @error('promo_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="payment_method" class="form-label required">Metode Pembayaran</label>
                        <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                            <option value="">Pilih Metode</option>
                            <option value="Cash" @selected(old('payment_method') == 'Cash')>Cash / Tunai</option>
                            <option value="Transfer" @selected(old('payment_method') == 'Transfer')>Transfer Bank</option>
                            <option value="E-Wallet" @selected(old('payment_method') == 'E-Wallet')>E-Wallet (OVO/Dana/Gopay)</option>
                        </select>
                        @error('payment_method') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="bg-light p-3 rounded mb-4 text-end">
                        <h6 class="text-muted">Total Yang Harus Dibayar:</h6>
                        <h2 class="fw-bold text-success mb-0" id="final_amount_display">Rp 0</h2>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('payment.index') }}" class="btn btn-secondary me-1">Kembali</a>
                        <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-wallet2"></i> Lunasi Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const promoSelect = document.getElementById('promo_id');
            const baseCost = parseFloat(document.getElementById('base_cost').value);
            const finalDisplay = document.getElementById('final_amount_display');

            function calculateTotal() {
                const selectedOption = promoSelect.options[promoSelect.selectedIndex];
                const discount = parseFloat(selectedOption.getAttribute('data-discount')) || 0;
                let finalAmount = baseCost - discount;
                if (finalAmount < 0) finalAmount = 0;
                
                finalDisplay.textContent = 'Rp ' + finalAmount.toLocaleString('id-ID');
            }

            promoSelect.addEventListener('change', calculateTotal);
            calculateTotal(); // initial calculation
        });
    </script>
    @endpush
</x-app>
