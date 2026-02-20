<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=3in, height=2in, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}" />
<link rel="shortcut icon" href="{{ asset('backend/') }}/images/favicon.jpg">
<style>
    html, body {
        width: 3in;
        height: 2in;
        margin: 0;
        padding: 0;
        background: #fff;
        font-family: Arial, sans-serif;
        font-size: 9px;
        box-sizing: border-box;
    }
         .label-section {
         width: 3in;
         height: 2in;
         max-width: 3in;
         max-height: 2in;
         min-width: 3in;
         min-height: 2in;
         overflow: hidden;
         margin: 0 auto;
         padding: 0;
         background: white;
         box-sizing: border-box;
         position: relative;
     }
    .main-table {
        width: 100%;
        height: 100%;
        border-collapse: collapse;
        border: 1px solid #000;
        table-layout: fixed;
        background: white;
    }
    .main-table td, .main-table th {
        padding: 1px;
        vertical-align: top;
        border: 1px solid #000;
        font-size: 8px;
        line-height: 1.0;
    }
    .header-logo {
        text-align: center;
        padding: 0px;
    }
    .barcode-section {
        text-align: center;
        padding: 0px;
        background: white;
    }
    .barcode-text {
        font-family: 'Courier New', monospace;
        font-size: 9px;
        font-weight: bold;
        color: #000;
        margin-top: 0px;
        letter-spacing: 1px;
    }
    .info-label {
        font-weight: bold;
        font-size: 8px;
        color: #333;
        margin: 0;
        padding: 0;
        line-height: 1.0;
    }
    .info-value {
        font-size: 8px;
        color: #000;
        margin: 0;
        padding: 0;
        line-height: 1.0;
    }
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
        @page {
            size: 3in 2in !important;
            margin: 0 !important;
        }
        html, body {
            width: 3in !important;
            height: 2in !important;
            min-width: 3in !important;
            min-height: 2in !important;
            max-width: 3in !important;
            max-height: 2in !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .label-section {
            width: 3in !important;
            height: 2in !important;
            min-width: 3in !important;
            min-height: 2in !important;
            max-width: 3in !important;
            max-height: 2in !important;
            margin: 0 !important;
            padding: 0 !important;
            page-break-inside: avoid !important;
            overflow: hidden !important;
        }
    }
</style>
</head>
<body>

