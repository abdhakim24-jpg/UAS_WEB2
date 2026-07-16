<!DOCTYPE html>
<html>
<head>
    <title>Pembaruan Status Pengiriman</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { padding: 20px; max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 8px; }
        .header { background: #007bff; color: #fff; padding: 10px 20px; border-radius: 8px 8px 0 0; text-align: center; }
        .content { padding: 20px; }
        .status-box { background: #f8f9fa; border-left: 4px solid #007bff; padding: 15px; margin: 20px 0; }
        .footer { text-align: center; font-size: 12px; color: #777; margin-top: 20px; border-top: 1px solid #ddd; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>EkspedisiKu Update</h2>
        </div>
        <div class="content">
            <p>Halo,</p>
            <p>Ada pembaruan status untuk paket Anda dengan nomor resi <strong>{{ $shipment->tracking_number }}</strong>.</p>
            
            <div class="status-box">
                <h3 style="margin-top: 0; color: #007bff;">Status Terbaru: {{ $status }}</h3>
                <p><strong>Lokasi:</strong> {{ $location }}</p>
                <p><strong>Waktu Update:</strong> {{ now()->format('d M Y, H:i') }}</p>
            </div>

            <p>Rincian Pengiriman:</p>
            <ul>
                <li><strong>Pengirim:</strong> {{ $shipment->sender->name }}</li>
                <li><strong>Penerima:</strong> {{ $shipment->receiver_name }}</li>
                <li><strong>Layanan:</strong> {{ $shipment->service->service_name }}</li>
            </ul>

            <p>Terima kasih telah menggunakan layanan EkspedisiKu!</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} EkspedisiKu. Hak cipta dilindungi.
        </div>
    </div>
</body>
</html>
