{{-- resources/views/admin/orders/invoice_print.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Admin Pesanan #{{ $order->id }}</title>

    {{-- CSS Sederhana untuk Cetak --}}
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 24px;
            margin: 0;
        }
        .details {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .details td {
            padding: 5px;
            vertical-align: top;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items th, .items td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .items th {
            background-color: #f2f2f2;
        }
        .total-row td {
            text-align: right;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
            font-size: 10px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="invoice-container">

        <div class="header">
            <h1>INVOICE LAUNDRY</h1>
            <p>E-LAUNDRY SERVICE - ADMIN</p>
            <p>Jl. Contoh No. 123 | Telp: 0812-xxxx-xxxx</p>
        </div>

        <table class="details">
            <tr>
                <td style="width: 50%;">
                    <strong>INVOICE UNTUK:</strong><br>
                    {{ $order->user->name }}<br>
                    {{ $order->user->email }}<br>
                    @if($order->user->phone)
                    Telp: {{ $order->user->phone }}<br>
                    @endif
                    @if($order->user->address)
                    Alamat: {{ $order->user->address }}
                    @endif
                </td>
                <td style="width: 50%;">
                    <strong>DETAIL PESANAN:</strong><br>
                    Invoice No: **ADM/INV/{{ date('Ymd', strtotime($order->created_at)) }}/{{ $order->id }}**<br>
                    Tanggal Pesan: {{ $order->created_at->format('d M Y') }}<br>
                    Status: {{ $order->status }}
                </td>
            </tr>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th style="width: 40%;">Layanan</th>
                    <th>Satuan</th>
                    <th style="text-align: right;">Harga/Unit</th>
                    <th style="text-align: center;">Kuantitas</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->details as $detail)
                <tr>
                    <td>{{ $detail->service->name }}</td>
                    <td>{{ $detail->service->unit }}</td>
                    <td style="text-align: right;">Rp{{ number_format($detail->service->price_per_unit, 0, ',', '.') }}</td>
                    <td style="text-align: center;">{{ $detail->quantity }}</td>
                    <td style="text-align: right;">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="4" style="text-align: right; border: none;">TOTAL KESELURUHAN</td>
                    <td style="text-align: right;">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="footer">
            <p>Invoice ini dicetak oleh Admin E-Laundry Service.</p>
            <p>Dicetak pada: {{ now()->format('d M Y H:i:s') }}</p>
        </div>

    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Cetak Invoice Sekarang</button>
        <a href="{{ route('admin.orders.show', $order) }}" style="margin-left: 10px; text-decoration: none; color: #333;">Kembali ke Detail Pesanan</a>
    </div>

    <script>
        // Otomatis cetak saat halaman dimuat
        window.onload = function() {
            window.print();
        };
    </script>

</body>
</html>
