<x-layout :title="'Proyecto'">

    <p class="dashboard-title">Endpoints - Proyecto</p>

    <a class="card-link-wrapper" href="{{ url('api/proyecto') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Lista todos los proyectos</h1>
            <p class="card-url">http://127.0.0.1:8000/api/proyecto</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="{{ url('api/proyecto/1') }}">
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

</x-layout>
