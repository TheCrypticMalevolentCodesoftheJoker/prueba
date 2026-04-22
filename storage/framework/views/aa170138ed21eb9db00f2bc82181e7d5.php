<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'CRM']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('CRM')]); ?>

    <p class="dashboard-title">Endpoints - Lead</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/crm/lead')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista todos los leads</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/lead</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Crear nuevo lead</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/lead</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/crm/lead/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de un lead</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/lead/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <p class="dashboard-title">Endpoints - Comunicación de Lead</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/crm/lead-comunicacion')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista todas las comunicaciones de leads</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/lead-comunicacion</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar comunicación con lead</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/lead-comunicacion</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/crm/lead-comunicacion/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de comunicación con lead</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/lead-comunicacion/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <p class="dashboard-title">Endpoints - Cliente</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/crm/cliente')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista todos los clientes</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/cliente</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Crear cliente</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/cliente</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/crm/cliente/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de un cliente</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/cliente/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <p class="dashboard-title">Endpoints - Incidencias de Cliente</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/crm/cliente-incidencia')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista incidencias de clientes</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/cliente-incidencia</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Crear incidencia de cliente</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/cliente-incidencia</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/crm/cliente-incidencia/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de incidencia de cliente</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/cliente-incidencia/{id}</p>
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
<?php /**PATH D:\Backend_Solunissi\resources\views\crm.blade.php ENDPATH**/ ?>