<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ValidateRastreabilidade extends Middleware
{
    public function handle(Request $request, Closure $next)
    {
        // Adiciona um log antes da validação        
        \Log::info('Validando dados da requisição', ['dados' => $request->all()]);
        // Define as regras de validação
        $rules = [
            'cliente_id' => 'required|exists:clientes,id',
            'produto_id' => 'required|exists:produtos,id',
            'pv' => 'required|string|max:50',
            'op' => 'required|string|max:50',
            'of' => 'required|integer',
            'codigo_net' => 'required|integer',
            'ref_sistema' => 'nullable|string|max:50',
            'obra_alocada' => 'nullable|string|max:255',
            'n_fatura' => 'nullable|string|max:50',
            'data_enviado' => 'nullable|date',
            'garantia_dias' => 'nullable|integer',
            'expira_garantia' => 'nullable|date',
            'status_garantia' => 'nullable|string|max:255',
            'condicao_garantia' => 'nullable|string|max:255',
        ];

        if (!$request->isMethod('put') && !$request->isMethod('post')) {
            return $next($request);
        }
        // Valida os dados da requisição
        $validator = validator($request->all(), $rules);

        if ($validator->fails()) {
            // Retorna os erros de validação como uma resposta JSON
            throw ValidationException::withMessages($validator->errors()->toArray());
        }

        // Prossegue para o próximo middleware ou controller
        return $next($request);
    }
}
