<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\User\AssignRolesRequest;
use App\Http\Resources\OrganizationRoleable\OrganizationRoleableResource;
use App\Models\OrganizationRoleable\OrganizationRoleable;
use App\Models\Organiztaion\Organization;

class UserController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();

        return UserResource::collection($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return new UserResource(($user));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function userRoles(User $user)
    {
        $roles = OrganizationRoleable::where([
            'roleable_type' => User::class,
            'roleable_id' => $user->id,
        ])
        ->with(['organization', 'role.permissions', 'roleable'])
        ->get();

        return OrganizationRoleableResource::collection($roles);
    }





}
