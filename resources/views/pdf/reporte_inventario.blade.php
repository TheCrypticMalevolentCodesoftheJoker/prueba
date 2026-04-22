<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte Inventario - Solunissi</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; margin: 25px 40px; font-size: 12px; color: #333; }
        .header { width: 100%; display: block; border-bottom: 2px solid #0E1D21; padding-bottom: 12px; margin-bottom: 25px; }
        .header-logo { float: left; width: 35%; }
        .header-logo img { width: 130px; }
        .header-info { float: right; width: 60%; text-align: right; font-size: 13px; line-height: 18px; color: #0E1D21; }
        .clearfix::after { content: ""; display: table; clear: both; }
        .section-title { background: #F0F4FF; padding: 8px 12px; border-left: 4px solid #0E1D21; font-weight: bold; font-size: 15px; margin-top: 35px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; page-break-inside: auto; }
        table thead { background: #0E1D21; color: #ffffff; }
        table th { padding: 7px; text-align: left; font-weight: bold; font-size: 11px; border-bottom: 1px solid #CCC; }
        table td { padding: 6px; font-size: 11px; border-bottom: 1px solid #EEE; vertical-align: top; }
        table tr:nth-child(even) { background: #f4f4f4; }
        .stats-box { display: table; width: 100%; table-layout: fixed; margin-top: 10px; border-spacing: 10px; }
        .stat-card { display: table-cell; background: #F8FAFF; color: #0E1D21; padding: 12px 8px; border-radius: 6px; text-align: center; vertical-align: middle; font-weight: bold; font-size: 13px; }
        footer { position: fixed; bottom: 5px; left: 0; right: 0; text-align: center; font-size: 10px; color: #777; }
    </style>
</head>
<body>
    <div class="header clearfix">
        <div class="header-logo"><img src="{{ public_path('assets/logo.png') }}" alt="Logo"></div>
        <div class="header-info">
            <strong>Solunissi S.A.C.</strong><br>
            Reporte de Inventario<br>
            Fecha: {{ date('d/m/Y') }}
        </div>
    </div>

    <h2 class="section-title">Resumen General</h2>
    <div class="stats-box">
        <div class="stat-card">Total Almacenes<br>{{ $stats['totalAlmacenes'] }}</div>
        <div class="stat-card">Total Materiales<br>{{ $stats['totalMateriales'] }}</div>
        <div class="stat-card">Total Movimientos<br>{{ $stats['totalMovimientos'] }}</div>
    </div>

    {{-- STOCK POR ALMACÉN --}}
    <h2 class="section-title">Stock por Almacén</h2>
    <table>
        <thead>
            <tr>
                <th>Almacén</th>
                <th>Material</th>
                <th>Proyecto</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($almacenes as $a)
                @foreach ($a->tbl_almacen_materials ?? collect() as $m)
                    <tr>
                        <td>{{ $a->nombre }}</td>
                        <td>{{ optional($m->tbl_material)->nombre ?? '-' }}</td>
                        <td>{{ optional($m->tbl_proyecto)->nombre ?? '-' }}</td>
                        <td>{{ $m->stock }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    {{-- MOVIMIENTOS --}}
    <h2 class="section-title">Movimientos de Inventario</h2>
    <table>
        <thead>
            <tr>
                <th>Almacén Origen</th>
                <th>Almacén Destino</th>
                <th>Proyecto</th>
                <th>Tipo</th>
                <th>Referencia</th>
                <th>Fecha Movimiento</th>
                <th>Material</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($almacenes as $a)
                @foreach ($a->tbl_inv_movs ?? collect() as $mov)
                    @foreach ($mov->tbl_inv_mov_dets ?? collect() as $det)
                        <tr>
                            <td>{{ optional($mov->tbl_almacen)->nombre ?? '-' }}</td>
                            <td>{{ optional($det->tbl_almacen_destino)->nombre ?? '-' }}</td>
                            <td>{{ optional($mov->tbl_proyecto)->nombre ?? '-' }}</td>
                            <td>{{ $mov->tipo }}</td>
                            <td>{{ $mov->referencia }}</td>
                            <td>{{ $mov->fecha_movimiento?->format('d/m/Y') }}</td>
                            <td>{{ optional($det->tbl_material)->nombre ?? '-' }}</td>
                            <td>{{ $det->cantidad }}</td>
                        </tr>
                    @endforeach
                @endforeach
            @endforeach
        </tbody>
    </table>

    <footer>Reporte generado automáticamente por Solunissi Systems</footer>
</body>
</html>