<div class="label-section">
    <table class="main-table">
        <!-- Header Section with Logo and Basic Info -->
        <tr style="height: 42px;">
            <td class="header-logo" style="width: 40%; padding: 0px;">
                <div style="display: flex; align-items: center; justify-content: center; height: 40px; width: 100%;">
                    <img alt="Logo" src="{{ settings()->logo_image }}" class="logo" style="max-height: 35px; max-width: 100%;">
                </div>
            </td>
            <td style="width: 60%; padding: 1px;">
                <div class="info-label" style="font-size: 9px; margin: 0; line-height: 1.0;"><b>Hub :</b> {{ $parcelhub->hub->company_name ?? 'Branch' }}</div>
                <div class="info-label" style="font-size: 9px; margin: 0; line-height: 1.0;"><b>Tracking Id :</b> {{ $parcelhub->tracking_id ?? 'TRK123456789' }}</div>
                <div class="info-label" style="font-size: 9px; margin: 0; line-height: 1.0;"><b>www.weparcel.in</b></div>
            </td>
        </tr>
        <!-- Middle Section: Sender and Receiver Info -->
        <tr style="height: 65px;">
            <td style="width: 50%; padding: 1px; border-right: 1px solid #000;">
                <div class="info-label" style="margin: 0; line-height: 1.0;"><b>Sender Name :</b> {{ $parcelhub->sender_name ?? 'Sender Name' }}</div>
                <div class="info-label" style="margin: 0; line-height: 1.0;"><b>Phone :</b> {{ $parcelhub->sender_phone ?? '+91-XXXXXXXXXX' }}</div>
                <div class="info-label" style="margin: 0; line-height: 1.0;"><b>Address :</b> {{ $parcelhub->sender_address ?? 'Sender Address' }}</div>
                <div class="info-label" style="margin: 0; line-height: 1.0;"><b>City :</b> {{ $parcelhub->sender_city ?? '' }} {{ $parcelhub->sender_city_code ? '(' . $parcelhub->sender_city_code . ')' : '' }}</div>
                <div class="info-label" style="margin: 0; line-height: 1.0;"><b>Pincode :</b> {{ $parcelhub->sender_pincode ?? '' }}</div>
            </td>
            <td style="width: 50%; padding: 1px;">
                <div class="info-label" style="margin: 0; line-height: 1.0;"><b>Receiver Name :</b> {{ $parcelhub->receiver_name ?? 'Receiver Name' }}</div>
                <div class="info-label" style="margin: 0; line-height: 1.0;"><b>Phone :</b> {{ $parcelhub->receiver_phone ?? '+91-XXXXXXXXXX' }}</div>
                <div class="info-label" style="margin: 0; line-height: 1.0;"><b>Address :</b> {{ $parcelhub->receiver_address ?? 'Receiver Address' }}</div>
                <div class="info-label" style="margin: 0; line-height: 1.0;"><b>City :</b> {{ $parcelhub->receiver_city ?? '' }} {{ $parcelhub->receiver_city_code ? '(' . $parcelhub->receiver_city_code . ')' : '' }}</div>
                <div class="info-label" style="margin: 0; line-height: 1.0;"><b>Pincode :</b> {{ $parcelhub->receiver_pincode ?? '' }}</div>
                <div class="info-label" style="margin: 0; line-height: 1.0;"><b>Date :</b> {{ $parcelhub->created_at ? $parcelhub->created_at->format('d/m/Y') : date('d/m/Y') }}</div>
            </td>
        </tr>
        <!-- Parcel Info Row -->
        <tr style="height: 28px;">
            <td colspan="2" style="padding: 0;">
                <table style="width: 100%; height: 100%; border-collapse: collapse; margin: 0;">
                    <tr>
                        <td style="width: 25%; padding: 1px; border-right: 1px solid #000;">
                            <div class="info-label" style="font-size: 9px; margin: 0; line-height: 1.0;"><b>Weight :</b><br> {{ $parcelhub->weight ?? '0.5' }} kg</div>
                        </td>
                        <td style="width: 25%; padding: 1px; border-right: 1px solid #000;">
                            <div class="info-label" style="font-size: 9px; margin: 0; line-height: 1.0;"><b>Payment :<br> @if(($parcelhub->cash_collection ?? 0) > 0) COD @else PREPAID @endif</b></div>
                        </td>
                        <td style="width: 50%; padding: 1px;">
                            <div class="info-label" style="font-size: 9px; margin: 0; line-height: 1.0;"><b>Amount to be Collected :<br> ₹ {{ number_format($parcelhub->cash_collection ?? $parcelhub->delivery_charge ?? 0, 2) }}</b></div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- Barcode Section -->
        <tr style="height: 25px;">
            <td colspan="2" class="barcode-section" style="text-align:center; color:#000; padding: 1px;">
                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; width: 100%; height: 100%;">
                    <span style="display:inline-block; color:#000; padding: 1px;">{!! $parcelhub->barcodeprint !!}</span>
                    <!-- 3-Column Layout Below Barcode -->
                    <div style="display: flex; justify-content: space-between; align-items: center; width: 100%; margin-top: 1px;">
                        <div class="barcode-text" style="text-align: left; flex: 1; margin: 0; font-size: 8px;">{{ $parcelhub->sender_city_code ?? '' }}</div>
                        <div class="barcode-text" style="text-align: center; flex: 1; margin: 0; font-size: 8px;">{{ $parcelhub->tracking_id }}</div>
                        <div class="barcode-text" style="text-align: right; flex: 1; margin: 0; font-size: 8px;">{{ $parcelhub->receiver_city_code ?? '' }}</div>
                    </div>
                </div>
            </td>
        </tr>
    </table>
</div>

<script>
    // Auto-print when page loads (for production)
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            window.print();
        }, 500);
    });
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
