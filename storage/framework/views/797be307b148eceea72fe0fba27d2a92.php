<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Venta']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Venta')]); ?>

    <p class="dashboard-title">Endpoints - Contrato</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/venta/contrato')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista todos los contratos</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/contrato</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Crear contrato</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/contrato</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/venta/contrato/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de un contrato</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/contrato/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <p class="dashboard-title">Endpoints - Pago de Contrato</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/venta/contrato-pago')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista pagos de contratos</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/contrato-pago</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar pago de contrato</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/contrato-pago</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/venta/contrato-pago/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de un pago de contrato</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/contrato-pago/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <p class="dashboard-title">Endpoints - Factura</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/venta/factura')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista todas las facturas</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/factura</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/venta/factura/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de factura</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/factura/{id}</p>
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
<?php /**PATH D:\Backend_Solunissi\resources\views\venta.blade.php ENDPATH**/ ?>