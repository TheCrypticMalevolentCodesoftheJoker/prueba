<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Producción']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Producción')]); ?>

    <!-- PROYECTO MATERIAL -->
    <p class="dashboard-title">Endpoints - Proyecto Material</p>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar material para proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-material</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/produccion/proyecto-material/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de material de proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-material/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/produccion/proyecto-material/proyecto/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista materiales por proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-material/proyecto/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- SOLICITUD DE MATERIALES -->
    <p class="dashboard-title">Endpoints - Solicitud de Materiales</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/produccion/solicitud-material')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista todas las solicitudes de material</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/solicitud-material</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Crear solicitud de material</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/solicitud-material</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/produccion/solicitud-material/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de solicitud de material</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/solicitud-material/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- PROYECTO AVANCE -->
    <p class="dashboard-title">Endpoints - Proyecto Avance</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/produccion/proyecto-avance')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista avances de proyectos</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-avance</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar avance de proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-avance</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/produccion/proyecto-avance/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de avance de proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-avance/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/produccion/proyecto-avance/1/proyecto')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Avances por proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-avance/{id}/proyecto</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- PROYECTO INCIDENCIA -->
    <p class="dashboard-title">Endpoints - Proyecto Incidencia</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/produccion/proyecto-incidencia')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista incidencias de proyectos</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-incidencia</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar incidencia de proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-incidencia</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/produccion/proyecto-incidencia/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de incidencia de proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-incidencia/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/produccion/proyecto-incidencia/1/proyecto')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Incidencias por proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-incidencia/{id}/proyecto</p>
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
<?php /**PATH D:\Backend_Solunissi\resources\views\produccion.blade.php ENDPATH**/ ?>