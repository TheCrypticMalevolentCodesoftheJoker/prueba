<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Reporte Compras - Solunissi</title>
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
        <div class="header-logo"><img src="<?php echo e(public_path('assets/logo.png')); ?>" alt="Logo"></div>
        <div class="header-info">
            <strong>Solunissi S.A.C.</strong><br>
            Reporte de Compras<br>
            Fecha: <?php echo e(date('d/m/Y')); ?>

        </div>
    </div>

    
    <h2 class="section-title">Resumen General</h2>
    <div class="stats-box">
        <div class="stat-card">Total Solicitudes<br><?php echo e($stats['totalSolicitudes']); ?></div>
        <div class="stat-card">Total Cotizaciones<br><?php echo e($stats['totalCotizaciones']); ?></div>
        <div class="stat-card">Total Órdenes Compra<br><?php echo e($stats['totalOrdenes']); ?></div>
    </div>

    
    <h2 class="section-title">Solicitudes de Material</h2>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Proyecto</th>
                <th>Fecha Solicitud</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $soliMats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($s->codigo); ?></td>
                <td><?php echo e(optional($s->tbl_proyecto)->nombre ?? '-'); ?></td>
                <td><?php echo e($s->fecha_solicitud?->format('d/m/Y')); ?></td>
                <td><?php echo e($s->estado); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    
    <h2 class="section-title">Cotizaciones</h2>
    <table>
        <thead>
            <tr>
                <th>Código Cotización</th>
                <th>Proveedor</th>
                <th>Fecha Cotización</th>
                <th>Tiempo Entrega (días)</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $cotizaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($c->codigo); ?></td>
                <td><?php echo e(optional($c->tbl_proveedor)->razon_social ?? '-'); ?></td>
                <td><?php echo e($c->fecha_cotizacion?->format('d/m/Y')); ?></td>
                <td><?php echo e($c->tiempo_entrega_dias); ?></td>
                <td><?php echo e(number_format($c->total, 2)); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    
    <h2 class="section-title">Detalles de Cotización</h2>
    <table>
        <thead>
            <tr>
                <th>Cotización</th>
                <th>Material</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $cotizaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $__currentLoopData = $c->tbl_cotizacion_detalles ?? collect(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($c->codigo); ?></td>
                <td><?php echo e(optional($d->tbl_material)->nombre ?? '-'); ?></td>
                <td><?php echo e($d->cantidad); ?></td>
                <td><?php echo e(number_format($d->precio_unitario, 2)); ?></td>
                <td><?php echo e(number_format($d->subtotal, 2)); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    
    <h2 class="section-title">Órdenes de Compra</h2>
    <table>
        <thead>
            <tr>
                <th>Código Orden</th>
                <th>Cotización</th>
                <th>Fecha Emisión</th>
                <th>Total Orden</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $ordenes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($o->codigo); ?></td>
                <td><?php echo e(optional($o->tbl_cotizacion)->codigo ?? '-'); ?></td>
                <td><?php echo e($o->fecha_emision?->format('d/m/Y')); ?></td>
                <td><?php echo e(number_format($o->total_orden_compra, 2)); ?></td>
                <td><?php echo e($o->estado); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <footer>Reporte generado automáticamente por Solunissi Systems</footer>
</body>

</html>
<?php /**PATH D:\Backend_Solunissi\resources\views\pdf\reporte_compras.blade.php ENDPATH**/ ?>