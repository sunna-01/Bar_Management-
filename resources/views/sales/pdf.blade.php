<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Facture {{ $sale->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #2563eb;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info {
            margin-bottom: 20px;
        }
        .info-table {
            width: 100%;
        }
        .info-table td {
            padding: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f3f4f6;
        }
        .text-right {
            text-align: right;
        }
        .total {
            margin-top: 20px;
            text-align: right;
        }
        .total table {
            width: 300px;
            margin-left: auto;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BAR MANAGEMENT</h1>
        <p>Douala, Cameroun</p>
        <p>Tél: +237 699 000 001 | Email: contact@barmanagement.com</p>
    </div>

    <div class="info">
        <table class="info-table">
            <tr>
                <td width="50%">
                    <strong>Facture N°:</strong> {{ $sale->invoice_number }}<br>
                    <strong>Date:</strong> {{ $sale->sale_date->format('d/m/Y H:i') }}<br>
                    <strong>Caissier:</strong> {{ $sale->user->name }}
                </td>
                <td width="50%" style="text-align: right;">
                    <strong>Client:</strong> Client particulier<br>
                    <strong>Mode de paiement:</strong> 
                    @if($sale->payment_method == 'cash') Espèces
                    @elseif($sale->payment_method == 'card') Carte bancaire
                    @else Virement
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th class="text-right">Prix unitaire</th>
                <th class="text-right">Quantité</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td class="text-right">{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">{{ number_format($item->subtotal, 0, ',', ' ') }} FCFA</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        <table>
            <tr>
                <td>Total HT :</td>
                <td class="text-right">{{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA</td>
            </tr>
            @if($sale->discount > 0)
            <tr>
                <td>Remise :</td>
                <td class="text-right">- {{ number_format($sale->discount, 0, ',', ' ') }} FCFA</td>
            </tr>
            @endif
            <tr style="font-weight: bold; font-size: 14px;">
                <td>TOTAL À PAYER :</td>
                <td class="text-right">{{ number_format($sale->final_amount, 0, ',', ' ') }} FCFA</td>
            </tr>
        </table>
    </div>

    @if($sale->notes)
    <div style="margin-top: 20px;">
        <strong>Notes :</strong>
        <p>{{ $sale->notes }}</p>
    </div>
    @endif

    <div class="footer">
        <p>Merci de votre visite !</p>
        <p>Ce document fait office de facture légale</p>
    </div>
</body>
</html>