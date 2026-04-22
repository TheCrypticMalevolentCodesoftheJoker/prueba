<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Reporte CRM - Solunissi</title>

    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 25px 40px;
            font-size: 12px;
            color: #333;
        }

        /* HEADER */
        .header {
            width: 100%;
            display: block;
            /* DOMPDF compatible */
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

        /* SECCIONES */
        .section-title {
            background: #F0F4FF;
            padding: 8px 12px;
            border-left: 4px solid #0E1D21;
            font-weight: bold;
            font-size: 15px;
            margin-top: 35px;
        }

        /* TABLAS */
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

        /* RESUMEN ESTADÍSTICO */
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


        /* FOOTER */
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
            Reporte CRM Corporativo<br>
            Fecha: <?php echo e(date('d/m/Y')); ?>

        </div>
    </div>

    
    <h2 class="section-title">Resumen General</h2>
    <div class="stats-box">
        <div class="stat-card">Total Leads<br><?php echo e($stats['totalLeads']); ?></div>
        <div class="stat-card">Total Clientes<br><?php echo e($stats['totalClientes']); ?></div>
        <div class="stat-card">Comunicaciones<br><?php echo e($stats['totalComunic']); ?></div>
        <div class="stat-card">Incidencias<br><?php echo e($stats['totalIncidencias']); ?></div>
        <div class="stat-card">Leads Convertidos<br><?php echo e($stats['convertidos']); ?></div>
    </div>

    
    <h2 class="section-title">Leads Registrados</h2>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Empresa</th>
                <th>Fuente</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($l->nombre); ?> <?php echo e($l->apellido); ?></td>
                <td><?php echo e($l->correo); ?></td>
                <td><?php echo e($l->telefono); ?></td>
                <td><?php echo e($l->empresa); ?></td>
                <td><?php echo e($l->fuente); ?></td>
                <td><?php echo e($l->estado); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    
    <h2 class="section-title">Clientes</h2>
    <table>
        <thead>
            <tr>
                <th>Razon Social</th>
                <th>RUC</th>
                <th>Dirección</th>
                <th>Sector</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($c->razon_social); ?></td>
                <td><?php echo e($c->ruc); ?></td>
                <td><?php echo e($c->direccion); ?></td>
                <td><?php echo e($c->sector); ?></td>
                <td><?php echo e($c->estado); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    
    <h2 class="section-title">Comunicaciones</h2>
    <table>
        <thead>
            <tr>
                <th>Lead</th>
                <th>Empleado</th>
                <th>Tipo</th>
                <th>Asunto</th>
                <th>Detalle</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $comunicaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $com): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e(optional($com->tbl_lead)->nombre); ?> <?php echo e(optional($com->tbl_lead)->apellido); ?></td>
                <td><?php echo e(optional($com->tbl_empleado)->nombre); ?> <?php echo e(optional($com->tbl_empleado)->apellido); ?></td>
                <td><?php echo e($com->tipo); ?></td>
                <td><?php echo e($com->asunto); ?></td>
                <td><?php echo e($com->detalle); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    
    <h2 class="section-title">Incidencias</h2>
    <table>
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Detalle</th>
                <th>Tipo</th>
                <th>Prioridad</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $incidencias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e(optional($i->tbl_cliente)->razon_social); ?></td>
                <td><?php echo e($i->detalle); ?></td>
                <td><?php echo e($i->tipo); ?></td>
                <td><?php echo e($i->prioridad); ?></td>
                <td><?php echo e($i->estado); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <footer>
        Reporte generado automáticamente por Solunissi Systems
    </footer>

</body>

</html><?php /**PATH D:\Backend_Solunissi\resources\views\pdf\reporte_crm.blade.php ENDPATH**/ ?>