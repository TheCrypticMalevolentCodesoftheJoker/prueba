<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Proyecto']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Proyecto')]); ?>

    <p class="dashboard-title">Endpoints - Proyecto</p>

    <a class="card-link-wrapper" href="<?php echo e(url('api/proyecto')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Lista todos los proyectos</h1>
            <p class="card-url">http://127.0.0.1:8000/api/proyecto</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="<?php echo e(url('api/proyecto/1')); ?>">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de un proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/proyecto/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">PUT - Actualizar proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/proyecto/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Finalizar proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/proyecto/{id}/finalizar</p>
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
<?php /**PATH D:\Backend_Solunissi\resources\views\proyecto.blade.php ENDPATH**/ ?>