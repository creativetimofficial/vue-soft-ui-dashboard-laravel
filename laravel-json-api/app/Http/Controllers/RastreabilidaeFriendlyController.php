<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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

        // Garantir que filtros enviados como string sejam tratados como array
        if (!empty($fileTypes) && !is_array($fileTypes)) {
            if (is_string($fileTypes)) {
                $fileTypes = array_filter(array_map('trim', explode(',', $fileTypes)));
            } else {
                $fileTypes = [$fileTypes];
            }
        }
        
        // Se houver filtros de tipo de arquivo, usar abordagem eficiente
        if (!empty($fileTypes) && is_array($fileTypes)) {
            // Primeiro: verificar no filesystem quais rastreabilidades têm arquivos dos tipos solicitados
            $rastreabilidadeIdsWithFiles = $this->getRastreabilidadesWithFilesInFilesystem($fileTypes);
            
            // Se não encontrou nenhuma rastreabilidade com arquivos, retornar vazio
            if (empty($rastreabilidadeIdsWithFiles)) {
                return response()->json([]);
            }

            // Buscar no banco de dados apenas as rastreabilidades que têm arquivos
            $query = Rastreabilidade::whereIn('id', $rastreabilidadeIdsWithFiles);
            
            // Aplicando filtros individuais
            if ($request->has('id') && $request->query('id') !== '') {
                $query->where('id', $request->query('id'));
            }
            if ($request->has('pa') && $request->query('pa') !== '') {
                $query->where('ref_sistema', 'LIKE', '%' . $request->query('pa') . '%');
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
                    'pa' => $item->ref_sistema ?? null,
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

    /**
     * Método eficiente que verifica no filesystem quais rastreabilidades possuem arquivos dos tipos especificados
     * 
     * @param array $types Array com os tipos de arquivo (projeto, teste, manutencao, documentos)
     * @return array Array com os IDs das rastreabilidades que possuem arquivos
     */
    private function getRastreabilidadesWithFilesInFilesystem(array $types)
    {
        $rastreabilidadeIds = [];
        $storagePath = storage_path('app/public/rastreabilidades');

        // Verificar se o diretório existe
        if (!is_dir($storagePath)) {
            \Log::info('Diretório de rastreabilidades não existe: ' . $storagePath);
            return [];
        }

        // Listar todos os diretórios de rastreabilidades
        $rastreabilidadeDirs = scandir($storagePath);

        foreach ($rastreabilidadeDirs as $rastreabilidadeId) {
            // Ignorar . e ..
            if ($rastreabilidadeId === '.' || $rastreabilidadeId === '..') {
                continue;
            }

            $rastreabilidadePath = $storagePath . '/' . $rastreabilidadeId;

            // Verificar se é um diretório
            if (!is_dir($rastreabilidadePath)) {
                continue;
            }

            // Verificar se possui arquivos dos tipos solicitados
            foreach ($types as $type) {
                $typePath = $rastreabilidadePath . '/' . $type;
                
                if (is_dir($typePath)) {
                    $files = scandir($typePath);
                    
                    // Verificar se há arquivos (mais do que . e ..)
                    if (count($files) > 2) {
                        $rastreabilidadeIds[] = (int)$rastreabilidadeId;
                        break; // Já encontrou arquivo deste tipo, pode parar
                    }
                }
            }
        }

        \Log::info('Rastreabilidades encontradas com arquivos: ' . json_encode($rastreabilidadeIds));
        
        return array_unique($rastreabilidadeIds);
    }
}


