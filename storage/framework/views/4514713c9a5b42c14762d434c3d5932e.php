<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Inventario']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Inventario')]); ?>

    <p class="dashboard-title">Endpoints - Inventario</p>

    <!-- Almacén -->
    <a class="card-link-wrapper" href="<?php echo e(url('api/inventario/almacen')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Listar almacenes</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/almacen</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar almacén</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/almacen</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/inventario/almacen/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de almacén</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/almacen/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>


    <!-- Material -->
    <a class="card-link-wrapper" href="<?php echo e(url('api/inventario/material')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Listar materiales</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/material</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar material</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/material</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/inventario/material/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de material</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/material/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>


    <!-- Almacén-Material -->
    <a class="card-link-wrapper" href="<?php echo e(url('api/inventario/almacen-material')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Listar materiales por almacén</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/almacen-material</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/inventario/almacen-material/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de almacén-material</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/almacen-material/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>


    <!-- Movimiento de Material -->
    <a class="card-link-wrapper" href="<?php echo e(url('api/inventario/movimiento-material')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Listar movimientos de material</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/movimiento-material</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar movimiento de material</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/movimiento-material</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/inventario/movimiento-material/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de movimiento de material</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/movimiento-material/{id}</p>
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
<?php /**PATH D:\Backend_Solunissi\resources\views\inventario.blade.php ENDPATH**/ ?>