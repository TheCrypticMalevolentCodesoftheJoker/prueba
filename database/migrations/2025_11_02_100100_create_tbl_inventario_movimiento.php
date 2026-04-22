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
        Schema::create('tbl_inv_mov', function (Blueprint $table) {
            $table->id();
            $table->foreignId('almacen_origen_id')->nullable()->constrained('tbl_almacen')->onDelete('set null');
            $table->foreignId('almacen_destino_id')->nullable()->constrained('tbl_almacen')->onDelete('set null');
            $table->foreignId('proyecto_id')->nullable()->constrained('tbl_proyecto')->onDelete('set null');
            $table->string('tipo', 50);
            $table->string('referencia', 20)->nullable();
            $table->string('origen_movimiento', 100)->nullable();
            $table->dateTime('fecha_movimiento');
        });

        Schema::create('tbl_inv_mov_det', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inv_mov_id')->constrained('tbl_inv_mov')->onDelete('cascade');
            $table->foreignId('material_id')->constrained('tbl_material')->onDelete('cascade');
            $table->decimal('cantidad', 12, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_inv_mov_det');
        Schema::dropIfExists('tbl_inv_mov');
    }
};
