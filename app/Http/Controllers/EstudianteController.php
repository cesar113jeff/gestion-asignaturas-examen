<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index()
    {
        return 'Listado de estudiantes';
    }

    public function crear()
    {
        $e = new \App\Models\Estudiante();
        $e->nombre = 'Juan';
        $e->edad = 20;
        $e->save();
        return 'Estudiante creado';
    }

    public function listar()
    {
        return \App\Models\Estudiante::all();
    }

    public function vista()
    {
        $estudiantes = \App\Models\Estudiante::all();
        return view('estudiantes', compact('estudiantes'));
    }
}

