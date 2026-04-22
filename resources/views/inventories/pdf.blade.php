<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inventaire du {{ $inventory->inventory_date->format('d/m/Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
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
        .info {
            margin-bottom: 20px;
        }
        .info table {
            width: 100%;
        }
        .info td {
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
        .text-center {
            text-align: center;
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
        .ecart-positif {
            color: #e53e3e;
            font-weight: bold;
        }
        .ecart-negatif {
            color: #38a169;
            font-weight: bold;
        }
        .ecart-zero {
            color: #718096;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BAR MANAGEMENT</h1>
        <p>Rapport d'inventaire</p>
    </div>

    <div class="info">
        <table>
             <tr>
                <td width="50%">
                    <strong>Date :</strong> {{ $inventory->inventory_date->format('d/m/Y H:i') }}<br>
                    <strong>Réalisé par :</strong> {{ $inventory->user->name }}
                </td>
                <td width="50%" style="text-align: right;">
                    <strong>Statut :</strong> 
                    @if($totalDifference == 0)
                        <span style="color: green;">Aucun écart</span>
                    @else
                        <span style="color: red;">Écarts détectés</span>
                    @endif
                </td>
             </tr>
        </table>
    </div>

    <table>
        <thead>
             <tr>
                <th>Produit</th>
                <th class="text-right">Stock théorique</th>
                <th class="text-right">Stock réel</th>
                <th class="text-right">Écart</th>
                <th>Notes</th>
             </tr>
        </thead>
        <tbody>
            @foreach($inventory->items as $item)
             <tr>
                <td>{{ $item->product->name }}</td>
                <td class="text-right">{{ $item->theoretical_stock }}</td>
                <td class="text-right">{{ $item->actual_stock }}</td>
                <td class="text-right">
                    @if($item->difference > 0)
                        <span class="ecart-positif">-{{ $item->difference }}</span>
                    @elseif($item->difference < 0)
                        <span class="ecart-negatif">+{{ abs($item->difference) }}</span>
                    @else
                        <span class="ecart-zero">0</span>
                    @endif
                </td>
                <td>{{ $item->notes ?? '-' }}</td>
             </tr>
            @endforeach
        </tbody>
        <tfoot style="background-color: #f3f4f6; font-weight: bold;">
             <tr>
                <td class="text-right">TOTAL</td>
                <td class="text-right">{{ $totalTheoretical }}</td>
                <td class="text-right">{{ $totalActual }}</td>
                <td class="text-right">
                    @if($totalDifference > 0)
                        <span class="ecart-positif">-{{ $totalDifference }}</span>
                    @elseif($totalDifference < 0)
                        <span class="ecart-negatif">+{{ abs($totalDifference) }}</span>
                    @else
                        <span class="ecart-zero">0</span>
                    @endif
                </td>
                <td></td>
             </tr>
        </tfoot>
    </table>

    @if($inventory->notes)
    <div style="margin-top: 20px;">
        <strong>Notes générales :</strong>
        <p>{{ $inventory->notes }}</p>
    </div>
    @endif

    <div class="footer">
        <p>Document généré automatiquement - {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>