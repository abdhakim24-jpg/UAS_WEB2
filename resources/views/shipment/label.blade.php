<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label Pengiriman - {{ $shipment->tracking_number }}</title>
    <style>
        @page {
            size: 100mm 150mm;
            margin: 0;
        }
        body {
            margin: 0;
            padding: 5mm;
            width: 100mm;
            height: 150mm;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
        }
        .label-container {
            border: 2px solid #000;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding: 5px;
            font-weight: bold;
            font-size: 18px;
            text-transform: uppercase;
        }
        .barcode-area {
            text-align: center;
            padding: 10px;
            border-bottom: 2px solid #000;
        }
        .barcode-area img {
            max-width: 90%;
            height: 50px;
        }
        .tracking-text {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .info-row {
            display: flex;
            border-bottom: 2px solid #000;
        }
        .info-col {
            flex: 1;
            padding: 5px;
        }
        .info-col:first-child {
            border-right: 2px solid #000;
        }
        .section-title {
            font-size: 10px;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 3px;
        }
        .bold-text {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .details-area {
            padding: 5px;
            border-bottom: 2px solid #000;
        }
        .footer {
            text-align: center;
            padding: 10px;
            font-size: 10px;
            margin-top: auto;
        }
    </style>
    <!-- JsBarcode library -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
</head>
<body>
    <div class="label-container">
        <div class="header">
            EkspedisiKu
        </div>
        
        <div class="barcode-area">
            <svg id="barcode"></svg>
            <div class="tracking-text">{{ $shipment->tracking_number }}</div>
        </div>

        <div class="info-row">
            <div class="info-col">
                <div class="section-title">Penerima</div>
                <div class="bold-text">{{ $shipment->receiver_name }}</div>
                <div>{{ $shipment->receiver_phone }}</div>
                <div style="margin-top: 5px;">{{ $shipment->receiver_address }}</div>
            </div>
        </div>

        <div class="info-row">
            <div class="info-col">
                <div class="section-title">Pengirim</div>
                <div class="bold-text">{{ $shipment->sender->name }}</div>
                <div>{{ $shipment->sender->phone_number ?? '-' }}</div>
            </div>
            <div class="info-col">
                <div class="section-title">Layanan</div>
                <div class="bold-text">{{ $shipment->service->service_name }}</div>
                <div style="margin-top: 5px;">
                    <strong>Berat:</strong> {{ $shipment->weight_kg }} kg
                </div>
            </div>
        </div>

        <div class="details-area">
            <div class="section-title">Instruksi Tambahan</div>
            <div>- Harap ditangani dengan hati-hati</div>
            @if($shipment->payment && $shipment->payment->is_cod)
            <div style="margin-top: 10px; font-size: 16px; font-weight: bold; text-align: center; border: 2px dashed #000; padding: 5px;">
                COD: Rp {{ number_format($shipment->payment->amount_paid, 0, ',', '.') }}
            </div>
            @endif
        </div>

        <div class="footer">
            Dicetak pada: {{ now()->format('d M Y H:i') }}<br>
            Sistem Manajemen Ekspedisi
        </div>
    </div>

    <script>
        JsBarcode("#barcode", "{{ $shipment->tracking_number }}", {
            format: "CODE128",
            lineColor: "#000",
            width: 2,
            height: 50,
            displayValue: false
        });
        
        // Auto print
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>
