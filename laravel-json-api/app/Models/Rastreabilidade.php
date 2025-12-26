<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rastreabilidade extends Model
{
    use HasFactory;

    protected $table = 'rastreabilidades';

    protected $fillable = ['id',
                           'numero_serie',
                           'data_geracao',
                           'responsavel_criacao',
                           'responsavel_modificacao',
                           'cliente_id',
                           'produto_id',
                           'pv',
                           'op',
                           'of',
                           'codigo_net',
                           'ref_sistema',
                           'obra_alocada',
                           'n_fatura',
                           'data_enviado',
                           'garantia_dias',
                           'expira_garantia',
                           'status_garantia',
                           'condicao_garantia',
                           'created_at',
                           'updated_at'];
    public $timestamps = true;
    protected $primaryKey = 'id';

    /**
     * Relacionamento com arquivos associados
     */
    public function files()
    {
        return $this->hasMany(RastreabilidadesFile::class, 'rastreabilidade_id', 'id');
    }

    /**
     * Scope para filtrar rastreabilidades que possuem pelo menos um arquivo de um tipo específico
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $types Array com os tipos de arquivo (projeto, teste, manutencao, documentos)
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithFileTypes($query, array $types)
    {
        if (empty($types)) {
            return $query;
        }

        return $query->whereHas('files', function ($q) use ($types) {
            $q->whereIn('type', $types);
        });
    }

}