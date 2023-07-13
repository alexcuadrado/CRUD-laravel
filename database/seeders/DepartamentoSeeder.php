<?php

namespace Database\Seeders;

use App\Models\Departamento;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DepartamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Departamento::truncate();

        $departamentos = [
            "CRO",
            "CoreLab",
            "Recerca",
            "AulaClínic",
            "Eixampleclinic",
            "Netflix Academy",
            "Donacions",
            "Mecenatge",
            "Patrocini",
            "Convocatòries i Projectes",
            "Consultoria",
            "Emprenodoria",
            "Projectes socials",
            "Estructura"
        ];

        foreach ($departamentos as $departamento) {
            DB::table('departamentos')->insert([
                'departamento' => $departamento
            ]);
        }
    }
}
