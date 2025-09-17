<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cotización dólar → ARS</title>
  {{-- Tailwind CDN para dev (rápido). En producción usá Vite. --}}
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
  <div class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-2xl">
      <div class="mb-6">
        <h1 class="text-2xl font-bold">Conversor USD → ARS</h1>
        <p class="text-sm text-slate-600">Fuente: <a class="underline" href="{{ $fuente }}" target="_blank">{{ $fuente }}</a></p>
      </div>

      {{-- Form para cambiar valor/tipo desde la UI --}}
      <form class="bg-white rounded-2xl shadow p-5 mb-6 grid gap-4 sm:grid-cols-3" method="GET" action="{{ url('/cotizacion') }}">
        <div class="sm:col-span-1">
          <label class="block text-sm font-medium mb-1">Valor en USD</label>
          <input type="number" step="0.01" min="0" name="valor" value="{{ $valor }}"
                 class="w-full rounded-xl border px-3 py-2">
        </div>
        <div class="sm:col-span-1">
          <label class="block text-sm font-medium mb-1">Tipo de cotización</label>
          <select name="tipo" class="w-full rounded-xl border px-3 py-2">
            @foreach (['oficial','blue','mep','tarjeta','qatar','ccl','mayorista'] as $t)
              <option value="{{ $t }}" @selected($t === $tipo)>{{ ucfirst($t) }}</option>
            @endforeach
          </select>
        </div>
        <div class="sm:col-span-1 flex items-end">
          <button class="w-full rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 transition">
            Calcular
          </button>
        </div>
      </form>

      {{-- Tarjeta de resultado --}}
      <div class="bg-white rounded-2xl shadow p-6">
        <div class="grid gap-4 sm:grid-cols-4">
          <div class="sm:col-span-1">
            <div class="text-xs uppercase tracking-wide text-slate-500">Tipo</div>
            <div class="text-lg font-semibold">{{ ucfirst($tipo) }}</div>
          </div>
          <div class="sm:col-span-1">
            <div class="text-xs uppercase tracking-wide text-slate-500">USD</div>
            <div class="text-lg font-semibold">${{ number_format($valor, 2, ',', '.') }}</div>
          </div>
          <div class="sm:col-span-1">
            <div class="text-xs uppercase tracking-wide text-slate-500">Cotización</div>
            <div class="text-lg font-semibold">${{ number_format($cotizacion, 2, ',', '.') }}</div>
          </div>
          <div class="sm:col-span-1">
            <div class="text-xs uppercase tracking-wide text-slate-500">Total en ARS</div>
            <div class="text-2xl font-extrabold text-emerald-600">${{ number_format($resultado, 2, ',', '.') }}</div>
          </div>
        </div>

        <hr class="my-6">

        {{-- Tabla compacta (opcional) --}}
        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead>
              <tr class="text-left text-slate-500">
                <th class="py-2">Campo</th>
                <th class="py-2">Valor</th>
              </tr>
            </thead>
            <tbody class="divide-y">
              <tr><td class="py-2">Tipo</td><td class="py-2">{{ ucfirst($tipo) }}</td></tr>
              <tr><td class="py-2">USD</td><td class="py-2">${{ number_format($valor, 2, ',', '.') }}</td></tr>
              <tr><td class="py-2">Cotización</td><td class="py-2">${{ number_format($cotizacion, 2, ',', '.') }}</td></tr>
              <tr><td class="py-2 font-semibold">Resultado ARS</td><td class="py-2 font-semibold text-emerald-600">${{ number_format($resultado, 2, ',', '.') }}</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <p class="text-xs text-slate-500 mt-4">
        Tip: el endpoint JSON sigue funcionando en <code>/api/convertir</code>.
      </p>
    </div>
  </div>
</body>
</html>
