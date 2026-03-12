<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Compra</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 14px; color: #333; }
        .ticket-container { width: 100%; max-width: 300px; margin: 0 auto; padding: 20px; border: 1px dashed #ccc; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; color: #111827; }
        .header p { margin: 5px 0; font-size: 12px; color: #666; }
        .divider { border-top: 1px dashed #999; margin: 15px 0; }
        .item-row { margin-bottom: 10px; }
        .item-name { font-weight: bold; }
        .item-price { float: right; }
        .total-row { font-size: 18px; font-weight: bold; text-align: right; margin-top: 15px; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="ticket-container">
        <div class="header">
            <h1>SendEx / Nexo Code</h1>
            <p>Distribuidora de Línea Blanca</p>
            <p>Folio: <strong>{{ $sale->invoice_code }}</strong></p>
            <p>Fecha: {{ $sale->created_at->format('d/m/Y H:i') }}</p>
            <p>RFC: SEND798456123</p>
        </div>
        
        <div class="divider"></div>

        @foreach($sale->saleDetails as $detail)
        <div class="item-row">
            <div class="item-name">{{ $detail->quantity }}x {{ $detail->product->name }}</div>
            <div>
                Precio Unit: ${{ number_format($detail->price, 2) }}
                <span class="item-price">${{ number_format($detail->price * $detail->quantity, 2) }}</span>
            </div>
        </div>
        @endforeach

        <div class="divider"></div>

        <div class="total-row">
            TOTAL: ${{ number_format($sale->total, 2) }}
        </div>

        <div class="footer">
            <p>¡Gracias por su compra!</p>
            <p>Vuelva pronto</p>
             <p>SendEx/Coatzacoalcos/Veracruz</p>

        </div>
    </div>
</body>
</html>