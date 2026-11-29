<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfiguracionSeeder extends Seeder
{
    public function run(): void
    {
        $documentos = ['DNI', 'Carnet de Extranjería','Pasaporte','RUC',];
        foreach ($documentos as $documento) {
            DB::table('tipo_documentos')->updateOrInsert(
                ['nombre' => $documento],
                ['descripcion' => null,'estado' => true,'updated_at' => now(),'created_at' => now(),]
            );
        }

        $generos = ['Masculino','Femenino','Otro',];
        foreach ($generos as $genero) {
            DB::table('generos')->updateOrInsert(
                ['nombre' => $genero],
                ['descripcion' => null,'estado' => true,'updated_at' => now(),'created_at' => now(),]
            );
        }
        $estadosCiviles = ['Soltero','Casado','Conviviente','Divorciado','Viudo',];
        foreach ($estadosCiviles as $estadoCivil) {
            DB::table('estado_civils')->updateOrInsert(
                ['nombre' => $estadoCivil],
                ['descripcion' => null,'estado' => true,'updated_at' => now(),'created_at' => now(),]
            );
        }
        $nivelesRiesgo = [ 'Bajo', 'Medio','Alto','Muy alto',];
        foreach ($nivelesRiesgo as $nivelRiesgo) {
            DB::table('nivel_riesgos')->updateOrInsert(
                ['nombre' => $nivelRiesgo],
                ['descripcion' => null,'estado' => true,'updated_at' => now(),'created_at' => now(),]
            );
        }

        $tiposInteres = [ 'Interés fijo','Interés simple','Interés compuesto','Interés mensual','Interés diario',];
        foreach ($tiposInteres as $tipoInteres) {
            DB::table('tipo_interes')->updateOrInsert(
                ['nombre' => $tipoInteres],
                ['estado' => true, 'updated_at' => now(), 'created_at' => now()]
            );
        }

        $unidades = [
            ['nombre' => 'Días', 'abreviatura' => 'Día'],
            ['nombre' => 'Semanas', 'abreviatura' => 'Sem'],
            ['nombre' => 'Quincenas', 'abreviatura' => 'Qui'],
            ['nombre' => 'Meses', 'abreviatura' => 'Mes'],
            ['nombre' => 'Años', 'abreviatura' => 'Año'],
        ];

        foreach ($unidades as $unidad) {
            DB::table('unidads')->updateOrInsert(
                ['nombre' => $unidad['nombre']],
                ['abreviatura' => $unidad['abreviatura'],'estado' => true,'updated_at' => now(),'created_at' => now(),]
            );
        }

        $plazos = [
            ['nombre' => 'Préstamo semanal', 'cantidad' => 1, 'unidad' => 'Semanas'],
            ['nombre' => 'Préstamo quincenal', 'cantidad' => 1, 'unidad' => 'Quincenas'],
            ['nombre' => 'Préstamo mensual', 'cantidad' => 1, 'unidad' => 'Meses'],
            ['nombre' => 'Préstamo bimestral', 'cantidad' => 2, 'unidad' => 'Meses'],
            ['nombre' => 'Préstamo trimestral', 'cantidad' => 3, 'unidad' => 'Meses'],
            ['nombre' => 'Préstamo semestral', 'cantidad' => 6, 'unidad' => 'Meses'],
            ['nombre' => 'Préstamo anual', 'cantidad' => 1, 'unidad' => 'Años'],
            ['nombre' => 'Préstamo a 15 días', 'cantidad' => 15, 'unidad' => 'Días'],
            ['nombre' => 'Préstamo a 30 días', 'cantidad' => 30, 'unidad' => 'Días'],
        ];
        foreach ($plazos as $plazo) {
            $unidad = DB::table('unidads')->where('nombre', $plazo['unidad'])->first();
            if (!$unidad) {
                throw new \Exception("No existe la unidad: " . $plazo['unidad']);
            }
            DB::table('plazo_prestamos')->updateOrInsert(
                ['nombre' => $plazo['nombre']],
                ['cantidad' => $plazo['cantidad'],'unidad_id' => $unidad->id,'estado' => true,'updated_at' => now(),'created_at' => now(),]
            );
        }

        $tiposGarantia = ['Garantía personal','Garantía hipotecaria','Garantía prendaria','Garantía vehicular','Garantía solidaria','Sin garantía',];
        foreach ($tiposGarantia as $tipoGarantia) {
            DB::table('tipo_garantias')->updateOrInsert(
                ['nombre' => $tipoGarantia],
                ['estado' => true, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }
    
}
