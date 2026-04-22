<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Reporte Proyectos - Solunissi</title>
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
            <img src="<?php echo e(public_path('assets/logo.png')); ?>" alt="Logo">
        </div>
        <div class="header-info">
            <strong>Solunissi S.A.C.</strong><br>
            Reporte Proyectos Corporativo<br>
            Fecha: <?php echo e(date('d/m/Y')); ?>

        </div>
    </div>

    
    <h2 class="section-title">Resumen General</h2>
    <div class="stats-box">
        <div class="stat-card">Total Proyectos<br><?php echo e($stats['totalProyectos']); ?></div>
        <div class="stat-card">Monto Asignado Total<br><?php echo e(number_format($stats['montoAsignadoTotal'], 2)); ?></div>
        <div class="stat-card">Monto Ejecutado Total<br><?php echo e(number_format($stats['montoEjecutadoTotal'], 2)); ?></div>
        <div class="stat-card">Proyectos Activos<br><?php echo e($stats['proyectosActivos']); ?></div>
    </div>

    
    <h2 class="section-title">Proyectos</h2>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Contrato</th>
                <th>Supervisor</th>
                <th>Almacén</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Monto Asignado</th>
                <th>Monto Ejecutado</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $proyectos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($p->nombre); ?></td>
                <td><?php echo e(optional($p->tbl_contrato)->codigo); ?></td>
                <td><?php echo e(optional($p->tbl_empleado)->nombre); ?> <?php echo e(optional($p->tbl_empleado)->apellido); ?></td>
                <td><?php echo e(optional($p->tbl_almacen)->nombre ?? '-'); ?></td>
                <td><?php echo e($p->fecha_inicio?->format('d/m/Y')); ?></td>
                <td><?php echo e($p->fecha_fin?->format('d/m/Y')); ?></td>
                <td><?php echo e(number_format($p->monto_asignado, 2)); ?></td>
                <td><?php echo e(number_format($p->monto_ejecutado, 2)); ?></td>
                <td><?php echo e($p->estado); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <footer>
        Reporte generado automáticamente por Solunissi Systems
    </footer>

</body>

</html><?php /**PATH D:\Backend_Solunissi\resources\views\pdf\reporte_proyectos.blade.php ENDPATH**/ ?>