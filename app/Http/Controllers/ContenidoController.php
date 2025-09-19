<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContenidoRequest;
use App\Models\Clasificacion;
use App\Models\Contenido;
use Illuminate\Http\Request;

class ContenidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contenidos = Contenido::with('clasificacion')->get();
        return view('Contenido.index', compact('contenidos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    
    public function create()
    {
        $clasificaciones = Clasificacion::all();
        return view('Contenido.create', compact('clasificaciones'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(ContenidoRequest $request)
{
    Contenido::create($request->all());

    return redirect()->route('Contenido.index')
        ->with('success', 'Contenido creado exitosamente.');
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
        $contenido = Contenido::findorfail($id);
        $clasificaciones = Clasificacion::all();
        return view('Contenido.edit', compact('contenido', 'clasificaciones'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    { 
        $contenidos = Contenido::findorfail($id); 
        $contenidos ->update($request->all()); 
        return redirect()->route('Contenido.index') 
            ->with('success', 'El contenido se ha actualizado exitosamente.'); }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $contenido = Contenido::findorfail($id);
        $contenido->delete();
        return redirect()->route('Contenido.index')
            ->with('success', 'Contenido eliminado exitosamente.');
    }
}
