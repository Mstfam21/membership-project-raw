<?php

namespace App\Models\Organiztaion;

use App\Models\OrganizationRoleable\OrganizationRoleable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Role\Role;

class Organization extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];


    public function parent(){
        return $this->belongsTo(Organization::class, 'parent_id');
    }

    public function children(){
        return $this->hasMany(Organization::class, 'parent_id');
    }

    public function users()
    {
        return $this->morphedByMany(
            User::class,           
            'roleable',            
            'organization_roleables',
            'organization_id',
            'roleable_id'
        )->withPivot('role_id')
        ->using(OrganizationRoleable::class);
    }

    public function roles(){
        return $this->morphedByMany(Role::class, 'roleable', 'oraganization_roleables')->withPivot(['roleable_id', 'roleable_type']);
    }

    public function activeUsers(){
        return $this->hasMany(User::class, 'active_organization_id');
    }
}
