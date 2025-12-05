<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curso;

class CursoController extends Controller
{
    public function index()
    {
        $cursos = Curso::all();
        return view('cursos.index', compact('cursos'));
    }

    public function crear()
    {
        return view('cursos.create');
    }

    public function almacenar(Request $request)
    {
        $curso = new Curso();
        $curso->nombre = $request->nombre;
        $curso->descripcion = $request->descripcion;
        $curso->save();
        
        return redirect('/cursos');
    }

    public function editar($id)
    {
        $curso = Curso::find($id);
        return view('cursos.edit', compact('curso'));
    }

    public function actualizar(Request $request, $id)
    {
        $curso = Curso::find($id);
        $curso->nombre = $request->nombre;
        $curso->descripcion = $request->descripcion;
        $curso->save();
        
        return redirect('/cursos');
    }

    public function eliminar($id)
    {
        $curso = Curso::find($id);
        $curso->delete();
        
        return redirect('/cursos');
    }
}