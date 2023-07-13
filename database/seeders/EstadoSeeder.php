<?php

namespace Database\Seeders;

use App\Models\Estado;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class EstadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Estado::truncate();

        $estados = [
            "Elaboració de pressupost",
            "Esperant acceptació client",
            "Projecte en actiu",
            "Projecte tancat",
            "Projecte Liquidat"
        ];

        foreach ($estados as $estado) {
            DB::table('estados')->insert([
                'estado' => $estado,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
