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
            $table->date('inicio_proyecto');
            $table->date('fin_proyecto');
            $table->string('codigo_sage');
            $table->foreignIdFor(Departamento::class);
            $table->foreignIdFor(Estado::class);
            $table->foreignIdFor(User::class)->default(auth()->id());
            $table->string('gestor_proyecto');
            $table->string('nombre_cliente');
            $table->string('nif_cliente');
            $table->string('nombre_proyecto_cliente');
            $table->string('dni_titular');
            $table->string('nombre_titular');
            $table->string('instituto_titular');
            $table->string('servicio_titular');
            $table->string('descripcion_proyecto');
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
