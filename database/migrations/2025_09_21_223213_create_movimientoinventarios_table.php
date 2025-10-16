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
//        Schema::create('movimientoinventarios', function (Blueprint $table) {
//            $table->id();
//            $table->timestamps();
//        });
        Schema::create('movimientoinventarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained()->onDelete('cascade');
            $table->integer('cantidad_cambio');
            $table->dateTime('fecha_movimiento');
            $table->foreignId('tipomovimiento_id')->constrained()->onDelete('cascade');
            $table->foreignId('venta_id')->nullable()->constrained()->onDelete('cascade');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientoinventarios');
    }
};
