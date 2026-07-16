<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ $title }} - {{ env('APP_NAME', 'EkspedisiKu') }}</title>
    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
    <!-- Vendor CSS Files -->
    <link href="{{ asset('niceadmin/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('niceadmin/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <!-- Template Main CSS File -->
    <link href="{{ asset('niceadmin/css/style.css') }}" rel="stylesheet">
    <style>
        .timeline { border-left: 2px solid #0d6efd; padding-left: 20px; position: relative; list-style: none; margin-left: 10px;}
        .timeline li { margin-bottom: 25px; position: relative; }
        .timeline li::before {
            content: ''; position: absolute; left: -27px; top: 0; width: 12px; height: 12px;
            background: #0d6efd; border-radius: 50%;
        }
        .timeline-date { font-size: 0.85rem; color: #6c757d; display: block; margin-bottom: 5px; }
        .timeline-status { font-weight: bold; font-size: 1.1rem; }
        .timeline-location { font-size: 0.95rem; color: #495057; }
    </style>
</head>
<body class="bg-light">

<main>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="text-center mb-5">
                    <h1 class="fw-bold text-primary">Cek Resi Pengiriman</h1>
                    <p class="text-muted">Masukkan nomor resi untuk melacak status paket Anda.</p>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-body p-4">
                        <form action="{{ route('track.index') }}" method="GET" class="d-flex gap-2">
                            <input type="text" name="resi" class="form-control form-control-lg" placeholder="Contoh: AWB-20260716-ABCD" value="{{ request('resi') }}" required>
                            <button type="submit" class="btn btn-primary btn-lg px-4">Lacak</button>
                        </form>
                    </div>
                </div>

                @if($tracking_number)
                    @if($shipment)
                        <div class="card shadow-sm">
                            <div class="card-header bg-white p-4 pb-0 border-0">
                                <div class="row align-items-center">
                                    <div class="col-sm-6">
                                        <h5 class="fw-bold mb-0 text-primary">{{ $shipment->tracking_number }}</h5>
                                        <p class="mb-0 text-muted small">Layanan: {{ $shipment->service->service_name }} | Berat: {{ $shipment->weight_kg }} Kg</p>
                                    </div>
                                    <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                                        <div class="d-inline-block text-start border rounded px-3 py-2 bg-light">
                                            <div class="small text-muted">Pengirim</div>
                                            <div class="fw-bold">{{ $shipment->sender->name }}</div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                            </div>
                            <div class="card-body p-4 pt-0">
                                <h6 class="fw-bold mb-4">Riwayat Perjalanan Paket</h6>
                                <ul class="timeline m-0">
                                    @forelse($shipment->trackingHistories as $history)
                                        <li>
                                            <span class="timeline-date">{{ $history->recorded_at->format('d M Y, H:i') }} WIB</span>
                                            <div class="timeline-status text-primary">{{ $history->status }}</div>
                                            <div class="timeline-location"><i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $history->location }}</div>
                                            @if($history->proof_of_delivery)
                                                <div class="mt-2 p-2 bg-light rounded small border">
                                                    <strong>Catatan:</strong> {{ $history->proof_of_delivery }}
                                                </div>
                                            @endif
                                        </li>
                                    @empty
                                        <div class="alert alert-warning">Belum ada riwayat pelacakan untuk resi ini.</div>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-danger shadow-sm text-center p-4">
                            <h5 class="fw-bold mb-2">Resi Tidak Ditemukan</h5>
                            <p class="mb-0">Mohon periksa kembali nomor resi <strong>{{ $tracking_number }}</strong> yang Anda masukkan.</p>
                        </div>
                    @endif
                @endif
                
                <div class="text-center mt-5">
                    <a href="{{ route('login') }}" class="text-decoration-none">Kembali ke Beranda / Login</a>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="{{ asset('niceadmin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
