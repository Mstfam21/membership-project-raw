<?php

namespace App\Http\Resources\Organizations;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrganizationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'parent' => new OrganizationResource($this->whenLoaded('parent')),
            'created_at' => $this->created_at->format("Y/m/d H:i:s"),
            'updated_at' => $this->updated_at->format("Y/m/d H:i:s")
        ];
    }
}
