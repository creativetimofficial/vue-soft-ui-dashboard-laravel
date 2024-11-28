<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = ['id', 'name'];
public $timestamps = false;
protected $primaryKey = 'id';

public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permission');
    }

}