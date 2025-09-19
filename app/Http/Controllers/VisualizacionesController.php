<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisualizacionRequest;
use App\Models\Contenido;
use App\Models\Usuario;
use App\Models\Visualizacion;
use Illuminate\Http\Request;

class VisualizacionesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $visualizaciones = Visualizacion::with(['usuario', 'contenido'])->get();
        return view('Visualizaciones.index', compact('visualizaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $usuarios = Usuario::all();
        $contenidos =Contenido::all();
        return view('visualizaciones.create', compact('usuarios', 'contenidos'));}

    /**
     * Store a newly created resource in storage.
     */
    public function store(VisualizacionRequest $request)
    {
        Visualizacion::create($request->all());
        return redirect()->route('Visualizaciones.index')
            ->with('success', 'Visualización creada exitosamente.');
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
    public function edit($id)
{
    $visualizacion = Visualizacion::findOrFail($id);
    $usuarios = Usuario::all();
    $contenidos = Contenido::all();

    return view('Visualizaciones.edit', compact('visualizacion', 'usuarios', 'contenidos'));
}

public function update(Request $request, $id)
{
    Visualizacion::findOrFail($id)->update($request->all());

    return redirect()->route('Visualizaciones.index')->with('success', 'Visualización actualizada correctamente.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $visualizaciones = Visualizacion::find($id);
        $visualizaciones->delete();
        return redirect()->route('Visualizaciones.index')
            ->with('success', 'Visualización eliminada exitosamente.');
    }
}
