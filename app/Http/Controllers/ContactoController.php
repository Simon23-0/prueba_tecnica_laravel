<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\Entidad;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function index()
    {
        return Contacto::with('entidad')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        'nombre'     => 'required|string|max:255',
        'email'      => 'required|email',
        'telefono'   => 'nullable|string|max:20',
        'entidad_id' => 'required|exists:entidades,id'

            // Evitar duplicados por nombre+email
        ]);

        // Validar duplicados manualmente
        $duplicado = Contacto::where('nombre', $request->nombre)
            ->where('email', $request->email)
            ->first();

        if ($duplicado) {
            return response()->json([
                'error' => 'Ya existe un contacto con ese nombre y ese email.'
            ], 422);
        }

        $contacto = Contacto::create($validated);

        return response()->json($contacto, 201);
    }

    public function show($id)
    {
        return Contacto::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $contacto = Contacto::findOrFail($id);

        $validated = $request->validate([
        'nombre'     => 'required|string|max:255',
        'email'      => 'required|email',
        'telefono'   => 'nullable|string|max:20',
        'entidad_id' => 'required|exists:entidades,id'
        ]);

        // Validar duplicado por nombre+email excepto el propio
        $duplicado = Contacto::where('nombre', $request->nombre)
            ->where('email', $request->email)
            ->where('id', '!=', $contacto->id)
            ->first();

        if ($duplicado) {
            return response()->json([
                'error' => 'Ya existe otro contacto con ese nombre y ese email.'
            ], 422);
        }

        $contacto->update($validated);

        return response()->json($contacto);
    }

    public function destroy($id)
    {
        $contacto = Contacto::findOrFail($id);
        $contacto->delete();

        return response()->json(['message' => 'Contacto eliminado']);
    }
}
