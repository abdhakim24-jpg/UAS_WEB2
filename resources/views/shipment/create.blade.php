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
                </div>
                <div class="col-md-4">
                    <label for="weight_kg" class="form-label required">Berat (Kg)</label>
                    <input class="form-control @error('weight_kg') is-invalid @enderror" type="number" step="0.1" min="0.1" id="weight_kg" name="weight_kg" required value="{{ old('weight_kg') }}">
                    @error('weight_kg') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="text-end mt-4">
                <a href="{{ route('shipment.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Proses Pengiriman</button>
            </div>
        </form>
    </div>
</x-app>
