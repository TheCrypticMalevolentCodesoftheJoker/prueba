<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte Contabilidad - Solunissi</title>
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
        <div class="header-logo"><img src="<?php echo e(public_path('assets/logo.png')); ?>" alt="Logo"></div>
        <div class="header-info">
            <strong>Solunissi S.A.C.</strong><br>
            Reporte de Contabilidad<br>
            Fecha: <?php echo e(date('d/m/Y')); ?>

        </div>
    </div>

    <h2 class="section-title">Resumen General</h2>
    <div class="stats-box">
        <div class="stat-card">Total Transacciones<br><?php echo e($stats['totalTransacciones']); ?></div>
        <div class="stat-card">Monto Total<br><?php echo e(number_format($stats['totalMonto'],2)); ?></div>
        <div class="stat-card">Total Detalles<br><?php echo e($stats['totalDetalles']); ?></div>
    </div>

    
    <h2 class="section-title">Transacciones Contables</h2>
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Proyecto</th>
                <th>Centro Costo</th>
                <th>Tipo</th>
                <th>Descripción</th>
                <th>Monto Total</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $transacciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($t->fecha_registro?->format('d/m/Y')); ?></td>
                <td><?php echo e(optional($t->tbl_proyecto)->nombre ?? '-'); ?></td>
                <td><?php echo e(optional($t->tbl_centro_costo)->nombre ?? '-'); ?></td>
                <td><?php echo e(optional($t->tbl_tipo_transaccion_contable)->nombre ?? '-'); ?></td>
                <td><?php echo e($t->descripcion); ?></td>
                <td><?php echo e(number_format($t->monto_total,2)); ?></td>
                <td><?php echo e($t->estado); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    
    <h2 class="section-title">Detalles de Transacciones</h2>
    <table>
        <thead>
            <tr>
                <th>Transacción</th>
                <th>Cuenta Contable</th>
                <th>Debe</th>
                <th>Haber</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $transacciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $__currentLoopData = $t->tbl_detalle_transaccion_contables ?? collect(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($t->id); ?></td>
                    <td><?php echo e(optional($d->tbl_cuenta_contable)->nombre ?? '-'); ?></td>
                    <td><?php echo e(number_format($d->debe,2)); ?></td>
                    <td><?php echo e(number_format($d->haber,2)); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <footer>Reporte generado automáticamente por Solunissi Systems</footer>
</body>
</html>
<?php /**PATH D:\Backend_Solunissi\resources\views\pdf\reporte_contabilidad.blade.php ENDPATH**/ ?>