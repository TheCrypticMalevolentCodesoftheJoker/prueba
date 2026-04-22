<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ?? 'Mi App'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css?v1')); ?>">
</head>

<body>
    <header class="app-header">
        <a href="/" class="nav-link">Dashboard</a>
    </header>

    <section class="content-wrapper">
        <section class="sub-menu">
            <a href="/autenticación" class="sub-menu-link">APIs - Autenticación</a>
            <a href="/crm" class="sub-menu-link">APIs - CRM</a>
            <a href="/venta" class="sub-menu-link">APIs - Venta</a>
            <a href="/proyecto" class="sub-menu-link">APIs - Proyecto</a>
            <a href="/produccion" class="sub-menu-link">APIs - Produccion</a>
            <a href="/compra" class="sub-menu-link">APIs - Compra</a>
            <a href="/inventario" class="sub-menu-link">APIs - Inventario</a>
            <a href="/logistica" class="sub-menu-link">APIs - Logistica</a>
            <a href="/rrhh" class="sub-menu-link">APIs - RRHH</a>
            <a href="/contabilidad" class="sub-menu-link">APIs - Contabilidad</a>
        </section>
        <main class="app-main">
            <?php echo e($slot); ?>

        </main>
    </section>

</body>

</html><?php /**PATH D:\Backend_Solunissi\resources\views\components\layout.blade.php ENDPATH**/ ?>