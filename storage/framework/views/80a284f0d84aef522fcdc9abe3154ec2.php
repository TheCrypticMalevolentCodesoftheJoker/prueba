<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Contabilidad']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Contabilidad')]); ?>

    <!-- ===================== -->
    <!-- CENTROS DE COSTO -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Centros de Costo</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/contabilidad/centros-costo')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Listar centros de costo</h1>
            <p class="card-url">http://127.0.0.1:8000/api/contabilidad/centros-costo</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- ===================== -->
    <!-- TIPOS DE TRANSACCIÓN -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Tipos de Transacción</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/contabilidad/tipos-transaccion')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Listar tipos de transacción contable</h1>
            <p class="card-url">http://127.0.0.1:8000/api/contabilidad/tipos-transaccion</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- ===================== -->
    <!-- CUENTAS CONTABLES -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Cuentas Contables</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/contabilidad/cuentas-contables')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Listar cuentas contables</h1>
            <p class="card-url">http://127.0.0.1:8000/api/contabilidad/cuentas-contables</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- ===================== -->
    <!-- TRANSACCIONES CONTABLES -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Transacciones Contables</p>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar transacción contable</h1>
            <p class="card-url">http://127.0.0.1:8000/api/contabilidad/regitrar</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/contabilidad/colsutar')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Consultar transacciones contables</h1>
            <p class="card-url">http://127.0.0.1:8000/api/contabilidad/colsutar</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- ===================== -->
    <!-- REPORTE PDF -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Reporte PDF</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/contabilidad/reporte')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Descargar reporte contable en PDF</h1>
            <p class="card-url">http://127.0.0.1:8000/api/contabilidad/reporte</p>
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
<?php /**PATH D:\Backend_Solunissi\resources\views\contabilidad.blade.php ENDPATH**/ ?>