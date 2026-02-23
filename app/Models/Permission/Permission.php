<?php

namespace App\Models\Permission;

use App\Models\Role\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Permission extends Model
{
    use SoftDeletes;

    public function roles(){
        return $this->morphedByMany(Role::class, 'model_has_permissions');
    }

    public function users(){
        return $this->morphedByMany(User::class, 'model_has_permissions');
    }
}
