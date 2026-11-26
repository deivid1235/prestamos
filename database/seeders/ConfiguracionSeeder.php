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
    }
}
