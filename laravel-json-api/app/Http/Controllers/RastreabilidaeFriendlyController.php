<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RastreabilidaeFriendlyController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->query('limit', 10);
        $orderby = $request->query('orderby', 'id');
        $order = $request->query('order', 'desc');

        // Log para depuração
        \Log::info('RastreabilidaeFriendlyController index method called');

        // Construção da query inicial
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


