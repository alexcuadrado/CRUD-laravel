<?php

namespace App\Models;

use App\Models\User;
use App\Models\Estado;
use App\Models\Departamento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Proyecto extends Model
{
    use HasFactory;

    protected $fillable = [
        "inicio_proyecto",
        "fin_proyecto",
        "codigo_sage",
        "departamento_id",
        "estado_id",
        "user_id",
        "gestor_proyecto",
        "nombre_cliente",
        "nif_cliente",
        "nombre_proyecto_cliente",
        "dni_titular",
        "nombre_titular",
        "instituto_titular",
        "servicio_titular",
        "descripcion_proyecto",
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function departamento() {
        return $this->belongsTo(Departamento::class);
    }

    public function estado() {
        return $this->belongsTo(Estado::class);
    }
}
