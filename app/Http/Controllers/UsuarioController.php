<?php

namespace App\Http\Controllers;

use App\Models\Sucursal;
use App\Models\TipoDocumento;
use App\Models\User;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuarios = Usuario::with(['user.permissions','tipoDocumento','sucursal'])->get();
        $tipoDocumentos = TipoDocumento::all();
        $sucursales = Sucursal::all();
        $roles = Role::all();
        $permisos = $this->obtenerPermisos();
        return view('admin.usuario.index', compact('tipoDocumentos','sucursales','roles','permisos','usuarios'));
    }

   

    /**
     * Store a newly created resource in storage.
     */
    


    public function store(Request $request)
    {
        $request->validate([
            'tipo_documento_id' => 'required|exists:tipo_documentos,id',
            'numero_documento' => 'required|string|max:20|unique:usuarios,numero_documento',
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:150',
            'fecha_nacimiento' => 'nullable|date',
            'correo_personal' => 'nullable|email|max:150',
            'celular' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'fecha_contratacion' => 'nullable|date',
            'fecha_vencimiento_contrato' => 'nullable|date|after_or_equal:fecha_contratacion',
            'sucursal_id' => 'required|exists:sucursals,id',
            'rol_id' => 'required|exists:roles,id',
            'usuario' => 'required|string|max:50|unique:usuarios,usuario',
            'estado' => 'required|in:activo,inactivo',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'permisos' => 'nullable|array',
            'permisos.*' => 'required|integer|distinct|exists:permissions,id',
        ]);

        DB::transaction(function () use ($request) {

            $user = new User();
            $user->name = $request->nombre . ' ' . $request->apellidos;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->save();

            $usuario = new Usuario();
            $usuario->user_id = $user->id;
            $usuario->tipo_documento_id = $request->tipo_documento_id;
            $usuario->numero_documento = $request->numero_documento;
            $usuario->nombre = $request->nombre;
            $usuario->apellidos = $request->apellidos;
            $usuario->fecha_nacimiento = $request->fecha_nacimiento;
            $usuario->correo_personal = $request->correo_personal;
            $usuario->celular = $request->celular;
            $usuario->direccion = $request->direccion;
            $usuario->fecha_contratacion = $request->fecha_contratacion;
            $usuario->fecha_vencimiento_contrato = $request->fecha_vencimiento_contrato;
            $usuario->sucursal_id = $request->sucursal_id;
            $usuario->rol_id = $request->rol_id;
            $usuario->usuario = $request->usuario;
            $usuario->estado = $request->estado;

            if ($request->hasFile('foto')) {
                $usuario->foto = $request->file('foto')->store('usuarios', 'public');
            }
            $usuario->save();
            $rol = Role::findOrFail($request->rol_id);
            $user->syncRoles([$rol]);
            $permisos = Permission::whereIn('id', $request->input('permisos', []))->get();
            $user->syncPermissions($permisos);
        });

        return redirect()->route('admin.usuario')
            ->with('success', 'Usuario registrado correctamente.');
    }


  
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $usuario = Usuario::findOrFail($id);
        $request->validate([
            'tipo_documento_id' => 'required|exists:tipo_documentos,id',
            'numero_documento' => ['required','string','max:20',Rule::unique('usuarios', 'numero_documento')->ignore($id),],
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:150',
            'fecha_nacimiento' => 'nullable|date',
            'correo_personal' => 'nullable|email|max:150',
            'celular' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'fecha_contratacion' => 'nullable|date',
            'fecha_vencimiento_contrato' => 'nullable|date|after_or_equal:fecha_contratacion',
            'sucursal_id' => 'required|exists:sucursals,id',
            'rol_id' => 'required|exists:roles,id',
            'usuario' => ['required','string','max:50',Rule::unique('usuarios', 'usuario')->ignore($id),],
            'estado' => 'required|in:activo,inactivo',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'email' => ['required','email','max:255',Rule::unique('users', 'email')->ignore($usuario->user_id),],
            'password' => 'nullable|string|min:8|confirmed',
            'permisos' => 'nullable|array',
            'permisos.*' => 'required|integer|distinct|exists:permissions,id',
        ]);
        DB::transaction(function () use ($request, $usuario) {
            $user = User::findOrFail($usuario->user_id);
            $user->name = $request->nombre . ' ' . $request->apellidos;
            $user->email = $request->email;
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->save();
            $usuario->tipo_documento_id = $request->tipo_documento_id;
            $usuario->numero_documento = $request->numero_documento;
            $usuario->nombre = $request->nombre;
            $usuario->apellidos = $request->apellidos;
            $usuario->fecha_nacimiento = $request->fecha_nacimiento;
            $usuario->correo_personal = $request->correo_personal;
            $usuario->celular = $request->celular;
            $usuario->direccion = $request->direccion;
            $usuario->fecha_contratacion = $request->fecha_contratacion;
            $usuario->fecha_vencimiento_contrato = $request->fecha_vencimiento_contrato;
            $usuario->sucursal_id = $request->sucursal_id;
            $usuario->rol_id = $request->rol_id;
            $usuario->usuario = $request->usuario;
            $usuario->estado = $request->estado;
            if ($request->hasFile('foto')) {
                if ($usuario->foto && Storage::disk('public')->exists($usuario->foto)) {
                    Storage::disk('public')->delete($usuario->foto);
                }
                $usuario->foto = $request->file('foto')->store('usuarios', 'public');
            }
            $usuario->save();
            $rol = Role::findOrFail($request->rol_id);
            $user->syncRoles([$rol]);
            $permisos = Permission::whereIn('id',$request->input('permisos', []))->get();
            $user->syncPermissions($permisos);
        });
        return redirect()->route('admin.usuario')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $usuario = Usuario::findOrFail($id);
        if ($usuario->foto && Storage::disk('public')->exists($usuario->foto)) {
            Storage::disk('public')->delete($usuario->foto);
        }
        $usuario->delete();
        return redirect()
            ->route('admin.usuario')
            ->with('success', 'Usuario eliminado correctamente.');
    }

    private function obtenerPermisos()
    {
        return Permission::all()->groupBy(function ($permiso) {
            if (str_starts_with($permiso->name, 'admin.dashboard.')) {
                return 'Dashboard';
            }

            return 'Otros';
        });
    }
}
