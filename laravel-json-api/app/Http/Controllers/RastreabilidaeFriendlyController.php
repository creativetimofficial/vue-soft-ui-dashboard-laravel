<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RastreabilidaeFriendlyController extends Controller
{
    public function index()
    {
        // Adicionando um log para indicar que o método index foi chamado
        \Log::info('RastreabilidaeFriendlyController index method called');
        // Buscando os dados da view 'view_rastreabilidade'
        $rastreabilidade = DB::table('view_rastreabilidade')->get();

        // Retornando os dados em formato JSON
        return response()->json($rastreabilidade);
    }
}
