<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Reporte Ventas - Solunissi</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 25px 40px;
            font-size: 12px;
            color: #333;
        }

        .header {
            width: 100%;
            display: block;
            border-bottom: 2px solid #0E1D21;
            padding-bottom: 12px;
            margin-bottom: 25px;
        }

        .header-logo {
            float: left;
            width: 35%;
        }

        .header-logo img {
            width: 130px;
        }

        .header-info {
            float: right;
            width: 60%;
            text-align: right;
            font-size: 13px;
            line-height: 18px;
            color: #0E1D21;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }

        .section-title {
            background: #F0F4FF;
            padding: 8px 12px;
            border-left: 4px solid #0E1D21;
            font-weight: bold;
            font-size: 15px;
            margin-top: 35px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            page-break-inside: auto;
        }

        table thead {
            background: #0E1D21;
            color: #ffffff;
        }

        table th {
            padding: 7px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
            border-bottom: 1px solid #CCC;
        }

        table td {
            padding: 6px;
            font-size: 11px;
            border-bottom: 1px solid #EEE;
            vertical-align: top;
        }

        table tr:nth-child(even) {
            background: #f4f4f4;
        }

        .stats-box {
            display: table;
            width: 100%;
            table-layout: fixed;
            margin-top: 10px;
            border-spacing: 10px;
        }

        .stat-card {
            display: table-cell;
             background: #F8FAFF;
            color: #0E1D21;
            padding: 12px 8px;
            border-radius: 6px;
            text-align: center;
            vertical-align: middle;
            font-weight: bold;
            font-size: 13px;
        }

        footer {
            position: fixed;
            bottom: 5px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="header clearfix">
        <div class="header-logo">
            <img src="{{ public_path('assets/logo.png') }}" alt="Logo">
        </div>
        <div class="header-info">
            <strong>Solunissi S.A.C.</strong><br>
            Reporte Ventas Corporativo<br>
            Fecha: {{ date('d/m/Y') }}
        </div>
    </div>

    {{-- RESUMEN --}}
    <h2 class="section-title">Resumen General</h2>
    <div class="stats-box">
        <div class="stat-card">Total Contratos<br>{{ $stats['totalContratos'] }}</div>
        <div class="stat-card">Total Facturado<br>{{ number_format($stats['totalFacturado'], 2) }}</div>
        <div class="stat-card">Total Pagado<br>{{ number_format($stats['totalPagado'], 2) }}</div>
        <div class="stat-card">Contratos Activos<br>{{ $stats['contratosActivos'] }}</div>
    </div>

    {{-- CONTRATOS --}}
    <h2 class="section-title">Contratos</h2>
    <table>
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Código</th>
                <th>Servicio</th>
                <th>Monto Total</th>
                <th>Fecha Firma</th>
                <th>Fecha Vencimiento</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($contratos as $c)
            <tr>
                <td>{{ optional($c->tbl_cliente)->razon_social }}</td>
                <td>{{ $c->codigo }}</td>
                <td>{{ $c->tipo_servicio }}</td>
                <td>{{ number_format($c->monto_total, 2) }}</td>
                <td>{{ $c->fecha_firma?->format('d/m/Y') }}</td>
                <td>{{ $c->fecha_vencimiento?->format('d/m/Y') }}</td>
                <td>{{ $c->estado }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- PAGOS --}}
    <h2 class="section-title">Pagos</h2>
    <table>
        <thead>
            <tr>
                <th>Contrato</th>
                <th>Código Pago</th>
                <th>Fecha Pago</th>
                <th>Monto</th>
                <th>Medio Pago</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($contratos as $c)
            @foreach ($c->tbl_contrato_pagos as $pago)
            <tr>
                <td>{{ $c->codigo }}</td>
                <td>{{ $pago->codigo }}</td>
                <td>{{ $pago->fecha_pago?->format('d/m/Y') }}</td>
                <td>{{ number_format($pago->monto, 2) }}</td>
                <td>{{ $pago->medio_pago }}</td>
                <td>{{ $pago->estado }}</td>
            </tr>
            @endforeach
            @endforeach
        </tbody>
    </table>

    {{-- FACTURAS --}}
    <h2 class="section-title">Facturas</h2>
    <table>
        <thead>
            <tr>
                <th>Contrato</th>
                <th>Código Factura</th>
                <th>Proyecto</th>
                <th>Fecha Emisión</th>
                <th>Monto Total</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($contratos as $c)
            @foreach ($c->tbl_facturas as $factura)
            <tr>
                <td>{{ $c->codigo }}</td>
                <td>{{ $factura->codigo }}</td>
                <td>{{ optional($factura->tbl_proyecto)->nombre ?? '-' }}</td>
                <td>{{ $factura->fecha_emision?->format('d/m/Y') }}</td>
                <td>{{ number_format($factura->monto_total, 2) }}</td>
                <td>{{ $factura->estado }}</td>
            </tr>
            @endforeach
            @endforeach
        </tbody>
    </table>

    <footer>
        Reporte generado automáticamente por Solunissi Systems
    </footer>

</body>

</html>