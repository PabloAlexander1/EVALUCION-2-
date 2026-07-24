<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    /**
     * Muestra el listado de servicios registrados, con su propietario.
     */
    public function index()
    {
        $servicios = Servicio::with('user')->latest()->get();

        return view('servicios.index', compact('servicios'));
    }

    /**
     * Muestra el formulario para registrar un nuevo servicio.
     */
    public function create()
    {
        return view('servicios.create');
    }

    /**
     * Valida y registra un nuevo servicio, asociado al usuario autenticado.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string'],
            'precio' => ['required', 'numeric', 'min:0'],
            'duracion_estimada' => ['required', 'integer', 'min:1'],
            'estado' => ['required', 'string', 'max:30'],
        ], [
            'nombre.required' => 'El nombre del servicio es obligatorio.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número válido.',
            'duracion_estimada.required' => 'La duración estimada es obligatoria.',
            'duracion_estimada.integer' => 'La duración estimada debe ser un número entero (minutos).',
            'estado.required' => 'El estado es obligatorio.',
        ]);

        // El usuario propietario se asigna desde la sesión autenticada,
        // nunca desde el formulario.
        $datos['user_id'] = auth()->id();

        Servicio::create($datos);

        return redirect()
            ->route('servicios.index')
            ->with('success', 'Servicio registrado correctamente.');
    }
}
