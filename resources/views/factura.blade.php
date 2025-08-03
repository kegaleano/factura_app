<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Formulario de Factura</title>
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
        .form-container {
            background: white;
            border-radius: 15px;
            padding: 30px 40px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            max-width: 450px;
            width: 100%;
        }
        .form-title {
            color: #5a2a83;
            font-weight: 700;
            margin-bottom: 25px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .btn-primary {
            background: #5a2a83;
            border: none;
        }
        .btn-primary:hover {
            background: #764ba2;
        }
        label {
            font-weight: 600;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2 class="form-title">Formulario de Factura</h2>
        <form method="POST" action="/factura" novalidate>
            @csrf
            <div class="mb-3">
                <label for="cliente" class="form-label">Nombre del Cliente</label>
                <input type="text" class="form-control" id="cliente" name="cliente"  />
            </div>
            <div class="mb-3">
                <label for="producto" class="form-label">Nombre del Producto</label>
                <input type="text" class="form-control" id="producto" name="producto" />
            </div>
            <div class="mb-3">
                <label for="cantidad" class="form-label">Cantidad</label>
                <input type="number" class="form-control" id="cantidad" name="cantidad" min="1" />
            </div>
            <div class="mb-3">
                <label for="precio" class="form-label">Precio Unitario ($)</label>
                <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" />
            </div>
            <div class="mb-4">
                <label for="iva" class="form-label">IVA (%)</label>
                <input type="number" class="form-control" id="iva" name="iva" step="0.01" min="0"/>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Calcular Total</button>
        </form>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>

