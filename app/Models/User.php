<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Organiztaion\Organization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role\Role;
use App\Models\Permission\Permission;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function activeOrganization(){
        return $this->belongsTo(Organization::class, 'active_organization_id');
    }

    public function organizations(){
        return $this->morphToMany(Organization::class, 'roleable', 'organization_roleables')->withPivot('role_id');
    }
    
    public function roles(){
        return $this->morphToMany(Role::class, 'roleable', 'organization_roleables')->withPivot('organization_id');
    }

    public function permissions(){
        return $this->morphToMany(Permission::class,'model','model_has_permissions');
    }

    public function hasPermissionInOrganization(string $permissionName, Organization $organization): bool
    {
        return $this->roles()->wherePivot('organization_id', $organization->id)
            ->whereHas('permissions', function($q) use ($permissionName) {
                $q->where('name', $permissionName);
            })
            ->exists();
    }
}
