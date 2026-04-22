<x-layout :title="'Logística'">

    <p class="dashboard-title">Endpoints - Logística</p>

    <!-- Material Pendiente -->
    <a class="card-link-wrapper" href="{{ url('api/logistica/material-pendiente') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Listar materiales pendientes</h1>
            <p class="card-url">http://127.0.0.1:8000/api/logistica/material-pendiente</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="{{ url('api/logistica/material-pendiente/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de material pendiente</h1>
            <p class="card-url">http://127.0.0.1:8000/api/logistica/material-pendiente/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>


    <!-- Traslado -->
    <a class="card-link-wrapper" href="{{ url('api/logistica/traslado') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Listar traslados</h1>
            <p class="card-url">http://127.0.0.1:8000/api/logistica/traslado</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar traslado</h1>
            <p class="card-url">http://127.0.0.1:8000/api/logistica/traslado</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">PATCH - Confirmar llegada de traslado</h1>
            <p class="card-url">http://127.0.0.1:8000/api/logistica/traslado/{id}/llegada</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="{{ url('api/logistica/traslado/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de traslado</h1>
            <p class="card-url">http://127.0.0.1:8000/api/logistica/traslado/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>


    <!-- Despacho -->
    <a class="card-link-wrapper" href="{{ url('api/logistica/despacho') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Listar despachos</h1>
            <p class="card-url">http://127.0.0.1:8000/api/logistica/despacho</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">PATCH - Confirmar entrega de despacho</h1>
            <p class="card-url">http://127.0.0.1:8000/api/logistica/despacho/{id}/entrega</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="{{ url('api/logistica/despacho/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de despacho</h1>
            <p class="card-url">http://127.0.0.1:8000/api/logistica/despacho/{id}</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

    <a class="card-link-wrapper" href="{{ url('api/logistica/despacho/1/solicitud') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Obtener despacho por solicitud</h1>
            <p class="card-url">http://127.0.0.1:8000/api/logistica/despacho/{id}/solicitud</p>
        </section>
        <section class="card-action"><div class="dot"></div><div class="dot"></div><div class="dot"></div></section>
    </a>

</x-layout>
