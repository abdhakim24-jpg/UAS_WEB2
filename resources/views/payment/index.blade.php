<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="card shadow-lg p-3">
        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="data-table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">No. Resi</th>
                        <th scope="col">Pengirim</th>
                        <th scope="col">Total Tagihan</th>
                        <th scope="col">Promo / Diskon</th>
                        <th scope="col">Total Dibayar</th>
                        <th scope="col">Metode</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge bg-secondary fs-6">{{ $payment->shipment->tracking_number }}</span></td>
                            <td>{{ $payment->shipment->sender->name }}</td>
                            <td>Rp {{ number_format($payment->shipment->total_cost, 0, ',', '.') }}</td>
                            <td>
                                @if($payment->promo)
                                    <span class="badge bg-success">{{ $payment->promo->code }}</span><br>
                                    <small class="text-danger">-Rp {{ number_format($payment->promo->discount_amount, 0, ',', '.') }}</small>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="fw-bold text-success">Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</td>
                            <td>{{ $payment->payment_method ?? '-' }}</td>
                            <td>
                                @if($payment->status == 'Paid')
                                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Lunas</span>
                                @else
                                    <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i> Pending</span>
                                @endif
                            </td>
                            <td>
                                @if($payment->status == 'Pending')
                                    <a href="{{ route('payment.edit', $payment) }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-wallet2"></i> Proses Bayar
                                    </a>
                                @else
                                    <button class="btn btn-secondary btn-sm" disabled><i class="bi bi-check2-all"></i> Selesai</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app>
