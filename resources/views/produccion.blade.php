<x-layout :title="'Producción'">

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

    <a class="card-link-wrapper" href="{{ url('api/produccion/proyecto-material/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de material de proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-material/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="{{ url('api/produccion/proyecto-material/proyecto/1') }}">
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

    <a class="card-link-wrapper" href="{{ url('api/produccion/solicitud-material') }}">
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

    <a class="card-link-wrapper" href="{{ url('api/produccion/solicitud-material/1') }}">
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

    <a class="card-link-wrapper" href="{{ url('api/produccion/proyecto-avance') }}">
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

    <a class="card-link-wrapper" href="{{ url('api/produccion/proyecto-avance/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de avance de proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-avance/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="{{ url('api/produccion/proyecto-avance/1/proyecto') }}">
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

    <a class="card-link-wrapper" href="{{ url('api/produccion/proyecto-incidencia') }}">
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

    <a class="card-link-wrapper" href="{{ url('api/produccion/proyecto-incidencia/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de incidencia de proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-incidencia/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="{{ url('api/produccion/proyecto-incidencia/1/proyecto') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Incidencias por proyecto</h1>
            <p class="card-url">http://127.0.0.1:8000/api/produccion/proyecto-incidencia/{id}/proyecto</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

</x-layout>
