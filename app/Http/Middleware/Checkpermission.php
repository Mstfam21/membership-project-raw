<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\Access\AuthorizationException;

class Checkpermission
{
    public function handle($request, Closure $next, string $permission)
    {
        $user = Auth::user();
        $organization = $user->activeOrganization;

        if (!$organization) {
            abort(404, 'Organization not found!');
        }

        if (!$user->hasPermissionInOrganization($permission, $organization)) {
            throw new AuthorizationException('forbidden');
        }

        return $next($request);
    }
}