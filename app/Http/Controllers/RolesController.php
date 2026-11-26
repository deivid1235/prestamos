<?php

namespace App\Http\Controllers;

use App\Models\Roles;
use Illuminate\Http\Request;

class RolesController extends Controller
{
   
    public function index()
    {
        $roles = Roles::all();
        return view('admin.configuracion.roles.index', compact('roles'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:roles,name',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ]);

        $role = new Roles();
        $role->name = $request->nombre;
        $role->guard_name = 'web';
        $role->descripcion = $request->descripcion;
        $role->estado = $request->estado;
        $role->save();

        return redirect()->route('configuracion.roles')
            ->with('success', 'Rol creado correctamente.');
    }
   
    public function update(Request $request, Roles $role)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:roles,name,' . $role->id,
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ]);

        $role->name = $request->nombre;
        $role->descripcion = $request->descripcion;
        $role->estado = $request->estado;
        $role->save();

        return redirect()->route('configuracion.roles')
            ->with('success', 'Rol actualizado correctamente.');
    }

    
    public function destroy(Roles $role)
    {
        $role->delete();
        return redirect()->route('configuracion.roles')
            ->with('success', 'Rol eliminado correctamente.');
    }
}
