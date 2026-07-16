<div class="row g-3 mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-3">{{ $promo->promo_code }}</h4>
        <div class="list-group list-group-flush">
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-money me-2'></i>Nominal Diskon</div>
                    <div class="col-8 fw-semibold">Rp {{ number_format($promo->discount_amount, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-calendar me-2'></i>Batas Waktu</div>
                    <div class="col-8 fw-semibold">{{ \Carbon\Carbon::parse($promo->valid_until)->format('d M Y H:i') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
