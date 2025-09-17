<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CotizacionController extends Controller
{
    public function convertir(Request $request)
    {
        // 1) Validación rápida del query string
        $request->validate([
            'valor' => ['required', 'numeric'],
            'tipo'  => ['nullable', 'string'],
        ]);

        $valorUSD = (float) $request->query('valor');
        $tipo     = strtolower($request->query('tipo', 'oficial'));

        // 2) (Opcional pero recomendado) whitelist de tipos válidos
        $tiposValidos = [
            'oficial', 'blue', 'mep', 'tarjeta', 'qatar', 'ccl', 'mayorista'
        ];
        if (!in_array($tipo, $tiposValidos, true)) {
            return response()->json([
                'error' => "Tipo de cotización inválido. Usá uno de: " . implode(', ', $tiposValidos)
            ], 422);
        }

        // 3) Tomar la URL base desde config/services.php (que lee .env)
        $baseUrl = rtrim(config('services.dolarapi.url'), '/');

        try {
            // 4) Llamar a la API externa (timeout por si cuelga)
            $response = Http::timeout(8)->get("{$baseUrl}/{$tipo}");

            if ($response->failed()) {
                return response()->json(['error' => 'No se pudo obtener la cotización.'], 502);
            }

            $data = $response->json();

            // La API expone campos "compra" y "venta"; usamos venta por el enunciado
            $cotizacion = $data['venta'] ?? null;

            if (!$cotizacion || !is_numeric($cotizacion)) {
                return response()->json(['error' => 'Cotización no disponible.'], 502);
            }

            // 5) Calcular
            $resultado = $valorUSD * (float) $cotizacion;

            return response()->json([
                'tipo'               => $tipo,
                'valor_dolar'        => $valorUSD,
                'cotizacion'         => (float) $cotizacion,
                'resultado_en_pesos' => round($resultado, 2),
                // Info extra útil (opcional)
                'fuente'             => "{$baseUrl}/{$tipo}",
            ]);
        } catch (\Throwable $e) {
            // 6) Manejo de errores de red u otros
            return response()->json([
                'error'   => 'Error consultando la API externa.',
                'detalle' => app()->hasDebugModeEnabled() ? $e->getMessage() : null
            ], 500);
        }
    }
    
    public function vista(Request $request)
{
    // Validaciones simples con defaults
    $request->validate([
        'valor' => ['nullable', 'numeric'],
        'tipo'  => ['nullable', 'string'],
    ]);

    $valorUSD = (float) $request->query('valor', 100);
    $tipo     = strtolower($request->query('tipo', 'oficial'));

    // Llamada a la misma API externa
    $baseUrl = rtrim(config('services.dolarapi.url'), '/');
    $res = \Illuminate\Support\Facades\Http::timeout(8)->get("{$baseUrl}/{$tipo}");
    abort_unless($res->successful(), 502, 'No se pudo obtener la cotización');

    $data = $res->json();
    $cotizacion = $data['venta'] ?? null;
    abort_if(!$cotizacion || !is_numeric($cotizacion), 502, 'Cotización no disponible');

    $resultado = round($valorUSD * (float)$cotizacion, 2);

    // Renderizamos una vista linda
    return view('cotizacion', [
        'tipo'        => $tipo,
        'valor'       => $valorUSD,
        'cotizacion'  => (float)$cotizacion,
        'resultado'   => $resultado,
        'fuente'      => "{$baseUrl}/{$tipo}",
    ]);
}

}
