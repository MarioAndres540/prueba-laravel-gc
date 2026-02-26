<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): \Illuminate\Http\JsonResponse
    {
        $contactos = Contacto::with('entidad')->get();
        return response()->json($contactos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'entidad_id' => 'required|exists:entidades,id',
            'nombre' => 'required|string|max:255|unique:contactos,nombre',
            'email' => 'required|email|max:255|unique:contactos,email',
            'identificacion' => 'required|string|max:50|unique:contactos,identificacion',
            'telefono' => 'nullable|string|max:50',
            'direccion' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:100',
            'fecha_nacimiento' => 'nullable|date',
            'creado_por' => 'nullable|string|max:255',
        ]);

        $contacto = Contacto::create($validated);

        return response()->json([
            'message' => 'Contacto creado exitosamente',
            'data' => $contacto
        ], 211);
    }

    /**
     * Display the specified resource.
     */
    public function show(Contacto $contacto): \Illuminate\Http\JsonResponse
    {
        return response()->json($contacto->load('entidad'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contacto $contacto): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'entidad_id' => 'required|exists:entidades,id',
            'nombre' => 'required|string|max:255|unique:contactos,nombre,' . $contacto->id,
            'email' => 'required|email|max:255|unique:contactos,email,' . $contacto->id,
            'identificacion' => 'required|string|max:50|unique:contactos,identificacion,' . $contacto->id,
            'telefono' => 'nullable|string|max:50',
            'direccion' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:100',
            'fecha_nacimiento' => 'nullable|date',
            'creado_por' => 'nullable|string|max:255',
        ]);

        $contacto->update($validated);

        return response()->json([
            'message' => 'Contacto actualizado exitosamente',
            'data' => $contacto
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contacto $contacto): \Illuminate\Http\JsonResponse
    {
        $contacto->delete();

        return response()->json([
            'message' => 'Contacto eliminado exitosamente'
        ]);
    }
}
