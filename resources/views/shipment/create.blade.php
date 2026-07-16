<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="card shadow-lg p-3">
        <form action="{{ route('shipment.store') }}" method="post" class="form">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="sender_id" class="form-label required">Pengirim</label>
                    <select class="form-select @error('sender_id') is-invalid @enderror" id="sender_id" name="sender_id" required>
                        <option value="">Pilih Pengirim</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected(old('sender_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    @error('sender_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="receiver_id" class="form-label required">Penerima</label>
                    <select class="form-select @error('receiver_id') is-invalid @enderror" id="receiver_id" name="receiver_id" required>
                        <option value="">Pilih Penerima</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected(old('receiver_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    @error('receiver_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="origin_branch_id" class="form-label required">Cabang Asal</label>
                    <select class="form-select @error('origin_branch_id') is-invalid @enderror" id="origin_branch_id" name="origin_branch_id" required>
                        <option value="">Pilih Cabang</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('origin_branch_id') == $branch->id)>{{ $branch->branch_name }}</option>
                        @endforeach
                    </select>
                    @error('origin_branch_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="service_id" class="form-label required">Layanan</label>
                    <select class="form-select @error('service_id') is-invalid @enderror" id="service_id" name="service_id" required>
                        <option value="">Pilih Layanan</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->service_name }} (Rp {{ number_format($service->base_price, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                    @error('service_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="has_insurance" name="has_insurance" value="1" {{ old('has_insurance') ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold text-primary" for="has_insurance">
                            Gunakan Asuransi Pengiriman
                        </label>
                    </div>
                    
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            // Select2 init
                            $('.select2').select2({
                                theme: 'bootstrap-5'
                            });

                            // Toggle insurance
                            const cbInsurance = document.getElementById('has_insurance');
                            const boxInsurance = document.getElementById('insurance_value_container');
                            const inputInsurance = document.getElementById('insurance_value');

                            function toggleInsurance() {
                                if (cbInsurance.checked) {
                                    boxInsurance.style.display = 'block';
                                    inputInsurance.setAttribute('required', 'required');
                                } else {
                                    boxInsurance.style.display = 'none';
                                    inputInsurance.removeAttribute('required');
                                }
                            }

                            if (cbInsurance) {
                                cbInsurance.addEventListener('change', toggleInsurance);
                                toggleInsurance(); // initial run
                            }
                        });
                    </script>
                    
                    <div class="mb-4" id="insurance_value_container" style="display: none;">
                        <label for="insurance_value" class="form-label">Nilai Barang (Untuk Asuransi)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control @error('insurance_value') is-invalid @enderror" id="insurance_value" name="insurance_value" value="{{ old('insurance_value') }}">
                        </div>
                        <small class="text-muted">Biaya asuransi adalah 1% dari nilai barang.</small>
                        @error('insurance_value') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="weight_kg" class="form-label required">Berat Barang (kg)</label>
                        <input type="number" step="0.1" min="0.1" class="form-control @error('weight_kg') is-invalid @enderror" id="weight_kg" name="weight_kg" value="{{ old('weight_kg') }}" required>
                        @error('weight_kg') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="payment_method" class="form-label required">Metode Pembayaran</label>
                        <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                            <option value="Cash" @selected(old('payment_method') == 'Cash')>Cash (Tunai)</option>
                            <option value="Wallet" @selected(old('payment_method') == 'Wallet')>Corporate Wallet (B2B)</option>
                        </select>
                        <small class="text-muted">Pilih Corporate Wallet jika Anda adalah pelanggan B2B dengan saldo aktif.</small>
                        @error('payment_method') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="text-end mt-4">
                <a href="{{ route('shipment.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Proses Pengiriman</button>
            </div>
        </form>
    </div>
</x-app>
