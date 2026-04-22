<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'RRHH']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('RRHH')]); ?>

    <!-- ===================== -->
    <!-- CARGOS -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Cargos</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/rrhh/cargos')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista todos los cargos</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/cargos</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- ===================== -->
    <!-- EMPLEADOS -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Empleados</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/rrhh/empleados')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista todos los empleados</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/empleados</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar empleado</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/empleados</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/rrhh/vendedores')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista vendedores</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/vendedores</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/rrhh/supervisores')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista supervisores</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/supervisores</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/rrhh/choferes')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista choferes</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/choferes</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/rrhh/tecnicos')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista técnicos</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/tecnicos</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- ===================== -->
    <!-- EQUIPOS OPERATIVOS -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Equipos Operativos</p>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Asignar equipo operativo</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/equipos-operativos</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/rrhh/equipos-operativos')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Consultar equipos operativos</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/equipos-operativos</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- ===================== -->
    <!-- ASISTENCIA -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Asistencia</p>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar asistencia</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/asistencia</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/rrhh/asistencia')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Consultar asistencia</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/asistencia</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- ===================== -->
    <!-- NOMINA -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Nómina</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/rrhh/nomina')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista nóminas</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/nomina</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Crear nómina</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/nomina</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/rrhh/nomina/1/cerrar')); ?>">
        <section class="card-info">
            <h1 class="card-title">POST - Cerrar nómina</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/nomina/{id}/cerrar</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/rrhh/nomina/1/reporte')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Generar reporte PDF</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/nomina/{id}/reporte</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- ===================== -->
    <!-- BOLETA DE PAGO -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Boleta de Pago</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/rrhh/boleta-pago')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista boletas de pago</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/boleta-pago</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar boleta de pago</h1>
            <p class="card-url">http://127.0.0.1:8000/api/rrhh/boleta-pago</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $attributes = $__attributesOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__attributesOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $component = $__componentOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__componentOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php /**PATH D:\Backend_Solunissi\resources\views\rrhh.blade.php ENDPATH**/ ?>