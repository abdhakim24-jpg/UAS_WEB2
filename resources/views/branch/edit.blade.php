<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="card shadow-lg p-3">
        <form action="{{ route('branch.update', $branch) }}" method="post" class="form">
            @csrf
            @method('put')
            <div class="mb-3">
                <label for="branch_name" class="form-label required">Nama Cabang</label>
                <input class="form-control @error('branch_name') is-invalid @enderror" type="text" id="branch_name" name="branch_name" required value="{{ old('branch_name', $branch->branch_name) }}">
                @error('branch_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="branch_type" class="form-label required">Tipe Cabang</label>
                <select class="form-select @error('branch_type') is-invalid @enderror" id="branch_type" name="branch_type" required>
                    <option value="">Pilih Tipe</option>
                    <option value="hub" @selected(old('branch_type', $branch->branch_type) == 'hub')>Hub (Pusat)</option>
                    <option value="agent" @selected(old('branch_type', $branch->branch_type) == 'agent')>Agent (Cabang Pembantu)</option>
                </select>
                @error('branch_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="city" class="form-label required">Kota</label>
                <input class="form-control @error('city') is-invalid @enderror" type="text" id="city" name="city" required value="{{ old('city', $branch->city) }}">
                @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="address" class="form-label required">Alamat Lengkap</label>
                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" required>{{ old('address', $branch->address) }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="text-end">
                <a href="{{ route('branch.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</x-app>
