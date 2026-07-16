<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="card shadow-lg p-3">
        <form action="{{ route('promo.update', $promo) }}" method="post" class="form">
            @csrf
            @method('put')
            <div class="mb-3">
                <label for="promo_code" class="form-label required">Kode Promo</label>
                <input class="form-control @error('promo_code') is-invalid @enderror" type="text" id="promo_code" name="promo_code" required value="{{ old('promo_code', $promo->promo_code) }}">
                @error('promo_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="discount_amount" class="form-label required">Nominal Diskon (Rp)</label>
                <input class="form-control @error('discount_amount') is-invalid @enderror" type="number" step="0.01" min="1" id="discount_amount" name="discount_amount" required value="{{ old('discount_amount', $promo->discount_amount) }}">
                @error('discount_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="valid_until" class="form-label required">Batas Waktu</label>
                <input class="form-control @error('valid_until') is-invalid @enderror" type="datetime-local" id="valid_until" name="valid_until" required value="{{ old('valid_until', \Carbon\Carbon::parse($promo->valid_until)->format('Y-m-d\TH:i')) }}">
                @error('valid_until') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="text-end">
                <a href="{{ route('promo.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</x-app>
