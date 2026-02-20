<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="shortcut icon" href="{{ asset('backend/') }}/images/favicon.jpg">
    <style>
        .main-table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #000;
            font-family: Arial, sans-serif;
        }
        .main-table td, .main-table th {
            padding: 8px;
            vertical-align: top;
            border: 1px solid #000;
            font-size: 12px;
        }
        .header-logo {
            /* background: #ff944d; */
            text-align: center;
            padding: 5px;
        }
        .header-logo img {
            width: 100px;
            height: auto;
            max-height: 50px;
        }
        .section-title {
            font-weight: bold;
            font-size: 1.1em;
        }
        .label-section {
            width: 4in;
            height: 6in;
            max-width: 4in;
            max-height: 6in;
            margin: auto;
            position: relative;
            background: white;
        }
        .barcode-section {
            text-align: center;
            padding: 5px;
            background: white;
            border: 1px solid #000;
        }
        .barcode-container {
            background: white !important;
            padding: 5px;
            margin: 5px 0;
        }
        .barcode-container svg {
            background: white !important;
            border: none !important;
            max-width: 250px;
            height: 50px;
        }
        .barcode-text {
            font-family: 'Courier New', monospace;
            font-size: 14px;
            font-weight: bold;
            color: #000;
            margin-top: 5px;
            letter-spacing: 2px;
        }
        .amount-section {
            font-size: 1.8em;
            font-weight: bold;
            text-align: right;
            color: #000;
        }
        .prepaid-section {
            font-size: 1.2em;
            font-weight: bold;
            text-align: left;
        }
        .nested-product-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }
        .nested-product-table th, .nested-product-table td {
            border: 1px solid #000;
            padding: 5px;
            font-size: 11px;
        }
        .nested-product-table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .info-label {
            font-weight: bold;
            font-size: 11px;
            color: #333;
        }
        .info-value {
            font-size: 12px;
            color: #000;
            margin-bottom: 8px;
        }
        
        /* Production-ready styles */
        .cod-amount {
            color: #d9534f;
            font-weight: bold;
        }
        .prepaid-amount {
            color: #5cb85c;
            font-weight: bold;
        }
        
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            body {
                font-size: 12px !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .label-size {
                display: none !important;
            }
            .label-section {
                width: 4in !important;
                height: 6in !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            @page {
                size: 4in 6in !important;
                margin: 0 !important;
            }
            .main-table, .main-table td, .main-table th,
            .nested-product-table th, .nested-product-table td {
                border: 1px solid #000 !important;
                -webkit-print-color-adjust: exact !important;
            }
            .barcode-section, .barcode-container {
                background: white !important;
                -webkit-print-color-adjust: exact !important;
            }
            .barcode-container svg {
                background: white !important;
                fill: #000 !important;
                color: #000 !important;
            }
            .header-logo {
                /* background: #ff944d !important; */
                -webkit-print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>
<div class="label-size" style="margin-bottom: 5px">
    <span style="color:red">Label size: 4in X 6in</span>
</div>
@foreach($parcels as $parcel)
<div class="label-section">
    <table class="main-table">
        <!-- Header Section -->
        <tr>
            <td class="header-logo" style="width: 35%; padding: 0;">
                <div style="display: flex; align-items: center; justify-content: center; height: 100px; width: 100%;">
                    <img alt="Logo" src="{{ settings()->logo_image }}" class="logo" style="max-height: 80px; max-width: 100%;">
                </div>
            </td>
            <td style="width: 65%; padding: 10px;">
                <div class="info-label" style="font-weight:bold; font-size:1.5em;">Merchant Name:</div>
                <div class="info-value">{{ $parcel->merchant->business_name ?? 'Default Business Name' }}</div>
                <div class="info-label" style="font-weight:bold; font-size:1.5em;">Address:</div>
                <div class="info-value">{{ $parcel->merchant->address ?? 'Default Address, City, State' }}</div>
            </td>
        </tr>
        
        <!-- Customer & Order Details -->
        <tr>
            <td colspan="2" style="padding:0;">
                <table style="width:100%; border-collapse:collapse;">
                    <tr>
                        <td style="width:50%; padding: 10px; vertical-align: top;">
                            <div class="info-label" style="font-weight:bold; font-size:1.5em;">Receiver Name:</div>
                            <div class="info-value">{{ $parcel->customer_name ?? 'Customer Name' }}</div>
                            
                            <div class="info-label" style="font-weight:bold; font-size:1.5em;">Phone:</div>
                            <div class="info-value">{{ $parcel->customer_phone ?? '+91-XXXXXXXXXX' }}</div>
                            
                            <div class="info-label" style="font-weight:bold; font-size:1.5em;">Address:</div>
                            <div class="info-value">{{ $parcel->customer_address ?? 'Customer Address, City, State, PIN' }}</div>
                        </td>
                        <td style="width:50%; padding: 10px; vertical-align: top;">
                            <div class="info-label" style="font-weight:bold; font-size:1.5em;">Order No:</div>
                            <div class="info-value">{{ $parcel->invoice_no ?? 'ORD-' . date('Ymd') . '-001' }}</div>
                            
                            <div class="info-label" style="font-weight:bold; font-size:1.5em;">Invoice Date:</div>
                            <div class="info-value">{{ $parcel->created_at ? $parcel->created_at->format('d-m-Y') : date('d-m-Y') }}</div>
                            
                            <div class="info-label" style="font-weight:bold; font-size:1.5em;">Weight:</div>
                            <div class="info-value">{{ $parcel->weight ?? '0.5' }} kg</div>
                            
                            <div class="info-label" style="font-weight:bold; font-size:1.5em;">Dimension:</div>
                            <div class="info-value">
                                @if($parcel->length || $parcel->breadth || $parcel->height)
                                    {{ $parcel->length ?? 0 }}cm x {{ $parcel->breadth ?? 0 }}cm x {{ $parcel->height ?? 0 }}cm
                                @else
                                    -
                                @endif
                            </div>
                            
                            <div class="info-label" style="font-weight:bold; font-size:1.5em;">E-way Bill:</div>
                            <div class="info-value">{{ $parcel->eway_bill ?? '' }}</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- Barcode Section - Hardcoded and Permanent -->
        <tr>
            <td colspan="2" class="barcode-section" style="text-align:center; color:#000; padding: 10px 0;">
                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; width: 100%;">
                    <span style="display:inline-block; color:#000;">{!! $parcel->barcodeprint !!}</span>
                    <div style="color:#000; font-weight:bold; margin-top: 4px;">{{ $parcel->tracking_id }}</div>
                </div>
            </td>
        </tr>
        
        <!-- Product Details -->
        <tr>
            <td colspan="2" style="padding:0; border:none;">
                <table class="nested-product-table">
                    <thead>
                        <tr>
                            <th style="text-align:left; width:60%;">Product Name</th>
                            <th style="text-align:center; width:15%;">Qty</th>
                            <th style="text-align:right; width:25%;">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $parcel->product_name ?? $parcel->note ?? 'General Parcel Item' }}</td>
                            <td style="text-align:center;">{{ $parcel->quantity ?? '1' }}</td>
                            <td style="text-align:right;">₹ {{ number_format($parcel->selling_price ?? $parcel->cash_collection ?? 0, 2) }}</td>
                        </tr>
                        @if(isset($parcel->additional_items) && is_array($parcel->additional_items))
                            @foreach($parcel->additional_items as $item)
                                <tr>
                                    <td>{{ $item['name'] ?? 'Additional Item' }}</td>
                                    <td style="text-align:center;">{{ $item['qty'] ?? '1' }}</td>
                                    <td style="text-align:right;">₹ {{ number_format($item['price'] ?? 0, 2) }}</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </td>
        </tr>
        
        <!-- Amount Section -->
        <tr>
            <td class="prepaid-section" style="width: 50%; vertical-align: middle;">
                <div class="info-label" style="font-weight:bold; font-size:1.5em;">Payment Type:</div>
                @if(($parcel->cash_collection ?? 0) > 0)
                    <div style="font-size:1.5em; font-weight:bold; color:#d9534f;">COD</div>
                @else
                    <div style="font-size:1.5em; font-weight:bold; color:#5cb85c;">PREPAID</div>
                @endif
            </td>
            <td class="amount-section" style="width: 50%; text-align:right; vertical-align: middle;">
                @if(($parcel->cash_collection ?? 0) > 0)
                    <div class="cod-amount" style="font-size:1.5em; font-weight:normal;">₹ {{ number_format($parcel->cash_collection ?? 0, 2) }}</div>
                    <div style="font-size:1em; font-weight:normal;">Amount to Collect</div>
                @else
                    <div class="prepaid-amount" style="font-size:1.5em; font-weight:normal;">₹ {{ number_format($parcel->selling_price ?? 0, 2) }}</div>
                    <div style="font-size:1em; font-weight:normal;">Prepaid Amount</div>
                @endif
            </td>
        </tr>
        
        <!-- Footer Section -->
        <tr style="height: 25px;" >
            <td colspan="2">
                <strong>Terms:</strong> Handle with care | Contact: +91 9717548328 | www.weparcel.in
            </td>
        </tr>
    </table>
</div>
@endforeach

<script>
    // Auto-print when page loads (for production)
    document.addEventListener('DOMContentLoaded', function() {
        // Small delay to ensure all content is loaded
        setTimeout(function() {
            window.print();
        }, 500);
    });
    
    // Fallback for older browsers
    window.onload = function() {
        setTimeout(function() {
            if (!document.querySelector('.printed')) {
                window.print();
                document.body.classList.add('printed');
            }
        }, 1000);
    };
</script>
</body>
</html>
