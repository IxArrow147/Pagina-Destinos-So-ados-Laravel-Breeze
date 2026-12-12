<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #12262A; }
    h1 { color: #0F766E; font-size: 18px; margin: 0 0 2px; }
    .sub { color: #555; margin-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #0F766E; color: #fff; padding: 5px; text-align: left; }
    td { padding: 4px 5px; border-bottom: 1px solid #ddd; }
    .num { text-align: right; }
    .Confirmada { color: #2E7D32; font-weight: bold; }
    .Pendiente { color: #E65100; font-weight: bold; }
    .Cancelada { color: #C62828; font-weight: bold; }
    .tot td { font-weight: bold; border-top: 2px solid #0F766E; }
    .box { margin: 8px 0; padding: 6px; background: #F4F1EA; }
</style>
</head>
<body>
    <h1>Reporte de reservas – Destinos Soñados S.A.</h1>
    <div class="sub">Generado: {{ $generado }} · {{ $reservas->count() }} reserva(s)</div>

    <div class="box">
        <b>Filtros:</b>
        @forelse ($filtros as $k => $v)
            {{ str_replace('_', ' ', $k) }}: {{ $v }};
        @empty
            sin filtros
        @endforelse
    </div>

    <table>
        <thead>
            <tr>
                <th>N°</th><th>Cliente</th><th>Paquete</th><th>Inicio</th><th>Fin</th>
                <th class="num">Total</th><th class="num">Abonos</th><th class="num">Saldo</th><th>Estado</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($reservas as $r)
            <tr>
                <td>{{ $r->numero_reserva }}</td>
                <td>{{ $r->cliente->nombres_razon_social ?? '—' }}</td>
                <td>{{ $r->paquete->nombre_comercial ?? '—' }}</td>
                <td>{{ $r->fecha_inicio }}</td>
                <td>{{ $r->fecha_fin }}</td>
                <td class="num">${{ number_format($r->precio_total, 0) }}</td>
                <td class="num">${{ number_format($r->abonos_realizados, 0) }}</td>
                <td class="num">${{ number_format($r->saldo_pendiente, 0) }}</td>
                <td class="{{ $r->estado }}">{{ $r->estado }}</td>
            </tr>
        @endforeach
            <tr class="tot">
                <td colspan="5">Totales</td>
                <td class="num">${{ number_format($total, 0) }}</td>
                <td class="num">${{ number_format($abonos, 0) }}</td>
                <td class="num">${{ number_format($saldo, 0) }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
</body>
</html>