<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parcel Details - {{ $parcelhub->tracking_id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: white;
            line-height: 1.6;
        }
        .print-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .company-name {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        .tracking-id {
            font-size: 24px;
            color: #666;
            margin-bottom: 5px;
        }
        .print-date {
            font-size: 14px;
            color: #999;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            border-bottom: 2px solid #333;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        .info-box {
            border: 2px solid #ccc;
            padding: 15px;
            background: #f9f9f9;
        }
        .info-label {
            font-weight: bold;
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .info-value {
            font-size: 14px;
            color: #333;
            margin-bottom: 10px;
        }
        .parcel-details {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .detail-item {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        .detail-label {
            font-weight: bold;
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }
        .detail-value {
            font-size: 16px;
            color: #333;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
        }
        .status-active {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status-inactive {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .payment-cod {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .payment-prepaid {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .priority-normal {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .priority-urgent {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        @media print {
            body {
                padding: 0;
            }
            .print-container {
                max-width: none;
            }
        }
    </style>
</head>
<body>
    <div class="print-container">
        <div class="header">
            <div class="company-name">Parcel Branch</div>
            <div class="tracking-id">Tracking ID: {{ $parcelhub->tracking_id }}</div>
            <div class="print-date">Printed on: {{ now()->format('d M Y H:i:s') }}</div>
        </div>

        <div class="section">
            <div class="section-title">Contact Information</div>
            <div class="info-grid">
                <div class="info-box">
                    <div class="info-label">Sender Details</div>
                    <div class="info-value"><strong>{{ $parcelhub->sender_name }}</strong></div>
                    <div class="info-value">{{ $parcelhub->sender_phone }}</div>
                    <div class="info-value">{{ $parcelhub->sender_address }}</div>
                    <div class="info-value">{{ $parcelhub->sender_city }} - {{ $parcelhub->sender_pincode }}</div>
                </div>
                <div class="info-box">
                    <div class="info-label">Receiver Details</div>
                    <div class="info-value"><strong>{{ $parcelhub->receiver_name }}</strong></div>
                    <div class="info-value">{{ $parcelhub->receiver_phone }}</div>
                    <div class="info-value">{{ $parcelhub->receiver_address }}</div>
                    <div class="info-value">{{ $parcelhub->receiver_city }} - {{ $parcelhub->receiver_pincode }}</div>
                </div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">Parcel Information</div>
            <div class="parcel-details">
                <div class="detail-item">
                    <div class="detail-label">Category</div>
                    <div class="detail-value">{{ $parcelhub->category->title ?? 'N/A' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Weight</div>
                    <div class="detail-value">{{ $parcelhub->weight }} kg</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Dimensions</div>
                    <div class="detail-value">{{ $parcelhub->length }} × {{ $parcelhub->breadth }} × {{ $parcelhub->height }} cm</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Payment Method</div>
                    <div class="detail-value">
                        <span class="status-badge payment-{{ $parcelhub->parcel_payment_method }}">
                            {{ strtoupper($parcelhub->parcel_payment_method) }}
                        </span>
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Priority</div>
                    <div class="detail-value">
                        <span class="status-badge priority-{{ $parcelhub->priority_id == 1 ? 'normal' : 'urgent' }}">
                            {{ $parcelhub->priority_name }}
                        </span>
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <span class="status-badge status-{{ $parcelhub->status == 1 ? 'active' : 'inactive' }}">
                            {{ $parcelhub->status_name }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">Financial Information</div>
            <div class="parcel-details">
                <div class="detail-item">
                    <div class="detail-label">Delivery Charge</div>
                    <div class="detail-value">₹{{ number_format($parcelhub->delivery_charge, 2) }}</div>
                </div>
                @if($parcelhub->parcel_payment_method == 'cod')
                <div class="detail-item">
                    <div class="detail-label">Cash Collection</div>
                    <div class="detail-value">₹{{ number_format($parcelhub->cash_collection ?? 0, 2) }}</div>
                </div>
                @endif
                <div class="detail-item">
                    <div class="detail-label">Invoice Number</div>
                    <div class="detail-value">{{ $parcelhub->invoice_no ?? 'N/A' }}</div>
                </div>
            </div>
        </div>

        @if($parcelhub->note)
        <div class="section">
            <div class="section-title">Additional Notes</div>
            <div style="border: 1px solid #ddd; padding: 15px; background: #f9f9f9;">
                {{ $parcelhub->note }}
            </div>
        </div>
        @endif

        <div class="section">
            <div class="section-title">Timeline</div>
            <div class="parcel-details">
                <div class="detail-item">
                    <div class="detail-label">Created At</div>
                    <div class="detail-value">{{ $parcelhub->created_at->format('d M Y H:i:s') }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Last Updated</div>
                    <div class="detail-value">{{ $parcelhub->updated_at->format('d M Y H:i:s') }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Hub</div>
                    <div class="detail-value">{{ $parcelhub->hub->name ?? 'N/A' }}</div>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>This document was generated by Parcel Branch System</p>
            <p>For any queries, please contact your hub administrator</p>
        </div>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html> 