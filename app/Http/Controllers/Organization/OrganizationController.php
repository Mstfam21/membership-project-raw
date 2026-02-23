<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\Organization\AssignRolesRequest;
use App\Http\Requests\Organization\StoreOrganizationRequest;
use App\Http\Resources\Organizations\OrganizationResource;
use App\Models\OrganizationRoleable\OrganizationRoleable;
use App\Models\Organiztaion\Organization;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrganizationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $organizations = Organization::all();

        return OrganizationResource::collection($organizations->load('parent'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrganizationRequest $request)
    {
        $organization = Organization::create($request->validated());

        return new OrganizationResource($organization);
    }

    /**
     * Display the specified resource.
     */
    public function show(Organization $organization)
    {
        return new OrganizationResource($organization);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Organization $organization)
    {
        $organization->update($request->validated());

        return new OrganizationResource($organization);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Organization $organization)
    {
        $organization->delete();

        return response(status:204);
    }


    public function assignRoles(AssignRolesRequest $request, Organization $organization, User $user)
    {
        $data = $request->validateD();

        DB::transaction(function () use ($data, $organization, $user) {

            OrganizationRoleable::where([
                'organization_id' => $organization->id,
                'roleable_type' => User::class,
                'roleable_id' => $user->id
            ])->delete();

            $rows = collect($data['roles'])->map(function ($roleId) use ($organization, $user) {
                return [
                    'organization_id' => $organization->id,
                    'role_id' => $roleId,
                    'roleable_type' => User::class,
                    'roleable_id' => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            })->toArray();

            OrganizationRoleable::insert($rows);
        });

        return response()->json([
            'message' => 'Roles assigned successfully'
        ], 200);
    }
}
