<?php

use App\Models\User;
use App\Models\Estado;
use App\Models\Departamento;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();
            $table->date('inicio_proyecto')->nullable();
            $table->date('fin_proyecto')->nullable();
            $table->string('codigo_sage')->nullable();
            $table->foreignIdFor(Departamento::class)->nullable();
            $table->foreignIdFor(Estado::class)->nullable();
            $table->foreignIdFor(User::class)->default(auth()->id());
            $table->string('gestor_proyecto')->nullable();
            $table->string('nombre_cliente')->nullable();
            $table->string('nif_cliente')->nullable();
            $table->string('nombre_proyecto_cliente')->nullable();
            $table->string('dni_titular')->nullable();
            $table->string('nombre_titular')->nullable();
            $table->string('instituto_titular')->nullable();
            $table->string('servicio_titular')->nullable();
            $table->string('descripcion_proyecto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
