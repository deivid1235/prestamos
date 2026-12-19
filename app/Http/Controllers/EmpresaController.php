<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EmpresaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $empresa = DB::table('empresas')->first();
        return view('admin.configuracion.empresa.index', compact('empresa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'ruc' => 'required|string|size:11|regex:/^[0-9]{11}$/|unique:empresas,ruc',
            'razon_social' => 'required|string|max:255',
            'nombre_comercial' => 'nullable|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'departamento' => 'nullable|string|max:100',
            'provincia' => 'nullable|string|max:100',
            'distrito' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'celular' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:150',
            'sitio_web' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'rubrica' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'titulo_web' => 'nullable|string|max:255',
            'banco' => 'nullable|string|max:100',
            'cuenta_bancaria' => 'nullable|string|max:50',
            'cuenta_interbancaria' => 'nullable|string|max:30',
            'cuenta_detraccion' => 'nullable|string|max:30',
            'yape_numero' => 'nullable|string|max:20',
            'yape_titular' => 'nullable|string|max:150',
            'yape_qr' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'estado' => 'required|in:activo,inactivo',
        ]);

        try {
            DB::beginTransaction();
            foreach (['logo', 'rubrica', 'yape_qr'] as $campo) {
                if ($request->hasFile($campo)) {
                    $data[$campo] = $request->file($campo)
                        ->store('empresas', 'public');
                }
            }
            DB::table('empresas')->insert([...$data,'created_at' => now(),'updated_at' => now(),]);
            DB::commit();
            return redirect()
                ->route('configuracion.empresa')
                ->with('success', 'Empresa registrada correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            foreach (['logo', 'rubrica', 'yape_qr'] as $campo) {
                if (isset($data[$campo])) {
                    Storage::disk('public')->delete($data[$campo]);
                }
            }
            return back()
                ->withInput()
                ->with('error', 'Error al registrar la empresa: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Empresa $empresa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empresa $empresa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string  $id)
    {
        $empresa = Empresa::findOrFail($id);
        $data = $request->validate([
            'ruc' => ['required','string','size:11','regex:/^[0-9]{11}$/',Rule::unique('empresas', 'ruc')->ignore($empresa->id),],
            'razon_social' => 'required|string|max:255',
            'nombre_comercial' => 'nullable|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'departamento' => 'nullable|string|max:100',
            'provincia' => 'nullable|string|max:100',
            'distrito' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'celular' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:150',
            'sitio_web' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'rubrica' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'titulo_web' => 'nullable|string|max:255',
            'banco' => 'nullable|string|max:100',
            'cuenta_bancaria' => 'nullable|string|max:50',
            'cuenta_interbancaria' => 'nullable|string|max:30',
            'cuenta_detraccion' => 'nullable|string|max:30',
            'yape_numero' => 'nullable|string|max:20',
            'yape_titular' => 'nullable|string|max:150',
            'yape_qr' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $archivosNuevos = [];
        $archivosAnteriores = [];
        try {
            DB::beginTransaction();
            foreach (['logo', 'rubrica', 'yape_qr'] as $campo) {
                if ($request->hasFile($campo)) {
                    $rutaAnterior = $empresa->$campo;
                    $rutaNueva = $request->file($campo)->store('empresas', 'public');
                    if (!$rutaNueva) {
                        throw new \Exception("No se pudo guardar {$campo}");
                    }
                    $data[$campo] = $rutaNueva;
                    $archivosNuevos[] = $rutaNueva;
                    if ($rutaAnterior) {
                        $archivosAnteriores[] = $rutaAnterior;
                    }
                }
            }
            $empresa->update($data);
            DB::commit();
            foreach ($archivosAnteriores as $archivo) {Storage::disk('public')->delete($archivo);}
            return redirect()
                ->route('configuracion.empresa')
                ->with('success', 'Empresa actualizada correctamente.');

        } catch (\Throwable $e) {
            DB::rollBack();
            foreach ($archivosNuevos as $archivo) {
                Storage::disk('public')->delete($archivo);
            }
            return back()
                ->withInput()
                ->with('error', 'Error al actualizar la empresa: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empresa $empresa)
    {
        //
    }


    public function eliminarLogo(string $id)
    {
        $empresa = DB::table('empresas')->where('id', $id)->first();
        if (!$empresa || !$empresa->logo) {
            return back()->with('error', 'No se encontró el logo de la empresa.');
        }
        Storage::disk('public')->delete($empresa->logo);
        DB::table('empresas')->where('id', $id)
            ->update(['logo' => null,'updated_at' => now(),]);
        return back()->with('success', 'Logo eliminado correctamente.');
    }

}
