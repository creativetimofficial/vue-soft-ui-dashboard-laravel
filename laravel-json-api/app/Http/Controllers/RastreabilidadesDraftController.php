<?php

namespace App\Http\Controllers;

use App\Models\RastreabilidadesDraft;
use Illuminate\Http\Request;

class RastreabilidadesDraftController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v2/rastreabilidadesDrafts",
     *     summary="Get all rastreabilidadesDrafts",
     *     description="Tabela que armazena rascunhos para rastreabilidade dos produtos",
     *     @OA\Response(response="200", description="Get all rastreabilidadesDrafts")
     * )
     */
    public function index()
    {
        $rastreabilidadesDrafts = RastreabilidadesDraft::all();
        $this->authorize('view', $rastreabilidadesDrafts);        
        return response()->json($rastreabilidadesDrafts);
    }

    /**
     * @OA\Post(
     *     path="/api/v2/rastreabilidadesDrafts",
     *     summary="Create a new rastreabilidadesDraft",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             properties={
     *                 @OA\Property(property="id", type="integer", description="Identificador único para o rascunho", example=1),
     *                   @OA\Property(property="numero_serie", type="integer", description="Número de série do produto", example=1),
     *                   @OA\Property(property="data_geracao", type="string", description="Data de geração do rascunho", example="2022-01-01 00:00:00"),
     *                   @OA\Property(property="responsavel_criacao", type="integer", description="Responsável pela criação do rascunho", example=1),
     *                   @OA\Property(property="responsavel_modificacao", type="integer", description="Responsável pela última modificação", example=1),
     *                   @OA\Property(property="cliente_id", type="integer", description="Identificador do cliente relacionado (FK para clientes)", example=1),
     *                   @OA\Property(property="produto_id", type="integer", description="Identificador do item no estoque relacionado (FK para estoque)", example=1),
     *                   @OA\Property(property="pv", type="string", description="PV associado ao produto", example="example"),
     *                   @OA\Property(property="op", type="string", description="Ordem de produção associada ao produto", example="example"),
     *                   @OA\Property(property="of", type="integer", description="Código da oferta", example=1),
     *                   @OA\Property(property="codigo_net", type="integer", description="Código NET do produto", example=1),
     *                   @OA\Property(property="ref_sistema", type="string", description="Referência do sistema para o produto", example="example"),
     *                   @OA\Property(property="obra_alocada", type="string", description="Obra onde o produto foi alocado", example="example"),
     *                   @OA\Property(property="n_fatura", type="string", description="Número da fatura associada ao produto", example="example"),
     *                   @OA\Property(property="data_enviado", type="string", description="Data de envio do produto", example="2022-01-01"),
     *                   @OA\Property(property="garantia_dias", type="integer", description="Número de dias de garantia do produto", example=1),
     *                   @OA\Property(property="expira_garantia", type="string", description="Data de expiração da garantia", example="2022-01-01"),
     *                   @OA\Property(property="status_garantia", type="string", description="Status atual da garantia do produto", example="example"),
     *                   @OA\Property(property="condicao_garantia", type="string", description="Condições específicas da garantia", example="example"),
     *                   @OA\Property(property="draft_status", type="string", description="Status do rascunho", example="example"),
     *                   @OA\Property(property="created_at", type="string", description="Data de criação do rascunho", example="2022-01-01 00:00:00"),
     *                   @OA\Property(property="updated_at", type="string", description="Data de atualização do rascunho", example="2022-01-01 00:00:00")
     *             }
     *         )
     *     ),
     *     @OA\Response(response="201", description="Create a new rastreabilidadesDraft")
     * )
     */
    public function store(Request $request)
    {        
        $rastreabilidadesDraft = RastreabilidadesDraft::create($request->all());
        $this->authorize('create', $rastreabilidadesDraft);
        return response()->json($rastreabilidadesDraft, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/v2/rastreabilidadesDrafts/{id}",
     *     summary="Get a rastreabilidadesDraft by ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="The ID of the rastreabilidadesDraft"
     *     ),
     *     @OA\Response(response="200", description="Get a rastreabilidadesDraft by ID")
     * )
     */
    public function show($id)
    {        
        $rastreabilidadesDraft = RastreabilidadesDraft::where('id', $id)->firstOrFail();
        $this->authorize('view', $rastreabilidadesDraft);
        return response()->json($rastreabilidadesDraft);
    }

    /**
     * @OA\Put(
     *     path="/api/v2/rastreabilidadesDrafts/{id}",
     *     summary="Update a rastreabilidadesDraft",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="The ID of the rastreabilidadesDraft"
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             properties={
     *                 @OA\Property(property="id", type="integer", description="Identificador único para o rascunho", example=1),
                        @OA\Property(property="numero_serie", type="integer", description="Número de série do produto", example=1),
                        @OA\Property(property="data_geracao", type="string", description="Data de geração do rascunho", example="2022-01-01 00:00:00"),
                        @OA\Property(property="responsavel_criacao", type="integer", description="Responsável pela criação do rascunho", example=1),
                        @OA\Property(property="responsavel_modificacao", type="integer", description="Responsável pela última modificação", example=1),
                        @OA\Property(property="cliente_id", type="integer", description="Identificador do cliente relacionado (FK para clientes)", example=1),
                        @OA\Property(property="produto_id", type="integer", description="Identificador do item no estoque relacionado (FK para estoque)", example=1),
                        @OA\Property(property="pv", type="string", description="PV associado ao produto", example="example"),
                        @OA\Property(property="op", type="string", description="Ordem de produção associada ao produto", example="example"),
                        @OA\Property(property="of", type="integer", description="Código da oferta", example=1),
                        @OA\Property(property="codigo_net", type="integer", description="Código NET do produto", example=1),
                        @OA\Property(property="ref_sistema", type="string", description="Referência do sistema para o produto", example="example"),
                        @OA\Property(property="obra_alocada", type="string", description="Obra onde o produto foi alocado", example="example"),
                        @OA\Property(property="n_fatura", type="string", description="Número da fatura associada ao produto", example="example"),
                        @OA\Property(property="data_enviado", type="string", description="Data de envio do produto", example="2022-01-01"),
                        @OA\Property(property="garantia_dias", type="integer", description="Número de dias de garantia do produto", example=1),
                        @OA\Property(property="expira_garantia", type="string", description="Data de expiração da garantia", example="2022-01-01"),
                        @OA\Property(property="status_garantia", type="string", description="Status atual da garantia do produto", example="example"),
                        @OA\Property(property="condicao_garantia", type="string", description="Condições específicas da garantia", example="example"),
                        @OA\Property(property="draft_status", type="string", description="Status do rascunho", example="example"),
                        @OA\Property(property="created_at", type="string", description="Data de criação do rascunho", example="2022-01-01 00:00:00"),
                        @OA\Property(property="updated_at", type="string", description="Data de atualização do rascunho", example="2022-01-01 00:00:00")
     *             }
     *         )
     *     ),
     *     @OA\Response(response="200", description="Update a rastreabilidadesDraft")
     * )
     */
    public function update(Request $request, $id)
    {
        $rastreabilidadesDraft = RastreabilidadesDraft::where('id', $id)->firstOrFail();
        $this->authorize('update', $rastreabilidadesDraft);       
        $rastreabilidadesDraft->update($request->all());
        return response()->json($rastreabilidadesDraft, 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/v2/rastreabilidadesDrafts/{id}",
     *     summary="Delete a rastreabilidadesDraft",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="The ID of the rastreabilidadesDraft"
     *     ),
     *     @OA\Response(response="204", description="Delete a rastreabilidadesDraft")
     * )
     */
    public function destroy($id)
    {        
        $rastreabilidadesDraft = RastreabilidadesDraft::where('id', $id)->firstOrFail();
        $this->authorize('delete', $rastreabilidadesDraft);
        $rastreabilidadesDraft->delete();
        return response()->json(null, 204);
    }
}