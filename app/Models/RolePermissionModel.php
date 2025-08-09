<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolePermissionModel extends Model
{
    use HasFactory;
    protected $table = 'role_permissions';
    protected $fillable = [
        'code',
        'name',
        'status',
        'created_by_id',
        'updated_by_id',
        'created_at',
        'updated_at',
    ];
}
