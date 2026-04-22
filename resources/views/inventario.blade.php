<x-layout :title="'Inventario'">

    <p class="dashboard-title">Endpoints - Inventario</p>

    <!-- Almacén -->
    <a class="card-link-wrapper" href="{{ url('api/inventario/almacen') }}">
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

    <a class="card-link-wrapper" href="{{ url('api/inventario/almacen/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de almacén</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/almacen/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>


    <!-- Material -->
    <a class="card-link-wrapper" href="{{ url('api/inventario/material') }}">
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

    <a class="card-link-wrapper" href="{{ url('api/inventario/material/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de material</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/material/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>


    <!-- Almacén-Material -->
    <a class="card-link-wrapper" href="{{ url('api/inventario/almacen-material') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Listar materiales por almacén</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/almacen-material</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="{{ url('api/inventario/almacen-material/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de almacén-material</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/almacen-material/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>


    <!-- Movimiento de Material -->
    <a class="card-link-wrapper" href="{{ url('api/inventario/movimiento-material') }}">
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

    <a class="card-link-wrapper" href="{{ url('api/inventario/movimiento-material/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de movimiento de material</h1>
            <p class="card-url">http://127.0.0.1:8000/api/inventario/movimiento-material/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

</x-layout>
