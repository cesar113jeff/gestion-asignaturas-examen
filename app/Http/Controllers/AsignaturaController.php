<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asignatura;

class AsignaturaController extends Controller
{
    public function index()
    {
        $asignaturas = Asignatura::all();
        return view('asignaturas.index', compact('asignaturas'));
    }

    public function crear()
    {
        return view('asignaturas.create');
    }

    public function almacenar(Request $request)
    {
        $asignatura = new Asignatura();
        $asignatura->nombre = $request->nombre;
        $asignatura->nivel = $request->nivel;
        $asignatura->save();
        
        return redirect('/asignaturas');
    }

    public function editar($id)
    {
        $asignatura = Asignatura::find($id);
        return view('asignaturas.edit', compact('asignatura'));
    }

    public function actualizar(Request $request, $id)
    {
        $asignatura = Asignatura::find($id);
        $asignatura->nombre = $request->nombre;
        $asignatura->nivel = $request->nivel;
        $asignatura->save();
        
        return redirect('/asignaturas');
    }

    public function eliminar($id)
    {
        $asignatura = Asignatura::find($id);
        $asignatura->delete();
        
        return redirect('/asignaturas');
    }

    public function listar()
    {
        return Asignatura::all();
    }
}