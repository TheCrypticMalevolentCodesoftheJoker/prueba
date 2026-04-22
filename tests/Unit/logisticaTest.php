<?php

namespace Tests\Feature;

use Tests\TestCase;

class logisticaTest extends TestCase
{
    public function test_registrarTraslado()
    {
        $data = [
            'soli_mat_pend_id'   => 1,
            'chofer_id'          => 17,
            'almacen_origen_id'  => 1,
            'almacen_destino_id' => 2,
        ];

        $response = $this->postJson('/api/logistica/traslado', $data);
        echo $response->getContent();
    }
    public function test_confirmarLlegada()
    {
        $response = $this->patchJson("/api/logistica/traslado/1/llegada");
         echo $response->getContent();
    }
    public function test_confirmarEntrega()
    {
        $response = $this->patchJson("/api/logistica/despacho/1/entrega");
         echo $response->getContent();
    }
}
// php artisan test --filter=logisticaTest::test_registrarTraslado
