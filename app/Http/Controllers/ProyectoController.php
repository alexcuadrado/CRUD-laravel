<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Estado;
use App\Models\Proyecto;
use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $proyectos = Proyecto::all();
        $proyectos = Proyecto::with(['departamento', 'estado'])->get();

        // $proyectos[0]['inicio_proyecto'] = date('d-m-Y', strtotime($proyectos[0]['inicio_proyecto']));
        
        return view('lista-proyectos', compact('proyectos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departamentos = Departamento::all('id','departamento', 'iniciales');
        $estados = Estado::all('id','estado');

        $data = ['estados' => $estados, 'departamentos'=> $departamentos];

        return view('crear-proyecto', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $numDepartamentos = Departamento::count();
        $numEstados = Estado::count();

        $validated = $request->validate([
            'inicio_proyecto' => 'date|nullable',
            'fin_proyecto' => 'date|nullable',
            'codigo_sage' => 'max:255|nullable',
            'departamento_id' =>'required|integer|between:0,' . $numDepartamentos,
            'estado_id' => 'required|integer|between:1,' . $numEstados,
            'gestor_proyecto' => 'max:255|nullable',
            'nombre_cliente' => 'max:255|nullable',
            'nif_cliente' => 'max:255|nullable',
            'nombre_proyecto_cliente' => 'max:255|nullable',
            'dni_titular' => 'max:255|nullable',
            'nombre_titular' => 'max:255|nullable',
            'instituto_titular' => 'max:255|nullable',
            'servicio_titular' => 'max:255|nullable',
            'descripcion_proyecto' => 'max:255|nullable'
        ]);

        if ($validated['departamento_id'] == 0) {
            $validated['departamento_id'] = null;
        }
        

        auth()->user()->proyecto()->create($validated);

        return redirect('proyectos');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proyecto $proyecto)
    {
        $departamentos = Departamento::all('id','departamento', 'iniciales');
        $estados = Estado::all('id','estado');

        $proyecto = Proyecto::with('user')->where('id', $proyecto->id)->firstorfail();

        $data = ['estados' => $estados, 'departamentos'=> $departamentos, 'proyecto' => $proyecto];
        // return view('editar-proyecto', [compact('estados'), compact('departamentos'), compact('proyecto')]);
        return view('editar-proyecto', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proyecto $proyecto)
    {
        $numDepartamentos = Departamento::count();
        $numEstados = Estado::count();

        $validated = $request->validate([
            'inicio_proyecto' => 'date|nullable',
            'fin_proyecto' => 'date|nullable',
            'codigo_sage' => 'max:255|nullable',
            'departamento_id' =>'required|integer|between:0,' . $numDepartamentos,
            'estado_id' => 'required|integer|between:1,' . $numEstados,
            'gestor_proyecto' => 'max:255|nullable',
            'nombre_cliente' => 'max:255|nullable',
            'nif_cliente' => 'max:255|nullable',
            'nombre_proyecto_cliente' => 'max:255|nullable',
            'dni_titular' => 'max:255|nullable',
            'nombre_titular' => 'max:255|nullable',
            'instituto_titular' => 'max:255|nullable',
            'servicio_titular' => 'max:255|nullable',
            'descripcion_proyecto' => 'max:255|nullable'
        ]);

        if ($validated['departamento_id'] == 0) {
            $validated['departamento_id'] = null;
        }

        $proyecto->update($validated);

        return redirect('proyectos');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proyecto $proyecto)
    {
        $proyecto->delete();

        return back();
    }
}
