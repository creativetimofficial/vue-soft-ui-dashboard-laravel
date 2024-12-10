<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RastreabilidadesDraft extends Model
{
    use HasFactory;

    protected $table = 'rastreabilidades_drafts';

    protected $fillable = ['id', 'numero_serie', 'data_geracao', 'responsavel_criacao', 'responsavel_modificacao', 'cliente_id', 'produto_id', 'pv', 'op', 'of', 'codigo_net', 'ref_sistema', 'obra_alocada', 'n_fatura', 'data_enviado', 'garantia_dias', 'expira_garantia', 'status_garantia', 'condicao_garantia', 'draft_status', 'created_at', 'updated_at'];
public $timestamps = true;
protected $primaryKey = 'id';

}