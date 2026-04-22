<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Compra']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Compra')]); ?>

    <p class="dashboard-title">Endpoints - Compras</p>

    <!-- Solicitud de Compra -->
    <a class="card-link-wrapper" href="<?php echo e(url('api/compra/solicitud-compra')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Listar solicitudes de compra</h1>
            <p class="card-url">http://127.0.0.1:8000/api/compra/solicitud-compra</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/compra/solicitud-compra/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de solicitud de compra</h1>
            <p class="card-url">http://127.0.0.1:8000/api/compra/solicitud-compra/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>


    <!-- Proveedor -->
    <a class="card-link-wrapper" href="<?php echo e(url('api/compra/proveedor')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Listar proveedores</h1>
            <p class="card-url">http://127.0.0.1:8000/api/compra/proveedor</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar proveedor</h1>
            <p class="card-url">http://127.0.0.1:8000/api/compra/proveedor</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/compra/proveedor/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de proveedor</h1>
            <p class="card-url">http://127.0.0.1:8000/api/compra/proveedor/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>


    <!-- Cotización -->
    <a class="card-link-wrapper" href="<?php echo e(url('api/compra/cotizacion')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Listar cotizaciones</h1>
            <p class="card-url">http://127.0.0.1:8000/api/compra/cotizacion</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar cotización</h1>
            <p class="card-url">http://127.0.0.1:8000/api/compra/cotizacion</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/compra/cotizacion/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de cotización</h1>
            <p class="card-url">http://127.0.0.1:8000/api/compra/cotizacion/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/compra/cotizacion/1/solicitud-compra')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Cotizaciones por solicitud de compra</h1>
            <p class="card-url">http://127.0.0.1:8000/api/compra/cotizacion/{id}/solicitud-compra</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>


    <!-- Orden de Compra -->
    <a class="card-link-wrapper" href="<?php echo e(url('api/compra/orden-compra')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Listar órdenes de compra</h1>
            <p class="card-url">http://127.0.0.1:8000/api/compra/orden-compra</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar orden de compra</h1>
            <p class="card-url">http://127.0.0.1:8000/api/compra/orden-compra/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/compra/orden-compra/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de orden de compra</h1>
            <p class="card-url">http://127.0.0.1:8000/api/compra/orden-compra/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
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
<?php /**PATH D:\Backend_Solunissi\resources\views\compra.blade.php ENDPATH**/ ?>