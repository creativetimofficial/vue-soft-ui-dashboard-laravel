<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Rastreabilidade;

class RastreabilidaeFriendlyController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->query('limit', 10);
        $orderby = $request->query('orderby', 'id');
        $order = $request->query('order', 'desc');

        // Log para depuração
        \Log::info('RastreabilidaeFriendlyController index method called');

        // Verificar se há filtros de tipo de arquivo
        $fileTypes = $request->query('file_types', []);
        
        // Se houver filtros de tipo de arquivo, usar Eloquent com relacionamentos
        if (!empty($fileTypes) && is_array($fileTypes)) {
            // Usar Eloquent com o scope criado
            $query = Rastreabilidade::withFileTypes($fileTypes);
            
            // Aplicando filtros individuais
            if ($request->has('id') && $request->query('id') !== '') {
                $query->where('id', $request->query('id'));
            }
            if ($request->has('pa') && $request->query('pa') !== '') {
                $query->where('pa', $request->query('pa'));
            }
            if ($request->has('pv') && $request->query('pv') !== '') {
                $query->where('pv', $request->query('pv'));
            }
            if ($request->has('codigo_oferta') && $request->query('codigo_oferta') !== '') {
                $query->where('of', $request->query('codigo_oferta'));
            }

            // Ordenação e limite
            $rastreabilidade = $query->orderBy($orderby, $order)
                ->limit($limit)
                ->get();

            // Retornar dados no formato esperado pela view
            return response()->json($rastreabilidade->map(function($item) {
                return [
                    'id' => $item->id,
                    'produto' => $item->produto_id,
                    'numero_serie' => $item->id,
                    'data_geracao' => $item->data_geracao,
                    'responsavel_criacao' => $item->responsavel_criacao,
                    'cliente_id' => $item->cliente_id,
                    'status_garantia' => $item->status_garantia,
                    'pv' => $item->pv,
                    'pa' => $item->pa ?? null,
                    'codigo_oferta' => $item->of,
                    'data_enviado' => $item->data_enviado,
                ];
            }));
        }

        // Caso não haja filtros de arquivo, usar a view original
        $query = DB::table('view_rastreabilidade')->orderBy($orderby, $order);

        // Aplicando filtros individuais
        if ($request->has('id') && $request->query('id') !== '') {
            $query->where('id', $request->query('id'));
        }
        if ($request->has('pa') && $request->query('pa') !== '') {
            $query->where('pa', $request->query('pa'));
        }
        if ($request->has('pv') && $request->query('pv') !== '') {
            $query->where('pv', $request->query('pv'));
        }
        if ($request->has('codigo_oferta') && $request->query('codigo_oferta') !== '') {
            $query->where('codigo_oferta', $request->query('codigo_oferta'));
        }

        // Limita os resultados e obtém os dados
        $rastreabilidade = $query->limit($limit)->get();

        // Retorna os dados em formato JSON
        return response()->json($rastreabilidade);
    }
}


