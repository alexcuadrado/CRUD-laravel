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
            ["CRO", "CRO"],
            ["CoreLab", "CLB"],
            ["Recerca", "REC"],
            ["AulaClínic", "ALC"],
            ["Eixampleclinic", "EXC"],
            ["Netflix Academy", "NFA"],
            ["Donacions", "DON"],
            ["Mecenatge", "MEC"],
            ["Patrocini", "PAT"],
            ["Convocatòries i Projectes", "CIP"],
            ["Consultoria", "CON"],
            ["Emprenodoria", "EMP"],
            ["Projectes socials", "PJS"],
            ["Estructura", "EST"]
        ];

        foreach ($departamentos as $departamento) {
            DB::table('departamentos')->insert([
                'departamento' => $departamento[0],
                'iniciales' => $departamento[1],
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
