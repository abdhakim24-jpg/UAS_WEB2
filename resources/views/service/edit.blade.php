<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="card shadow-lg p-3">
        <form action="{{ route('service.update', $service) }}" method="post" class="form">
            @csrf
            @method('put')
            <div class="mb-3">
                <label for="service_name" class="form-label required">Nama Layanan</label>
                <input class="form-control @error('service_name') is-invalid @enderror" type="text" id="service_name" name="service_name" required value="{{ old('service_name', $service->service_name) }}">
                @error('service_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="base_price" class="form-label required">Harga Dasar (Rp)</label>
                <input class="form-control @error('base_price') is-invalid @enderror" type="number" step="0.01" min="0" id="base_price" name="base_price" required value="{{ old('base_price', $service->base_price) }}">
                @error('base_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="estimated_days" class="form-label required">Estimasi Waktu (Hari)</label>
                <input class="form-control @error('estimated_days') is-invalid @enderror" type="number" min="1" id="estimated_days" name="estimated_days" required value="{{ old('estimated_days', $service->estimated_days) }}">
                @error('estimated_days') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="text-end">
                <a href="{{ route('service.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</x-app>
