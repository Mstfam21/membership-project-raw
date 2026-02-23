<?php

namespace App\Models\OrganizationRoleable;

use App\Models\Organiztaion\Organization;
use App\Models\Role\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\Pivot;

class OrganizationRoleable extends Pivot
{
    protected $table = 'organization_roleables';

    protected $guarded = ['id'];

    public function roleable()
    {
        return $this->morphTo();
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

}