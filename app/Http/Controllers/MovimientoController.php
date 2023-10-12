<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Movimiento;
use Illuminate\Http\Request;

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
    public function show(Proyecto $proyecto)
    {
        $codigo_sage = $proyecto->codigo_sage;
        return view('cuenta-resultados', compact('codigo_sage'));
        // $data = $movimiento::where('CodigoEmpresa', '1')
        //     ->orderBy('AnaCodigoCuenta', 'desc')
        //     ->orderBy('FechaAsiento', 'desc')
        //     ->get();

        // return view('cuenta-resultados', compact('data'));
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
