<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    
    <div class="card shadow-lg p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title mb-0">Rekonsiliasi Dana COD dari Kurir</h5>
        </div>
        
        <form action="{{ route('cod.reconcile') }}" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table table-bordered table-hover w-100" id="cod-table">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center" style="width: 50px;">
                                <input type="checkbox" id="check-all" class="form-check-input">
                            </th>
                            <th scope="col">No. Resi</th>
                            <th scope="col">Nominal COD</th>
                            <th scope="col">Kurir / Kolektor</th>
                            <th scope="col">Waktu Bayar</th>
                            <th scope="col">Status Rekonsiliasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            <tr>
                                <td class="text-center">
                                    @if(!$payment->is_reconciled)
                                        <input type="checkbox" name="payment_ids[]" value="{{ $payment->id }}" class="form-check-input check-item">
                                    @endif
                                </td>
                                <td><span class="badge bg-secondary">{{ $payment->shipment->tracking_number }}</span></td>
                                <td class="fw-bold text-success">Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</td>
                                <td>{{ $payment->collectedBy ? $payment->collectedBy->name : 'N/A' }}</td>
                                <td>{{ $payment->updated_at->format('d M Y H:i') }}</td>
                                <td>
                                    @if($payment->is_reconciled)
                                        <span class="badge bg-success"><i class="bi bi-check-all"></i> Disetor</span>
                                    @else
                                        <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split"></i> Belum Disetor</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary" id="btn-reconcile" disabled>
                    <i class="bi bi-wallet2"></i> Setorkan / Rekonsiliasi Terpilih
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const checkAll = document.getElementById('check-all');
            const checkItems = document.querySelectorAll('.check-item');
            const btnReconcile = document.getElementById('btn-reconcile');

            function updateBtn() {
                const anyChecked = Array.from(checkItems).some(item => item.checked);
                btnReconcile.disabled = !anyChecked;
            }

            checkAll.addEventListener('change', function() {
                checkItems.forEach(item => {
                    item.checked = checkAll.checked;
                });
                updateBtn();
            });

            checkItems.forEach(item => {
                item.addEventListener('change', updateBtn);
            });
        });
    </script>
    @endpush
</x-app>
