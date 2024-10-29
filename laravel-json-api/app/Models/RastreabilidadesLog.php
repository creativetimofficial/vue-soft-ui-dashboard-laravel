<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RastreabilidadesLog extends Model
{
    use HasFactory;

    protected $table = 'rastreabilidades_logs';

    protected $fillable = ['id', 'rastreabilidade_id', 'campo', 'valor_anterior', 'valor_novo', 'modificado_por', 'modificado_em'];
public $timestamps = false;
protected $primaryKey = 'id';

}