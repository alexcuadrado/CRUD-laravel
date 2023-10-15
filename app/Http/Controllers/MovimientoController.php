<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Movimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // TODO Reemplazar 'montagud@clinic.cat' por $userEmail
        $userEmail = auth()->user()->email;

        $result = DB::connection('sqlsrv_sage')->select( "SELECT CodigoProyecto FROM VIS_MC_Proyectos_ED WHERE CodigoEmpresa = '1' AND (
            (ED_TipoProyecto = 'Secundario' AND ED_Propietario_Mail1 = 'montagud@clinic.cat') OR
            (ED_TipoProyecto = 'Primario' AND ED_ProyectoSecundario IN (
              SELECT CodigoProyecto FROM VIS_MC_Proyectos_ED
              WHERE CodigoEmpresa = '1' AND ED_TipoProyecto = 'Secundario' AND ED_Propietario_Mail1 = 'montagud@clinic.cat'
            ))
          ) ORDER BY ED_TipoProyecto DESC");
        $hasPermission = false;
        foreach ($result as $proyecto) {
            if ($proyecto->CodigoProyecto == $id) {
                $hasPermission = true;
            }
        }
        
        if ($hasPermission) {
            return view('cuenta-resultados', ['valor' => $id]);
        }
        return redirect()->back()->with('error', 'No tienes permisos para acceder a este proyecto');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
