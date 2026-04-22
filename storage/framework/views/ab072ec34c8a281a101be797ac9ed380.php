<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Reporte RRHH - Solunissi</title>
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
            Reporte de RRHH<br>
            Fecha: <?php echo e(date('d/m/Y')); ?>

        </div>
    </div>

    <h2 class="section-title">Resumen General</h2>
    <div class="stats-box">
        <div class="stat-card">Total Empleados<br><?php echo e($stats['totalEmpleados']); ?></div>
        <div class="stat-card">Total Asistencias<br><?php echo e($stats['totalAsistencias']); ?></div>
        <div class="stat-card">Total Boletas de Pago<br><?php echo e($stats['totalBoletas']); ?></div>
    </div>

    
    <h2 class="section-title">Empleados</h2>
    <table>
        <thead>
            <tr>
                <th>DNI</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Cargo</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Fecha Ingreso</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $empleados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($e->dni); ?></td>
                <td><?php echo e($e->nombres); ?></td>
                <td><?php echo e($e->apellidos); ?></td>
                <td><?php echo e(optional($e->tbl_cargo)->nombre ?? '-'); ?></td>
                <td><?php echo e($e->email); ?></td>
                <td><?php echo e($e->telefono); ?></td>
                <td><?php echo e($e->fecha_ingreso?->format('d/m/Y')); ?></td>
                <td><?php echo e($e->estado ? 'Activo' : 'Inactivo'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    
    <h2 class="section-title">Asistencias</h2>
    <table>
        <thead>
            <tr>
                <th>Empleado</th>
                <th>Supervisor</th>
                <th>Equipo Operativo</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Horas Extra</th>
                <th>Observación</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $empleados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $__currentLoopData = $e->tbl_asistencia; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $__currentLoopData = $a->tbl_asistencia_detalles ?? collect(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e(optional($d->tbl_empleado)->nombres ?? '-'); ?> <?php echo e(optional($d->tbl_empleado)->apellidos ?? ''); ?></td>
                <td><?php echo e(optional($a->tbl_empleado)->nombres ?? '-'); ?> <?php echo e(optional($a->tbl_empleado)->apellidos ?? ''); ?></td>
                <td><?php echo e(optional($a->tbl_equipo_operativo)->nombre ?? '-'); ?></td>
                <td><?php echo e($a->fecha?->format('d/m/Y')); ?></td>
                <td><?php echo e($d->estado); ?></td>
                <td><?php echo e($d->horas_extra); ?></td>
                <td><?php echo e($d->observacion); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    
    <h2 class="section-title">Boletas de Pago</h2>
    <table>
        <thead>
            <tr>
                <th>Empleado</th>
                <th>Nómina</th>
                <th>Salario Base</th>
                <th>Horas Extra</th>
                <th>Bonos</th>
                <th>Descuentos</th>
                <th>Neto a Pagar</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $empleados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $__currentLoopData = $e->tbl_boleta_pagos ?? collect(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($e->nombres); ?> <?php echo e($e->apellidos); ?></td>
                <td><?php echo e(optional($b->tbl_nomina)->codigo ?? '-'); ?></td>
                <td><?php echo e(number_format($b->salario_base,2)); ?></td>
                <td><?php echo e(number_format($b->horas_extra,2)); ?></td>
                <td><?php echo e(number_format($b->bonos,2)); ?></td>
                <td><?php echo e(number_format($b->descuentos,2)); ?></td>
                <td><?php echo e(number_format($b->neto_pagar,2)); ?></td>
                <td><?php echo e($b->estado ? 'Pagado' : 'Pendiente'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <footer>Reporte generado automáticamente por Solunissi Systems</footer>
</body>

</html><?php /**PATH D:\Backend_Solunissi\resources\views\pdf\reporte_rrhh.blade.php ENDPATH**/ ?>