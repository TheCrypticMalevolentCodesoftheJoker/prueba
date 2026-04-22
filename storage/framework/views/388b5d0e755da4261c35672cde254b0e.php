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
        <div class="header-logo"><img src="<?php echo e(public_path('assets/logo.png')); ?>" alt="Logo"></div>
        <div class="header-info">
            <strong>Solunissi S.A.C.</strong><br>
            Reporte de Logística<br>
            Fecha: <?php echo e(date('d/m/Y')); ?>

        </div>
    </div>

    <h2 class="section-title">Resumen General</h2>
    <div class="stats-box">
        <div class="stat-card">Solicitudes Pendientes<br><?php echo e($stats['totalSolicitudesPendientes']); ?></div>
        <div class="stat-card">Despachos<br><?php echo e($stats['totalDespachos']); ?></div>
    </div>

    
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
            <?php $__currentLoopData = $solicitudesPend; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $__currentLoopData = $sp->tbl_soli_mat_pend_dets ?? collect(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $det): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e(optional($sp->tbl_proyecto)->nombre ?? '-'); ?></td>
                        <td><?php echo e(optional($sp->tbl_soli_mat)->codigo ?? '-'); ?></td>
                        <td><?php echo e($sp->fecha?->format('d/m/Y')); ?></td>
                        <td><?php echo e($sp->tipo); ?></td>
                        <td><?php echo e($sp->estado); ?></td>
                        <td><?php echo e(optional($det->tbl_material)->nombre ?? '-'); ?></td>
                        <td><?php echo e($det->cantidad); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    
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
            <?php $__currentLoopData = $solicitudesPend; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $__currentLoopData = $sp->tbl_traslados ?? collect(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e(optional($sp->tbl_soli_mat)->codigo ?? '-'); ?></td>
                        <td><?php echo e(optional($t->tbl_empleado)->nombre ?? '-'); ?></td>
                        <td><?php echo e(optional($t->tbl_almacen)->nombre ?? '-'); ?></td>
                        <td><?php echo e(optional($t->tbl_almacen_destino)->nombre ?? '-'); ?></td>
                        <td><?php echo e($t->fecha_salida?->format('d/m/Y')); ?></td>
                        <td><?php echo e($t->fecha_llegada?->format('d/m/Y')); ?></td>
                        <td><?php echo e($t->estado); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    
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
            <?php $__currentLoopData = $despachos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $__currentLoopData = $d->tbl_despacho_detalles ?? collect(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $det): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e(optional($d->tbl_proyecto)->nombre ?? '-'); ?></td>
                        <td><?php echo e(optional($d->tbl_soli_mat)->codigo ?? '-'); ?></td>
                        <td><?php echo e($d->fecha?->format('d/m/Y')); ?></td>
                        <td><?php echo e($d->estado); ?></td>
                        <td><?php echo e(optional($det->tbl_material)->nombre ?? '-'); ?></td>
                        <td><?php echo e($det->cantidad); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <footer>Reporte generado automáticamente por Solunissi Systems</footer>
</body>
</html>
<?php /**PATH D:\Backend_Solunissi\resources\views\pdf\reporte_logistica.blade.php ENDPATH**/ ?>