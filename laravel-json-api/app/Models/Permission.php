<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $table = 'permissions';

    protected $fillable = ['id', 'name', 'description'];
public $timestamps = false;
protected $primaryKey = 'id';

public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permission');
    }

}