<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessModuleModel extends Model
{
    use HasFactory;

    protected $table = 'access_modules';

    protected $fillable = [
        'code',
        'name',
        'role_permission_ids',
        'is_enabled',
        'allow_view',
        'allow_update',
        'allow_delete',
        'allow_create',
        'created_at',
        'created_by_id',
        'updated_at',
        'updated_by_id'
    ];
}
