<x-layout :title="'Contabilidad'">

    <!-- ===================== -->
    <!-- CENTROS DE COSTO -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Centros de Costo</p>

    <a class="card-link-wrapper" href="{{ url('api/contabilidad/centros-costo') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Listar centros de costo</h1>
            <p class="card-url">http://127.0.0.1:8000/api/contabilidad/centros-costo</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- ===================== -->
    <!-- TIPOS DE TRANSACCIÓN -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Tipos de Transacción</p>

    <a class="card-link-wrapper" href="{{ url('api/contabilidad/tipos-transaccion') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Listar tipos de transacción contable</h1>
            <p class="card-url">http://127.0.0.1:8000/api/contabilidad/tipos-transaccion</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- ===================== -->
    <!-- CUENTAS CONTABLES -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Cuentas Contables</p>

    <a class="card-link-wrapper" href="{{ url('api/contabilidad/cuentas-contables') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Listar cuentas contables</h1>
            <p class="card-url">http://127.0.0.1:8000/api/contabilidad/cuentas-contables</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- ===================== -->
    <!-- TRANSACCIONES CONTABLES -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Transacciones Contables</p>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar transacción contable</h1>
            <p class="card-url">http://127.0.0.1:8000/api/contabilidad/regitrar</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="{{ url('api/contabilidad/colsutar') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Consultar transacciones contables</h1>
            <p class="card-url">http://127.0.0.1:8000/api/contabilidad/colsutar</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <!-- ===================== -->
    <!-- REPORTE PDF -->
    <!-- ===================== -->
    <p class="dashboard-title">Endpoints - Reporte PDF</p>

    <a class="card-link-wrapper" href="{{ url('api/contabilidad/reporte') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Descargar reporte contable en PDF</h1>
            <p class="card-url">http://127.0.0.1:8000/api/contabilidad/reporte</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

</x-layout>
