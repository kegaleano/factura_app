<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Resultado de la Factura</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .result-container {
            background: white;
            border-radius: 15px;
            padding: 30px 40px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            max-width: 450px;
            width: 100%;
            color: #333;
        }
        .result-title {
            color: #5a2a83;
            font-weight: 700;
            margin-bottom: 25px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .result-item {
            font-size: 1.1rem;
            margin-bottom: 12px;
        }
        .result-item strong {
            color: #5a2a83;
        }
        .btn-primary {
            background: #5a2a83;
            border: none;
            display: block;
            width: 100%;
            padding: 10px 0;
            font-weight: 700;
            margin-top: 25px;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
        }
        .btn-primary:hover {
            background: #764ba2;
            color: white;
        }
    </style>
</head>
<body>
    <div class="result-container">
        <h2 class="result-title">Factura Generada</h2>
        
        <p class="result-item"><strong>Cliente:</strong> {{ $cliente }}</p>
        <p class="result-item"><strong>Producto:</strong> {{ $producto }}</p>
        <p class="result-item"><strong>Cantidad:</strong> {{ $cantidad }}</p>
        <p class="result-item"><strong>Precio unitario:</strong> ${{ number_format($precio, 2) }}</p>
        <p class="result-item"><strong>Subtotal:</strong> ${{ number_format($subtotal, 2) }}</p>
        <p class="result-item"><strong>IVA ({{ $iva }}%):</strong> ${{ number_format($iva_calculado, 2) }}</p>
        <p class="result-item"><strong>Total a pagar:</strong> ${{ number_format($total, 2) }}</p>

        <a href="/factura" class="btn-primary">Volver al formulario</a>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
