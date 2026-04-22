<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte Logística - Solunissi</title>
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
            Reporte de Logística<br>
            Fecha: {{ date('d/m/Y') }}
        </div>
    </div>

    <h2 class="section-title">Resumen General</h2>
    <div class="stats-box">
        <div class="stat-card">Solicitudes Pendientes<br>{{ $stats['totalSolicitudesPendientes'] }}</div>
        <div class="stat-card">Despachos<br>{{ $stats['totalDespachos'] }}</div>
    </div>

    {{-- SOLICITUDES PENDIENTES --}}
    <h2 class="section-title">Solicitudes Pendientes</h2>
    <table>
        <thead>
            <tr>
                <th>Proyecto</th>
                <th>Solicitud</th>
                <th>Fecha</th>
                <th>Tipo</th>
                <th>Estado</th>
                <th>Material</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($solicitudesPend as $sp)
                @foreach ($sp->tbl_soli_mat_pend_dets ?? collect() as $det)
                    <tr>
                        <td>{{ optional($sp->tbl_proyecto)->nombre ?? '-' }}</td>
                        <td>{{ optional($sp->tbl_soli_mat)->codigo ?? '-' }}</td>
                        <td>{{ $sp->fecha?->format('d/m/Y') }}</td>
                        <td>{{ $sp->tipo }}</td>
                        <td>{{ $sp->estado }}</td>
                        <td>{{ optional($det->tbl_material)->nombre ?? '-' }}</td>
                        <td>{{ $det->cantidad }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    {{-- TRASLADOS --}}
    <h2 class="section-title">Traslados</h2>
    <table>
        <thead>
            <tr>
                <th>Solicitud</th>
                <th>Chofer</th>
                <th>Almacén Origen</th>
                <th>Almacén Destino</th>
                <th>Fecha Salida</th>
                <th>Fecha Llegada</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($solicitudesPend as $sp)
                @foreach ($sp->tbl_traslados ?? collect() as $t)
                    <tr>
                        <td>{{ optional($sp->tbl_soli_mat)->codigo ?? '-' }}</td>
                        <td>{{ optional($t->tbl_empleado)->nombre ?? '-' }}</td>
                        <td>{{ optional($t->tbl_almacen)->nombre ?? '-' }}</td>
                        <td>{{ optional($t->tbl_almacen_destino)->nombre ?? '-' }}</td>
                        <td>{{ $t->fecha_salida?->format('d/m/Y') }}</td>
                        <td>{{ $t->fecha_llegada?->format('d/m/Y') }}</td>
                        <td>{{ $t->estado }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    {{-- DESPACHOS --}}
    <h2 class="section-title">Despachos</h2>
    <table>
        <thead>
            <tr>
                <th>Proyecto</th>
                <th>Solicitud</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Material</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($despachos as $d)
                @foreach ($d->tbl_despacho_detalles ?? collect() as $det)
                    <tr>
                        <td>{{ optional($d->tbl_proyecto)->nombre ?? '-' }}</td>
                        <td>{{ optional($d->tbl_soli_mat)->codigo ?? '-' }}</td>
                        <td>{{ $d->fecha?->format('d/m/Y') }}</td>
                        <td>{{ $d->estado }}</td>
                        <td>{{ optional($det->tbl_material)->nombre ?? '-' }}</td>
                        <td>{{ $det->cantidad }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <footer>Reporte generado automáticamente por Solunissi Systems</footer>
</body>
</html>
