
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Crear tabla de potreros
        Schema::create('potreros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finca_id')->constrained('fincas')->cascadeOnDelete();
            $table->string('nombre', 120);
            $table->unsignedInteger('capacidad');
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->timestamps();

            $table->unique(['finca_id', 'nombre']);
        });

        // Crear tabla de animales
        Schema::create('animales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finca_id')->constrained('fincas')->cascadeOnDelete();
            $table->foreignId('potrero_id')->constrained('potreros')->restrictOnDelete();
            $table->string('codigo', 80)->unique();
            $table->string('nombre', 120)->nullable();
            $table->string('especie', 80);
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->timestamps();
        });

        // Crear tabla de movimientos de animales
        Schema::create('movimientos_animales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('animal_id')->constrained('animales')->cascadeOnDelete();
            $table->foreignId('potrero_origen_id')->nullable()->constrained('potreros')->nullOnDelete();
            $table->foreignId('potrero_destino_id')->constrained('potreros')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->timestamp('fecha_movimiento');
            $table->text('observacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_animales');
        Schema::dropIfExists('animales');
        Schema::dropIfExists('potreros');
    }
};
