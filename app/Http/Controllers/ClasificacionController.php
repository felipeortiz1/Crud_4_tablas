<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClasificacionRequest;
use App\Models\Clasificacion;
use Illuminate\Http\Request;

class ClasificacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clasificaciones = Clasificacion::all();
        return view('Clasificacion.index', compact('clasificaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Clasificacion.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClasificacionRequest $request)
    {
        Clasificacion::create($request->all());
        return redirect()->route('Clasificacion.index')
            ->with('success', 'Clasificación creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $clasificacion = Clasificacion::findOrFail($id);
        return view('Clasificacion.edit', compact('clasificacion'));  
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $clasificaciones = Clasificacion::find($id);
        $clasificaciones->update($request->all());
        return redirect()->route('Clasificacion.index')
            ->with('success', 'Clasificación actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $clasificaciones = Clasificacion::find($id);
        $clasificaciones->delete();
        return redirect()->route('Clasificacion.index')
            ->with('success', 'Clasificación eliminada exitosamente.');
    }
}
