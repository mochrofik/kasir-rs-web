<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            color: #1e3a8a;
            font-size: 24px;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0;
            color: #64748b;
        }

        .invoice-info {
            width: 100%;
            margin-bottom: 30px;
        }

        .invoice-info td {
            vertical-align: top;
        }

        .info-label {
            font-weight: bold;
            color: #64748b;
            width: 120px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .table th {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            color: #475569;
            text-transform: uppercase;
            font-size: 10px;
        }

        .table td {
            padding: 10px;
            border-bottom: 1px solid #f1f5f9;
        }

        .text-right {
            text-align: right;
        }

        .totals {
            float: right;
            width: 250px;
        }

        .totals-row {
            margin-bottom: 5px;
        }

        .totals-label {
            display: inline-block;
            width: 120px;
            color: #64748b;
        }

        .totals-value {
            display: inline-block;
            width: 120px;
            text-align: right;
            font-weight: bold;
        }

        .grand-total {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            font-size: 16px;
            color: #1e3a8a;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #94a3b8;
            padding: 20px 0;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
        }

        .status-paid {
            background-color: #dcfce7;
            color: #166534;
        }

        .status-pending {
            background-color: #e0e7ff;
            color: #3730a3;
        }

        .status-cancelled {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>RS Delta Surya</h1>
        <p>Jl. Pahlawan No. 9, Sidoarjo, Jawa Timur</p>
        <p>Telp: (031) 8962531 | Email: info@rsdeltasurya.com</p>
    </div>

    <table class="invoice-info" style="width: 100%">
        <tr>
            <td width="50%">
                <table style="width: 100%">
                    <tr>
                        <td class="info-label">No. Tagihan</td>
                        <td>: <strong>#{{ $invoice->invoice_number }}</strong></td>
                    </tr>
                    <tr>
                        <td class="info-label">Tanggal</td>
                        <td>: {{ $invoice->created_at->format('d F Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Status</td>
                        <td>:
                            <span class="status-badge status-{{ $invoice->status }}">
                                {{ $invoice->status == 'paid' ? 'LUNAS' : ($invoice->status == 'cancelled' ? 'BATAL' : 'PENDING') }}
                            </span>
                        </td>
                    </tr>
                </table>
            </td>
            <td width="50%">
                <table style="width: 100%">
                    <tr>
                        <td class="info-label">Nama Pasien</td>
                        <td>: <strong>{{ $invoice->patient_name }}</strong></td>
                    </tr>
                    <tr>
                        <td class="info-label">Asuransi</td>
                        <td>: {{ $invoice->insurance_name }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Kasir</td>
                        <td>: {{ $invoice->user->name ?? '-' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="table" style="margin-top: 20px">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th>Detail Tindakan / Prosedur</th>
                <th class="text-right" width="25%">Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->details as $index => $detail)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $detail->procedure_name }}</strong><br>
                    </td>
                    <td class="text-right">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals" style="width: 100%">
        <table style="width: 300px; float: right;">
            <tr>
                <td class="totals-label">Subtotal</td>
                <td class="totals-value">Rp {{ number_format($invoice->total_before_discount, 0, ',', '.') }}</td>
            </tr>
            @if ($invoice->discount_amount > 0)
                <tr>
                    <td class="totals-label">Potongan Voucher</td>
                    <td class="totals-value" style="color: #ef4444">- Rp
                        {{ number_format($invoice->discount_amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: right; padding-top: 0;">
                        <small style="color: #94a3b8;">Voucher: {{ $invoice->voucher_name }}</small>
                    </td>
                </tr>
            @endif
            <tr>
                <td class="totals-label grand-total">Total Bayar</td>
                <td class="totals-value grand-total">Rp
                    {{ number_format($invoice->total_after_discount, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div style="clear: both; margin-top: 50px;">
        <p>Terima kasih atas kepercayaan Anda kepada RS Delta Surya.</p>
        <p style="font-style: italic; font-size: 10px; color: #94a3b8;">
            Dokumen ini dicetak secara otomatis melalui sistem Kasir RS Delta Surya pada
            {{ now()->format('d/m/Y H:i:s') }}.
        </p>
    </div>

    <div class="footer">
        RS Delta Surya - Melayani dengan Sepenuh Hati
    </div>
</body>

</html>
