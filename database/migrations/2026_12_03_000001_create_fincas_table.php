<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('fincas',function(Blueprint $table){$table->id();$table->string('nombre',150);$table->string('municipio',120);$table->string('departamento',120);$table->string('direccion')->nullable();$table->enum('estado',['activa','inactiva'])->default('activa');$table->timestamps();});
  Schema::create('finca_usuario',function(Blueprint $table){$table->id();$table->foreignId('finca_id')->constrained()->cascadeOnDelete();$table->foreignId('user_id')->constrained()->cascadeOnDelete();$table->timestamps();$table->unique(['finca_id','user_id']);});
 }
 public function down(): void {Schema::dropIfExists('finca_usuario');Schema::dropIfExists('fincas');}
};
