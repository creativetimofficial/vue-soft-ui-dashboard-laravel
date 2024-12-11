<?php

namespace App\Http\Controllers;
use App\Models\RastreabilidadesDraft;
use App\Models\Cliente;
use App\Models\Produto;

use Illuminate\Http\Request;
use Log;

class CustomRastreabilidadesDraftController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        Log::info('User ' . $user->id . ' is accessing RastreabilidadesDraft index.');
        //$this->authorize('view', RastreabilidadesDraft::class);
        $rastreabilidadesDrafts =
            RastreabilidadesDraft::where('responsavel_criacao', $user->id)->get();

        $rastreabilidadesDrafts->each(function ($draft) {
            try {
                $draft->client = Cliente::find($draft->cliente_id)->nome;
            } catch (\Exception $e) {
                $draft->client = NULL;
            }
            try {
                $draft->product = Produto::find($draft->produto_id)->produto;
            } catch (\Exception $e) {
                $draft->product = NULL;
            }
        });


        Log::info('Retrieved ' . $rastreabilidadesDrafts->count() . ' RastreabilidadesDraft records for user ' . $user->id);
        return response()->json($rastreabilidadesDrafts);
    }

    public function destroy(Request $request)
    {
        $ids = $request->input('ids');
        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }

        $user = auth()->user();
        $rastreabilidadesDrafts = RastreabilidadesDraft::whereIn('id', $ids)->get();

        $deletedDrafts = [];

        \DB::transaction(function () use ($rastreabilidadesDrafts, $user, &$deletedDrafts) {
            $rastreabilidadesDrafts->each(function ($draft) use ($user, &$deletedDrafts) {
                if ($draft->responsavel_criacao === $user->id) {
                    $draft->delete();
                    $deletedDrafts[] = $draft;
                }
            });
        });

        return response()->json([
            'message' => 'Drafts deleted successfully',
            'deleted_drafts' => $deletedDrafts
        ]);
    }
}
