<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CargarDatasetCSVSeeder extends Seeder
{
    public function run()
    {
        DB::statement("
            CREATE TABLE IF NOT EXISTS dataset_entrenamiento (
                id INT PRIMARY KEY AUTO_INCREMENT,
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
        
        DB::table('dataset_entrenamiento')->truncate();
        
        DB::table('dataset_entrenamiento')->insert([
            ['id' => 1, 'tipo_joya' => 'anillo', 'porcentaje_oro' => 25, 'porcentaje_plata' => 45, 'porcentaje_cobre' => 30, 'peso_gramos' => 5.2, 'tipo_piedra' => 'Diamante', 'quilates_piedra' => 0.3, 'precio_piedra_por_quilate_bs' => 8500, 'nivel_complejidad' => 1, 'horas_mano_obra' => 4.5, 'precio_venta_real_bs' => 1180],
            ['id' => 2, 'tipo_joya' => 'anillo', 'porcentaje_oro' => 70, 'porcentaje_plata' => 15, 'porcentaje_cobre' => 15, 'peso_gramos' => 3.8, 'tipo_piedra' => 'Ninguna', 'quilates_piedra' => 0, 'precio_piedra_por_quilate_bs' => 0, 'nivel_complejidad' => 2, 'horas_mano_obra' => 5, 'precio_venta_real_bs' => 1900],
            ['id' => 3, 'tipo_joya' => 'anillo', 'porcentaje_oro' => 100, 'porcentaje_plata' => 0, 'porcentaje_cobre' => 0, 'peso_gramos' => 12.5, 'tipo_piedra' => 'Rubi', 'quilates_piedra' => 0.75, 'precio_piedra_por_quilate_bs' => 6000, 'nivel_complejidad' => 3, 'horas_mano_obra' => 8, 'precio_venta_real_bs' => 11200],
            ['id' => 4, 'tipo_joya' => 'anillo', 'porcentaje_oro' => 58, 'porcentaje_plata' => 22, 'porcentaje_cobre' => 20, 'peso_gramos' => 6.5, 'tipo_piedra' => 'Diamante', 'quilates_piedra' => 0.5, 'precio_piedra_por_quilate_bs' => 8500, 'nivel_complejidad' => 2, 'horas_mano_obra' => 6, 'precio_venta_real_bs' => 2850],
            ['id' => 5, 'tipo_joya' => 'anillo', 'porcentaje_oro' => 40, 'porcentaje_plata' => 35, 'porcentaje_cobre' => 25, 'peso_gramos' => 7.2, 'tipo_piedra' => 'Zafiro', 'quilates_piedra' => 1.2, 'precio_piedra_por_quilate_bs' => 5000, 'nivel_complejidad' => 2, 'horas_mano_obra' => 5.5, 'precio_venta_real_bs' => 2600],
            ['id' => 6, 'tipo_joya' => 'pulsera', 'porcentaje_oro' => 0, 'porcentaje_plata' => 80, 'porcentaje_cobre' => 20, 'peso_gramos' => 10.5, 'tipo_piedra' => 'Ninguna', 'quilates_piedra' => 0, 'precio_piedra_por_quilate_bs' => 0, 'nivel_complejidad' => 1, 'horas_mano_obra' => 4, 'precio_venta_real_bs' => 850],
            ['id' => 7, 'tipo_joya' => 'cadena', 'porcentaje_oro' => 75, 'porcentaje_plata' => 10, 'porcentaje_cobre' => 15, 'peso_gramos' => 14.2, 'tipo_piedra' => 'Esmeralda', 'quilates_piedra' => 0.9, 'precio_piedra_por_quilate_bs' => 7000, 'nivel_complejidad' => 3, 'horas_mano_obra' => 7.5, 'precio_venta_real_bs' => 14200],
            ['id' => 8, 'tipo_joya' => 'aretes', 'porcentaje_oro' => 50, 'porcentaje_plata' => 30, 'porcentaje_cobre' => 20, 'peso_gramos' => 5.8, 'tipo_piedra' => 'Diamante', 'quilates_piedra' => 0.2, 'precio_piedra_por_quilate_bs' => 8500, 'nivel_complejidad' => 2, 'horas_mano_obra' => 5, 'precio_venta_real_bs' => 1650],
            ['id' => 9, 'tipo_joya' => 'anillo', 'porcentaje_oro' => 60, 'porcentaje_plata' => 25, 'porcentaje_cobre' => 15, 'peso_gramos' => 4.5, 'tipo_piedra' => 'Ninguna', 'quilates_piedra' => 0, 'precio_piedra_por_quilate_bs' => 0, 'nivel_complejidad' => 1, 'horas_mano_obra' => 3.5, 'precio_venta_real_bs' => 1400],
            ['id' => 10, 'tipo_joya' => 'aretes', 'porcentaje_oro' => 0, 'porcentaje_plata' => 100, 'porcentaje_cobre' => 0, 'peso_gramos' => 8.3, 'tipo_piedra' => 'Ninguna', 'quilates_piedra' => 0, 'precio_piedra_por_quilate_bs' => 0, 'nivel_complejidad' => 1, 'horas_mano_obra' => 3, 'precio_venta_real_bs' => 650],
        ]);
        
        $this->command->info('Dataset cargado correctamente con 10 registros');
    }
}