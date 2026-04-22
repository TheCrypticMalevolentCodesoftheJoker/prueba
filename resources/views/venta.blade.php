<x-layout :title="'Venta'">

    <p class="dashboard-title">Endpoints - Contrato</p>

    <a class="card-link-wrapper" href="{{ url('api/venta/contrato') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Lista todos los contratos</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/contrato</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Crear contrato</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/contrato</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="{{ url('api/venta/contrato/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de un contrato</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/contrato/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <p class="dashboard-title">Endpoints - Pago de Contrato</p>

    <a class="card-link-wrapper" href="{{ url('api/venta/contrato-pago') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Lista pagos de contratos</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/contrato-pago</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="#">
        <section class="card-info">
            <h1 class="card-title">POST - Registrar pago de contrato</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/contrato-pago</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="{{ url('api/venta/contrato-pago/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de un pago de contrato</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/contrato-pago/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>



    <p class="dashboard-title">Endpoints - Factura</p>

    <a class="card-link-wrapper" href="{{ url('api/venta/factura') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Lista todas las facturas</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/factura</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

    <a class="card-link-wrapper" href="{{ url('api/venta/factura/1') }}">
        <section class="card-info">
            <h1 class="card-title">GET - Detalle de factura</h1>
            <p class="card-url">http://127.0.0.1:8000/api/venta/factura/{id}</p>
        </section>
        <section class="card-action">
            <div class="dot"></div><div class="dot"></div><div class="dot"></div>
        </section>
    </a>

</x-layout>
