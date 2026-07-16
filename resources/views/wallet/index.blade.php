<x-app title="{{ $title }}">
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card bg-primary text-white shadow-lg h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-center">
                        <h5 class="text-white-50"><i class="bi bi-wallet2"></i> Saldo Anda</h5>
                        <h2 class="display-5 fw-bold mb-0">Rp {{ number_format($wallet->balance, 0, ',', '.') }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold border-bottom pb-2 mb-3"><i class="bi bi-plus-circle"></i> Top Up Saldo (Simulasi)</h5>
                        <form action="{{ route('wallet.topup') }}" method="POST">
                            @csrf
                            <div class="input-group mb-3">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control form-control-lg @error('amount') is-invalid @enderror" name="amount" min="10000" placeholder="Minimal 10.000" required>
                                <button class="btn btn-success" type="submit">Top Up Sekarang</button>
                            </div>
                            @error('amount') <div class="text-danger small">{{ $message }}</div> @enderror
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom pt-4 pb-3">
                <h5 class="card-title fw-bold mb-0"><i class="bi bi-clock-history"></i> Riwayat Mutasi</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Tanggal</th>
                                <th>Deskripsi / Ref</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transactions as $t)
                            <tr>
                                <td class="ps-4">{{ $t->created_at->format('d M Y, H:i') }}</td>
                                <td>
                                    <strong>{{ $t->description }}</strong><br>
                                    <span class="text-muted small">{{ $t->reference_id ?? '-' }}</span>
                                </td>
                                <td>
                                    @if($t->type == 'Credit')
                                        <span class="badge bg-success">Uang Masuk</span>
                                    @else
                                        <span class="badge bg-danger">Uang Keluar</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-bold {{ $t->type == 'Credit' ? 'text-success' : 'text-danger' }}">
                                        {{ $t->type == 'Credit' ? '+' : '-' }} Rp {{ number_format($t->amount, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat transaksi wallet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white py-3">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</x-app>
