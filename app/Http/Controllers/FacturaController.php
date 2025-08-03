<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FacturaController extends Controller
{
    // Muestra el formulario
    public function index()
    {
        return view('factura');
    }

    // Procesa los datos
    public function calcular(Request $request)
    {
        $validated = $request->validate([
            'cliente' => 'required|string',
            'producto' => 'required|string',
            'cantidad' => 'required|numeric|min:1',
            'precio' => 'required|numeric|min:0',
            'iva' => 'nullable|numeric|min:0'
        ]);

        $cliente = $validated['cliente'];
        $producto = $validated['producto'];
        $cantidad = $validated['cantidad'];
        $precio = $validated['precio'];
        $iva = $validated['iva'] ?? 12; // Si no se ingresó IVA, usar 12%

        $subtotal = $cantidad * $precio;
        $iva_calculado = $subtotal * ($iva / 100);
        $total = $subtotal + $iva_calculado;

        return view('factura_resultado', compact(
            'cliente', 'producto', 'cantidad', 'precio', 'subtotal', 'iva', 'iva_calculado', 'total'
        ));
    }
}
