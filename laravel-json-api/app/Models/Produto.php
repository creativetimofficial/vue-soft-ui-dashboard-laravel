<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use HasFactory;

    protected $table = 'produtos';

    protected $fillable = ['id', 'ref_sistema', 'ncm', 'produto', 'net', 'created_at', 'updated_at'];
public $timestamps = true;
protected $primaryKey = 'id';

}