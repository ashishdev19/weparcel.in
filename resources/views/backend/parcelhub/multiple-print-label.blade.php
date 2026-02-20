<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiple Parcel Labels</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 10px;
            background: white;
        }
        .labels-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }
        .label-container {
            width: 300px;
            border: 2px solid #333;
            padding: 10px;
            background: white;
            page-break-inside: avoid;
        }
        .header {
            text-align: center;
            border-bottom: 1px solid #333;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .tracking-id {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 3px;
        }
        .company-name {
            font-size: 12px;
            color: #666;
        }
        .section {
            margin-bottom: 10px;
        }
        .section-title {
            font-weight: bold;
            font-size: 10px;
            color: #333;
            margin-bottom: 3px;
            text-transform: uppercase;
        }
        .section-content {
            font-size: 9px;
            line-height: 1.3;
        }
        .sender-info, .receiver-info {
            border: 1px solid #ccc;
            padding: 5px;
            margin-bottom: 5px;
        }
        .parcel-details {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .detail-item {
            margin-bottom: 3px;
            width: 48%;
        }
        .detail-label {
            font-weight: bold;
            font-size: 8px;
            color: #666;
        }
        .detail-value {
            font-size: 9px;
            color: #333;
        }
        .barcode-placeholder {
            text-align: center;
            border: 1px dashed #ccc;
            padding: 10px;
            margin: 10px 0;
            background: #f9f9f9;
        }
        .barcode-text {
            font-family: monospace;
            font-size: 12px;
            letter-spacing: 1px;
        }
        .page-break {
            page-break-before: always;
        }
        @media print {
            body {
                padding: 0;
            }
            .label-container {
                border: 1px solid #333;
            }
            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>
<body>
    <div class="labels-container">
        @foreach($parcelhubs as $index => $parcelhub)
            @if($index > 0 && $index % 6 == 0)
                <div class="page-break"></div>
            @endif
            <div class="label-container">
                <div class="header">
                    <div class="tracking-id">{{ $parcelhub->tracking_id }}</div>
                    <div class="company-name">Parcel Branch</div>
                </div>

                <div class="section">
                    <div class="section-title">From</div>
                    <div class="sender-info">
                        <div class="section-content">
                            <strong>{{ $parcelhub->sender_name }}</strong><br>
                            {{ $parcelhub->sender_phone }}<br>
                            {{ $parcelhub->sender_address }}<br>
                            {{ $parcelhub->sender_city }} - {{ $parcelhub->sender_pincode }}
                        </div>
                    </div>
                </div>

                <div class="section">
                    <div class="section-title">To</div>
                    <div class="receiver-info">
                        <div class="section-content">
                            <strong>{{ $parcelhub->receiver_name }}</strong><br>
                            {{ $parcelhub->receiver_phone }}<br>
                            {{ $parcelhub->receiver_address }}<br>
                            {{ $parcelhub->receiver_city }} - {{ $parcelhub->receiver_pincode }}
                        </div>
                    </div>
                </div>

                <div class="section">
                    <div class="section-title">Details</div>
                    <div class="parcel-details">
                        <div class="detail-item">
                            <div class="detail-label">Category:</div>
                            <div class="detail-value">{{ $parcelhub->category->title ?? 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Weight:</div>
                            <div class="detail-value">{{ $parcelhub->weight }} kg</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Payment:</div>
                            <div class="detail-value">{{ strtoupper($parcelhub->parcel_payment_method) }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Priority:</div>
                            <div class="detail-value">{{ $parcelhub->priority_name }}</div>
                        </div>
                        @if($parcelhub->parcel_payment_method == 'cod')
                        <div class="detail-item">
                            <div class="detail-label">COD:</div>
                            <div class="detail-value">₹{{ number_format($parcelhub->cash_collection ?? 0, 2) }}</div>
                        </div>
                        @endif
                        <div class="detail-item">
                            <div class="detail-label">Charge:</div>
                            <div class="detail-value">₹{{ number_format($parcelhub->delivery_charge, 2) }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Hub:</div>
                            <div class="detail-value">{{ $parcelhub->hub->name ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>

                <div class="barcode-placeholder">
                    <div class="barcode-text">{{ $parcelhub->tracking_id }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html> 