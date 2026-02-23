<?php

namespace App\Http\Resources\OrganizationRoleable;

use App\Http\Resources\Organizations\OrganizationResource;
use App\Http\Resources\Role\RoleResource;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrganizationRoleableResource extends JsonResource
{
    public function toArray($request)
        {
            return [
                'id' => $this->id,
                'organization' => new OrganizationResource($this->whenLoaded('organization')),
                'role' => new RoleResource($this->whenLoaded('role')),
                'roleable_type' => $this->roleable_type,
                'roleable' => new UserResource($this->whenLoaded('roleable')),
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,
            ];
        }
}
