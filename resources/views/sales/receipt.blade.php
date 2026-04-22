<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ticket {{ $sale->invoice_number }}</title>
    <style>
        body {
            font-family: monospace;
            font-size: 10px;
            width: 200px;
            margin: 0 auto;
        }
        .center {
            text-align: center;
        }
        .header {
            border-bottom: 1px dashed #000;
            margin-bottom: 10px;
            padding-bottom: 5px;
        }
        .footer {
            border-top: 1px dashed #000;
            margin-top: 10px;
            padding-top: 5px;
            text-align: center;
        }
        table {
            width: 100%;
        }
        .text-right {
            text-align: right;
        }
        .item {
            margin: 5px 0;
        }
        .total {
            border-top: 1px dashed #000;
            margin-top: 10px;
            padding-top: 5px;
        }
        .bold {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header center">
        <h3>BAR MANAGEMENT</h3>
        <p>Douala, Cameroun</p>
        <p>Tel: 699 000 001</p>
    </div>

    <div class="info">
        <p><strong>Ticket N°:</strong> {{ $sale->invoice_number }}</p>
        <p><strong>Date:</strong> {{ $sale->sale_date->format('d/m/Y H:i') }}</p>
        <p><strong>Caissier:</strong> {{ $sale->user->name }}</p>
    </div>

    <div class="items">
        <hr>
        @foreach($sale->items as $item)
        <div class="item">
            <div>{{ $item->product->name }}</div>
            <div>{{ number_format($item->unit_price, 0, ',', ' ') }} x {{ $item->quantity }} = {{ number_format($item->subtotal, 0, ',', ' ') }}</div>
        </div>
        @endforeach
        <hr>
    </div>

    <div class="total">
        <table>
            <tr>
                <td>Total:</td>
                <td class="text-right">{{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA</td>
            </tr>
            @if($sale->discount > 0)
            <tr>
                <td>Remise:</td>
                <td class="text-right">- {{ number_format($sale->discount, 0, ',', ' ') }} FCFA</td>
            </tr>
            @endif
            <tr class="bold">
                <td>A PAYER:</td>
                <td class="text-right">{{ number_format($sale->final_amount, 0, ',', ' ') }} FCFA</td>
            </tr>
        </table>
    </div>

    @if($sale->notes)
    <div class="notes">
        <hr>
        <p><strong>Notes:</strong> {{ $sale->notes }}</p>
    </div>
    @endif

    <div class="footer">
        <p>Merci de votre visite !</p>
        <p>A bientôt</p>
    </div>
</body>
</html>