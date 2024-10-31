<?php

namespace App\Http\Controllers;

use App\Models\RastreabilidadesLog;
use Illuminate\Http\Request;

class CustomRastreabilidadeController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v2/rastreabilidades/{id}/history",
     *     summary="Obter histórico de modificações de uma rastreabilidade",
     *     description="Retorna o histórico de modificações de um item de rastreabilidade, incluindo o campo alterado, valor anterior, valor novo, quem modificou e quando.",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(
     *             type="integer"
     *         ),
     *         description="ID do item de rastreabilidade"
     *     ),
     *     @OA\Response(
     *         response="200",
     *         description="Histórico de modificações do item de rastreabilidade",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 type="object",
     *                 properties={
     *                     @OA\Property(property="campo", type="string", description="Campo alterado", example="pv"),
     *                     @OA\Property(property="valor_anterior", type="string", description="Valor antes da modificação", example="Antigo valor"),
     *                     @OA\Property(property="valor_novo", type="string", description="Valor após a modificação", example="Novo valor"),
     *                     @OA\Property(property="modificado_por", type="string", description="Nome do usuário que fez a alteração", example="Maria Silva"),
     *                     @OA\Property(property="modificado_em", type="string", description="Data e hora da modificação", example="2023-12-01 15:30:00")
     *                 }
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response="404",
     *         description="Registro de rastreabilidade não encontrado",
     *         @OA\JsonContent(
     *             type="object",
     *             properties={
     *                 @OA\Property(property="error", type="string", example="Rastreabilidade não encontrada.")
     *             }
     *         )
     *     ),
     *     @OA\Response(
     *         response="500",
     *         description="Erro interno do servidor",
     *         @OA\JsonContent(
     *             type="object",
     *             properties={
     *                 @OA\Property(property="error", type="string", example="Erro ao processar a solicitação.")
     *             }
     *         )
     *     )
     * )
     */
    public function getHistory($id)
    {
        try {
            // Obter o histórico de modificações com o nome do usuário
            $logs = RastreabilidadesLog::where('rastreabilidade_id', $id)
                ->join('users', 'rastreabilidades_logs.modificado_por', '=', 'users.id')
                ->select(
                    'campo',
                    'valor_anterior',
                    'valor_novo',
                    'users.name as modificado_por',
                    'modificado_em'
                )
                ->orderBy('modificado_em', 'desc')
                ->get();

            if ($logs->isEmpty()) {
                return response()->json(['error' => 'Rastreabilidade não encontrada.'], 404);
            }

            return response()->json($logs);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao processar a solicitação.'], 500);
        }
    }
}
