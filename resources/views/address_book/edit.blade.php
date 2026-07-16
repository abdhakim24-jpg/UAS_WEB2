<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="card shadow-lg p-3">
        <form action="{{ route('address-book.update', $address) }}" method="post" class="form">
            @csrf
            @method('put')
            <div class="mb-3">
                <label for="contact_name" class="form-label required">Nama Kontak</label>
                <input class="form-control @error('contact_name') is-invalid @enderror" type="text" id="contact_name" name="contact_name" required value="{{ old('contact_name', $address->contact_name) }}">
                @error('contact_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label required">Nomor Telepon</label>
                <input class="form-control @error('phone') is-invalid @enderror" type="text" id="phone" name="phone" required value="{{ old('phone', $address->phone) }}">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="full_address" class="form-label required">Alamat Lengkap</label>
                <textarea class="form-control @error('full_address') is-invalid @enderror" id="full_address" name="full_address" rows="3" required>{{ old('full_address', $address->full_address) }}</textarea>
                @error('full_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="latitude" class="form-label">Latitude (Opsional)</label>
                    <input class="form-control @error('latitude') is-invalid @enderror" type="number" step="any" id="latitude" name="latitude" value="{{ old('latitude', $addressBook->latitude) }}">
                    @error('latitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="longitude" class="form-label">Longitude (Opsional)</label>
                    <input class="form-control @error('longitude') is-invalid @enderror" type="number" step="any" id="longitude" name="longitude" value="{{ old('longitude', $addressBook->longitude) }}">
                    @error('longitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="text-end">
                <a href="{{ route('address-book.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</x-app>
