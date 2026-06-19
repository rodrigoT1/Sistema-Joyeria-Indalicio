<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\HistorialEstado;
use App\Models\CostoReal;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;

class ProduccionController extends Controller
{
    public function index()
    {
        $pedidosProduccion = Pedido::with(['cliente', 'tipoJoya'])
            ->whereIn('estado', ['aprobado', 'en_produccion', 'terminado'])
            ->orderBy('fecha_cotizacion', 'desc')
            ->get();

        $stats = [
            'aprobados' => Pedido::where('estado', 'aprobado')->count(),
            'en_produccion' => Pedido::where('estado', 'en_produccion')->count(),
            'terminados' => Pedido::where('estado', 'terminado')->count(),
            'entregados_hoy' => Pedido::where('estado', 'entregado')->whereDate('updated_at', today())->count(),
        ];

        return view('produccion.index', compact('pedidosProduccion', 'stats'));
    }

    public function cambiarEstado(Request $request, $id)
    {
        try {
            $pedido = Pedido::with(['cliente', 'tipoJoya', 'complejidad', 'aleaciones.mineral', 'piedras.piedra'])
                ->findOrFail($id);
            
            $estadoAnterior = $pedido->estado;
            $nuevoEstado = $request->estado;
            
            $pedido->estado = $nuevoEstado;
            $pedido->save();
            
            DB::table('historial_estados')->insert([
                'id_pedido' => $id,
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => $nuevoEstado,
                'id_usuario' => Auth::user()->id_usuario,
                'created_at' => now()
            ]);
            
            if($nuevoEstado == 'entregado' && $pedido->precio_final_aprobado > 0) {
                $ventaExistente = Venta::where('id_pedido', $id)->first();
                if(!$ventaExistente) {
                    Venta::create([
                        'id_pedido' => $id,
                        'id_usuario_venta' => Auth::user()->id_usuario,
                        'fecha_venta' => now(),
                        'precio_venta_final' => $pedido->precio_final_aprobado,
                        'metodo_pago' => 'efectivo',
                        'comprobante' => 'VENTA-' . $id
                    ]);
                }
            }
            
            return response()->json(['success' => true, 'message' => 'Estado actualizado a ' . $nuevoEstado]);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function aprender(Request $request, $id)
    {
        try {
            $pedido = Pedido::with(['cliente', 'tipoJoya', 'complejidad', 'aleaciones.mineral', 'piedras.piedra'])
                ->findOrFail($id);
            
            if($pedido->precio_final_aprobado <= 0) {
                return response()->json(['success' => false, 'message' => 'El pedido no tiene precio asignado']);
            }
            
            $existe = DB::table('dataset_entrenamiento')
                ->where('pedido_id', $id)
                ->first();
            
            if($existe) {
                return response()->json(['success' => false, 'message' => 'Este pedido ya fue aprendido por el modelo']);
            }
            
            $ultimoId = DB::table('dataset_entrenamiento')->max('id');
            if(!$ultimoId) $ultimoId = 0;
            $nuevoId = $ultimoId + 1;
            
            $tipoJoya = 'anillo';
            if($pedido->tipoJoya) {
                $tipoJoya = strtolower($pedido->tipoJoya->nombre_tipo);
            }
            
            $oro = 0;
            $plata = 0;
            $cobre = 0;
            
            foreach ($pedido->aleaciones as $aleacion) {
                if($aleacion->mineral) {
                    $nombre = strtolower($aleacion->mineral->nombre_mineral);
                    $porcentaje = $aleacion->porcentaje;
                    
                    if(strpos($nombre, 'oro') !== false) $oro = $porcentaje;
                    if(strpos($nombre, 'plata') !== false) $plata = $porcentaje;
                    if(strpos($nombre, 'cobre') !== false) $cobre = $porcentaje;
                }
            }
            
            if($oro == 0 && $plata == 0 && $cobre == 0) {
                $oro = 75;
                $plata = 15;
                $cobre = 10;
            }
            
            $tipoPiedra = 'Ninguna';
            $quilates = 0;
            $precioPiedra = 0;
            
            if($pedido->piedras && $pedido->piedras->count() > 0) {
                $piedraItem = $pedido->piedras->first();
                if($piedraItem && $piedraItem->piedra) {
                    $tipoPiedra = $piedraItem->piedra->nombre_piedra;
                    $quilates = $piedraItem->peso_quilates ?? 0;
                    $precioPiedra = $piedraItem->piedra->precio_por_quilate_actual ?? 0;
                }
            }
            
            $pesoGramos = 10;
            
            $complejidad = 2;
            if($pedido->complejidad) {
                $complejidad = $pedido->complejidad->id_complejidad;
            }
            
            DB::table('dataset_entrenamiento')->insert([
                'id' => $nuevoId,
                'tipo_joya' => $tipoJoya,
                'porcentaje_oro' => $oro,
                'porcentaje_plata' => $plata,
                'porcentaje_cobre' => $cobre,
                'peso_gramos' => $pesoGramos,
                'tipo_piedra' => $tipoPiedra,
                'quilates_piedra' => $quilates,
                'precio_piedra_por_quilate_bs' => $precioPiedra,
                'nivel_complejidad' => $complejidad,
                'horas_mano_obra' => 5,
                'precio_venta_real_bs' => $pedido->precio_final_aprobado,
                'pedido_id' => $id,
                'created_at' => now()
            ]);
            
            $mensajeReentreno = '';
            
            try {
                $client = new Client();
                $response = $client->post('http://localhost:5000/train', [
                    'timeout' => 60,
                    'http_errors' => false
                ]);
                
                if($response->getStatusCode() == 200) {
                    $mensajeReentreno = ' Modelo Random Forest reentrenado exitosamente.';
                } else {
                    $mensajeReentreno = ' Error al reentrenar el modelo. Codigo: ' . $response->getStatusCode();
                }
            } catch (\Exception $e) {
                $mensajeReentreno = ' Error al reentrenar: ' . $e->getMessage();
            }
            
            DB::table('entrenamiento_ml')->insert([
                'fecha_entrenamiento' => now(),
                'num_registros_usados' => DB::table('dataset_entrenamiento')->count(),
                'version_modelo' => 'RandomForest_v2',
                'hiperparametros' => json_encode([
                    'n_estimators' => 100,
                    'max_depth' => 10,
                    'pedido_id' => $id
                ])
            ]);
            
            return response()->json([
                'success' => true, 
                'message' => 'Pedido aprendido correctamente por el modelo ML.' . $mensajeReentreno
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function formPesosReales($id)
    {
        $pedido = Pedido::with(['cliente', 'tipoJoya'])->findOrFail($id);
        return view('produccion.pesos_reales', compact('pedido'));
    }

    public function registrarPesosReales(Request $request, $id)
    {
        $request->validate([
            'costo_real_materiales' => 'required|numeric|min:0',
            'costo_real_piedras' => 'required|numeric|min:0',
            'costo_real_mano_obra' => 'required|numeric|min:0'
        ]);

        $pedido = Pedido::findOrFail($id);
        $precioVenta = $pedido->precio_final_aprobado ?? $pedido->precio_estimado_ml ?? 0;
        $costoTotal = $request->costo_real_materiales + $request->costo_real_piedras + $request->costo_real_mano_obra;
        $rentabilidad = $precioVenta - $costoTotal;

        CostoReal::updateOrCreate(
            ['id_pedido' => $id],
            [
                'peso_total_real_gramos' => $request->peso_total_real_gramos,
                'costo_real_materiales' => $request->costo_real_materiales,
                'costo_real_piedras' => $request->costo_real_piedras,
                'costo_real_mano_obra' => $request->costo_real_mano_obra,
                'rentabilidad' => $rentabilidad
            ]
        );

        $mensaje = $rentabilidad >= 0 ? "GANANCIA de Bs " . number_format($rentabilidad, 2) : "PERDIDA de Bs " . number_format(abs($rentabilidad), 2);
        return redirect()->route('produccion.index')->with('success', 'Costos registrados. ' . $mensaje);
    }
}