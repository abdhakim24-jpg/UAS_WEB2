<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="card shadow-lg p-3">
        <form action="{{ route('vehicle.update', $vehicle) }}" method="post" class="form">
            @csrf
            @method('put')
            <div class="mb-3">
                <label for="plate_number" class="form-label required">Plat Nomor</label>
                <input class="form-control @error('plate_number') is-invalid @enderror" type="text" id="plate_number" name="plate_number" required value="{{ old('plate_number', $vehicle->plate_number) }}">
                @error('plate_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="vehicle_type" class="form-label required">Tipe Kendaraan</label>
                <select class="form-select @error('vehicle_type') is-invalid @enderror" id="vehicle_type" name="vehicle_type" required>
                    <option value="">Pilih Tipe</option>
                    <option value="Motor" @selected(old('vehicle_type', $vehicle->vehicle_type) == 'Motor')>Motor</option>
                    <option value="Mobil" @selected(old('vehicle_type', $vehicle->vehicle_type) == 'Mobil')>Mobil</option>
                    <option value="Truk" @selected(old('vehicle_type', $vehicle->vehicle_type) == 'Truk')>Truk</option>
                </select>
                @error('vehicle_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="max_capacity_kg" class="form-label required">Kapasitas Maksimal (Kg)</label>
                <input class="form-control @error('max_capacity_kg') is-invalid @enderror" type="number" step="0.1" min="1" id="max_capacity_kg" name="max_capacity_kg" required value="{{ old('max_capacity_kg', $vehicle->max_capacity_kg) }}">
                @error('max_capacity_kg') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="text-end">
                <a href="{{ route('vehicle.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</x-app>
