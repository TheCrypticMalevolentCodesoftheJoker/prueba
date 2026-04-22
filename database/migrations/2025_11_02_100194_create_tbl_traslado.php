<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_traslado', function (Blueprint $table) {
            $table->id();
            $table->foreignId('soli_mat_pend_id')->constrained('tbl_soli_mat_pend')->onDelete('cascade');
            $table->foreignId('chofer_id')->constrained('tbl_empleado')->onDelete('cascade');
            $table->foreignId('almacen_origen_id')->constrained('tbl_almacen')->onDelete('cascade');
            $table->foreignId('almacen_destino_id')->constrained('tbl_almacen')->onDelete('cascade');
            $table->dateTime('fecha_salida');
            $table->dateTime('fecha_llegada')->nullable();
            $table->string('estado', 50);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_traslado');
    }
};
