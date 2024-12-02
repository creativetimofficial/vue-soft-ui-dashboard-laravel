<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RastreabilidadesFile extends Model
{
    use HasFactory;

    protected $table = 'rastreabilidades_files';

    protected $fillable = ['id', 'rastreabilidade_id', 'type', 'filename', 'friendly_name', 'server', 'file_size', 'created_at', 'updated_at'];
public $timestamps = true;
protected $primaryKey = 'id';

}