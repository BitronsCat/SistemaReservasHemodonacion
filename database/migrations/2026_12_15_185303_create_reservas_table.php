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
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            
            // Relación con users
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Fecha y hora de la reserva
            $table->date('fecha');
            $table->time('hora');

            // Tipo de reserva
            $table->enum('type', [
                'Sangre',
                'Plasma',
                'PruebasMedula'
            ]);
            // Estado de la reserva
            $table->enum('status', [
                'Pendiente',
                'Confirmada',
                'Cancelada',
                'Completada'
            ])->default('Pendiente');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
