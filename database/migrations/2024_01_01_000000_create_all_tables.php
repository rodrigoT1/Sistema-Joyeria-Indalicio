<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // ======================================================
        // MÓDULO 1: CATÁLOGOS
        // ======================================================
        
        // Tipos de joya
        Schema::create('tipos_joya', function (Blueprint $table) {
            $table->id('id_tipo_joya');
            $table->string('nombre_tipo', 30)->unique();
            $table->string('descripcion', 150)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
        
        // Categorías de minerales
        Schema::create('categorias_minerales', function (Blueprint $table) {
            $table->id('id_categoria_mineral');
            $table->string('nombre_categoria', 30)->unique();
            $table->string('descripcion', 150)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
        
        // Categorías de piedras
        Schema::create('categorias_piedras', function (Blueprint $table) {
            $table->id('id_categoria_piedra');
            $table->string('nombre_categoria', 30)->unique();
            $table->string('descripcion', 150)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
        
        // Niveles de complejidad
        Schema::create('niveles_complejidad', function (Blueprint $table) {
            $table->id('id_complejidad');
            $table->string('nombre_complejidad', 20)->unique();
            $table->decimal('factor_incremento', 5, 2)->default(1.00);
            $table->decimal('horas_base_estimadas', 5, 2);
            $table->timestamps();
        });
        
        // Roles
        Schema::create('roles', function (Blueprint $table) {
            $table->id('id_rol');
            $table->string('nombre_rol', 30)->unique();
            $table->string('descripcion', 150)->nullable();
            $table->timestamps();
        });
        
        // ======================================================
        // MÓDULO 2: USUARIOS Y CLIENTES
        // ======================================================
        
        // Usuarios
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('nombre_usuario', 50)->unique();
            $table->string('contrasena_hash');
            $table->string('nombres', 60);
            $table->string('apellidos', 60);
            $table->string('email', 100)->nullable();
            $table->foreignId('id_rol')->constrained('roles', 'id_rol');
            $table->boolean('activo')->default(true);
            $table->datetime('ultimo_acceso')->nullable();
            $table->timestamps();
        });
        
        // Clientes
        Schema::create('clientes', function (Blueprint $table) {
            $table->id('id_cliente');
            $table->string('nombres', 60);
            $table->string('apellidos', 60);
            $table->string('telefono', 20);
            $table->string('telefono_alternativo', 20)->nullable();
            $table->string('direccion', 200)->nullable();
            $table->string('email', 100)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
        
        // ======================================================
        // MÓDULO 3: INVENTARIO
        // ======================================================
        
        // Minerales
        Schema::create('minerales', function (Blueprint $table) {
            $table->id('id_mineral');
            $table->string('nombre_mineral', 50);
            $table->foreignId('id_categoria_mineral')->constrained('categorias_minerales', 'id_categoria_mineral');
            $table->tinyInteger('pureza_quilates')->unsigned()->nullable();
            $table->decimal('precio_por_gramo_actual', 12, 2);
            $table->decimal('stock_gramos', 10, 2)->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
        
        // Piedras preciosas
        Schema::create('piedras_preciosas', function (Blueprint $table) {
            $table->id('id_piedra');
            $table->string('nombre_piedra', 50);
            $table->foreignId('id_categoria_piedra')->constrained('categorias_piedras', 'id_categoria_piedra');
            $table->decimal('precio_por_quilate_actual', 12, 2);
            $table->string('talla', 30)->nullable();
            $table->string('color', 20)->nullable();
            $table->string('claridad', 20)->nullable();
            $table->integer('stock_unidades')->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
        
        // Precios históricos de minerales
        Schema::create('precios_historicos_minerales', function (Blueprint $table) {
            $table->id('id_precio_historico');
            $table->foreignId('id_mineral')->constrained('minerales', 'id_mineral')->onDelete('cascade');
            $table->decimal('precio_por_gramo', 12, 2);
            $table->timestamps();
        });
        
        // ======================================================
        // MÓDULO 4: PEDIDOS
        // ======================================================
        
        // Pedidos
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id('id_pedido');
            $table->foreignId('id_cliente')->constrained('clientes', 'id_cliente');
            $table->foreignId('id_tipo_joya')->constrained('tipos_joya', 'id_tipo_joya');
            $table->foreignId('id_complejidad')->constrained('niveles_complejidad', 'id_complejidad');
            $table->foreignId('id_usuario_registro')->constrained('usuarios', 'id_usuario');
            $table->datetime('fecha_cotizacion')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->date('fecha_entrega_prometida')->nullable();
            $table->string('medidas', 100)->nullable();
            $table->text('observaciones')->nullable();
            $table->enum('estado', ['cotizado', 'aprobado', 'en_produccion', 'terminado', 'entregado', 'cancelado'])->default('cotizado');
            $table->decimal('precio_estimado_ml', 12, 2)->nullable();
            $table->decimal('precio_corregido_manual', 12, 2)->nullable();
            $table->decimal('precio_final_aprobado', 12, 2)->nullable();
            $table->timestamps();
        });
        
        // Detalle de aleaciones
        Schema::create('detalle_aleaciones', function (Blueprint $table) {
            $table->id('id_detalle_aleacion');
            $table->foreignId('id_pedido')->constrained('pedidos', 'id_pedido')->onDelete('cascade');
            $table->foreignId('id_mineral')->constrained('minerales', 'id_mineral');
            $table->decimal('porcentaje', 5, 2);
            $table->timestamps();
        });
        
        // Detalle de piedras
        Schema::create('detalle_piedras', function (Blueprint $table) {
            $table->id('id_detalle_piedra');
            $table->foreignId('id_pedido')->constrained('pedidos', 'id_pedido')->onDelete('cascade');
            $table->foreignId('id_piedra')->constrained('piedras_preciosas', 'id_piedra');
            $table->integer('cantidad')->unsigned()->default(1);
            $table->decimal('peso_quilates', 8, 2);
            $table->decimal('precio_estimado', 12, 2);
            $table->timestamps();
        });
        
        // ======================================================
        // MÓDULO 5: PRODUCCIÓN Y TRAZABILIDAD
        // ======================================================
        
        // Historial de estados
        Schema::create('historial_estados', function (Blueprint $table) {
            $table->id('id_historial');
            $table->foreignId('id_pedido')->constrained('pedidos', 'id_pedido')->onDelete('cascade');
            $table->string('estado_anterior', 20)->nullable();
            $table->string('estado_nuevo', 20);
            $table->string('observacion', 255)->nullable();
            $table->foreignId('id_usuario')->constrained('usuarios', 'id_usuario');
            $table->timestamps();
        });
        
        // Mano de obra real
        Schema::create('mano_obra', function (Blueprint $table) {
            $table->id('id_mano_obra');
            $table->foreignId('id_pedido')->constrained('pedidos', 'id_pedido')->onDelete('cascade');
            $table->decimal('horas_reales', 6, 2);
            $table->decimal('costo_por_hora', 10, 2);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
        
        // ======================================================
        // MÓDULO 6: MACHINE LEARNING
        // ======================================================
        
        // Predicciones ML
        Schema::create('predicciones_ml', function (Blueprint $table) {
            $table->id('id_prediccion');
            $table->foreignId('id_pedido')->constrained('pedidos', 'id_pedido')->onDelete('cascade');
            $table->decimal('precio_predicho', 12, 2);
            $table->json('features_usadas')->nullable();
            $table->string('version_modelo', 20)->nullable();
            $table->timestamps();
        });
        
        // Entrenamientos ML
        Schema::create('entrenamiento_ml', function (Blueprint $table) {
            $table->id('id_entrenamiento');
            $table->integer('num_registros_usados')->unsigned();
            $table->string('version_modelo', 20);
            $table->decimal('r2', 6, 4)->nullable();
            $table->decimal('mae', 12, 4)->nullable();
            $table->decimal('rmse', 12, 4)->nullable();
            $table->integer('duracion_segundos')->unsigned()->nullable();
            $table->json('hiperparametros')->nullable();
            $table->timestamps();
        });
        
        // ======================================================
        // MÓDULO 7: VENTAS Y FINANZAS
        // ======================================================
        
        // Ventas
        Schema::create('ventas', function (Blueprint $table) {
            $table->id('id_venta');
            $table->foreignId('id_pedido')->constrained('pedidos', 'id_pedido');
            $table->foreignId('id_usuario_venta')->constrained('usuarios', 'id_usuario');
            $table->datetime('fecha_venta')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->decimal('precio_venta_final', 12, 2);
            $table->enum('metodo_pago', ['efectivo', 'transferencia', 'tarjeta', 'mixto'])->default('efectivo');
            $table->string('comprobante', 50)->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
        
        // Costos reales
        Schema::create('costos_reales', function (Blueprint $table) {
            $table->id('id_costo_real');
            $table->foreignId('id_pedido')->constrained('pedidos', 'id_pedido')->onDelete('cascade');
            $table->decimal('peso_total_real_gramos', 10, 2)->nullable();
            $table->decimal('costo_real_materiales', 12, 2);
            $table->decimal('costo_real_piedras', 12, 2)->default(0);
            $table->decimal('costo_real_mano_obra', 12, 2);
            $table->decimal('costo_total_real', 12, 2)->storedAs('costo_real_materiales + costo_real_piedras + costo_real_mano_obra');
            $table->decimal('rentabilidad', 12, 2)->nullable();
            $table->timestamps();
        });
        
        // Auditoría de cambios
        Schema::create('auditoria_cambios', function (Blueprint $table) {
            $table->id('id_auditoria');
            $table->string('tabla_afectada', 50);
            $table->unsignedBigInteger('id_registro_afectado');
            $table->string('campo_modificado', 50);
            $table->text('valor_anterior')->nullable();
            $table->text('valor_nuevo')->nullable();
            $table->foreignId('id_usuario')->constrained('usuarios', 'id_usuario');
            $table->timestamps();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('auditoria_cambios');
        Schema::dropIfExists('costos_reales');
        Schema::dropIfExists('ventas');
        Schema::dropIfExists('entrenamiento_ml');
        Schema::dropIfExists('predicciones_ml');
        Schema::dropIfExists('mano_obra');
        Schema::dropIfExists('historial_estados');
        Schema::dropIfExists('detalle_piedras');
        Schema::dropIfExists('detalle_aleaciones');
        Schema::dropIfExists('pedidos');
        Schema::dropIfExists('precios_historicos_minerales');
        Schema::dropIfExists('piedras_preciosas');
        Schema::dropIfExists('minerales');
        Schema::dropIfExists('clientes');
        Schema::dropIfExists('usuarios');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('niveles_complejidad');
        Schema::dropIfExists('categorias_piedras');
        Schema::dropIfExists('categorias_minerales');
        Schema::dropIfExists('tipos_joya');
    }
};