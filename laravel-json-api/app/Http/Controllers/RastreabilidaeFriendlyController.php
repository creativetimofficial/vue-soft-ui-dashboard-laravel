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

        // Verificar se há busca por range
        $rangeInicial = $request->query('range_inicial');
        $rangeQuantidade = $request->query('range_quantidade');
        $rangeFinal = $request->query('range_final');

        // Verificar se há filtros de tipo de arquivo
        $fileTypes = $request->query('file_types', []);

        // Log para depuração
        \Log::info('RastreabilidaeFriendlyController index method called', [
            'range_inicial' => $rangeInicial,
            'range_quantidade' => $rangeQuantidade,
            'range_final' => $rangeFinal,
            'file_types' => $fileTypes
        ]);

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
            
            // Aplicar busca por range se fornecido
            $usandoRange = false;
            if ($rangeInicial && ($rangeQuantidade || $rangeFinal)) {
                $usandoRange = true;
                if ($rangeQuantidade) {
                    // Buscar N registros a partir do inicial
                    $query->where('id', '>=', $rangeInicial)
                          ->orderBy('id', 'asc')
                          ->limit($rangeQuantidade);
                } elseif ($rangeFinal) {
                    // Buscar entre inicial e final
                    $query->whereBetween('id', [$rangeInicial, $rangeFinal])
                          ->orderBy('id', 'asc');
                }
            } else {
                // Aplicando filtros individuais
                if ($request->has('id') && $request->query('id') !== '') {
                    $query->where('id', $request->query('id'));
                }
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
            if (!$usandoRange) {
                $query->orderBy($orderby, $order)->limit($limit);
            }

            $rastreabilidade = $query->get();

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
        $query = DB::table('view_rastreabilidade');

        // Aplicar busca por range se fornecido
        $usandoRange = false;
        if ($rangeInicial && ($rangeQuantidade || $rangeFinal)) {
            $usandoRange = true;
            if ($rangeQuantidade) {
                // Buscar N registros a partir do inicial
                $query->where('id', '>=', $rangeInicial)
                      ->orderBy('id', 'asc')
                      ->limit($rangeQuantidade);
            } elseif ($rangeFinal) {
                // Buscar entre inicial e final
                $query->whereBetween('id', [$rangeInicial, $rangeFinal])
                      ->orderBy('id', 'asc');
            }
        } else {
            // Aplicando filtros individuais
            if ($request->has('id') && $request->query('id') !== '') {
                $query->where('id', $request->query('id'));
            }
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

        // Aplicar ordenação e limite se não estiver usando range
        if (!$usandoRange) {
            $query->orderBy($orderby, $order);
            $rastreabilidade = $query->limit($limit)->get();
        } else {
            // Se está usando range, não aplicar o limit padrão (já foi aplicado no range por quantidade)
            $rastreabilidade = $query->get();
        }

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

    /**
     * Endpoint para exportação com todos os campos necessários
     * Retorna dados com joins para clientes, produtos e usuários
     */
    public function export(Request $request)
    {
        $limit = $request->query('limit', 10);
        $orderby = $request->query('orderby', 'r.id');
        $order = $request->query('order', 'desc');

        // Verificar se há busca por range
        $rangeInicial = $request->query('range_inicial');
        $rangeQuantidade = $request->query('range_quantidade');
        $rangeFinal = $request->query('range_final');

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

        // Construir query com joins
        $query = DB::table('rastreabilidades as r')
            ->leftJoin('users as u1', 'r.responsavel_criacao', '=', 'u1.id')
            ->leftJoin('users as u2', 'r.responsavel_modificacao', '=', 'u2.id')
            ->leftJoin('clientes as c', 'r.cliente_id', '=', 'c.id')
            ->leftJoin('produtos as p', 'r.produto_id', '=', 'p.id')
            ->select(
                'r.id',
                'r.data_geracao',
                'u1.name as responsavel_criacao',
                'u2.name as responsavel_modificacao',
                'c.nome',
                'c.nome_fantasia',
                'c.cnpj_cpf as cnpj',
                'c.representante',
                'c.situacao',
                'p.produto',
                'p.ref_sistema',
                'p.ncm',
                'r.pv',
                'r.op',
                'r.of',
                'r.codigo_net',
                DB::raw('r.ref_sistema as rastreabilidade_ref_sistema'),
                'r.obra_alocada',
                'r.n_fatura',
                'r.data_enviado',
                'r.garantia_dias',
                'r.expira_garantia',
                'r.status_garantia',
                'r.condicao_garantia',
                'r.created_at',
                'r.updated_at'
            );

        // Aplicar filtros de arquivo se fornecidos
        if (!empty($fileTypes) && is_array($fileTypes)) {
            $rastreabilidadeIdsWithFiles = $this->getRastreabilidadesWithFilesInFilesystem($fileTypes);
            
            if (empty($rastreabilidadeIdsWithFiles)) {
                return response()->json([]);
            }

            $query->whereIn('r.id', $rastreabilidadeIdsWithFiles);
        }

        // Aplicar busca por range se fornecido
        $usandoRange = false;
        if ($rangeInicial && ($rangeQuantidade || $rangeFinal)) {
            $usandoRange = true;
            if ($rangeQuantidade) {
                $query->where('r.id', '>=', $rangeInicial)
                      ->orderBy('r.id', 'asc')
                      ->limit($rangeQuantidade);
            } elseif ($rangeFinal) {
                $query->whereBetween('r.id', [$rangeInicial, $rangeFinal])
                      ->orderBy('r.id', 'asc');
            }
        } else {
            // Aplicar filtros individuais
            if ($request->has('id') && $request->query('id') !== '') {
                $query->where('r.id', $request->query('id'));
            }
        }

        if ($request->has('pa') && $request->query('pa') !== '') {
            $query->where('r.ref_sistema', 'LIKE', '%' . $request->query('pa') . '%');
        }
        if ($request->has('pv') && $request->query('pv') !== '') {
            $query->where('r.pv', $request->query('pv'));
        }
        if ($request->has('codigo_oferta') && $request->query('codigo_oferta') !== '') {
            $query->where('r.of', $request->query('codigo_oferta'));
        }

        // Aplicar ordenação e limite se não estiver usando range
        if (!$usandoRange) {
            $query->orderBy($orderby, $order);
            $rastreabilidade = $query->limit($limit)->get();
        } else {
            $rastreabilidade = $query->get();
        }

        return response()->json($rastreabilidade);
    }
}


