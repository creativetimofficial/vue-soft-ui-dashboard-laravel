<?php

namespace App\Http\Controllers;

use App\Models\RastreabilidadesLog;
use Illuminate\Http\Request;

class RastreabilidadesLogController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v2/rastreabilidadesLogs",
     *     summary="Get all rastreabilidadesLogs",
     *     description="Tabela de log para alterações na tabela rastreabilidades",
     *     @OA\Response(response="200", description="Get all rastreabilidadesLogs")
     * )
     */
    public function index()
    {
        $rastreabilidadesLogs = RastreabilidadesLog::all();
        return response()->json($rastreabilidadesLogs);
    }

    /**
     * @OA\Post(
     *     path="/api/v2/rastreabilidadesLogs",
     *     summary="Create a new rastreabilidadesLog",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             properties={
     *                 @OA\Property(property="id", type="integer", , example=1),
                        @OA\Property(property="rastreabilidade_id", type="integer", description="ID do registro alterado", example=1),
                        @OA\Property(property="campo", type="string", description="Nome do campo alterado", example="example"),
                        @OA\Property(property="valor_anterior", type="string", description="Valor antes da modificação", example="example"),
                        @OA\Property(property="valor_novo", type="string", description="Valor após a modificação", example="example"),
                        @OA\Property(property="modificado_por", type="integer", description="ID do usuário que fez a alteração", example=1),
                        @OA\Property(property="modificado_em", type="string", description="Data e hora da modificação", example="2022-01-01 00:00:00")
     *             }
     *         )
     *     ),
     *     @OA\Response(response="201", description="Create a new rastreabilidadesLog")
     * )
     */
    public function store(Request $request)
    {
        $rastreabilidadesLog = RastreabilidadesLog::create($request->all());
        return response()->json($rastreabilidadesLog, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/v2/rastreabilidadesLogs/{id}",
     *     summary="Get a rastreabilidadesLog by ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="The ID of the rastreabilidadesLog"
     *     ),
     *     @OA\Response(response="200", description="Get a rastreabilidadesLog by ID")
     * )
     */
    public function show($id)
    {
        $rastreabilidadesLog = RastreabilidadesLog::where('id', $id)->firstOrFail();
        return response()->json($rastreabilidadesLog);
    }

    /**
     * @OA\Put(
     *     path="/api/v2/rastreabilidadesLogs/{id}",
     *     summary="Update a rastreabilidadesLog",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="The ID of the rastreabilidadesLog"
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             properties={
     *                 @OA\Property(property="id", type="integer", , example=1),
                        @OA\Property(property="rastreabilidade_id", type="integer", description="ID do registro alterado", example=1),
                        @OA\Property(property="campo", type="string", description="Nome do campo alterado", example="example"),
                        @OA\Property(property="valor_anterior", type="string", description="Valor antes da modificação", example="example"),
                        @OA\Property(property="valor_novo", type="string", description="Valor após a modificação", example="example"),
                        @OA\Property(property="modificado_por", type="integer", description="ID do usuário que fez a alteração", example=1),
                        @OA\Property(property="modificado_em", type="string", description="Data e hora da modificação", example="2022-01-01 00:00:00")
     *             }
     *         )
     *     ),
     *     @OA\Response(response="200", description="Update a rastreabilidadesLog")
     * )
     */
    public function update(Request $request, $id)
    {
        $rastreabilidadesLog = RastreabilidadesLog::where('id', $id)->firstOrFail();
        $rastreabilidadesLog->update($request->all());
        return response()->json($rastreabilidadesLog, 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/v2/rastreabilidadesLogs/{id}",
     *     summary="Delete a rastreabilidadesLog",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="The ID of the rastreabilidadesLog"
     *     ),
     *     @OA\Response(response="204", description="Delete a rastreabilidadesLog")
     * )
     */
    public function destroy($id)
    {
        $rastreabilidadesLog = RastreabilidadesLog::where('id', $id)->firstOrFail();
        $rastreabilidadesLog->delete();
        return response()->json(null, 204);
    }
}