<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $bill->id }} - {{ config('app.name') }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif; background:#f5f5f5; padding:20px; color:#333; }
        .receipt-container { max-width:800px; margin:0 auto; background:#fff; box-shadow:0 0 20px rgba(0,0,0,.1); }

        /* ── Screen styles ── */
        .receipt-header {
            background:linear-gradient(135deg,#2d7a4f 0%,#1a5c38 100%);
            color:#fff; padding:30px 20px; text-align:center; position:relative; o
            background: #f5f5f5;
            padding: 20px;
            color: #333;
        }

        .receipt-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        /* Print styles - HALF LETTER SIZE PAGE */
        @media print {
            @page {
                size: letter portrait;
                margin: 0;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            body {
                margin: 0;
                padding: 0;
                background: white;
            }

            .receipt-container {
                max-width: 100%;
                margin: 0;
                padding: 6mm 8mm;
                box-shadow: none;
                page-break-inside: avoid;
                font-size: 9px;
                line-height: 1.2;
                max-height: 140mm;
            }

            .receipt-header {
                background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%) !important;
                padding: 8px 12px !important;
                page-break-inside: avoid;
            }

            .receipt-header::before {
                display: none !important;
            }

            .receipt-header h1 {
                font-size: 18px !important;
                margin: 0 0 3px 0 !important;
                line-height: 1.1 !important;
            }

            .receipt-header p {
                font-size: 8px !important;
                margin: 0 0 1px 0 !important;
                line-height: 1.2 !important;
            }

            .receipt-header img {
                max-width: 70px !important;
                margin: 0 auto 4px auto !important;
                display: block !important;
            }

            .receipt-header > div > div {
                margin-bottom: 3px !important;
            }

            .receipt-header > div > div:first-child {
                margin-bottom: 4px !important;
            }

            .receipt-header > div > div:last-child {
                margin-top: 3px !important;
                font-size: 7px !important;
            }

            .receipt-header > div > div:last-child p {
                margin: 0 !important;
                line-height: 1.1 !important;
            }

            .receipt-body {
                padding: 8px 12px !important;
                font-size: 8px;
            }

            .receipt-info {
                margin-bottom: 6px !important;
                page-break-inside: avoid;
                gap: 6px !important;
                padding-bottom: 6px !important;
                border-bottom-width: 1px !important;
            }

            .info-section h3 {
                font-size: 8px !important;
                margin: 0 0 4px 0 !important;
                padding-bottom: 2px !important;
                border-bottom-width: 1px !important;
                line-height: 1.1 !important;
            }

            .info-item {
                margin-bottom: 2px !important;
                font-size: 7px !important;
                line-height: 1.2 !important;
            }

            .info-label {
                font-size: 7px !important;
            }

            .info-value {
                font-size: 7px !important;
            }

            /* Stay Details */
            div[style*="margin-bottom: 30px"][style*="padding: 20px"] {
                margin-bottom: 6px !important;
                padding: 6px !important;
                border-radius: 3px !important;
            }

            div[style*="margin-bottom: 30px"][style*="padding: 20px"] h3 {
                font-size: 8px !important;
                margin: 0 0 4px 0 !important;
                line-height: 1.1 !important;
            }

            div[style*="margin-bottom: 30px"][style*="padding: 20px"] .info-label {
                font-size: 6px !important;
            }

            div[style*="margin-bottom: 30px"][style*="padding: 20px"] .info-value {
                font-size: 7px !important;
            }

            div[style*="margin-bottom: 30px"][style*="padding: 20px"] > div {
                gap: 6px !important;
            }

            .charges-table {
                font-size: 7px !important;
                margin-bottom: 6px !important;
                page-break-inside: avoid;
                line-height: 1.2 !important;
            }

            .charges-table th {
                padding: 4px !important;
                font-size: 7px !important;
                border-bottom-width: 1px !important;
                line-height: 1.2 !important;
            }

            .charges-table td {
                padding: 4px !important;
                font-size: 7px !important;
                line-height: 1.2 !important;
            }

            .charges-table tbody tr td div {
                font-size: 6px !important;
                margin-top: 1px !important;
                line-height: 1.1 !important;
            }

            .charges-table tbody tr td strong {
                font-size: 7px !important;
            }

            .totals-section {
                padding: 6px !important;
                margin-bottom: 6px !important;
                page-break-inside: avoid;
                border-radius: 3px !important;
            }

            .total-row {
                padding: 2px 0 !important;
                margin: 0 !important;
                font-size: 8px !important;
                line-height: 1.2 !important;
            }

            .total-row.grand-total {
                font-size: 12px !important;
                padding: 6px !important;
                margin-top: 4px !important;
                padding-top: 4px !important;
                border-radius: 3px !important;
                line-height: 1.2 !important;
            }

            /* Payment Status - HIDE VERBOSE SECTIONS */
            div[style*="background: #d4edda"],
            div[style*="background: #fff3cd"],
            div[style*="background: #f8d7da"] {
                display: none !important;
            }

            /* Show only essential payment info in totals */
            .totals-section .total-row {
                display: flex !important;
            }

            div[style*="margin-top: 15px"] {
                margin-top: 0 !important;
                padding-top: 0 !important;
                border-top-width: 0 !important;
            }

            div[style*="font-size: 2.5rem"] {
                display: none !important;
            }

            div[style*="font-size: 1.25rem"] {
                font-size: 8px !important;
            }

            div[style*="font-size: 0.75rem"] {
                font-size: 6px !important;
            }

            div[style*="font-size: 1rem"] {
                font-size: 7px !important;
            }

            div[style*="font-size: 0.875rem"] {
                font-size: 7px !important;
            }

            div[style*="font-size: 1.5rem"] {
                font-size: 9px !important;
            }

            /* Grid layouts */
            div[style*="display: grid"] {
                gap: 6px !important;
            }

            .receipt-footer {
                padding: 6px 12px !important;
                font-size: 6px !important;
                page-break-inside: avoid;
            }

            .receipt-footer p {
                font-size: 6px !important;
                margin: 0 0 1px 0 !important;
                line-height: 1.2 !important;
            }

            .print-button,
            .back-button {
                display: none !important;
            }

            .notes-section {
                padding: 6px !important;
                margin-bottom: 6px !important;
                page-break-inside: avoid;
                border-radius: 3px !important;
            }

            .notes-section h4 {
                font-size: 7px !important;
                margin: 0 0 3px 0 !important;
                line-height: 1.1 !important;
            }

            .notes-section p {
                font-size: 7px !important;
                line-height: 1.2 !important;
                margin: 0 !important;
            }

            .payment-status {
                padding: 2px 6px !important;
                font-size: 7px !important;
                border-radius: 8px !important;
                line-height: 1.2 !important;
            }

            /* Ensure colors print */
            .payment-status.paid {
                background: #d4edda !important;
                color: #155724 !important;
            }

            .payment-status.partial {
                background: #fff3cd !important;
                color: #856404 !important;
            }

            .payment-status.unpaid {
                background: #f8d7da !important;
                color: #721c24 !important;
            }

            .info-section h3 {
                color: #2d7a4f !important;
            }

            .charges-table th {
                background: #f8f9fa !important;
                color: #2d7a4f !important;
            }

            .total-row.grand-total {
                background: linear-gradient(135deg, rgba(45, 122, 79, 0.05) 0%, rgba(26, 92, 56, 0.05) 100%) !important;
                color: #2d7a4f !important;
            }

            .watermark {
                display: block !important;
                position: absolute !important;
                top: 50% !important;
                left: 50% !important;
                transform: translate(-50%, -50%) rotate(-45deg) !important;
                font-size: 60px !important;
                font-weight: 900 !important;
                opacity: 0.08 !important;
                pointer-events: none !important;
                z-index: 0 !important;
                color: #2d7a4f !important;
            }

            .receipt-body {
                position: relative !important;
            }

            /* Hide email/phone if guest info exists - save space */
            .info-section:nth-child(2) .info-item:nth-child(n+3) {
                display: none !important;
            }
        }

        .receipt-header {
            background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .receipt-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.3; }
        }

        .receipt-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .receipt-header p {
            font-size: 1rem;
            opacity: 0.9;
        }

        .receipt-body {
            padding: 25px;
        }

        .receipt-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .info-section h3 {
            color: #2d7a4f;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            font-weight: 700;
            border-bottom: 2px solid #2d7a4f;
            padding-bottom: 8px;
        }

        .info-item {
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
        }

        .info-label {
            color: #666;
            font-size: 0.875rem;
        }

        .info-value {
            color: #333;
            font-weight: 600;
        }

        .charges-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .charges-table thead {
            background: #f8f9fa;
        }

        .charges-table th {
            padding: 15px;
            text-align: left;
            font-weight: 700;
            color: #2d7a4f;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            border-bottom: 3px solid #2d7a4f;
        }

        .charges-table td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
        }

        .charges-table tbody tr:hover {
            background: #f8f9fa;
        }

        .amount {
            text-align: right;
            font-weight: 600;
        }

        .totals-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 1rem;
        }

        .total-row.grand-total {
            border-top: 3px solid #2d7a4f;
            margin-top: 15px;
            padding-top: 15px;
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d7a4f;
            background: linear-gradient(135deg, rgba(45, 122, 79, 0.05) 0%, rgba(26, 92, 56, 0.05) 100%);
            padding: 15px;
            border-radius: 8px;
        }

        .payment-status {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .payment-status.paid {
            background: #d4edda;
            color: #155724;
        }

        .payment-status.partial {
            background: #fff3cd;
            color: #856404;
        }

        .payment-status.unpaid {
            background: #f8d7da;
            color: #721c24;
        }

        .notes-section {
            background: #fffbf0;
            border-left: 4px solid #ffc107;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 5px;
        }

        .notes-section h4 {
            color: #856404;
            margin-bottom: 10px;
            font-size: 0.875rem;
            text-transform: uppercase;
        }

        .notes-section p {
            color: #666;
            line-height: 1.6;
        }

        .receipt-footer {
            text-align: center;
            padding: 30px;
            background: #f8f9fa;
            border-top: 2px solid #e9ecef;
        }

        .receipt-footer p {
            color: #666;
            font-size: 0.875rem;
            margin-bottom: 5px;
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(45, 122, 79, 0.4);
            transition: all 0.3s;
        }

        .print-button:hover {
            background: linear-gradient(135deg, #1a5c38 0%, #2d7a4f 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(45, 122, 79, 0.6);
        }

        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background: white;
            color: #2d7a4f;
            border: 2px solid #2d7a4f;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .back-button:hover {
            background: #2d7a4f;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(45, 122, 79, 0.3);
        }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 6rem;
            font-weight: 900;
            opacity: 0.05;
            pointer-events: none;
            z-index: 0;
        }



        @media (max-width: 768px) {
            .receipt-info {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .receipt-header h1 {
                font-size: 2rem;
            }

            .print-button,
            .back-button {
                position: static;
                margin: 10px;
                width: calc(100% - 20px);
            }
        }
    </style>
</head>
<body class="print-allowed">
    @if(auth()->guard('guest')->check())
        <a href="{{ route('guest.bills.show', $bill) }}" class="back-button">
            ← Back to Bill
        </a>
    @else
        <a href="{{ route('bills.show', $bill) }}" class="back-button">
            ← Back to Bill
        </a>
    @endif
    
    <button onclick="window.print()" class="print-button">
        🖨️ Print Receipt
    </button>

    <div class="receipt-container">
        <div class="receipt-header">
            <div style="position: relative; z-index: 1; text-align: center;">
                <div style="margin-bottom: 20px;">
                    @if(file_exists(public_path('img/Casa.jpg')))
                        <img src="{{ asset('img/Casa.jpg') }}" alt="Casa Rafael Logo" style="max-width: 200px; height: auto; display: inline-block;">
                    @endif
                </div>
                <h1 style="position: relative; z-index: 1;">Casa Rafael Hotel</h1>
                <p style="position: relative; z-index: 1; font-size: 1.1rem; margin-top: 10px;">Official Payment Receipt</p>
                <div style="margin-top: 15px; font-size: 0.9rem; opacity: 0.9;">
                    <p>📍 16th South Osmeña, Dadiangas South, General Santos City, 9500</p>
                    <p>📞 0943 063 0512 | ✉️ casarafael.gensan@gmail.com</p>
                </div>
            </div>
        </div>

        <div class="receipt-body">
            <div class="watermark">{{ $bill->payment_status === 'paid' ? 'PAID' : 'PARTIAL' }}</div>

            <!-- Receipt Info -->
            <div class="receipt-info">
                <div class="info-section">
                    <h3>Receipt Information</h3>
                    <div class="info-item">
                        <span class="info-label">Receipt No:</span>
                        <span class="info-value">#{{ str_pad($bill->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Bill No:</span>
                        <span class="info-value">#{{ $bill->id }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Date Issued:</span>
                        <span class="info-value">{{ $bill->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Payment Status:</span>
                        <span class="payment-status {{ $bill->payment_status }}">
                            {{ ucfirst($bill->payment_status) }}
                        </span>
                    </div>
                </div>

                <div class="info-section">
                    <h3>Guest Information</h3>
                    <div class="info-item">
                        <span class="info-label">Guest Name:</span>
                        <span class="info-value">{{ $bill->booking->guest_name }}</span>
                    </div>
                    @if($bill->booking->guest)
                        <div class="info-item">
                            <span class="info-label">Email:</span>
                            <span class="info-value">{{ $bill->booking->guest->email }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Phone:</span>
                            <span class="info-value">{{ $bill->booking->guest->phone }}</span>
                        </div>
                    @endif
                    <div class="info-item">
                        <span class="info-label">Room:</span>
                        <span class="info-value">{{ $bill->booking->room_number }}</span>
                    </div>
                </div>
            </div>

            <!-- Stay Details -->
            <div style="margin-bottom: 30px; padding: 20px; background: linear-gradient(135deg, rgba(45, 122, 79, 0.05) 0%, rgba(26, 92, 56, 0.05) 100%); border-radius: 10px; border-left: 4px solid #2d7a4f;">
                <h3 style="color: #2d7a4f; margin-bottom: 15px; font-size: 0.875rem; text-transform: uppercase; font-weight: 700;">Stay Details</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <div>
                        <div class="info-label">Check-in Date</div>
                        <div class="info-value">{{ $bill->booking->check_in->format('M d, Y') }}</div>
                    </div>
                    <div>
                        <div class="info-label">Check-out Date</div>
                        <div class="info-value">{{ $bill->booking->check_out->format('M d, Y') }}</div>
                    </div>
                    <div>
                        <div class="info-label">Duration</div>
                        <div class="info-value">{{ $bill->booking->check_in->diffInDays($bill->booking->check_out) }} night(s)</div>
                    </div>
                </div>
            </div>

            <!-- Charges Breakdown -->
            <table class="charges-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Category</th>
                        <th class="amount">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong>Room Charges</strong>
                            <div style="font-size: 0.875rem; color: #666; margin-top: 5px;">
                                {{ $bill->booking->check_in->diffInDays($bill->booking->check_out) }} night(s) × Room {{ $bill->booking->room_number }}
                            </div>
                        </td>
                        <td>Accommodation</td>
                        <td class="amount">₱{{ number_format($bill->room_charges, 2) }}</td>
                    </tr>

                    @foreach($bill->charges ?? [] as $charge)
                    @php $charge = is_array($charge) ? (object)$charge : $charge; @endphp
                    <tr>
                        <td>
                            <strong>{{ $charge->description }}</strong>
                            @if(!empty($charge->service_request_id))
                                <div style="font-size: 0.875rem; color: #666; margin-top: 5px;">
                                    Service Request #{{ $charge->service_request_id }}
                                </div>
                            @endif
                        </td>
                        <td>{{ ucfirst($charge->category ?? 'other') }}</td>
                        <td class="amount">₱{{ number_format($charge->amount, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Totals -->
            <div class="totals-section">
                <div class="total-row">
                    <span>Room Charges:</span>
                    <span>₱{{ number_format($bill->room_charges, 2) }}</span>
                </div>
                <div class="total-row">
                    <span>Additional Charges:</span>
                    <span>₱{{ number_format($bill->additional_charges, 2) }}</span>
                </div>
                <div class="total-row grand-total">
                    <span>Total Amount:</span>
                    <span>₱{{ number_format($bill->total_amount, 2) }}</span>
                </div>
                
                <!-- Payment Breakdown -->
                @if($bill->payment_status === 'paid')
                <div class="total-row" style="color: #28a745; margin-top: 10px; padding-top: 10px; border-top: 2px solid #e9ecef;">
                    <span>Amount Paid:</span>
                    <span>₱{{ number_format($bill->amount_paid ?? $bill->total_amount, 2) }}</span>
                </div>
                <div class="total-row" style="color: #28a745; font-size: 1.1rem; font-weight: 700;">
                    <span>Balance Due:</span>
                    <span>₱0.00</span>
                </div>
                @elseif($bill->payment_status === 'partial')
                <div class="total-row" style="color: #28a745; margin-top: 10px; padding-top: 10px; border-top: 2px solid #e9ecef;">
                    <span>Amount Paid:</span>
                    <span>₱{{ number_format($bill->amount_paid ?? 0, 2) }}</span>
                </div>
                <div class="total-row" style="color: #dc3545; font-size: 1.1rem; font-weight: 700;">
                    <span>Balance Due:</span>
                    <span>₱{{ number_format($bill->total_amount - ($bill->amount_paid ?? 0), 2) }}</span>
                </div>
                @else
                <!-- Unpaid Status -->
                <div class="total-row" style="color: #999; margin-top: 10px; padding-top: 10px; border-top: 2px solid #e9ecef;">
                    <span>Amount Paid:</span>
                    <span>₱0.00</span>
                </div>
                <div class="total-row" style="color: #dc3545; font-size: 1.1rem; font-weight: 700;">
                    <span>Balance Due:</span>
                    <span>₱{{ number_format($bill->total_amount, 2) }}</span>
                </div>
                @endif
            </div>

            <!-- Payment Trail -->
            @include('partials.payment-trail', ['bill' => $bill, 'context' => 'admin'])

            <!-- Payment Status Summary -->
            @if($bill->payment_status === 'paid')
            <div style="margin-bottom: 30px; padding: 20px; background: #d4edda; border-radius: 10px; border-left: 4px solid #28a745;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="font-size: 2.5rem;">✓</div>
                    <div style="flex: 1;">
                        <h4 style="color: #155724; margin: 0 0 5px 0; font-size: 1rem; font-weight: 700;">Payment Received in Full</h4>
                        <p style="color: #155724; font-size: 0.875rem; margin: 0;">Thank you! Your payment of ₱{{ number_format($bill->amount_paid ?? $bill->total_amount, 2) }} has been received and verified.</p>
                    </div>
                </div>
                @if($bill->payment_method)
                <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #c3e6cb;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 0.75rem; color: #155724; text-transform: uppercase; font-weight: 600;">Payment Method</div>
                            <div style="color: #155724; font-size: 1rem; font-weight: 600;">{{ ucfirst(str_replace('_', ' ', $bill->payment_method)) }}</div>
                        </div>
                        @if($bill->verified_at)
                        <div style="text-align: right;">
                            <div style="font-size: 0.75rem; color: #155724;">Verified by</div>
                            <div style="font-weight: 600; color: #155724;">{{ $bill->verifiedBy->name ?? 'Staff' }}</div>
                            <div style="font-size: 0.75rem; color: #666;">{{ $bill->verified_at->format('M d, Y H:i') }}</div>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
            @elseif($bill->payment_status === 'partial')
            <div style="margin-bottom: 30px; padding: 20px; background: #fff3cd; border-radius: 10px; border-left: 4px solid #ffc107;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="font-size: 2.5rem;">⚠️</div>
                    <div style="flex: 1;">
                        <h4 style="color: #856404; margin: 0 0 5px 0; font-size: 1rem; font-weight: 700;">Partial Payment Received</h4>
                        <p style="color: #856404; font-size: 0.875rem; margin: 0;">You have paid {{ number_format(($bill->amount_paid / $bill->total_amount) * 100, 1) }}% of the total amount. Please settle the remaining balance of ₱{{ number_format($bill->total_amount - $bill->amount_paid, 2) }}.</p>
                    </div>
                </div>
                <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ffeaa7;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; text-align: center;">
                        <div>
                            <div style="font-size: 0.75rem; color: #856404; text-transform: uppercase; font-weight: 600;">Total Bill</div>
                            <div style="color: #856404; font-size: 1.25rem; font-weight: 700;">₱{{ number_format($bill->total_amount, 2) }}</div>
                        </div>
                        <div>
                            <div style="font-size: 0.75rem; color: #28a745; text-transform: uppercase; font-weight: 600;">Paid</div>
                            <div style="color: #28a745; font-size: 1.25rem; font-weight: 700;">₱{{ number_format($bill->amount_paid, 2) }}</div>
                        </div>
                        <div>
                            <div style="font-size: 0.75rem; color: #dc3545; text-transform: uppercase; font-weight: 600;">Balance</div>
                            <div style="color: #dc3545; font-size: 1.25rem; font-weight: 700;">₱{{ number_format($bill->total_amount - $bill->amount_paid, 2) }}</div>
                        </div>
                    </div>
                </div>
                @if($bill->payment_method)
                <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ffeaa7;">
                    <div style="font-size: 0.75rem; color: #856404; text-transform: uppercase; font-weight: 600;">Payment Method Used</div>
                    <div style="color: #856404; font-size: 1rem; font-weight: 600;">{{ ucfirst(str_replace('_', ' ', $bill->payment_method)) }}</div>
                </div>
                @endif
            </div>
            @else
            <div style="margin-bottom: 30px; padding: 20px; background: #f8d7da; border-radius: 10px; border-left: 4px solid #dc3545;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="font-size: 2.5rem;">⚠️</div>
                    <div style="flex: 1;">
                        <h4 style="color: #721c24; margin: 0 0 5px 0; font-size: 1rem; font-weight: 700;">Payment Pending</h4>
                        <p style="color: #721c24; font-size: 0.875rem; margin: 0;">No payment has been received yet. Please settle your bill of ₱{{ number_format($bill->total_amount, 2) }} at your earliest convenience.</p>
                    </div>
                </div>
                <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #f5c6cb;">
                    <div style="font-size: 0.75rem; color: #721c24; text-transform: uppercase; font-weight: 600; margin-bottom: 10px;">Available Payment Methods</div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px;">
                        <div style="background: white; padding: 10px; border-radius: 6px; text-align: center;">
                            <div style="font-size: 1.5rem; margin-bottom: 5px;">💵</div>
                            <div style="color: #721c24; font-size: 0.875rem; font-weight: 600;">Cash</div>
                        </div>
                        <div style="background: white; padding: 10px; border-radius: 6px; text-align: center;">
                            <div style="font-size: 1.5rem; margin-bottom: 5px;">🏦</div>
                            <div style="color: #721c24; font-size: 0.875rem; font-weight: 600;">Bank Transfer</div>
                        </div>
                        <div style="background: white; padding: 10px; border-radius: 6px; text-align: center;">
                            <div style="font-size: 1.5rem; margin-bottom: 5px;">📱</div>
                            <div style="color: #721c24; font-size: 0.875rem; font-weight: 600;">GCash</div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Notes -->
            @if($bill->notes)
            <div class="notes-section">
                <h4>Notes</h4>
                <p>{{ $bill->notes }}</p>
            </div>
            @endif
        </div>

        <div class="receipt-footer">
            <p><strong>Thank you for your stay!</strong></p>
            <p>This is an official receipt generated by {{ config('app.name') }}</p>
            <p>Generated on {{ now()->format('F d, Y \a\t H:i A') }}</p>
            @if($bill->payment_status === 'paid')
            <p style="color: #28a745; font-weight: 600; margin-top: 15px;">✓ PAYMENT RECEIVED IN FULL</p>
            @endif
        </div>
    </div>
</body>
</html>
