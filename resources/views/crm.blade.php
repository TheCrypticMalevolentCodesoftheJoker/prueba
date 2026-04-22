<x-layout :title="'CRM'">

    <p class="dashboard-title">Endpoints - Lead</p>

    <a class="card-link-wrapper" href="{{ url('api/crm/lead') }}">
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

    <a class="card-link-wrapper" href="{{ url('api/crm/lead/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de un lead</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/lead/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <p class="dashboard-title">Endpoints - Comunicación de Lead</p>

    <a class="card-link-wrapper" href="{{ url('api/crm/lead-comunicacion') }}">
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

    <a class="card-link-wrapper" href="{{ url('api/crm/lead-comunicacion/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de comunicación con lead</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/lead-comunicacion/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <p class="dashboard-title">Endpoints - Cliente</p>

    <a class="card-link-wrapper" href="{{ url('api/crm/cliente') }}">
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

    <a class="card-link-wrapper" href="{{ url('api/crm/cliente/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de un cliente</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/cliente/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <p class="dashboard-title">Endpoints - Incidencias de Cliente</p>

    <a class="card-link-wrapper" href="{{ url('api/crm/cliente-incidencia') }}">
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

    <a class="card-link-wrapper" href="{{ url('api/crm/cliente-incidencia/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de incidencia de cliente</h1>
            <p class="card-url">http://127.0.0.1:8000/api/crm/cliente-incidencia/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

</x-layout>
