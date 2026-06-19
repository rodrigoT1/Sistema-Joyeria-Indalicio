<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatasetEntrenamientoSeeder extends Seeder
{
    public function run()
    {
        // Limpiar tabla temporal si existe
        DB::statement('DROP TABLE IF EXISTS dataset_entrenamiento');
        
        // Crear tabla temporal
        DB::statement("
            CREATE TABLE dataset_entrenamiento (
                id INT PRIMARY KEY,
                tipo_joya VARCHAR(50),
                porcentaje_oro DECIMAL(5,2),
                porcentaje_plata DECIMAL(5,2),
                porcentaje_cobre DECIMAL(5,2),
                peso_gramos DECIMAL(10,2),
                tipo_piedra VARCHAR(50),
                quilates_piedra DECIMAL(10,2),
                precio_piedra_por_quilate_bs DECIMAL(12,2),
                nivel_complejidad INT,
                horas_mano_obra DECIMAL(10,2),
                precio_venta_real_bs DECIMAL(12,2)
            )
        ");
        
        // Insertar datos de entrenamiento
        $datos = [
            [1, 'anillo', 25, 45, 30, 5.2, 'Diamante', 0.3, 8500, 1, 4.5, 1180],
            [2, 'anillo', 70, 15, 15, 3.8, 'Ninguna', 0, 0, 2, 5, 1900],
            [3, 'anillo', 100, 0, 0, 12.5, 'Rubi', 0.75, 6000, 3, 8, 11200],
            [4, 'anillo', 58, 22, 20, 6.5, 'Diamante', 0.5, 8500, 2, 6, 2850],
            [5, 'anillo', 40, 35, 25, 7.2, 'Zafiro', 1.2, 5000, 2, 5.5, 2600],
            [6, 'pulsera', 0, 80, 20, 10.5, 'Ninguna', 0, 0, 1, 4, 850],
            [7, 'cadena', 75, 10, 15, 14.2, 'Esmeralda', 0.9, 7000, 3, 7.5, 14200],
            [8, 'aretes', 50, 30, 20, 5.8, 'Diamante', 0.2, 8500, 2, 5, 1650],
            [9, 'anillo', 60, 25, 15, 4.5, 'Ninguna', 0, 0, 1, 3.5, 1400],
            [10, 'aretes', 0, 100, 0, 8.3, 'Ninguna', 0, 0, 1, 3, 650],
        ];
        
        foreach ($datos as $dato) {
            DB::table('dataset_entrenamiento')->insert([
                'id' => $dato[0],
                'tipo_joya' => $dato[1],
                'porcentaje_oro' => $dato[2],
                'porcentaje_plata' => $dato[3],
                'porcentaje_cobre' => $dato[4],
                'peso_gramos' => $dato[5],
                'tipo_piedra' => $dato[6],
                'quilates_piedra' => $dato[7],
                'precio_piedra_por_quilate_bs' => $dato[8],
                'nivel_complejidad' => $dato[9],
                'horas_mano_obra' => $dato[10],
                'precio_venta_real_bs' => $dato[11],
            ]);
        }
    }
}