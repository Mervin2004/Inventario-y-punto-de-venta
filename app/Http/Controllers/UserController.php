<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // 1. LÓGICA DE USUARIOS
        $busqueda = $request->input('buscar');
        $masterEmail = env('MASTER_USER_EMAIL');

        $query = User::query();

        if ($busqueda) {
            $query->where('name', 'LIKE', "%{$busqueda}%")
                  ->orWhere('email', 'LIKE', "%{$busqueda}%");
        }

        $users = $query->orderBy('id', 'asc')->paginate(10);

        // 2. LÓGICA DE BACKUPS (VERSIÓN NATIVA / INFALIBLE)
        // Usamos storage_path() que nos da la ruta física real: C:\xampp\htdocs\...\storage\app\backups
        // Esto evita cualquier confusión con los discos virtuales de Laravel.
        $rutaBackups = storage_path('app/backups');

        // Si no existe la carpeta, la creamos para evitar errores
        if (!file_exists($rutaBackups)) {
            mkdir($rutaBackups, 0777, true);
        }

        // Buscamos todos los archivos que terminen en .sql
        // glob() busca archivos físicos en el disco
        $archivosReales = glob($rutaBackups . '/*.sql');

        // Los ordenamos por fecha de modificación (el más nuevo primero)
        usort($archivosReales, function($a, $b) {
            return filemtime($b) - filemtime($a);
        });

        $backups = [];
        foreach ($archivosReales as $archivo) {
            $backups[] = [
                'nombre' => basename($archivo), // Solo el nombre: backup-2025...sql
                'path'   => $archivo,           // Ruta completa física
                'size'   => round(filesize($archivo) / 1024, 2) . ' KB', // Tamaño real
                'fecha'  => date('d/m/Y H:i:s', filemtime($archivo))     // Fecha real
            ];
        }

        // 3. RETORNAMOS LA VISTA
        return view('usuarios.index', compact('users', 'masterEmail', 'backups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,user',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        Bitacora::registrar('Crear Usuario', "Nuevo usuario creado: {$user->name} ({$user->email}) - Rol: {$user->role}");

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado exitosamente.');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $currentUser = Auth::user();
        $masterEmail = env('MASTER_USER_EMAIL');

        if ($user->email === $masterEmail && $request->role !== 'admin') {
            return back()->with('error', '⛔ No puedes quitarle el rol de admin al Usuario Maestro.');
        }

        if ($user->id === $currentUser->id && $user->role !== $request->role) {
            return back()->with('error', '⛔ Por seguridad, no puedes cambiar tu propio rol.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'role' => 'required|in:admin,user',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        Bitacora::registrar('Editar Usuario', "Usuario actualizado: {$user->email} | Nuevo Rol: {$user->role}");

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $currentUser = Auth::user();
        $masterEmail = env('MASTER_USER_EMAIL');

        if ($user->email === $masterEmail) {
            return back()->with('error', '⛔ ¡ACCIÓN PROHIBIDA! El Usuario Maestro no se puede eliminar.');
        }

        if ($user->id === $currentUser->id) {
            return back()->with('error', '⛔ No puedes eliminar tu propia cuenta mientras estás logueado.');
        }

        $datosUsuario = "{$user->name} ({$user->email})";
        $user->delete();

        Bitacora::registrar('Eliminar Usuario', "Se eliminó el usuario: $datosUsuario");

        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }
}