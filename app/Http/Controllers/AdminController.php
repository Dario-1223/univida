<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Administrador;

class AdminController extends Controller
{
    // =====================
    // LOGIN Y SESIÓN
    // =====================

    public function showLoginForm()
    {
        return view('login-admin');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $administrador = Administrador::where('correo', $request->email)->first();

        if ($administrador && Hash::check($request->password, $administrador->contrasena)) {
            Session::put('admin_id', $administrador->id_admin);
            Session::put('admin_nombre', $administrador->nombre);

            return redirect()->route('administrador.dashboard');
        }

        return back()->withErrors(['email' => 'Credenciales incorrectas'])->withInput();
    }

    public function logout()
    {
        Session::forget(['admin_id', 'admin_nombre']);
        return redirect()->route('login.admin');
    }

    public function dashboard()
    {
        if (!session('admin_id')) {
            return redirect()->route('login.admin');
        }

        $admins = Administrador::all();
        return view('administrador.dashboard', compact('admins'));
    }

    // =====================
    // CRUD DE ADMINISTRADORES
    // =====================

    // Mostrar lista
    public function index()
    {
        $administradores = Administrador::all();
        return view('administrador.index', compact('administradores'));
    }

    // Formulario de creación
    public function create()
    {
        return view('administrador.create');
    }

    // Guardar nuevo administrador
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|unique:administrador,correo',
            'contrasena' => 'required|min:6',
        ]);

        $admin = new Administrador();
        $admin->nombre = $request->nombre;
        $admin->correo = $request->correo;
        $admin->contrasena = Hash::make($request->contrasena);
        $admin->save();

        return redirect()->route('administrador.index')->with('success', '✅ Administrador agregado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $administrador = Administrador::findOrFail($id);
        return view('administrador.edit', compact('administrador'));
    }

    // Actualizar datos
    public function update(Request $request, $id)
    {
        $administrador = Administrador::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|unique:administrador,correo,' . $id . ',id_admin',
        ]);

        $administrador->nombre = $request->nombre;
        $administrador->correo = $request->correo;

        if ($request->filled('contrasena')) {
            $administrador->contrasena = Hash::make($request->contrasena);
        }

        $administrador->save();

        return redirect()->route('administrador.index')->with('success', '✅ Administrador actualizado exitosamente.');
    }

    // Eliminar administrador
    public function destroy($id)
    {
        $administrador = Administrador::findOrFail($id);
        $administrador->delete();

        return redirect()->route('administrador.index')->with('success', '🗑️ Administrador eliminado correctamente.');
    }
}
