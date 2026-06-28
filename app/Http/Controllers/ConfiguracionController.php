<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Configuracion;
use Illuminate\Support\Facades\Storage;
use App\Models\Bitacora;

class ConfiguracionController extends Controller
{
    public function index()
    {
        // Obtener la configuración (siempre es el ID 1)
        $config = Configuracion::first();
        return view('configuracion.index', compact('config'));
    }

    public function update(Request $request)
    {
        // 🟢 VALIDACIÓN ROBUSTA (Incluye Tasa y Logo 10MB)
        $request->validate([
            'nombre_empresa' => 'required|string|max:255',
            'rif_nit'        => 'nullable|string|max:50',
            'telefono'       => 'nullable|string|max:50',
            'email'          => 'nullable|email|max:100',
            'direccion'      => 'nullable|string|max:500',
            // 10240 KB = 10 MB
            'logo'           => 'nullable|image|mimes:jpeg,png,jpg|max:10240', 
            // Validación de Tasa
            'tasa_cambio'    => 'required|numeric|min:0.01',
        ], [
            'logo.max' => 'El logo es muy pesado. El límite es de 10MB.',
            'logo.image' => 'El archivo debe ser una imagen (JPG o PNG).',
            'tasa_cambio.min' => 'La tasa de cambio no puede ser negativa ni cero.'
        ]);

        $config = Configuracion::first();
        $data = $request->except(['logo']);

        // 🖼️ Manejo de Subida de Logo
        if ($request->hasFile('logo')) {
            if ($config->logo && Storage::disk('public')->exists($config->logo)) {
                Storage::disk('public')->delete($config->logo);
            }
            $path = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $path;
        }

        $config->update($data);

        // Registrar en auditoría
        if (class_exists(Bitacora::class)) {
            Bitacora::registrar('Configuración', 'Actualización de datos y Tasa de Cambio');
        }

        return redirect()->route('configuracion.index')
                         ->with('success', '¡Datos actualizados correctamente!');
    }
}