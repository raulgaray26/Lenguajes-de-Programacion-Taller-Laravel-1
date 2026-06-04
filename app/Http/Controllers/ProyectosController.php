<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyectos;

class ProyectosController extends Controller
{
    // Muestra la tabla con todos los proyectos
    public function index()
    {
        $proyectos = Proyectos::all();
        return view('projects.index', ['proyectos' => $proyectos]);
    }

    // Muestra el formulario para crear un proyecto nuevo
    public function create()
    {
        return view('projects.new');
    }

    // Guarda el proyecto nuevo en la base de datos
    public function store(Request $request)
{
    Proyectos::create([
        'nombre'      => $request->nombre,
        'descripcion' => $request->descripcion,
    ]);

    return redirect('/proyectos/create')->with('exito', 'Proyecto guardado correctamente.');
}

    public function show(string $id) {}
    public function edit(string $id)
{
    $proyecto = Proyectos::find($id);
    return view('projects.update', compact('proyecto'));
}

    public function update(Request $request, string $id)
{
    $proyecto = Proyectos::find($id);
    $proyecto->nombre      = $request->nombre;
    $proyecto->descripcion = $request->descripcion;
    $proyecto->save();

    return redirect('/proyectos')->with('exito', 'Proyecto actualizado correctamente.');
} 
 
   public function destroy(string $id) 
 {
        $proyecto = Proyectos::find($id);   
        $proyecto->delete();
        return redirect('/proyectos')->with('exito', 'Proyecto eliminado satisfactoriamente.');
}
}