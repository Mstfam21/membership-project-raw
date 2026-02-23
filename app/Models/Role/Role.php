<?php

namespace App\Models\Role;

use App\Models\Organiztaion\Organization;
use App\Models\Permission\Permission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Role extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $fillable = ['name'];


    public function organizations(){
        return $this->morphedByMany(Organization::class, 'roleable', 'organization_roleables')->withPivot(['roleable_id', 'roleable_type']);
    }

    public function permissions(){
        return $this->morphToMany(Permission::class,'model','model_has_permissions');
    }

    public function users(){
        return $this->morphedByMany(User::class,'roleable','organization_roleables')->withPivot('organization_id');
    }
}
